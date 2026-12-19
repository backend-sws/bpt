<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdClick;
use App\Models\BlockedIp;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdShieldController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('filter', 'all');

        $clicks = AdClick::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('ip_address', 'like', "%{$search}%")
                        ->orWhere('ip_subnet', 'like', "%{$search}%")
                        ->orWhere('utm_campaign', 'like', "%{$search}%")
                        ->orWhere('utm_term', 'like', "%{$search}%")
                        ->orWhere('click_id', 'like', "%{$search}%")
                        ->orWhere('flag_reason', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'suspicious', fn ($query) => $query->where('is_suspicious', true))
            ->when($filter === 'bots', fn ($query) => $query->where('is_bot', true))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $blockedIps = BlockedIp::query()->latest()->get();
        $activeBlockedSet = $blockedIps->where('is_active', true)->pluck('ip_address')->all();

        $flaggedIps = AdClick::query()
            ->where('is_suspicious', true)
            ->distinct()
            ->pluck('ip_address')
            ->all();

        $exclusionIps = collect([...$activeBlockedSet, ...$flaggedIps])
            ->filter(fn (string $ip): bool => filter_var($ip, FILTER_VALIDATE_IP) !== false)
            ->unique()
            ->values();

        $stats = [
            'total_ad_clicks' => AdClick::query()->count(),
            'suspicious_clicks' => AdClick::query()->where('is_suspicious', true)->count(),
            'blocked_ips' => count($activeBlockedSet),
            'blocked_hits' => (int) BlockedIp::query()->sum('blocked_hits'),
        ];

        return view('admin.ad-shield.index', [
            'settings' => SiteSetting::allCached(),
            'clicks' => $clicks,
            'blockedIps' => $blockedIps,
            'activeBlockedSet' => $activeBlockedSet,
            'exclusionIps' => $exclusionIps,
            'stats' => $stats,
            'search' => $search,
            'filter' => $filter,
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ad_shield_enabled' => ['nullable', 'in:0,1'],
            'ad_shield_max_clicks' => ['required', 'integer', 'min:2', 'max:25'],
            'ad_shield_auto_block' => ['nullable', 'in:0,1'],
            'google_ads_id' => ['nullable', 'string', 'max:40'],
        ]);

        SiteSetting::setValue('ad_shield_enabled', $request->has('ad_shield_enabled') ? '1' : '0', 'ad_shield');
        SiteSetting::setValue('ad_shield_auto_block', $request->has('ad_shield_auto_block') ? '1' : '0', 'ad_shield');
        SiteSetting::setValue('ad_shield_max_clicks', (string) $validated['ad_shield_max_clicks'], 'ad_shield');
        SiteSetting::setValue('google_ads_id', trim((string) ($validated['google_ads_id'] ?? '')), 'ad_shield');

        return back()->with('success', 'Ad Click Shield protection rules saved cleanly.');
    }

    public function blockIp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ip_address' => ['required', 'ip'],
            'reason' => ['nullable', 'string', 'max:200'],
        ]);

        $ip = trim($validated['ip_address']);

        BlockedIp::query()->updateOrCreate(
            ['ip_address' => $ip],
            [
                'ip_subnet' => AdClick::deriveSubnet($ip),
                'reason' => trim((string) ($validated['reason'] ?? 'Manually blocked by Admin (Fake Ad Click)')) ?: 'Manually blocked by Admin',
                'is_active' => true,
            ]
        );

        BlockedIp::clearCache();

        return back()->with('success', "IP {$ip} blocked across the site and added to Google Ads IP Exclusion list.");
    }

    public function unblockIp(BlockedIp $blockedIp): RedirectResponse
    {
        $ip = $blockedIp->ip_address;
        $blockedIp->delete();
        BlockedIp::clearCache();

        return back()->with('success', "IP {$ip} unblocked.");
    }

    public function exportExclusions(): StreamedResponse
    {
        $blocked = BlockedIp::query()->where('is_active', true)->pluck('ip_address')->all();
        $flagged = AdClick::query()->where('is_suspicious', true)->distinct()->pluck('ip_address')->all();

        $ips = collect([...$blocked, ...$flagged])
            ->filter(fn (string $ip): bool => filter_var($ip, FILTER_VALIDATE_IP) !== false)
            ->unique()
            ->values();

        return response()->streamDownload(function () use ($ips) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['IP_or_Range_For_Google_Ads_IP_Exclusions', 'Range_Subnet_24']);

            foreach ($ips as $ip) {
                fputcsv($handle, [$ip, AdClick::deriveSubnet($ip) ?: $ip]);
            }

            fclose($handle);
        }, 'google-ads-ip-exclusions-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroyClick(AdClick $adClick): RedirectResponse
    {
        $adClick->delete();

        return back()->with('success', 'Ad click log removed.');
    }
}
