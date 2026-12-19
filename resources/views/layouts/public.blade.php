@php
    $siteName = $settings['site_name'] ?: 'Bihar Private Detective Agency';
    $tagline = $settings['tagline'] ?: 'Trusted Personal, Matrimonial & Corporate Investigation Services';
    $metaTitle = trim($__env->yieldContent('meta_title')) ?: ($settings['meta_title'] ?: $siteName);
    $metaDescription = trim($__env->yieldContent('meta_description')) ?: ($settings['meta_description'] ?: $tagline);
    $metaKeywords = trim($__env->yieldContent('meta_keywords')) ?: ($settings['meta_keywords'] ?? '');
    $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
    $robotsMeta = ($settings['robots_index'] ?? '1') === '1'
        ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'
        : 'noindex, nofollow';

    $logoUrl = !empty($settings['logo_path']) ? url('/media/' . ltrim($settings['logo_path'], '/')) : asset('images/bpd-logo.svg');
    $faviconUrl = !empty($settings['favicon_path']) ? url('/media/' . ltrim($settings['favicon_path'], '/')) : asset('images/bpd-favicon.svg');
    $ogImageUrl = !empty($settings['og_image_path']) ? url('/media/' . ltrim($settings['og_image_path'], '/')) : asset('images/spy-hero-banner.jpg');

    $rawPhone = $settings['contact_phone'] ?: '+91 9471389136';
    $telHref = 'tel:' . preg_replace('/[^+\d]/', '', $rawPhone);
    $waNumber = preg_replace('/\D/', '', $settings['whatsapp_number'] ?: $rawPhone);
    if (strlen($waNumber) === 10) {
        $waNumber = '91' . $waNumber;
    }
    $waHref = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Hello, I would like a confidential investigation consultation.');

    $navServices = \App\Models\Service::query()->where('is_published', true)->orderBy('sort_order')->get();
    $topLocations = \App\Models\Location::query()->where('is_published', true)->orderBy('sort_order')->limit(12)->get();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    @if(!empty($metaKeywords))
        <meta name="keywords" content="{{ $metaKeywords }}">
    @endif
    <meta name="robots" content="{{ $robotsMeta }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    @if(!empty($settings['google_site_verification']))
        <meta name="google-site-verification" content="{{ $settings['google_site_verification'] }}">
    @endif
    @if($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
    @endif
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700;6..12,800&family=Onest:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('schema')

    @if(!empty($settings['google_analytics_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($settings['google_analytics_id']) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @js($settings['google_analytics_id']));
        </script>
    @endif
</head>
<body class="overflow-x-hidden bg-white pb-16 text-[#575C67] antialiased selection:bg-[#1A685B] selection:text-white sm:pb-0">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-full focus:bg-[#FFAC00] focus:px-5 focus:py-2 focus:text-sm focus:font-bold focus:text-[#1F1F1F]">
        Skip to main content
    </a>

    <!-- Clean Single-Line Top Helpline Strip (Desktop & Tablet) -->
    <div class="hidden bg-[#122F2A] text-xs text-emerald-100/90 md:block">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="mailto:{{ $settings['contact_email'] }}" class="flex items-center gap-1.5 transition hover:text-[#FFAC00]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#FFAC00]" aria-hidden="true"></span>
                    <span>{{ $settings['contact_email'] }}</span>
                </a>
                <span class="hidden lg:inline text-emerald-100/70">Patna HQ (Mithapur) &amp; Ranchi Regional Desk &middot; 100% Confidential</span>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ $telHref }}" class="font-bold text-[#FFAC00] hover:underline">24/7 Helpline: {{ $rawPhone }}</a>
                <a href="{{ route('admin.login') }}" class="text-emerald-100/80 transition hover:text-white">Admin</a>
            </div>
        </div>
    </div>

    <!-- Sleek Responsive Single-Row Header -->
    <header class="sticky top-0 z-40 border-b border-[#D8DDE1]/80 bg-white/95 shadow-xs backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('landing') }}" class="flex min-w-0 items-center gap-2.5">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }} logo" class="h-9 w-auto max-w-[150px] shrink-0 object-contain sm:h-10" fetchpriority="high">
                @else
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1A685B] text-[#FFAC00] shadow-xs sm:h-10 sm:w-10" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0011.01 11.01z" />
                        </svg>
                    </span>
                @endif
                <div class="min-w-0 leading-tight">
                    <span class="font-display block truncate text-sm font-bold tracking-tight text-[#1F1F1F] sm:text-base lg:text-lg">{{ $siteName }}</span>
                    <span class="hidden text-[11px] font-semibold text-[#1A685B] sm:block">7+ Years Experience &middot; 24/7 Confidential</span>
                </div>
            </a>

            <nav aria-label="Primary" class="hidden items-center gap-6 text-sm font-semibold text-[#1F1F1F] lg:flex">
                <a href="{{ route('landing') }}" class="transition hover:text-[#1A685B] {{ request()->routeIs('landing') ? 'text-[#1A685B]' : '' }}">Home</a>

                <div class="group relative">
                    <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1 py-1.5 transition hover:text-[#1A685B] {{ request()->routeIs('services.*') ? 'text-[#1A685B]' : '' }}">
                        <span>Services</span>
                        <svg class="h-4 w-4 text-[#575C67] transition group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>
                    <div class="invisible absolute left-0 top-full z-50 w-[480px] translate-y-1 rounded-2xl border border-[#D8DDE1] bg-white p-3 opacity-0 shadow-2xl transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach($navServices as $svc)
                                <a href="{{ url('/' . $svc->slug) }}" class="group/item flex items-start gap-2.5 rounded-xl px-3 py-2.5 transition hover:bg-[#F9FDF7]">
                                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#FFAC00] transition group-hover/item:bg-[#1A685B]" aria-hidden="true"></span>
                                    <div class="min-w-0">
                                        <span class="block truncate text-xs font-bold text-[#1F1F1F] group-hover/item:text-[#1A685B]">{{ $svc->title }}</span>
                                        <span class="block truncate text-[11px] font-medium text-[#575C67]">{{ $svc->category }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <div class="mt-2 flex items-center justify-between border-t border-[#D8DDE1]/60 pt-2.5 px-2">
                            <a href="{{ route('services.index') }}" class="text-xs font-bold text-[#1A685B] hover:underline">View All Services &rarr;</a>
                            <a href="{{ route('contact.show') }}#lead-form" class="rounded-full bg-[#FFAC00] px-3 py-1 text-[11px] font-bold text-[#1F1F1F] hover:bg-[#e59b00]">Free Consultation</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('locations.index') }}" class="transition hover:text-[#1A685B] {{ request()->routeIs('locations.*') ? 'text-[#1A685B]' : '' }}">Locations</a>
                <a href="{{ route('about.show') }}" class="transition hover:text-[#1A685B] {{ request()->routeIs('about.*') ? 'text-[#1A685B]' : '' }}">About Us</a>
                <a href="{{ route('blog.index') }}" class="transition hover:text-[#1A685B] {{ request()->routeIs('blog.*') ? 'text-[#1A685B]' : '' }}">Blogs</a>
                <a href="{{ route('contact.show') }}" class="transition hover:text-[#1A685B] {{ request()->routeIs('contact.*') ? 'text-[#1A685B]' : '' }}">Contact Us</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                <a href="{{ $telHref }}" class="font-display hidden min-h-[42px] items-center justify-center rounded-full border border-[#D8DDE1] bg-[#F9FDF7] px-4 py-2 text-xs font-bold whitespace-nowrap text-[#1F1F1F] transition hover:border-[#1A685B] sm:inline-flex">
                    {{ $rawPhone }}
                </a>
                <a href="{{ route('contact.show') }}#lead-form" class="font-display hidden min-h-[42px] items-center justify-center gap-2 rounded-full bg-[#FFAC00] px-4 py-2 text-xs font-bold whitespace-nowrap text-[#1F1F1F] shadow-xs transition hover:bg-[#e59b00] sm:inline-flex sm:text-sm">
                    <span>Contact Now</span>
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#122F2A] text-[11px] text-white" aria-hidden="true">&rarr;</span>
                </a>
                <a href="{{ $telHref }}" aria-label="Call {{ $rawPhone }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#FFAC00] text-[#1F1F1F] sm:hidden">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </a>
                <button
                    type="button"
                    id="mobile-menu-btn"
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Toggle navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#D8DDE1] bg-white text-[#1F1F1F] transition hover:border-[#1A685B] hover:bg-[#F9FDF7] lg:hidden"
                >
                    <svg id="mobile-menu-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="mobile-menu-icon-close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Professional Mobile Slide-Over Navigation Drawer -->
    <div id="mobile-nav-backdrop" class="fixed inset-0 z-[60] hidden bg-[#0E2420]/60 backdrop-blur-xs lg:hidden" aria-hidden="true"></div>
    <aside
        id="mobile-nav-drawer"
        aria-label="Mobile navigation"
        class="fixed inset-y-0 right-0 z-[60] flex w-[86%] max-w-sm translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300 ease-out lg:hidden"
    >
        <!-- Drawer Top Brand Bar -->
        <div class="flex items-center justify-between gap-3 border-b border-[#D8DDE1]/80 bg-[#122F2A] px-5 py-4 text-white">
            <a href="{{ route('landing') }}" class="flex min-w-0 items-center gap-2.5">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }} logo" class="h-8 w-auto max-w-[120px] shrink-0 object-contain">
                @endif
                <div class="min-w-0 leading-tight">
                    <span class="font-display block truncate text-sm font-bold text-white">{{ $siteName }}</span>
                    <span class="block text-[11px] font-semibold text-[#FFAC00]">24/7 Confidential Desk</span>
                </div>
            </a>
            <button
                type="button"
                id="mobile-menu-close"
                aria-label="Close navigation menu"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Drawer Scrollable Menu -->
        <nav aria-label="Mobile" class="flex-1 space-y-1.5 overflow-y-auto px-4 py-5">
            <a href="{{ route('landing') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('landing') ? 'bg-[#F9FDF7] text-[#1A685B] ring-1 ring-[#1A685B]/20' : 'text-[#1F1F1F] hover:bg-slate-50' }}">
                <svg class="h-5 w-5 shrink-0 text-[#1A685B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                <span>Home</span>
            </a>

            <!-- Expandable Services Accordion -->
            <details class="group rounded-xl border border-[#D8DDE1]/70 bg-[#F9FDF7]/60" @if(request()->routeIs('services.*')) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 rounded-xl px-3.5 py-3 text-sm font-bold text-[#1F1F1F]">
                    <span class="flex items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 text-[#1A685B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        <span>Investigation Services</span>
                    </span>
                    <svg class="h-4 w-4 text-[#575C67] transition group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                </summary>
                <div class="space-y-1 border-t border-[#D8DDE1]/60 px-3 py-2.5">
                    @foreach($navServices as $svc)
                        <a href="{{ url('/' . $svc->slug) }}" class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-semibold text-[#1F1F1F] hover:bg-white hover:text-[#1A685B]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#FFAC00]" aria-hidden="true"></span>
                            <span>{{ $svc->title }}</span>
                        </a>
                    @endforeach
                    <a href="{{ route('services.index') }}" class="mt-1 block rounded-lg px-2.5 py-2 text-xs font-extrabold text-[#1A685B] hover:bg-white">
                        View All Services &rarr;
                    </a>
                </div>
            </details>

            <!-- Quick Locations + All Locations -->
            <div class="rounded-xl border border-[#D8DDE1]/70 p-3">
                <p class="mb-2 flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-[#1A685B]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span>Bihar &amp; Jharkhand Locations</span>
                </p>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('locations.show', 'patna') }}" class="rounded-lg bg-[#F9FDF7] px-3 py-2 text-center text-xs font-bold text-[#1F1F1F] ring-1 ring-[#D8DDE1] hover:ring-[#1A685B]">Patna HQ</a>
                    <a href="{{ route('locations.show', 'ranchi') }}" class="rounded-lg bg-[#FFAC00]/15 px-3 py-2 text-center text-xs font-bold text-[#1F1F1F] ring-1 ring-[#FFAC00]/60 hover:bg-[#FFAC00]/30">Ranchi Desk</a>
                </div>
                <a href="{{ route('locations.index') }}" class="mt-2 block text-center text-xs font-bold text-[#1A685B] hover:underline">
                    Explore All 44 Locations &rarr;
                </a>
            </div>

            <a href="{{ route('about.show') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('about.*') ? 'bg-[#F9FDF7] text-[#1A685B] ring-1 ring-[#1A685B]/20' : 'text-[#1F1F1F] hover:bg-slate-50' }}">
                <svg class="h-5 w-5 shrink-0 text-[#1A685B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>About Us &amp; Office Map</span>
            </a>

            <a href="{{ route('blog.index') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('blog.*') ? 'bg-[#F9FDF7] text-[#1A685B] ring-1 ring-[#1A685B]/20' : 'text-[#1F1F1F] hover:bg-slate-50' }}">
                <svg class="h-5 w-5 shrink-0 text-[#1A685B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                <span>Blogs &amp; Case Guides</span>
            </a>

            <a href="{{ route('contact.show') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-bold transition {{ request()->routeIs('contact.*') ? 'bg-[#F9FDF7] text-[#1A685B] ring-1 ring-[#1A685B]/20' : 'text-[#1F1F1F] hover:bg-slate-50' }}">
                <svg class="h-5 w-5 shrink-0 text-[#1A685B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                <span>Contact Us</span>
            </a>
        </nav>

        <!-- Drawer Footer Helpline & Admin CTA -->
        <div class="border-t border-[#D8DDE1]/80 bg-[#F9FDF7] p-4">
            <div class="rounded-2xl bg-[#122F2A] p-3.5 text-white">
                <p class="text-[11px] font-semibold text-emerald-100/80">24/7 Confidential Helpline</p>
                <a href="{{ $telHref }}" class="font-display mt-0.5 block text-base font-extrabold text-[#FFAC00]">{{ $rawPhone }}</a>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ $telHref }}" class="inline-flex min-h-[40px] items-center justify-center rounded-xl bg-[#FFAC00] px-3 text-xs font-extrabold text-[#1F1F1F]">Call Now</a>
                    <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[40px] items-center justify-center rounded-xl bg-[#1A685B] px-3 text-xs font-bold text-white">WhatsApp</a>
                </div>
            </div>
            <a href="{{ route('admin.login') }}" class="mt-2.5 block text-center text-xs font-bold text-[#1A685B] hover:underline">
                Admin Console Login &rarr;
            </a>
        </div>
    </aside>

    <main id="main-content">
        @yield('content')

        <!-- Client Testimonials (Shown on Every Page) -->
        <section id="testimonials" class="border-t border-[#D8DDE1]/70 bg-white py-14 sm:py-16">
            @include('partials.testimonials')
        </section>

        <!-- Patna Head Office Map (Shown on Every Page) -->
        <section id="office-map" class="border-t border-[#D8DDE1]/70 bg-[#F9FDF7] py-14 sm:py-16">
            @include('partials.office-map')
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#122F2A] text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
            <div>
                <div class="flex items-center gap-3">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $siteName }} logo" class="h-10 w-auto max-w-[160px] object-contain" loading="lazy">
                    @endif
                    <span class="font-display text-lg font-bold text-white">{{ $siteName }}</span>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-emerald-100/80">
                    7+ years of proven field experience. 100% confidential personal, matrimonial, surveillance &amp; corporate investigation across Patna, Ranchi, Bihar &amp; Jharkhand.
                </p>
                <div class="mt-5 space-y-2 text-sm">
                    <p><strong class="text-white">Helpline:</strong> <a href="{{ $telHref }}" class="font-bold text-[#FFAC00] hover:underline">{{ $rawPhone }}</a></p>
                    <p><strong class="text-white">Email:</strong> <a href="mailto:{{ $settings['contact_email'] }}" class="hover:text-[#FFAC00]">{{ $settings['contact_email'] }}</a></p>
                    <p><strong class="text-white">Branch:</strong> {{ $settings['address'] }}</p>
                </div>
            </div>

            <div>
                <h2 class="font-display text-base font-bold text-white">Investigation Services</h2>
                <ul class="mt-4 space-y-2 text-sm text-emerald-100/80">
                    @foreach($navServices->take(6) as $svc)
                        <li><a href="{{ url('/' . $svc->slug) }}" class="transition hover:text-[#FFAC00]">{{ $svc->title }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="font-display text-base font-bold text-white">Quick Links &amp; Blogs</h2>
                <ul class="mt-4 space-y-2 text-sm text-emerald-100/80">
                    <li><a href="{{ route('services.index') }}" class="transition hover:text-[#FFAC00]">All Services</a></li>
                    <li><a href="{{ route('locations.index') }}" class="transition hover:text-[#FFAC00]">All Locations</a></li>
                    <li><a href="{{ route('blog.index') }}" class="transition hover:text-[#FFAC00]">Investigation Blogs</a></li>
                    <li><a href="{{ route('contact.show') }}" class="transition hover:text-[#FFAC00]">Contact Us</a></li>
                    <li><a href="{{ route('admin.login') }}" class="font-bold text-[#FFAC00] hover:underline">Admin Panel</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-display text-base font-bold text-white">Top Locations</h2>
                <ul class="mt-4 grid grid-cols-2 gap-x-3 gap-y-2 text-sm text-emerald-100/80">
                    @foreach($topLocations as $loc)
                        <li><a href="{{ route('locations.show', $loc->slug) }}" class="transition hover:text-[#FFAC00]">{{ $loc->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 bg-[#0D231F] py-5">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 text-xs text-emerald-100/70 sm:flex-row sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved. Patna, Bihar &amp; Ranchi, Jharkhand.</p>
                <div class="flex items-center gap-5">
                    <a href="{{ url('/sitemap.xml') }}" class="hover:text-white">Sitemap</a>
                    <a href="{{ route('admin.login') }}" class="font-bold text-[#FFAC00] hover:underline">Admin Login</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Sticky Bottom Bar (Prevents covering cards on small screens) -->
    <div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 border-t border-[#D8DDE1] bg-white shadow-[0_-4px_20px_rgba(0,0,0,0.08)] sm:hidden" aria-label="Mobile quick actions">
        <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="flex min-h-[52px] items-center justify-center gap-2 bg-[#1A685B] px-3 py-3 text-sm font-bold text-white">
            <svg class="h-5 w-5 shrink-0 fill-current text-[#25D366]" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.47 0 .1 5.37.1 11.96c0 2.11.55 4.17 1.6 5.98L0 24l6.22-1.63a11.93 11.93 0 005.84 1.49h.01c6.59 0 11.96-5.37 11.96-11.96 0-3.19-1.24-6.19-3.51-8.42zM12.07 21.84h-.01a9.9 9.9 0 01-5.05-1.38l-.36-.21-3.69.97.99-3.6-.24-.37a9.89 9.89 0 01-1.52-5.29c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.84 9.84 0 012.9 7c0 5.46-4.44 9.88-9.93 9.88zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
            </svg>
            <span>WhatsApp</span>
        </a>
        <a href="{{ route('contact.show') }}#lead-form" class="flex min-h-[52px] items-center justify-center gap-2 bg-[#FFAC00] px-3 py-3 text-sm font-extrabold text-[#1F1F1F]">
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <span>Contact Now</span>
        </a>
    </div>

    <!-- Desktop/Tablet Floating WhatsApp & Contact Now Pills -->
    <div class="fixed right-6 bottom-6 z-50 hidden flex-col items-end gap-2.5 sm:flex" aria-label="Quick contact actions">
        <a
            href="{{ $waHref }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Chat on WhatsApp with {{ $siteName }}"
            class="font-display inline-flex min-h-[46px] items-center gap-2 rounded-full bg-[#1A685B] px-5 py-2.5 text-sm font-bold text-white shadow-lg ring-2 ring-white/80 transition hover:scale-[1.03] hover:bg-[#122F2A]"
        >
            <svg class="h-5 w-5 shrink-0 fill-current text-[#25D366]" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.47 0 .1 5.37.1 11.96c0 2.11.55 4.17 1.6 5.98L0 24l6.22-1.63a11.93 11.93 0 005.84 1.49h.01c6.59 0 11.96-5.37 11.96-11.96 0-3.19-1.24-6.19-3.51-8.42zM12.07 21.84h-.01a9.9 9.9 0 01-5.05-1.38l-.36-.21-3.69.97.99-3.6-.24-.37a9.89 9.89 0 01-1.52-5.29c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.84 9.84 0 012.9 7c0 5.46-4.44 9.88-9.93 9.88zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
            </svg>
            <span>WhatsApp</span>
        </a>

        <a
            href="{{ route('contact.show') }}#lead-form"
            aria-label="Contact Now for Confidential Consultation"
            class="font-display inline-flex min-h-[46px] items-center gap-2 rounded-full bg-[#FFAC00] px-5 py-2.5 text-sm font-bold text-[#1F1F1F] shadow-lg ring-2 ring-white/80 transition hover:scale-[1.03] hover:bg-[#e59b00]"
        >
            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <span>Contact Now</span>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuBtn = document.getElementById('mobile-menu-btn');
            const closeBtn = document.getElementById('mobile-menu-close');
            const drawer = document.getElementById('mobile-nav-drawer');
            const backdrop = document.getElementById('mobile-nav-backdrop');
            const iconOpen = document.getElementById('mobile-menu-icon-open');
            const iconClose = document.getElementById('mobile-menu-icon-close');

            const setDrawerOpen = (open) => {
                if (!drawer || !backdrop || !menuBtn) return;
                menuBtn.setAttribute('aria-expanded', String(open));
                drawer.classList.toggle('translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                iconOpen?.classList.toggle('hidden', open);
                iconClose?.classList.toggle('hidden', !open);
                document.body.classList.toggle('overflow-hidden', open);
            };

            menuBtn?.addEventListener('click', () => {
                const isOpen = menuBtn.getAttribute('aria-expanded') === 'true';
                setDrawerOpen(!isOpen);
            });
            closeBtn?.addEventListener('click', () => setDrawerOpen(false));
            backdrop?.addEventListener('click', () => setDrawerOpen(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setDrawerOpen(false);
            });

            const form = document.getElementById('conversion-lead-form');
            const statusBox = document.getElementById('lead-ajax-status');
            const submitBtn = document.getElementById('lead-submit-btn');

            if (form && statusBox && submitBtn) {
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    submitBtn.disabled = true;
                    const originalText = submitBtn.textContent;
                    submitBtn.textContent = 'Submitting securely...';
                    statusBox.className = 'mb-4 hidden rounded-2xl px-4 py-3 text-sm font-medium';

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: new FormData(form),
                        });
                        const data = await response.json();
                        if (!response.ok) {
                            const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Please check your inputs.');
                            statusBox.textContent = firstError;
                            statusBox.className = 'mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700';
                        } else {
                            form.reset();
                            statusBox.textContent = data.message || 'Thank you! Your confidential inquiry has been received.';
                            statusBox.className = 'mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800';
                        }
                    } catch {
                        form.submit();
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    }
                });
            }
        });
    </script>
</body>
</html>
