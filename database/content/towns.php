<?php

/*
 * Town landing pages (/appliance-repair-<slug>). Body copy in towns/<slug>.html.
 * "Recent jobs" and "Reviews" are deliberately not imported — fill them in
 * Admin → Town Pages with real jobs and real reviews only.
 * Slug must equal Str::slug(<town name>) so the home/footer lists link to it.
 */
return [
    'buffalo-grove' => [
        'name'             => 'Buffalo Grove',
        'meta_title'       => 'Appliance Repair in Buffalo Grove, IL | RynexFix',
        'meta_description' => 'Local appliance repair based right in Buffalo Grove, IL. Refrigerators, washers, dryers, dishwashers, ovens & more. Call or text (224) 310-2110.',
        'nearby'           => 'Wheeling, Long Grove, Lincolnshire, Vernon Hills, Arlington Heights, Prospect Heights, Northbrook',
        'sort_order'       => 1,
    ],
    'northbrook' => [
        'name'             => 'Northbrook',
        'meta_title'       => 'Appliance Repair in Northbrook, IL | RynexFix',
        'meta_description' => 'Appliance repair in Northbrook, IL — built-in refrigerators, wall ovens, washers, dryers and more. Same-day visits often available. (224) 310-2110.',
        'nearby'           => 'Glenview, Deerfield, Highland Park, Wheeling, Buffalo Grove, Prospect Heights',
        'sort_order'       => 2,
    ],
    'arlington-heights' => [
        'name'             => 'Arlington Heights',
        'meta_title'       => 'Appliance Repair in Arlington Heights, IL | RynexFix',
        'meta_description' => 'Appliance repair in Arlington Heights, IL from our neighboring Buffalo Grove base. Fridges, washers, dryers, ranges & more. Call (224) 310-2110.',
        'nearby'           => 'Buffalo Grove, Palatine, Rolling Meadows, Mount Prospect, Prospect Heights, Wheeling',
        'sort_order'       => 3,
    ],
    'glenview' => [
        'name'             => 'Glenview',
        'meta_title'       => 'Appliance Repair in Glenview, IL | RynexFix',
        'meta_description' => 'Appliance repair in Glenview, IL — Sub-Zero and built-in refrigerators, dishwashers, cooktops, laundry and more. Call or text (224) 310-2110.',
        'nearby'           => 'Northbrook, Skokie, Des Plaines, Deerfield',
        'sort_order'       => 4,
    ],
];
