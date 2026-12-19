<?php

namespace App\Http\Middleware;

use App\Models\AdClick;
use App\Models\BlockedIp;
use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdClickShieldMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') || $this->shouldSkip($request)) {
            return $next($request);
        }

        $settings = SiteSetting::allCached();
        if (($settings['ad_shield_enabled'] ?? '1') !== '1') {
            return $next($request);
        }

        $ip = (string) ($request->ip() ?: '0.0.0.0');

        if (BlockedIp::isBlocked($ip)) {
            BlockedIp::query()->where('ip_address', $ip)->increment('blocked_hits');

            return response(
                '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><title>Access Restricted</title></head><body style="font-family:system-ui,sans-serif;background:#f8fafc;color:#0f172a;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;"><div style="max-width:480px;background:#fff;border:1px solid #cbd5e1;border-radius:16px;padding:28px;text-align:center;"><h1 style="margin:0 0 10px;font-size:20px;">Automated / Repeated Traffic Blocked</h1><p style="margin:0;font-size:14px;color:#475569;line-height:1.6;">Repeated suspicious activity was detected from your connection. If you are a genuine client looking for investigation services, please call <strong>+91 9471389136</strong> directly.</p></div></body></html>',
                429
            );
        }

        $platform = AdClick::detectPlatform($request);
        if ($platform !== null) {
            $threshold = max(2, (int) ($settings['ad_shield_max_clicks'] ?? 3));
            $autoBlock = ($settings['ad_shield_auto_block'] ?? '1') === '1';

            $recentCount = AdClick::query()
                ->where('ip_address', $ip)
                ->where('created_at', '>=', now()->subDay())
                ->count();
            $clicksInWindow = $recentCount + 1;

            $ua = substr((string) $request->userAgent(), 0, 400);
            $isBot = AdClick::detectBotUserAgent($ua);

            $reasons = [];
            if ($isBot) {
                $reasons[] = 'Automated / Bot User-Agent';
            }
            if ($clicksInWindow >= $threshold) {
                $reasons[] = "Repeat Ad Click ({$clicksInWindow}x in 24h)";
            }

            $isSuspicious = count($reasons) > 0;
            $clickId = (string) ($request->query('gclid')
                ?: $request->query('wbraid')
                ?: $request->query('gbraid')
                ?: $request->query('fbclid')
                ?: $request->query('msclkid')
                ?: '');

            $adClick = AdClick::query()->create([
                'ip_address' => $ip,
                'ip_subnet' => AdClick::deriveSubnet($ip),
                'ad_platform' => $platform,
                'click_id' => $clickId !== '' ? substr($clickId, 0, 180) : null,
                'utm_source' => $request->query('utm_source') ? substr((string) $request->query('utm_source'), 0, 80) : null,
                'utm_medium' => $request->query('utm_medium') ? substr((string) $request->query('utm_medium'), 0, 80) : null,
                'utm_campaign' => $request->query('utm_campaign') ? substr((string) $request->query('utm_campaign'), 0, 120) : null,
                'utm_term' => $request->query('utm_term') ? substr((string) $request->query('utm_term'), 0, 120) : null,
                'landing_path' => '/' . ltrim($request->path(), '/'),
                'user_agent' => $ua !== '' ? $ua : null,
                'is_bot' => $isBot,
                'human_verified' => false,
                'clicks_in_window' => $clicksInWindow,
                'is_suspicious' => $isSuspicious,
                'flag_reason' => $isSuspicious ? implode(' • ', $reasons) : null,
            ]);

            $request->attributes->set('ad_click_id', $adClick->id);

            if ($autoBlock && ($isBot || $clicksInWindow > $threshold)) {
                BlockedIp::query()->firstOrCreate(
                    ['ip_address' => $ip],
                    [
                        'ip_subnet' => AdClick::deriveSubnet($ip),
                        'reason' => $isBot ? 'Auto-blocked: Bot User-Agent on Ad click' : "Auto-blocked: Exceeded {$threshold} ad clicks in 24h",
                        'is_active' => true,
                    ]
                );
                BlockedIp::clearCache();
            }
        }

        return $next($request);
    }

    private function shouldSkip(Request $request): bool
    {
        return $request->is('admin', 'admin/*', 'media/*', 'up', 'sitemap.xml', 'robots.txt', 'ad-verify');
    }
}
