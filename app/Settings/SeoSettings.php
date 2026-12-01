<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SeoSettings extends Settings
{
    // Home
    public string $home_title       = 'Appliance Repair in Buffalo Grove & Nearby Suburbs | RynexFix';
    public string $home_description = 'Same-day appliance repair in Buffalo Grove, Arlington Heights, Northbrook, Glenview & nearby suburbs. Call or text (224) 310-2110, Mon–Sat 8–8.';

    // About
    public string $about_title       = 'About RynexFix | Appliance Repair in Buffalo Grove, IL';
    public string $about_description = 'RynexFix Appliance Repair is based in Buffalo Grove, IL and fixes home and commercial appliances across 20 north and northwest Chicago suburbs.';

    // Services index
    public string $services_title       = 'Appliance Repair Services | Buffalo Grove, IL | RynexFix';
    public string $services_description = 'Refrigerator, washer, dryer, dishwasher, oven, cooktop and more — repaired same day across Buffalo Grove and the northwest suburbs. Call (224) 310-2110.';

    // Blog index
    public string $blog_title       = 'Appliance Repair Tips & Guides | RynexFix Blog';
    public string $blog_description = 'RynexFix Appliance Repair blog — tips, guides, and advice on keeping your home appliances running longer and saving money on repairs.';

    // Booking
    public string $booking_title       = 'Book Appliance Repair in Buffalo Grove, IL | RynexFix';
    public string $booking_description = 'Book appliance repair in Buffalo Grove & the northwest suburbs. Send the form or call/text (224) 310-2110 — Mon–Sat, 8 AM to 8 PM.';

    // Default Open Graph image (1200×630) used when a page has no image of its own
    public string $default_og_image = '';

    public static function group(): string
    {
        return 'seo';
    }
}
