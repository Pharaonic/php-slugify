<?php

declare(strict_types=1);

/*
 * Georgian. Generic uses "q" for "ქ" ("saqartvelo"), an established variant
 * of the national system's "sakartvelo". Pharaonic override: no.
 */

return [
    [
        'input' => 'თბილისი საქართველო',
        'expected_ascii' => 'tbilisi-saqartvelo',
        'expected_unicode' => 'თბილისი-საქართველო',
    ],
];
