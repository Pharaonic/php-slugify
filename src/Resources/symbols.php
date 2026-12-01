<?php

declare(strict_types=1);

/*
 * English words for symbols, used only by SymbolPolicy::words().
 *
 * Most symbol words (per language, plus currencies) come from voku/portable-ascii.
 * This file only fills the gaps that library leaves for slugs. "#" is
 * deliberately absent: "C#", "#1" and "#hashtag" have no single reading.
 */

return [
    '@' => 'at',
    '©' => 'copyright',
    '®' => 'registered',
    '™' => 'trademark',
];
