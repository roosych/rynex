<?php

namespace App\Settings;

use Illuminate\Support\Str;
use Spatie\LaravelSettings\Settings;

/**
 * Local-SEO facts about the business: service area, hours for structured
 * data, Google rating and the not-yet-known fee/warranty. Editable in
 * Admin → Settings → Local SEO; the sitewide JSON-LD, footer, home
 * "Areas We Serve" and "Google Reviews" blocks all read from here.
 */
class LocalSettings extends Settings
{
    /** Short geo phrase used in copy, e.g. "Buffalo Grove & Northwest Suburbs, IL" */
    public string $area_name;

    /** City the business is based in (schema addressLocality — no street address is ever published). */
    public string $base_city;

    public string $base_region;

    /** Service-area towns, one per line ("Arlington Heights"). Order is preserved. */
    public string $service_towns;

    /** Human-readable hours for the footer line, e.g. "Mon–Sat 8 AM–8 PM". */
    public string $hours_display;

    /** Comma-separated schema.org day names, e.g. "Monday,Tuesday,…,Saturday". */
    public string $hours_days;

    public string $hours_opens;

    public string $hours_closes;

    public string $google_maps_url;

    public string $google_rating;

    public string $google_review_count;

    /** e.g. "$89". Empty → a TODO marker is shown to admins, nothing to visitors. */
    public string $diagnostic_fee;

    /** e.g. "90-day parts and labor". Empty → TODO marker for admins, nothing to visitors. */
    public string $warranty;

    public static function group(): string
    {
        return 'local';
    }

    /** @return list<string> */
    public function towns(): array
    {
        return collect(preg_split('/\r\n|\r|\n|,/', $this->service_towns))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /** @return list<string> */
    public function days(): array
    {
        return collect(explode(',', $this->hours_days))->map(fn ($d) => trim($d))->filter()->values()->all();
    }

    public static function townSlug(string $town): string
    {
        return Str::slug($town);
    }

    /** True when admins/local dev should see TODO placeholders. Visitors in production never do. */
    public static function showTodos(): bool
    {
        return app()->isLocal() || auth()->check();
    }
}
