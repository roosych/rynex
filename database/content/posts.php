<?php

/*
 * Blog content. 'posts' are written/expanded here (body in posts/<slug>.html);
 * existing slugs keep their URL and publish date, new ones are created.
 * 'relate' only links existing posts to services; 'patches' fixes wording
 * (field => [search => replace]) without touching the rest of the post.
 */
return [
    'posts' => [
        'how-to-tell-if-washing-machine-is-broken' => [
            'title'            => 'How to Tell If Your Washing Machine Is Broken (and When to Call a Pro)',
            'meta_title'       => 'How to Tell If Your Washing Machine Is Broken | RynexFix',
            'meta_description' => 'Washer acting up? Learn the symptoms that mean a real failure, the checks you can safely do yourself, and when it\'s time to call a repair pro.',
            'category'         => 'Washer',
            'related_services' => 'washer-repair,dryer-repair',
            'published_at'     => '2026-12-01',
        ],
        '5-signs-your-washer-needs-repair' => [
            'title'            => '5 Signs You Need to Repair or Replace Your Washer or Dryer',
            'meta_title'       => '5 Signs to Repair or Replace Your Washer or Dryer | RynexFix',
            'meta_description' => 'Five warning signs your washer or dryer needs attention, plus a simple way to decide between repairing it and buying a new one.',
            'category'         => 'Washer',
            'related_services' => 'washer-repair,dryer-repair',
            'published_at'     => '2025-04-20',
        ],
        'how-to-extend-dishwasher-life' => [
            'title'            => 'How to Extend the Life of Your Dishwasher',
            'meta_title'       => 'How to Extend the Life of Your Dishwasher | RynexFix',
            'meta_description' => 'Simple habits that help a dishwasher last longer: filter cleaning, loading, hard-water care, detergent and the warning signs to catch early.',
            'category'         => 'Dishwasher',
            'related_services' => 'dishwasher-repair,garbage-disposal-repair',
            'published_at'     => '2025-04-15',
        ],
    ],

    'relate' => [
        'why-is-my-refrigerator-not-cooling' => 'refrigerator-repair,freezer-repair,ice-maker-repair',
        'refrigerator-signs-breakdown'       => 'refrigerator-repair,freezer-repair',
        'washer-shaking-what-it-means'       => 'washer-repair',
        'gas-vs-electric-oven-cost-repair'   => 'stove-range-repair,single-double-wall-oven-repair,cooktop-repair',
    ],

    'patches' => [
        'gas-vs-electric-oven-cost-repair' => [
            'content' => [
                'In most of Chicago, natural gas'                => 'Across the Chicago area, natural gas',
                'anywhere across Chicago.'                       => 'anywhere in Buffalo Grove and the northwest suburbs.',
            ],
            'meta_description' => [
                'for Chicago homeowners'                         => 'for Buffalo Grove-area homeowners',
            ],
        ],
    ],
];
