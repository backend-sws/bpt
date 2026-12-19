<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

#[Fillable([
    'ip_address',
    'ip_subnet',
    'ad_platform',
    'click_id',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'utm_term',
    'landing_path',
    'user_agent',
    'is_bot',
    'human_verified',
    'clicks_in_window',
    'is_suspicious',
    'flag_reason',
])]
class AdClick extends Model
{
    protected $casts = [
        'is_bot' => 'boolean',
        'human_verified' => 'boolean',
        'is_suspicious' => 'boolean',
    ];

    public static function deriveSubnet(string $ip): ?string
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = explode('.', $ip);

            return "{$parts[0]}.{$parts[1]}.{$parts[2]}.0/24";
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $packed = inet_pton($ip);
            if ($packed !== false) {
                $prefix = substr($packed, 0, 8) . str_repeat("\0", 8);

                return inet_ntop($prefix) . '/64';
            }
        }

        return null;
    }

    public static function detectBotUserAgent(?string $ua): bool
    {
        if (empty($ua) || strlen(trim($ua)) < 12) {
            return true;
        }

        $patterns = [
            'headlesschrome',
            'phantomjs',
            'selenium',
            'puppeteer',
            'playwright',
            'python-requests',
            'curl/',
            'wget/',
            'go-http-client',
            'bytespider',
            'semrushbot',
            'ahrefsbot',
            'mj12bot',
            'dotbot',
            'scrapy',
            'httpclient',
            'bot/',
        ];

        $lower = strtolower($ua);
        foreach ($patterns as $pattern) {
            if (str_contains($lower, $pattern)) {
                return true;
            }
        }

        return false;
    }

    public static function detectPlatform(Request $request): ?string
    {
        if ($request->filled('gclid') || $request->filled('wbraid') || $request->filled('gbraid')) {
            return 'google_ads';
        }

        if ($request->filled('fbclid')) {
            return 'meta_ads';
        }

        if ($request->filled('msclkid')) {
            return 'microsoft_ads';
        }

        if ($request->filled('utm_source') || $request->filled('utm_campaign')) {
            $src = strtolower((string) $request->query('utm_source', ''));

            if (str_contains($src, 'google')) {
                return 'google_ads';
            }

            if (str_contains($src, 'facebook') || str_contains($src, 'fb') || str_contains($src, 'instagram') || str_contains($src, 'meta')) {
                return 'meta_ads';
            }

            return 'utm';
        }

        return null;
    }
}
