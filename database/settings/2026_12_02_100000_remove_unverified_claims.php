<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

/**
 * Replace marketing copy that the owner could not back up.
 *
 * Confirmed by the owner (2026-12-01): technicians are licensed & insured, repairs carry a
 * parts & labor warranty (no fixed term published), 500+ appliances repaired. Not confirmed:
 * "certified" / "factory-trained", 95% first-visit fix rate, "50+ zip codes", "4+ rating".
 * The home/about counters now read rating, review count and town count from Local SEO.
 */
return new class extends SettingsMigration
{
    private array $values = [
        'benefits.b1_title'           => 'licensed technicians',
        'benefits.b1_desc'            => 'Licensed and insured, with hands-on experience across all major brands',
        'process.why_feature_2_title' => 'Licensed, experienced technicians',
        'process.why_feature_2_body'  => 'Our techs work on all major brands — Whirlpool, LG, GE, Bosch, KitchenAid and more — and carry common parts on the van.',
        'about.technicians_label'     => 'Licensed technicians',
        'local.warranty'              => 'parts and labor',
    ];

    public function up(): void
    {
        foreach ($this->values as $key => $value) {
            if ($this->migrator->exists($key)) { // groups created via the admin may be missing in fresh DBs
                $this->migrator->update($key, fn () => $value);
            }
        }
    }
};
