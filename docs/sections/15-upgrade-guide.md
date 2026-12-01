## Upgrade Guide

Slugify has one release line per PHP version, and every line has the same classes, methods and output. This page covers the `{release.label}` line, for PHP 8.0.

### Patch Releases

Patch releases never break your code. Update with:

```bash no-line-numbers
composer update pharaonic/php-slugify
```

From `8.0.1` on, slug output changes only to fix a bug, and every such change is listed in the changelog. Slugs you've already stored are never affected; only newly generated slugs can differ.

### From 8.0.0 to 8.0.1

`8.0.1` was released on the same day as `8.0.0` and rebuilt the slug engine as an explicit pipeline. A few default outputs changed:

| Change | 8.0.0 | 8.0.1 | Keep the 8.0.0 behavior |
| --- | --- | --- | --- |
| Unicode digits become ASCII digits | `الفصل-٣` | `الفصل-3` | `->normalizeNumbers(false)` |
| Text is lowercased before transliteration | `geia-soy` (from `Γειά σου`) | `gheia-soy` | none; the result no longer depends on case |
| Alef wasla becomes a plain alef | `lhmd` (from `ٱلْحَمْدُ`, ASCII) | `alhmd` | none |

In ASCII mode, rules made only of ASCII letters, digits, spaces, `_`, `.` and `-` run after transliteration; rules with other symbols (`$`, `c++`) now run first. `->ascii()` without an argument keeps the current locale. The [changelog](https://github.com/Pharaonic/php-slugify/blob/8.0.x/CHANGELOG.md) lists every change.

### Moving To Another PHP Version

No code changes are needed. Composer picks the line that matches your PHP version, so after upgrading PHP run `composer update pharaonic/php-slugify`.

The constraint that `composer require` writes (for example `^8.0`) already allows the newer lines. If you pinned a line with a tilde constraint such as `~8.0.0`, widen it first, or Composer stays on `8.0.x` and cannot install on the new PHP version.

### Upgrading from 2.x

The 2.x API keeps working, but some slugs come out differently. Slugs you've already stored are not affected; only newly generated slugs can change.

#### API Mapping

| 2.x | {release.label} | Status |
| --- | --- | --- |
| `slug($value, $sep, $ascii, $lang)` | unchanged | Supported |
| `Slugify::get(...)` | `Slugify::make(...)` | Supported alias |
| `Slugify::rule($key, $value)` | `Slugify::addRule($search, $replace)` | Supported alias |
| `use Pharaonic\Slugify\Facades\Slugify;` | `use Pharaonic\Slugify\Slugify;` | Supported alias |
| `Services\SlugifyService`, `Facades\Facade` | none | Removed (internal) |

#### Output Changes

**Unicode mode keeps every script.** 2.x romanized some scripts and kept others:

| Input | 2.x | Now |
| --- | --- | --- |
| `Привет мир` | `privet-mir` | `привет-мир` |
| `München` | `muenchen` | `münchen` |
| `你好世界` | `nihaoshijie` | `你好世界` |
| `پژوهش` | `بزوهش` | `پژوهش` |

To get Latin output, use ASCII mode: `Slugify::make($title, '-', true, 'de')`.

**Acronyms stay together.** `XMLHttpRequest` now gives `xml-http-request` (2.x: `x-mlhttp-request`).

**Fixes.** `'0'` now gives `'0'` instead of `''`. `İstanbul` gives `istanbul`. In ASCII mode, rules such as `ö` → `oe` now apply, `@` becomes `at`, and CJK and Korean text is transliterated instead of dropped.

**Rules apply in one pass.** Adding `a` → `b` and `b` → `c` now turns `ab` into `bc` (2.x: `cc`).

:::info Laravel Sluggable
`pharaonic/laravel-sluggable` calls `slug($value, $separator, $ascii_only, $ascii_lang)`, and that signature is unchanged. If your app relied on the 2.x romanization, set `ascii_only` to `true` in its config.
:::

### Changelog

Every release is listed in the [changelog](https://github.com/Pharaonic/php-slugify/blob/8.0.x/CHANGELOG.md) and on the [GitHub releases](https://github.com/Pharaonic/php-slugify/releases) page.
