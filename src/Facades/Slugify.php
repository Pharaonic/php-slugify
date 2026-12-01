<?php

declare(strict_types=1);

namespace Pharaonic\Slugify\Facades;

use Pharaonic\Slugify\Slugify as BaseSlugify;

/**
 * Backward-compatible import path for code written against 2.x.
 *
 * @deprecated Use \Pharaonic\Slugify\Slugify instead.
 */
final class Slugify extends BaseSlugify
{
}
