<?php

declare(strict_types=1);

/*
 * Polish. Generic result is correct. Pharaonic override: no.
 */

return [
    ['input' => 'Łódź Żółć', 'expected_ascii' => 'lodz-zolc', 'expected_unicode' => 'łódź-żółć'],
    ['input' => 'Gęślą Jaźń Kraków', 'expected_ascii' => 'gesla-jazn-krakow'],
];
