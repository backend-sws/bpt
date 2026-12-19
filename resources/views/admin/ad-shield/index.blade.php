@extends('admin.layouts.app')

@section('title', 'Ad Click Shield & IP Exclusions')
@section('heading', 'Ad Click Shield (Fake Click Blocker)')

@section('content')
    <!-- Overview KPI Row -->
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Tracked Ad Clicks</p>
            <p class="font-display mt-2 text-3xl font-extrabold text-slate-950">{{ number_format($stats['total_ad_clicks']) }}</p>
            <p class="mt-1 text-xs text-slate-500">Google Ads / Meta / UTM traffic</p>
        </div>

        <div class="rounded-2xl border border-rose-200 bg-rose-50/60 p-5 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-rose-700">Suspicious / Fake Clicks</p>
            <p class="font-display mt-2 text-3xl font-extrabold text-rose-700">{{ number_format($stats['suspicious_clicks']) }}</p>
            <p class="mt-1 text-xs text-rose-600">Repeat clicks, bots &amp; headless tools</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-800">Active Blocked IPs</p>
            <p class="font-display mt-2 text-3xl font-extrabold text-amber-900">{{ number_format($stats['blocked_ips']) }}</p>
            <p class="mt-1 text-xs text-amber-700">Ready for Google Ads IP Exclusion</p>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-[#F9FDF7] p-5 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-[#1A685B]">Repeat Hits Blocked</p>
            <p class="font-display mt-2 text-3xl font-extrabold text-[#122F2A]">{{ number_format($stats['blocked_hits']) }}</p>
            <p class="mt-1 text-xs text-[#1A685B]">Stopped with HTTP 429 before loading site</p>
        </div>
    </div>

    <div class="mb-6 grid gap-6 lg:grid-cols-12">
        <!-- Google Ads IP Exclusions Ready List -->
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs lg:col-span-7">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="font-display text-lg font-bold text-slate-950">Google Ads IP Exclusion List</h2>
                    <p class="mt-1 text-xs text-slate-600">
                        Paste these flagged IPs directly inside <strong>Google Ads &rarr; Campaign &rarr; Settings &rarr; Additional Settings &rarr; IP Exclusions</strong> so Google stops showing your ad or charging for these repeat attackers.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        id="copy-exclusion-ips-btn"
                        class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl bg-[#1A685B] px-3.5 py-2 text-xs font-bold text-white transition hover:bg-[#122F2A]"
                    >
                        Copy All IPs
                    </button>
                    <a
                        href="{{ route('admin.ad-shield.export') }}"
                        class="inline-flex min-h-[38px] items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50"
                    >
                        Download CSV
                    </a>
                </div>
            </div>

            <div class="mt-4">
                <label for="google-ads-exclusion-box" class="sr-only">Flagged IP Addresses for Google Ads Exclusion</label>
                <textarea
                    id="google-ads-exclusion-box"
                    rows="5"
                    readonly
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 p-3.5 font-mono text-xs leading-relaxed text-slate-800 focus:outline-none"
                    placeholder="No suspicious IPs detected yet. All traffic with gclid / fbclid / utm params is monitored automatically."
                >{{ $exclusionIps->implode("\n") }}</textarea>
                <p id="copy-exclusion-feedback" class="mt-1.5 text-xs font-semibold text-emerald-700 hidden">Copied flagged IPs to clipboard.</p>
            </div>

            <!-- Manual IP Block Form -->
            <form action="{{ route('admin.ad-shield.block') }}" method="POST" class="mt-5 flex flex-col gap-2.5 border-t border-slate-100 pt-4 sm:flex-row">
                @csrf
                <input type="text" name="ip_address" required placeholder="IPv4 or IPv6 (e.g. 49.36.120.45)" class="min-h-[42px] flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <input type="text" name="reason" placeholder="Reason (optional, e.g. Competitor click)" class="min-h-[42px] flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <button type="submit" class="min-h-[42px] shrink-0 rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white hover:bg-rose-700">
                    Block IP Manually
                </button>
            </form>
        </section>

        <!-- Auto-Protection Rules & Google Ads Tag -->
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs lg:col-span-5">
            <h2 class="font-display text-lg font-bold text-slate-950">Shield Rules &amp; Google Ads ID</h2>
            <p class="mt-1 text-xs text-slate-600">Automatically flags &amp; blocks bots, headless scrapers, and repeat ad clickers.</p>

            <form action="{{ route('admin.ad-shield.settings') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <label class="flex items-start gap-3 rounded-xl border border-slate-200 bg-[#F9FDF7] p-3.5">
                    <input type="checkbox" name="ad_shield_enabled" value="1" @checked(($settings['ad_shield_enabled'] ?? '1') === '1') class="mt-0.5 h-4 w-4 accent-[#1A685B]">
                    <span class="text-xs leading-relaxed text-slate-700">
                        <strong class="block text-sm text-slate-950">Enable Ad Click Shield</strong>
                        Monitor incoming <code>gclid</code>, <code>fbclid</code> &amp; UTM clicks and stop blocked IPs before page load.
                    </span>
                </label>

                <label class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                    <input type="checkbox" name="ad_shield_auto_block" value="1" @checked(($settings['ad_shield_auto_block'] ?? '1') === '1') class="mt-0.5 h-4 w-4 accent-[#1A685B]">
                    <span class="text-xs leading-relaxed text-slate-700">
                        <strong class="block text-sm text-slate-950">Auto-Block Bots &amp; Repeat Attackers</strong>
                        Automatically block bots and IPs exceeding the 24h click threshold with HTTP 429.
                    </span>
                </label>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="ad_shield_max_clicks" class="block text-xs font-bold text-slate-700">Flag After Clicks (24h)</label>
                        <input type="number" id="ad_shield_max_clicks" name="ad_shield_max_clicks" min="2" max="25" value="{{ old('ad_shield_max_clicks', $settings['ad_shield_max_clicks'] ?? '3') }}" class="mt-1 block min-h-[42px] w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>

                    <div>
                        <label for="google_ads_id" class="block text-xs font-bold text-slate-700">Google Ads Tag ID</label>
                        <input type="text" id="google_ads_id" name="google_ads_id" value="{{ old('google_ads_id', $settings['google_ads_id'] ?? '') }}" placeholder="AW-XXXXXXXXXX" class="mt-1 block min-h-[42px] w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <button type="submit" class="inline-flex min-h-[42px] w-full items-center justify-center rounded-xl bg-[#1A685B] px-5 py-2 text-sm font-bold text-white transition hover:bg-[#122F2A]">
                    Save Ad Shield Rules
                </button>
            </form>
        </section>
    </div>

    <!-- Search & Filter Bar for Logged Ad Clicks -->
    <div class="mb-4 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:flex-row sm:items-center sm:justify-between">
        <search class="flex-1">
            <form action="{{ route('admin.ad-shield.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
                    <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0011.01 11.01z" /></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search IP, gclid, campaign, reason..." class="min-h-[42px] w-full rounded-xl border border-slate-300 bg-slate-50 py-2 pr-3 pl-10 text-sm focus:border-[#1A685B] focus:bg-white focus:outline-none">
                </div>

                <select name="filter" class="min-h-[42px] rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm" aria-label="Filter clicks">
                    <option value="all" @selected($filter === 'all')>All Paid Ad Clicks</option>
                    <option value="suspicious" @selected($filter === 'suspicious')>Suspicious Only</option>
                    <option value="bots" @selected($filter === 'bots')>Bots Only</option>
                </select>

                <button type="submit" class="min-h-[42px] rounded-xl bg-[#1A685B] px-4 py-2 text-sm font-bold text-white hover:bg-[#122F2A]">
                    Apply
                </button>
                @if($search !== '' || $filter !== 'all')
                    <a href="{{ route('admin.ad-shield.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-900">Reset</a>
                @endif
            </form>
        </search>
        <p class="text-xs text-slate-500">
            Pro tip: Use Google Ads <strong>Final URL Suffix</strong> <code>?utm_source=google&amp;utm_medium=cpc&amp;utm_campaign={campaignid}</code> for full campaign visibility.
        </p>
    </div>

    <!-- Logged Ad Clicks Table -->
    <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">IP &amp; Subnet</th>
                        <th class="px-5 py-3.5">Platform / Campaign</th>
                        <th class="px-5 py-3.5">Page &amp; Clicks (24h)</th>
                        <th class="px-5 py-3.5">Verification Status</th>
                        <th class="px-5 py-3.5">Time</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($clicks as $click)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <p class="font-mono text-xs font-bold text-slate-950">{{ $click->ip_address }}</p>
                                @if($click->ip_subnet)
                                    <p class="font-mono text-[11px] text-slate-500">{{ $click->ip_subnet }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ match($click->ad_platform) {
                                    'google_ads' => 'bg-sky-100 text-sky-800',
                                    'meta_ads' => 'bg-indigo-100 text-indigo-800',
                                    default => 'bg-slate-100 text-slate-700',
                                } }}">
                                    {{ strtoupper(str_replace('_', ' ', $click->ad_platform)) }}
                                </span>
                                @if($click->utm_campaign)
                                    <p class="mt-1 text-xs font-medium text-slate-700">{{ $click->utm_campaign }}</p>
                                @endif
                                @if($click->click_id)
                                    <p class="max-w-[160px] truncate font-mono text-[10px] text-slate-400" title="{{ $click->click_id }}">{{ $click->click_id }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-xs font-semibold text-slate-800">{{ $click->landing_path }}</p>
                                <p class="mt-0.5 text-xs {{ $click->clicks_in_window >= (int) ($settings['ad_shield_max_clicks'] ?? 3) ? 'font-bold text-rose-600' : 'text-slate-500' }}">
                                    {{ $click->clicks_in_window }} click(s) / 24h
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                @if($click->is_suspicious)
                                    <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-bold text-rose-700">
                                        Suspicious
                                    </span>
                                    <p class="mt-1 text-[11px] text-rose-600">{{ $click->flag_reason }}</p>
                                @elseif($click->human_verified)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                        Verified Human
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                                        Pending / Bounced
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">
                                {{ $click->created_at->diffForHumans() }}
                            </td>
                            <td class="px-5 py-4 text-right space-x-2">
                                @if(! in_array($click->ip_address, $activeBlockedSet, true))
                                    <form action="{{ route('admin.ad-shield.block') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="ip_address" value="{{ $click->ip_address }}">
                                        <input type="hidden" name="reason" value="{{ $click->flag_reason ?: 'Blocked from Ad Shield click log' }}">
                                        <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white">
                                            Block IP
                                        </button>
                                    </form>
                                @else
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-500">Blocked</span>
                                @endif
                                <form action="{{ route('admin.ad-shield.clicks.destroy', $click) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-slate-400 hover:text-rose-600" title="Remove log">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                No paid Ad clicks logged yet. Visitors arriving via Google Ads (<code>?gclid=...</code>), Meta Ads (<code>?fbclid=...</code>), or UTM links (<code>?utm_source=...</code>) appear here automatically.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($clicks->hasPages())
            <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                {{ $clicks->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>

    <!-- Active Blocked IPs List -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="font-display text-base font-bold text-slate-950">Currently Blocked IPs (HTTP 429 Auto-Reject)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">IP Address</th>
                        <th class="px-5 py-3">Reason</th>
                        <th class="px-5 py-3">Hits Stopped</th>
                        <th class="px-5 py-3">Blocked On</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($blockedIps as $blocked)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-slate-950">
                                {{ $blocked->ip_address }}
                                @if($blocked->ip_subnet)
                                    <span class="block font-normal text-slate-500">{{ $blocked->ip_subnet }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-700">{{ $blocked->reason }}</td>
                            <td class="px-5 py-3.5 font-bold text-rose-600">{{ number_format($blocked->blocked_hits) }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $blocked->created_at->format('M d, Y H:i') }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('admin.ad-shield.unblock', $blocked) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-bold text-slate-700 hover:border-emerald-600 hover:text-emerald-700">
                                        Unblock
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">No IPs are blocked right now.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('copy-exclusion-ips-btn')?.addEventListener('click', async () => {
                const box = document.getElementById('google-ads-exclusion-box');
                const feedback = document.getElementById('copy-exclusion-feedback');
                if (!box || !box.value.trim()) return;
                try {
                    await navigator.clipboard.writeText(box.value.trim());
                    feedback?.classList.remove('hidden');
                    setTimeout(() => feedback?.classList.add('hidden'), 2500);
                } catch {
                    box.select();
                    document.execCommand('copy');
                }
            });
        </script>
    @endpush
@endsection
