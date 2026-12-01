<?php

declare(strict_types=1);

namespace Pharaonic\Slugify\Rules;

use Countable;
use Pharaonic\Slugify\Exceptions\InvalidArgumentException;

/**
 * Immutable, ordered collection of "search => replacement" rules.
 *
 * Rules are applied in a single pass, preferring the longest search string,
 * so the output of one rule is never re-processed by another rule.
 */
final class RuleSet implements Countable
{
    /**
     * Source size of one compiled alternation, well below PCRE's compiled size limit.
     */
    private const MAX_PATTERN_BYTES = 16384;

    /**
     * @var array<string, string>
     */
    private array $rules = [];

    /**
     * Compiled patterns, keyed by case sensitivity ("i" / "s").
     *
     * @var array<string, array{patterns: list<string>, map: array<string, string>}>
     */
    private array $compiled = [];

    /**
     * @var array{0: self, 1: self}|null
     */
    private ?array $partition = null;

    /**
     * @var array{0: self, 1: self}|null
     */
    private ?array $transliterationSplit = null;

    /**
     * @param array<array-key, string> $rules
     */
    public function __construct(array $rules = [])
    {
        foreach ($rules as $search => $replace) {
            $this->set((string) $search, $replace);
        }
    }

    /**
     * The package default rules: only the historical "@" => "at" replacement.
     *
     * Symbols in general are handled by SymbolPolicy, and script-level marks
     * (Arabic tashkeel, Hebrew points) by the Unicode normalizer.
     */
    public static function defaults(): self
    {
        return new self(['@' => ' at ']);
    }

    public function with(string $search, string $replace): self
    {
        $clone = clone $this;
        $clone->set($search, $replace);

        return $clone;
    }

    /**
     * Merge more rules into a new set; later rules override earlier ones.
     *
     * @param self|array<array-key, string> $rules
     */
    public function merge(self|array $rules): self
    {
        $clone = clone $this;

        foreach ($rules instanceof self ? $rules->rules : $rules as $search => $replace) {
            $clone->set((string) $search, $replace);
        }

        return $clone;
    }

    public function without(string $search): self
    {
        $clone = clone $this;
        unset($clone->rules[$search]);

        return $clone;
    }

    public function has(string $search): bool
    {
        return array_key_exists($search, $this->rules);
    }

    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        return $this->rules;
    }

    public function isEmpty(): bool
    {
        return $this->rules === [];
    }

    public function count(): int
    {
        return count($this->rules);
    }

    /**
     * Split into rules whose search string is pure ASCII and those that are not.
     *
     * @return array{0: self, 1: self} [ascii, nonAscii]
     */
    public function partitionByAscii(): array
    {
        if ($this->partition !== null) {
            return $this->partition;
        }

        $ascii = [];
        $nonAscii = [];

        foreach ($this->rules as $search => $replace) {
            if (preg_match('/[^\x00-\x7F]/', (string) $search) === 1) {
                $nonAscii[$search] = $replace;
            } else {
                $ascii[$search] = $replace;
            }
        }

        return $this->partition = [new self($ascii), new self($nonAscii)];
    }

    /**
     * Split for ASCII mode into rules applied before and after transliteration.
     *
     * Rules made only of ASCII letters, digits, spaces, "_", "." and "-" (e.g. "allh")
     * run after transliteration, so they also match transliterated text. Every
     * other rule ("ö", "$", "c++") runs first, before any policy or transliteration
     * can change the text it targets.
     *
     * @return array{0: self, 1: self} [before, after]
     */
    public function splitForTransliteration(): array
    {
        if ($this->transliterationSplit !== null) {
            return $this->transliterationSplit;
        }

        $before = [];
        $after = [];

        foreach ($this->rules as $search => $replace) {
            if (preg_match('/^[A-Za-z0-9 _.\-]*[A-Za-z0-9][A-Za-z0-9 _.\-]*$/', (string) $search) === 1) {
                $after[$search] = $replace;
            } else {
                $before[$search] = $replace;
            }
        }

        return $this->transliterationSplit = [new self($before), new self($after)];
    }

    /**
     * Apply every rule to the given UTF-8 text.
     */
    public function apply(string $value, bool $caseInsensitive = false): string
    {
        if ($this->rules === [] || $value === '') {
            return $value;
        }

        $compiled = $this->compile($caseInsensitive);
        $map = $compiled['map'];
        $replace = static function (string $match) use ($map, $caseInsensitive): string {
            $key = $caseInsensitive ? mb_convert_case($match, MB_CASE_FOLD, 'UTF-8') : $match;

            return $map[$key] ?? $match;
        };

        if (count($compiled['patterns']) === 1) {
            $result = preg_replace_callback(
                $compiled['patterns'][0],
                static function (array $match) use ($replace): string {
                    return $replace($match[0]);
                },
                $value
            );

            return $result ?? $value;
        }

        return self::applyPatterns($compiled['patterns'], $value, $replace);
    }

    public function __clone()
    {
        $this->compiled = [];
        $this->partition = null;
        $this->transliterationSplit = null;
    }

    /**
     * One pass over several patterns, as if they were a single alternation:
     * the earliest match wins, then the longest, then the earlier pattern.
     *
     * @param list<string> $patterns
     * @param callable(string): string $replace
     */
    private static function applyPatterns(array $patterns, string $value, callable $replace): string
    {
        $length = strlen($value);
        $offset = 0;
        $result = '';

        /** @var array<int, array{int, string}|null> $next each pattern's next match at or after $offset */
        $next = [];

        while ($offset < $length) {
            $best = null;

            foreach ($patterns as $index => $pattern) {
                if (!array_key_exists($index, $next) || ($next[$index] !== null && $next[$index][0] < $offset)) {
                    $next[$index] = preg_match($pattern, $value, $match, PREG_OFFSET_CAPTURE, $offset) === 1
                        ? [$match[0][1], $match[0][0]]
                        : null;
                }

                $candidate = $next[$index];

                if (
                    $candidate !== null
                    && (
                        $best === null
                        || $candidate[0] < $best[0]
                        || ($candidate[0] === $best[0] && strlen($candidate[1]) > strlen($best[1]))
                    )
                ) {
                    $best = $candidate;
                }
            }

            if ($best === null) {
                break;
            }

            $result .= substr($value, $offset, $best[0] - $offset) . $replace($best[1]);
            $offset = $best[0] + strlen($best[1]);
        }

        return $result . substr($value, $offset);
    }

    private function set(string $search, string $replace): void
    {
        if ($search === '') {
            throw InvalidArgumentException::emptyRule();
        }

        // Re-inserting moves an overridden rule to the end, keeping "last wins" ordering obvious.
        unset($this->rules[$search]);
        $this->rules[$search] = $replace;
    }

    /**
     * Compile the rules into as few patterns as PCRE accepts.
     *
     * One alternation holds every search string, longest first. A very large rule
     * set exceeds PCRE's pattern size limit, so the alternation is split into
     * several patterns, which apply() still runs as a single pass.
     *
     * @return array{patterns: list<string>, map: array<string, string>}
     */
    private function compile(bool $caseInsensitive): array
    {
        $mode = $caseInsensitive ? 'i' : 's';

        if (isset($this->compiled[$mode])) {
            return $this->compiled[$mode];
        }

        $map = [];

        foreach ($this->rules as $search => $replace) {
            $search = (string) $search;
            $map[$caseInsensitive ? mb_convert_case($search, MB_CASE_FOLD, 'UTF-8') : $search] = $replace;
        }

        $searches = array_map('strval', array_keys($this->rules));
        usort($searches, static function (string $a, string $b): int {
            return strlen($b) <=> strlen($a);
        });

        $alternatives = array_map(static function (string $search): string {
            return preg_quote($search, '/');
        }, $searches);

        $flags = 'u' . ($caseInsensitive ? 'i' : '');
        $patterns = [];
        $chunk = [];
        $size = 0;

        foreach ($alternatives as $alternative) {
            if ($chunk !== [] && $size + strlen($alternative) + 1 > self::MAX_PATTERN_BYTES) {
                array_push($patterns, ...self::patterns($chunk, $flags));
                $chunk = [];
                $size = 0;
            }

            $chunk[] = $alternative;
            $size += strlen($alternative) + 1;
        }

        array_push($patterns, ...self::patterns($chunk, $flags));

        return $this->compiled[$mode] = ['patterns' => $patterns, 'map' => $map];
    }

    /**
     * Patterns for the given alternatives, halving the list until each one compiles.
     *
     * @param list<string> $alternatives
     * @return list<string>
     */
    private static function patterns(array $alternatives, string $flags): array
    {
        $pattern = '/' . implode('|', $alternatives) . '/' . $flags;

        if (self::compiles($pattern)) {
            return [$pattern];
        }

        if (count($alternatives) === 1) {
            throw InvalidArgumentException::ruleTooLarge(strlen($alternatives[0]));
        }

        $half = intdiv(count($alternatives), 2);

        return array_merge(
            self::patterns(array_slice($alternatives, 0, $half), $flags),
            self::patterns(array_slice($alternatives, $half), $flags)
        );
    }

    private static function compiles(string $pattern): bool
    {
        set_error_handler(static function (): bool {
            return true;
        });

        try {
            return preg_match($pattern, '') !== false;
        } finally {
            restore_error_handler();
        }
    }
}
