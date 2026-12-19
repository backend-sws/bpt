<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value', 'group'])]
class SiteSetting extends Model
{
    public const CACHE_KEY = 'site_settings.all';

    /**
     * Default settings used before or alongside persisted database values.
     *
     * @return array<string, array{value: string|null, group: string}>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => ['value' => 'Bihar Private Detective Agency', 'group' => 'general'],
            'tagline' => ['value' => 'Trusted Personal, Matrimonial & Corporate Investigation Services', 'group' => 'general'],
            'contact_email' => ['value' => 'support@biharprivatedetective.in', 'group' => 'general'],
            'contact_phone' => ['value' => '+91 9471389136', 'group' => 'general'],
            'address' => ['value' => 'Shakim Niwas, Khasmahal, Mithapur, Patna, Bihar 800020', 'group' => 'general'],
            'google_map_embed_url' => ['value' => 'https://maps.google.com/maps?q=Shakim+Niwas,+Khasmahal,+Mithapur,+Patna,+Bihar+800020&t=&z=15&ie=UTF8&iwloc=&output=embed', 'group' => 'general'],
            'logo_path' => ['value' => 'branding/logo.svg', 'group' => 'general'],
            'favicon_path' => ['value' => 'branding/favicon.svg', 'group' => 'general'],
            'whatsapp_number' => ['value' => '919471389136', 'group' => 'general'],
            'linkedin_url' => ['value' => '', 'group' => 'general'],
            'twitter_url' => ['value' => '', 'group' => 'general'],
            'instagram_url' => ['value' => '', 'group' => 'general'],

            'meta_title' => ['value' => 'Best Detective Agency in Patna & Ranchi | Bihar Private Detective - 9471389136', 'group' => 'seo'],
            'meta_description' => ['value' => 'Trusted private detective agency in Patna, Bihar & Ranchi, Jharkhand with 7+ years of experience. 100% confidential pre-matrimonial check, surveillance, loyalty test, divorce proof & corporate investigation. Call 9471389136.', 'group' => 'seo'],
            'meta_keywords' => ['value' => 'Best Detective Agency in Patna, Private Detective Agency in Ranchi, Detective Agency in Bihar, Private Investigator Patna Ranchi, Matrimonial Detective Patna Ranchi, Pre Matrimonial Verification Bihar Jharkhand, Cheating Spouse Investigation Patna, Corporate Detective Agency Bihar Jharkhand, Surveillance Detective Patna, 9471389136', 'group' => 'seo'],
            'og_image_path' => ['value' => null, 'group' => 'seo'],
            'robots_index' => ['value' => '1', 'group' => 'seo'],
            'google_analytics_id' => ['value' => '', 'group' => 'seo'],
            'google_site_verification' => ['value' => '', 'group' => 'seo'],

            'hero_badge' => ['value' => '7+ Years Experience • Patna HQ & Ranchi Desk • 100% Confidential', 'group' => 'landing'],
            'hero_title' => ['value' => 'Best Private Detective Agency in Patna, Bihar & Ranchi', 'group' => 'landing'],
            'hero_subtitle' => ['value' => 'Confidential personal, pre-matrimonial, cheating spouse surveillance, and corporate investigation services with verified photo/video proof across Patna, Ranchi & 44 districts.', 'group' => 'landing'],
            'hero_cta_text' => ['value' => 'Book Confidential Consultation', 'group' => 'landing'],
            'hero_secondary_cta_text' => ['value' => 'Explore Investigation Services', 'group' => 'landing'],

            'ad_shield_enabled' => ['value' => '1', 'group' => 'ad_shield'],
            'ad_shield_max_clicks' => ['value' => '3', 'group' => 'ad_shield'],
            'ad_shield_auto_block' => ['value' => '1', 'group' => 'ad_shield'],
            'google_ads_id' => ['value' => '', 'group' => 'ad_shield'],
        ];
    }

    /**
     * Return all settings merged with defaults and cached.
     *
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            $defaults = collect(self::defaults())->map(fn (array $item) => $item['value'])->all();

            try {
                if (! \Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                    return $defaults;
                }
                $stored = self::query()->pluck('value', 'key')->all();
            } catch (\Throwable) {
                return $defaults;
            }

            return array_merge($defaults, $stored);
        });
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = self::allCached();

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value, string $group = 'general'): void
    {
        self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        Cache::forget(self::CACHE_KEY);
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
