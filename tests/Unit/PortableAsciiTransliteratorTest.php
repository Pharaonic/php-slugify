<?php

declare(strict_types=1);

namespace Pharaonic\Slugify\Tests\Unit;

use Pharaonic\Slugify\Contracts\Transliterator;
use Pharaonic\Slugify\Transliteration\PortableAsciiTransliterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PortableAsciiTransliteratorTest extends TestCase
{
    public function testImplementsTheContract(): void
    {
        $this->assertInstanceOf(Transliterator::class, new PortableAsciiTransliterator());
    }

    /**
     * @return array<string, array{string, string|null, string}>
     */
    public static function transliterationProvider(): array
    {
        return [
            'latin' => ['Crème brûlée', null, 'Creme brulee'],
            'german default' => ['Äpfel', null, 'Apfel'],
            'german' => ['Äpfel', 'de', 'Aepfel'],
            'cyrillic' => ['Привет', null, 'Privet'],
            'chinese fallback' => ['你好', null, 'Ni Hao '],
            'ascii untouched' => ['Hello @ 1', null, 'Hello @ 1'],
            'region falls back to the language' => ['Äpfel', 'de-DE', 'Aepfel'],
            'known regional variant' => ['Straße', 'de-AT', 'Strasze'],
            'script subtag falls back to the language' => ['Đorđe', 'sr-Latn', 'Djordje'],
            'unknown language is generic' => ['Äpfel', 'xx-YY', 'Apfel'],
        ];
    }

    #[DataProvider('transliterationProvider')]
    public function testTransliterate(string $input, ?string $language, string $expected): void
    {
        $this->assertSame($expected, (new PortableAsciiTransliterator())->transliterate($input, $language));
    }
}
