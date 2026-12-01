<?php

namespace App\Support;

use App\Models\Town;
use App\Settings\GeneralSettings;
use App\Settings\LocalSettings;
use Illuminate\Support\Facades\Schema as DbSchema;

/**
 * Structured data + small helpers shared by the public templates.
 * JSON-LD is built from plain arrays so @id references stay explicit.
 */
class LocalSeo
{
    public static function businessId(): string
    {
        return rtrim(config('app.url'), '/') . '/#business';
    }

    public static function home(): string
    {
        return rtrim(config('app.url'), '/') . '/';
    }

    /** Reference to the sitewide business entity, for provider/publisher fields. */
    public static function businessRef(): array
    {
        return ['@id' => self::businessId()];
    }

    public static function logoUrl(): string
    {
        $logo = app(GeneralSettings::class)->logo ?: '/template/images/template/logo1.png';

        return str_starts_with($logo, 'http') ? $logo : url($logo);
    }

    /** areaServed as schema.org City objects ("Arlington Heights, IL"). */
    public static function areaServed(): array
    {
        $local = app(LocalSettings::class);

        return array_map(fn ($town) => [
            '@type' => 'City',
            'name'  => $town . ', ' . $local->base_region,
        ], $local->towns());
    }

    public static function business(): array
    {
        $general = app(GeneralSettings::class);
        $local   = app(LocalSettings::class);

        $sameAs = array_values(array_filter([
            $local->google_maps_url,
            $general->social_instagram,
            $general->social_facebook,
            $general->social_yelp,
        ], fn ($u) => filled($u) && str_starts_with($u, 'http')));

        return array_filter([
            '@context'    => 'https://schema.org',
            '@type'       => 'HomeAndConstructionBusiness',
            '@id'         => self::businessId(),
            'name'        => 'RynexFix Appliance Repair',
            'alternateName' => $general->company_name,
            'url'         => self::home(),
            'logo'        => self::logoUrl(),
            'image'       => url('/template/images/template/technicianatwork.jpg'),
            'description' => 'Appliance repair for homes and businesses in Buffalo Grove and the north & northwest suburbs of Chicago.',
            'telephone'   => self::e164($general->phone_primary),
            'email'       => $general->email,
            // Service-area business: locality only, never a street address or ZIP.
            'address'     => [
                '@type'           => 'PostalAddress',
                'addressLocality' => $local->base_city,
                'addressRegion'   => $local->base_region,
                'addressCountry'  => 'US',
            ],
            'areaServed'  => self::areaServed(),
            'openingHoursSpecification' => [[
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => $local->days(),
                'opens'     => $local->hours_opens,
                'closes'    => $local->hours_closes,
            ]],
            'sameAs'      => $sameAs,
        ], fn ($v) => $v !== null && $v !== '' && $v !== []);
    }

    /** @param array<int, array{0:string,1:string}> $items [name, url] pairs, home first */
    public static function breadcrumbs(array $items): array
    {
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => array_map(fn ($item, $i) => [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $item[0],
                'item'     => $item[1],
            ], $items, array_keys($items)),
        ];
    }

    /** @param array<int, array{question:string, answer:string}> $faqs */
    public static function faqPage(array $faqs): ?array
    {
        if (empty($faqs)) {
            return null;
        }

        return [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type'          => 'Question',
                'name'           => $f['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
            ], $faqs),
        ];
    }

    public static function script(?array $data): string
    {
        if (! $data) {
            return '';
        }

        return '<script type="application/ld+json">'
            . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
            . '</script>';
    }

    /** "+1 (224) 310-2110" → "+12243102110" */
    public static function e164(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if (strlen($digits) === 10) {
            $digits = '1' . $digits;
        }

        return $digits ? '+' . $digits : '';
    }

    /** Display form "(224) 310-2110" from whatever is stored. */
    public static function phoneDisplay(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if (strlen($digits) === 11 && $digits[0] === '1') {
            $digits = substr($digits, 1);
        }

        return strlen($digits) === 10
            ? sprintf('(%s) %s-%s', substr($digits, 0, 3), substr($digits, 3, 3), substr($digits, 6))
            : (string) $phone;
    }

    /**
     * Service towns with the URL of their landing page (null if none is published yet).
     *
     * @return list<array{name:string, url:?string}>
     */
    public static function townLinks(): array
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }

        $pages = DbSchema::hasTable('towns')
            ? Town::where('is_active', true)->pluck('slug')->all()
            : [];

        return $cache = array_map(function ($name) use ($pages) {
            $slug = LocalSettings::townSlug($name);

            return [
                'name' => $name,
                'url'  => in_array($slug, $pages, true) ? route('towns.show', $slug) : null,
            ];
        }, app(LocalSettings::class)->towns());
    }
}
