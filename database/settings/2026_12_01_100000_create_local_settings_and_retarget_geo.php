<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/**
 * Local SEO re-targeting (branch seo-local-fix).
 *
 * 1. Adds the "local" settings group (service area, hours, Google rating, fee/warranty TODOs).
 * 2. Overwrites the settings that still target "Chicago, IL" or publish a street address
 *    with the verified business facts (Buffalo Grove base, 20-town service area, Mon–Sat 8–8).
 *
 * The overwrites are intentional: every one of these values is shown publicly and the old
 * ones contradict the Google Business Profile. They can be edited again in the admin.
 */
return new class extends SettingsMigration
{
    private array $local = [
        'local.area_name'           => 'Buffalo Grove & Northwest Suburbs, IL',
        'local.base_city'           => 'Buffalo Grove',
        'local.base_region'         => 'IL',
        'local.service_towns'       => "Arlington Heights\nBuffalo Grove\nDeerfield\nDes Plaines\nGlenview\nHighland Park\nLake Forest\nLibertyville\nLincolnshire\nLong Grove\nMount Prospect\nMundelein\nNorthbrook\nPalatine\nProspect Heights\nRolling Meadows\nSchaumburg\nSkokie\nVernon Hills\nWheeling",
        'local.hours_display'       => 'Mon–Sat 8 AM–8 PM',
        'local.hours_days'          => 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
        'local.hours_opens'         => '08:00',
        'local.hours_closes'        => '20:00',
        'local.google_maps_url'     => 'https://maps.google.com/?cid=15380200894503030290',
        'local.google_rating'       => '5.0',
        'local.google_review_count' => '31',
        'local.diagnostic_fee'      => '',
        'local.warranty'            => '',
    ];

    private array $overwrite = [
        // No street address anywhere — the business is a service-area business.
        'general.address'        => 'Buffalo Grove, IL — serving the north & northwest suburbs',
        'general.hours_weekday'  => 'Monday - Saturday : 8:00 am to 8:00 pm',
        'general.hours_saturday' => 'Sunday : Closed',
        // Map shows the town, not a street-level pin.
        'general.latitude'       => '',
        'general.longitude'      => '',
        'general.map_zoom'       => '11',
        'general.map_embed_url'  => 'https://www.google.com/maps?q=Buffalo+Grove,+IL&z=11&output=embed',

        'hero.title' => 'Same-Day Appliance Repair in Buffalo Grove & Northwest Suburbs',

        'seo.home_title'           => 'Appliance Repair in Buffalo Grove & Nearby Suburbs | RynexFix',
        'seo.home_description'     => 'Same-day appliance repair in Buffalo Grove, Arlington Heights, Northbrook, Glenview & nearby suburbs. Call or text (224) 310-2110, Mon–Sat 8–8.',
        'seo.about_title'          => 'About RynexFix | Appliance Repair in Buffalo Grove, IL',
        'seo.about_description'    => 'RynexFix Appliance Repair is based in Buffalo Grove, IL and fixes home and commercial appliances across 20 north and northwest Chicago suburbs.',
        'seo.services_title'       => 'Appliance Repair Services | Buffalo Grove, IL | RynexFix',
        'seo.services_description' => 'Refrigerator, washer, dryer, dishwasher, oven, cooktop and more — repaired same day across Buffalo Grove and the northwest suburbs. Call (224) 310-2110.',
        'seo.blog_title'           => 'Appliance Repair Tips & Guides | RynexFix Blog',
        'seo.blog_description'     => 'Practical appliance tips from the RynexFix team in Buffalo Grove: warning signs, maintenance and when a repair makes more sense than replacing.',
        'seo.booking_title'        => 'Book Appliance Repair in Buffalo Grove, IL | RynexFix',
        'seo.booking_description'  => 'Book appliance repair in Buffalo Grove & the northwest suburbs. Send the form or call/text (224) 310-2110 — Mon–Sat, 8 AM to 8 PM.',
    ];

    public function up(): void
    {
        foreach ($this->local as $property => $value) {
            if (! $this->migrator->exists($property)) {
                $this->migrator->add($property, $value);
            }
        }

        foreach ($this->replaceChicago as $property) {
            if ($this->migrator->exists($property)) {
                $this->migrator->update($property, fn ($v) => is_string($v) ? $this->retargetText($v) : $v);
            }
        }

        foreach ($this->overwrite as $property => $value) {
            if ($this->migrator->exists($property)) {
                $this->migrator->update($property, fn () => $value);
            } else {
                $this->migrator->add($property, $value);
            }
        }
    }

    /** Text settings where only the "Chicago" phrase is swapped, keeping the rest as edited in the admin. */
    private array $replaceChicago = [
        'about.vision_text',
        'about.description',
        'about.heading',
        'hero.subtitle',
        'process.services_description',
        'process.why_description',
        'general.footer_about',
    ];

    private function retargetText(string $value): string
    {
        return str_replace(
            ['in Chicago, IL', 'in Chicago', 'Chicago, IL', 'across Chicago'],
            ['in Buffalo Grove & the northwest suburbs', 'in Buffalo Grove and the northwest suburbs', 'Buffalo Grove, IL', 'across the northwest suburbs'],
            $value
        );
    }

    public function down(): void
    {
        foreach (array_keys($this->local) as $property) {
            $this->migrator->deleteIfExists($property);
        }
        // Overwritten values are not restored — the old ones targeted the wrong city.
    }
};
