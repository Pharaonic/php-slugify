:::badges
- PHP Package {color=blue}
- {release.label} {color=green}
- {package.license} License {color=purple}
:::

# Slugify

Fast, framework-agnostic slug generation for PHP. Turn any string into a URL-friendly slug. By default it keeps Unicode letters as they are. ASCII is opt-in, locales only change language-specific behavior, and symbols, emoji and numbers each follow an explicit policy. Same input, same slug, every time.

:::features
### Unicode First {icon="translate"}
Arabic, Cyrillic, Chinese and every other script stay as they are: "Привет мир" becomes привет-мир.

### ASCII on Demand {icon="globe"}
Transliterate to plain ASCII when you need it: "Crème brûlée" becomes creme-brulee.

### Locale Aware {icon="book"}
Add a locale such as de, tr or uk for language-specific lowercasing and transliteration.

### Explicit Policies {icon="shield-check"}
Symbols, emoji and Unicode numbers are each handled on purpose, never by accident.

### Replacement Rules {icon="pencil"}
Package-wide or per slug, applied in one pass with the longest match first.

### Inspectable Pipeline {icon="search"}
Every slug runs the same fixed steps, and explain() shows the text after each one.
:::

:::info Quick Tip
`Slugify::make()` covers most needs. Reach for `Slugify::of()` when you want a fluent, immutable builder with `maxLength()`, per-slug rules, or a custom transliterator.
:::
