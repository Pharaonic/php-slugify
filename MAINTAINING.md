# Maintaining This Package

This file records package-specific maintainer facts that are safe to keep in the public repository.

## Purpose

Framework-agnostic slug generation for PHP: Unicode by default, ASCII transliteration on request, locale-aware behavior, and explicit symbol, emoji and number policies. Framework integration (Eloquent models, route keys) belongs to `laravel-sluggable`, which calls the `slug()` helper.

## Supported PHP lines

One branch per PHP minor, each requiring exactly that minor (`"php": ">=8.N <8.N+1"`):

```text
8.0.x  8.1.x  8.2.x  8.3.x  8.4.x  8.5.x
```

`develop` follows the newest line.

## Public API invariants

- The public API is `Slugify`, `Slugger`, `SlugOptions`, `Rules\RuleSet`, `Policies\SymbolPolicy`, `Policies\EmojiPolicy`, `Contracts\Transliterator`, the two transliterators in `Transliteration\`, `Exceptions\InvalidArgumentException` and the global `slug()` helper.
- The 2.x paths are supported aliases on every line: `slug()`, `Slugify::get()`, `Slugify::rule()` and `Facades\Slugify`.
- Everything in `Normalization\` and `Localization\` is `@internal`.
- The same input gives the same slug. Output changes are behavior changes: they need a changelog entry and an upgrade-guide note, and they land in a patch only to fix a bug.
- Rules apply in a single pass, longest search string first, and a replacement is never re-processed, however many rules there are.
- `Slugger` is immutable. Package-wide rules and the transliterator are process-wide static state, reset with `Slugify::resetRules()` and `Slugify::useTransliterator(null)`.

## Package-specific constraints

- `ext-mbstring`, `symfony/polyfill-intl-normalizer` and `voku/portable-ascii` (`^1.6.1 || ^2.0`, for Laravel 7 and 8) are required. `ext-intl` stays a `suggest`.
- portable-ascii 1.x gives the same output as 2.x through `src/Resources/portable-ascii-1.php`.
- A locale override in `src/Resources/locales` must be justified by a failing generic result in `tests/Fixtures/Transliteration`.
- Slug output changes need a regression entry in `tests/Fixtures/regression.php`.
- CI runs the tests on Linux and Windows, with lowest and highest dependencies, and once without `ext-intl`.

## Branch notes

Tooling follows the line's PHP: Pest 1 on `8.0.x` and `8.1.x`, Pest 3 on `8.2.x`, Pest 4 from `8.3.x`; Pint uses the `psr12` preset on `8.0.x` and `per` on the other lines.

## Documentation

https://pharaonic.dev/packages/php/slugify

Keep this file factual and package-specific. General Pharaonic engineering policy belongs in the private engineering repository, not here.
