<?php

/*
 * Structural internal-linking map (service slug → related service slugs).
 * Content itself lives in the database (admin); this only decides which
 * sibling services are cross-linked under each service page.
 */
return [
    'related_services' => [
        'washer-repair'                  => ['dryer-repair', 'dishwasher-repair'],
        'dryer-repair'                   => ['washer-repair', 'vent-hood-repair'],
        'dishwasher-repair'              => ['garbage-disposal-repair', 'washer-repair'],
        'garbage-disposal-repair'        => ['dishwasher-repair', 'ice-maker-repair'],
        'refrigerator-repair'            => ['freezer-repair', 'ice-maker-repair', 'wine-refrigerator-repair'],
        'freezer-repair'                 => ['refrigerator-repair', 'ice-maker-repair', 'wine-refrigerator-repair'],
        'ice-maker-repair'               => ['refrigerator-repair', 'freezer-repair'],
        'wine-refrigerator-repair'       => ['refrigerator-repair', 'freezer-repair', 'ice-maker-repair'],
        'stove-range-repair'             => ['cooktop-repair', 'single-double-wall-oven-repair', 'vent-hood-repair'],
        'cooktop-repair'                 => ['stove-range-repair', 'downdraft-repair', 'vent-hood-repair'],
        'single-double-wall-oven-repair' => ['stove-range-repair', 'microwave-repair', 'warmer-drawer-repair'],
        'microwave-repair'               => ['single-double-wall-oven-repair', 'stove-range-repair', 'vent-hood-repair'],
        'warmer-drawer-repair'           => ['single-double-wall-oven-repair', 'stove-range-repair', 'microwave-repair'],
        'downdraft-repair'               => ['cooktop-repair', 'vent-hood-repair', 'stove-range-repair'],
        'vent-hood-repair'               => ['stove-range-repair', 'cooktop-repair', 'downdraft-repair'],
        'gas-grill-repair'               => ['stove-range-repair', 'cooktop-repair'],
    ],
];
