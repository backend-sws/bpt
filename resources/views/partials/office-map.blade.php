@php
    $siteName = $settings['site_name'] ?: 'Bihar Private Detective Agency';
    $address = $settings['address'] ?: 'Shakim Niwas, Khasmahal, Mithapur, Patna, Bihar 800020';
    $rawPhone = $settings['contact_phone'] ?: '+91 9471389136';
    $telHref = 'tel:' . preg_replace('/[^+\d]/', '', $rawPhone);
    $mapEmbedUrl = !empty($settings['google_map_embed_url'])
        ? $settings['google_map_embed_url']
        : 'https://maps.google.com/maps?q=' . urlencode($address) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
    $directionsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($siteName . ', ' . $address);
@endphp

<div class="overflow-hidden rounded-3xl border border-[#D8DDE1] bg-white shadow-sm">
    <div class="grid grid-cols-1 lg:grid-cols-12">
        <div class="flex flex-col justify-between bg-[#F9FDF7] p-6 sm:p-8 lg:col-span-5">
            <div>
                <span class="font-script block text-2xl font-bold text-[#1A685B]">Visit Our Head Office</span>
                <h2 class="font-display mt-1 text-2xl font-bold text-[#1F1F1F]">
                    Patna Head Office &amp; Regional Desk
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-[#575C67]">
                    Meet our senior investigation desk in person at our Mithapur, Patna office (by confidential appointment) or schedule a call across Patna &amp; Ranchi.
                </p>

                <dl class="mt-6 space-y-4 text-sm">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-[#1A685B]">Branch Address</dt>
                        <dd class="mt-1 font-semibold text-[#1F1F1F]">{{ $address }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-[#1A685B]">24/7 Helpline</dt>
                        <dd class="mt-1">
                            <a href="{{ $telHref }}" class="font-display text-base font-extrabold text-[#1F1F1F] hover:text-[#1A685B]">{{ $rawPhone }}</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wider text-[#1A685B]">Official Email</dt>
                        <dd class="mt-1">
                            <a href="mailto:{{ $settings['contact_email'] }}" class="font-semibold text-[#1A685B] hover:underline">{{ $settings['contact_email'] }}</a>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="mt-6 border-t border-[#D8DDE1]/70 pt-4">
                <a href="{{ $directionsUrl }}" target="_blank" rel="noopener noreferrer" class="font-display inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-full bg-[#1A685B] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#122F2A] sm:w-auto">
                    <span>Get Google Maps Directions</span>
                    <span aria-hidden="true">&nearr;</span>
                </a>
            </div>
        </div>

        <div class="flex flex-col bg-slate-100 lg:col-span-7" data-map-widget>
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#D8DDE1] bg-white px-4 py-2.5">
                <span class="flex items-center gap-2 text-xs font-bold text-[#122F2A]">
                    <span class="h-2 w-2 rounded-full bg-[#1A685B]" aria-hidden="true"></span>
                    <span>Interactive Map &middot; Mithapur, Patna</span>
                </span>
                <div class="inline-flex items-center rounded-full border border-[#D8DDE1] bg-[#F9FDF7] p-0.5">
                    <button
                        type="button"
                        data-map-tab="interactive"
                        aria-pressed="true"
                        class="rounded-full bg-[#122F2A] px-3 py-1 text-xs font-bold text-white transition"
                    >
                        Street Map
                    </button>
                    <button
                        type="button"
                        data-map-tab="google"
                        aria-pressed="false"
                        class="rounded-full px-3 py-1 text-xs font-bold text-[#122F2A] transition hover:bg-slate-100"
                    >
                        Google Maps
                    </button>
                </div>
            </div>

            <div class="relative isolate h-[340px] min-h-[340px] w-full overflow-hidden bg-slate-100 sm:h-[380px] sm:min-h-[380px] lg:h-auto lg:min-h-[420px] lg:flex-1">
                <div data-map-pane="interactive" class="absolute inset-0 h-full w-full">
                    <div
                        id="office-interactive-map"
                        role="region"
                        data-office-map
                        data-lat="25.59626"
                        data-lng="85.14129"
                        data-zoom="15"
                        data-site-name="{{ $siteName }}"
                        data-address="{{ $address }}"
                        data-phone="{{ $rawPhone }}"
                        data-directions-url="{{ $directionsUrl }}"
                        class="h-full w-full"
                        aria-label="{{ $siteName }} Patna Head Office Interactive Map"
                    ></div>
                </div>

                <div data-map-pane="google" class="absolute inset-0 hidden h-full w-full bg-slate-100">
                    <iframe
                        data-map-iframe
                        data-src="{{ $mapEmbedUrl }}"
                        title="{{ $siteName }} Patna Head Office Location Map"
                        width="100%"
                        height="100%"
                        style="border: 0; width: 100%; height: 100%; display: block;"
                        class="h-full w-full border-0"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
