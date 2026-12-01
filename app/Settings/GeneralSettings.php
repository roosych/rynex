<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $company_name      = 'RynexFix';
    public string $tagline           = 'Appliance Repair';
    public string $logo              = '';
    public string $logo_white        = '';
    public string $favicon           = '';
    public string $phone_primary     = '+1 (555) 123-4567';
    public string $phone_secondary   = '+1 (555) 987-6543';
    public string $email                  = 'info@rynexfix.com';
    public string $booking_notify_emails  = 'info@rynexfix.com';
    public string $address           = 'Buffalo Grove, IL — serving the north & northwest suburbs';
    public string $latitude          = '';
    public string $longitude         = '';
    public string $map_zoom          = '15';
    public string $hours_weekday     = 'Monday - Saturday : 8:00 am to 8:00 pm';
    public string $hours_saturday    = 'Sunday : Closed';
    public string $footer_about      = 'RynexFix is a local appliance repair company. Fast, honest service — backed by a warranty.';
    public string $social_facebook   = '#';
    public string $social_instagram  = '#';
    public string $social_yelp       = '#';
    public string $map_embed_url     = 'https://www.google.com/maps?q=Buffalo+Grove,+IL&z=11&output=embed';

    public static function group(): string
    {
        return 'general';
    }

    /**
     * The map iframe src. Coordinates take priority; if they're not set,
     * fall back to a manually pasted Google Maps embed URL.
     */
    public function mapEmbedSrc(): string
    {
        if (filled($this->latitude) && filled($this->longitude)) {
            $url = 'https://www.google.com/maps?q=' . trim($this->latitude) . ',' . trim($this->longitude) . '&output=embed';

            if (filled($this->map_zoom)) {
                $url .= '&z=' . trim($this->map_zoom);
            }

            return $url;
        }

        return $this->map_embed_url;
    }
}
