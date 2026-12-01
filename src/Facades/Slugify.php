<?php

declare(strict_types=1);

namespace Pharaonic\Slugify\Facades;

use Pharaonic\Slugify\Slugify as BaseSlugify;

/**
 * Backward-compatible import path for code written against 2.x.
 *
 * A supported alias of \Pharaonic\Slugify\Slugify on every release line;
 * new code should import that class directly.
 */
final class Slugify extends BaseSlugify
{
}
