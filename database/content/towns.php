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
    'lincolnshire' => [
        'name'             => 'Lincolnshire',
        'meta_title'       => 'Appliance Repair in Lincolnshire, IL | RynexFix',
        'meta_description' => 'Appliance repair in Lincolnshire, IL, right next door to our Buffalo Grove base. Refrigerators, ice makers, ovens, laundry & more. (224) 310-2110.',
        'nearby'           => 'Buffalo Grove, Vernon Hills, Long Grove, Deerfield, Libertyville, Northbrook',
        'sort_order'       => 5,
    ],
    'vernon-hills' => [
        'name'             => 'Vernon Hills',
        'meta_title'       => 'Appliance Repair in Vernon Hills, IL | RynexFix',
        'meta_description' => 'Appliance repair in Vernon Hills, IL. Dishwashers, microwaves, disposals, washers, dryers & fridges. Same-day visits often available. (224) 310-2110.',
        'nearby'           => 'Buffalo Grove, Libertyville, Mundelein, Lincolnshire, Long Grove',
        'sort_order'       => 6,
    ],
    'long-grove' => [
        'name'             => 'Long Grove',
        'meta_title'       => 'Appliance Repair in Long Grove, IL | RynexFix',
        'meta_description' => 'Appliance repair in Long Grove, IL. Refrigerators, garage freezers, wine fridges, gas grills, laundry & more. Call or text (224) 310-2110.',
        'nearby'           => 'Buffalo Grove, Vernon Hills, Mundelein, Lincolnshire, Palatine',
        'sort_order'       => 7,
    ],
    'wheeling' => [
        'name'             => 'Wheeling',
        'meta_title'       => 'Appliance Repair in Wheeling, IL | RynexFix',
        'meta_description' => 'Appliance repair in Wheeling, IL, next door to our Buffalo Grove base. Washers, dryers, fridges, ranges. Landlords welcome. (224) 310-2110.',
        'nearby'           => 'Buffalo Grove, Prospect Heights, Arlington Heights, Northbrook, Lincolnshire, Mount Prospect',
        'sort_order'       => 8,
    ],
    'prospect-heights' => [
        'name'             => 'Prospect Heights',
        'meta_title'       => 'Appliance Repair in Prospect Heights, IL | RynexFix',
        'meta_description' => 'Appliance repair in Prospect Heights, IL. Dryers, washers, dishwashers, refrigerators & ovens. Same-day visits often available. (224) 310-2110.',
        'nearby'           => 'Wheeling, Arlington Heights, Mount Prospect, Des Plaines, Buffalo Grove',
        'sort_order'       => 9,
    ],
    'mount-prospect' => [
        'name'             => 'Mount Prospect',
        'meta_title'       => 'Appliance Repair in Mount Prospect, IL | RynexFix',
        'meta_description' => 'Appliance repair in Mount Prospect, IL. Dishwashers, disposals, gas ranges, ovens, fridges & laundry. Call or text (224) 310-2110.',
        'nearby'           => 'Arlington Heights, Des Plaines, Prospect Heights, Wheeling, Rolling Meadows',
        'sort_order'       => 10,
    ],
    'palatine' => [
        'name'             => 'Palatine',
        'meta_title'       => 'Appliance Repair in Palatine, IL | RynexFix',
        'meta_description' => 'Appliance repair in Palatine, IL. Front-load washers, dryers, refrigerators, dishwashers & ovens. Same-day visits often available. (224) 310-2110.',
        'nearby'           => 'Arlington Heights, Rolling Meadows, Schaumburg, Long Grove, Buffalo Grove',
        'sort_order'       => 11,
    ],
    'rolling-meadows' => [
        'name'             => 'Rolling Meadows',
        'meta_title'       => 'Appliance Repair in Rolling Meadows, IL | RynexFix',
        'meta_description' => 'Appliance repair in Rolling Meadows, IL. Gas and electric ovens, ranges, dishwashers, fridges & laundry. Call or text (224) 310-2110.',
        'nearby'           => 'Arlington Heights, Palatine, Schaumburg, Mount Prospect',
        'sort_order'       => 12,
    ],
    'schaumburg' => [
        'name'             => 'Schaumburg',
        'meta_title'       => 'Appliance Repair in Schaumburg, IL | RynexFix',
        'meta_description' => 'Appliance repair in Schaumburg, IL for homes, condos and rentals. Refrigerators, dishwashers, washers, dryers & ovens. (224) 310-2110.',
        'nearby'           => 'Rolling Meadows, Palatine, Arlington Heights, Des Plaines',
        'sort_order'       => 13,
    ],
    'des-plaines' => [
        'name'             => 'Des Plaines',
        'meta_title'       => 'Appliance Repair in Des Plaines, IL | RynexFix',
        'meta_description' => 'Appliance repair in Des Plaines, IL. Basement washers, dryers, freezers, refrigerators & ranges. Call or text (224) 310-2110.',
        'nearby'           => 'Mount Prospect, Prospect Heights, Glenview, Skokie, Arlington Heights',
        'sort_order'       => 14,
    ],
    'skokie' => [
        'name'             => 'Skokie',
        'meta_title'       => 'Appliance Repair in Skokie, IL | RynexFix',
        'meta_description' => 'Appliance repair in Skokie, IL. Ranges, ovens, cooktops, range hoods, refrigerators & dishwashers. Call or text (224) 310-2110.',
        'nearby'           => 'Glenview, Northbrook, Des Plaines, Highland Park',
        'sort_order'       => 15,
    ],
    'deerfield' => [
        'name'             => 'Deerfield',
        'meta_title'       => 'Appliance Repair in Deerfield, IL | RynexFix',
        'meta_description' => 'Appliance repair in Deerfield, IL. Refrigerators, dishwashers, ranges, laundry and built-in appliances. Same-day visits often available. (224) 310-2110.',
        'nearby'           => 'Northbrook, Highland Park, Lincolnshire, Buffalo Grove, Lake Forest, Glenview',
        'sort_order'       => 16,
    ],
    'highland-park' => [
        'name'             => 'Highland Park',
        'meta_title'       => 'Appliance Repair in Highland Park, IL | RynexFix',
        'meta_description' => 'Appliance repair in Highland Park, IL. Sub-Zero and built-in refrigerators, wine storage, wall ovens & more. Call or text (224) 310-2110.',
        'nearby'           => 'Deerfield, Lake Forest, Northbrook, Glenview, Skokie',
        'sort_order'       => 17,
    ],
    'lake-forest' => [
        'name'             => 'Lake Forest',
        'meta_title'       => 'Appliance Repair in Lake Forest, IL | RynexFix',
        'meta_description' => 'Appliance repair in Lake Forest, IL. Built-in and premium refrigerators, wall ovens, wine storage, hoods & grills. (224) 310-2110.',
        'nearby'           => 'Highland Park, Deerfield, Libertyville, Lincolnshire',
        'sort_order'       => 18,
    ],
    'libertyville' => [
        'name'             => 'Libertyville',
        'meta_title'       => 'Appliance Repair in Libertyville, IL | RynexFix',
        'meta_description' => 'Appliance repair in Libertyville, IL. Freezers, refrigerators, ice makers, washers, dryers & ovens. Call or text (224) 310-2110.',
        'nearby'           => 'Mundelein, Vernon Hills, Lake Forest, Lincolnshire, Long Grove',
        'sort_order'       => 19,
    ],
    'mundelein' => [
        'name'             => 'Mundelein',
        'meta_title'       => 'Appliance Repair in Mundelein, IL | RynexFix',
        'meta_description' => 'Appliance repair in Mundelein, IL. Dryers, washers, dishwashers, refrigerators & gas grills. Same-day visits often available. (224) 310-2110.',
        'nearby'           => 'Libertyville, Vernon Hills, Long Grove, Buffalo Grove',
        'sort_order'       => 20,
    ],
];
