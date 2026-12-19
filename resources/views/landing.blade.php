@extends('layouts.public')
@section('lcp_image', asset('images/spy-hero-banner.jpg'))

@php
    $siteName = $settings['site_name'] ?: 'Bihar Private Detective Agency';
    $rawPhone = $settings['contact_phone'] ?: '+91 9471389136';
    $telHref = 'tel:' . preg_replace('/[^+\d]/', '', $rawPhone);

    $jharkhandLocations = $locations->where('state', 'Jharkhand');
    $biharLocations = $locations->where('state', 'Bihar');

    $faqs = [
        [
            'q' => 'Which is the best private detective agency in Patna and Ranchi?',
            'a' => 'Bihar Private Detective Agency, with 7+ years of proven field experience, provides 100% confidential personal, pre-matrimonial, cheating spouse surveillance, and corporate investigations across Patna (Mithapur, Boring Road, Fraser Road, Kankarbagh) and Ranchi (Main Road, Lalpur, Harmu, Doranda).',
        ],
        [
            'q' => 'Is my identity and case kept 100% confidential?',
            'a' => 'Yes. Every case is handled with complete secrecy and privacy. All consultations, field surveillance logs, and photo/video evidence remain strictly confidential.',
        ],
        [
            'q' => 'What are the most requested detective cases you handle?',
            'a' => 'Our most requested services include Pre-Matrimonial Investigation, Extra-Marital / Loyalty Check, Corporate Investigation, Physical & GPS Surveillance Cases, Divorce Litigation Support, and Missing Person / Location Tracking.',
        ],
        [
            'q' => 'Do you cover all districts of Bihar and neighboring states?',
            'a' => 'Yes. With a strong local presence across Bihar and Jharkhand (including Patna, Ranchi, Gaya, Muzaffarpur, Bhagalpur, Darbhanga, Jamshedpur, and Dhanbad), our team responds rapidly anywhere in the region.',
        ],
    ];

    $homeSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'LocalBusiness',
                '@id' => url('/') . '#business',
                'name' => $siteName,
                'url' => url('/'),
                'image' => asset('images/spy-hero-banner.jpg'),
                'telephone' => $rawPhone,
                'email' => $settings['contact_email'] ?? 'support@biharprivatedetective.in',
                'founder' => ['@type' => 'Person', 'name' => 'Rakesh Mishra'],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Shakim Niwas, Khasmahal, Mithapur',
                    'addressLocality' => 'Patna',
                    'addressRegion' => 'Bihar',
                    'postalCode' => '800020',
                    'addressCountry' => 'IN',
                ],
                'areaServed' => ['Patna, Bihar', 'Ranchi, Jharkhand', 'Bihar', 'Jharkhand'],
                'openingHoursSpecification' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                    'opens' => '00:00',
                    'closes' => '23:59',
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => collect($faqs)->map(fn ($item) => [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                ])->all(),
            ],
        ],
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- Vivid Spy Detective Hero Banner (Donix Layout + Visible Spy Photography) -->
    <section class="relative overflow-hidden bg-[#0E2420] text-white">
        <x-picture
            :src="asset('images/spy-hero-banner.jpg')"
            alt="Private spy detective overlooking city street at dusk with telephoto lens"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-70"
            sizes="100vw"
            :lcp="true"
        />
        <div class="absolute inset-0 bg-gradient-to-r from-[#0B1F1B]/95 via-[#0F2A25]/80 to-[#122F2A]/55" aria-hidden="true"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-12 lg:px-8 lg:py-20">
            <div class="lg:col-span-7">
                <span class="font-script inline-block text-2xl font-bold text-[#FFAC00] sm:text-4xl">
                    Bihar Private Detective Agency
                </span>

                <h1 class="font-display mt-2 text-3xl font-bold tracking-tight text-white sm:text-5xl lg:leading-[1.12]">
                    {{ $settings['hero_title'] }}
                </h1>

                <p class="mt-4 max-w-2xl text-base leading-relaxed text-emerald-50 sm:text-lg">
                    Bihar Private Detective Agency offers trusted, confidential, and professional investigation services for personal and corporate needs across Patna, Bihar, Ranchi &amp; neighboring states.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                    <a href="#lead-form" class="font-display inline-flex min-h-[50px] items-center justify-center gap-2.5 rounded-full bg-[#FFAC00] px-7 py-3 text-sm font-bold text-[#1F1F1F] shadow-lg transition hover:bg-[#e59b00] sm:text-base">
                        <span>{{ $settings['hero_cta_text'] ?: 'Discover More / Free Consultation' }}</span>
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#122F2A] text-xs text-white" aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ $telHref }}" class="font-display inline-flex min-h-[50px] items-center justify-center rounded-full border-2 border-white/70 bg-black/25 px-7 py-3 text-sm font-bold text-white backdrop-blur-xs transition hover:border-[#FFAC00] hover:bg-black/40 sm:text-base">
                        Call Now: {{ $rawPhone }}
                    </a>
                </div>

                <div class="mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-semibold text-emerald-100 sm:text-sm">
                    <span>✓ 7+ Years Experience</span>
                    <span>✓ 100% High Confidentiality</span>
                    <span>✓ Patna &amp; Ranchi Rapid Teams</span>
                </div>
            </div>

            <!-- Elevated White Consultation Form -->
            <div class="lg:col-span-5" id="lead-form">
                @include('partials.lead-form')
            </div>
        </div>
    </section>

    <!-- TRUST & TRACK RECORD COUNTERS (Cases Solved, Happy Clients, Team & Experience) -->
    <section aria-label="Agency track record and trust numbers" class="border-b border-[#D8DDE1]/80 bg-white py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-6">
                <div class="rounded-3xl border border-[#D8DDE1]/80 bg-[#F9FDF7] p-5 shadow-2xs transition hover:border-[#1A685B]/40 sm:p-6">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1A685B]/10 text-[#1A685B]" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-[#FFAC00]/20 px-2.5 py-0.5 text-[10px] font-bold text-[#122F2A]">Verified Results</span>
                    </div>
                    <p class="font-display mt-4 text-3xl font-extrabold tracking-tight text-[#122F2A] sm:text-4xl">2,500+</p>
                    <h2 class="font-display mt-1 text-sm font-bold text-[#1F1F1F] sm:text-base">Cases Solved</h2>
                    <p class="mt-0.5 text-xs text-[#575C67]">Matrimonial, surveillance &amp; corporate evidence delivered</p>
                </div>

                <div class="rounded-3xl border border-[#D8DDE1]/80 bg-[#F9FDF7] p-5 shadow-2xs transition hover:border-[#1A685B]/40 sm:p-6">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1A685B]/10 text-[#1A685B]" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-[#1A685B]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#1A685B]">100% Privacy</span>
                    </div>
                    <p class="font-display mt-4 text-3xl font-extrabold tracking-tight text-[#122F2A] sm:text-4xl">1,800+</p>
                    <h2 class="font-display mt-1 text-sm font-bold text-[#1F1F1F] sm:text-base">Trusted Clients</h2>
                    <p class="mt-0.5 text-xs text-[#575C67]">Families, advocates &amp; businesses across India</p>
                </div>

                <div class="rounded-3xl border border-[#D8DDE1]/80 bg-[#F9FDF7] p-5 shadow-2xs transition hover:border-[#1A685B]/40 sm:p-6">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1A685B]/10 text-[#1A685B]" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-[#FFAC00]/20 px-2.5 py-0.5 text-[10px] font-bold text-[#122F2A]">Patna &amp; Ranchi</span>
                    </div>
                    <p class="font-display mt-4 text-3xl font-extrabold tracking-tight text-[#122F2A] sm:text-4xl">35+</p>
                    <h2 class="font-display mt-1 text-sm font-bold text-[#1F1F1F] sm:text-base">Field Investigators</h2>
                    <p class="mt-0.5 text-xs text-[#575C67]">Trained male &amp; female detective team across 44 districts</p>
                </div>

                <div class="rounded-3xl border border-[#D8DDE1]/80 bg-[#F9FDF7] p-5 shadow-2xs transition hover:border-[#1A685B]/40 sm:p-6">
                    <div class="flex items-center justify-between gap-2">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1A685B]/10 text-[#1A685B]" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-[#1A685B]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#1A685B]">24/7 Active</span>
                    </div>
                    <p class="font-display mt-4 text-3xl font-extrabold tracking-tight text-[#122F2A] sm:text-4xl">7+ Years</p>
                    <h2 class="font-display mt-1 text-sm font-bold text-[#1F1F1F] sm:text-base">Proven Experience</h2>
                    <p class="mt-0.5 text-xs text-[#575C67]">Dedicated Patna HQ &amp; Ranchi investigation desk</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT US & HIRE THE BEST PRIVATE DETECTIVE (Exact Content + Spy Magnifying Visual) -->
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="relative lg:col-span-6">
                <div class="overflow-hidden rounded-3xl shadow-xl">
                    <x-picture
                        :src="asset('images/spy-magnifying-clue.jpg')"
                        alt="Detective magnifying glass over confidential dossier and fingerprint card"
                        class="h-[340px] w-full object-cover sm:h-[430px]"
                        sizes="(max-width: 1024px) 100vw, 50vw"
                    />
                </div>
                <div class="mt-4 rounded-3xl bg-[#1A685B] p-6 text-white shadow-xl sm:absolute sm:right-6 sm:-bottom-6 sm:mt-0 sm:w-64">
                    <span class="font-script block text-2xl font-bold text-[#FFAC00]">Proven Track Record</span>
                    <p class="font-display mt-1 text-3xl font-extrabold text-white">7+ Years</p>
                    <p class="mt-1 text-xs leading-relaxed text-emerald-100">
                        Proven experience in private investigation across Patna, Ranchi &amp; other states.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-6 lg:pl-4">
                <span class="font-script block text-3xl font-bold text-[#1A685B]">About Us</span>
                <h2 class="font-display mt-1 text-2xl font-bold tracking-tight text-[#1F1F1F] sm:text-4xl">
                    Bihar Private Detective Agency is One of the Trusted Detective Agency
                </h2>
                <p class="mt-4 text-base leading-relaxed text-[#575C67]">
                    Looking for a trusted detective agency? Just rely on <strong>Bihar Private Detective Agency</strong>, led by <strong>Rakesh Mishra</strong>. Known for confidentiality, professionalism, and precise investigation solutions, we ensure every case is handled with utmost dedication and integrity.
                </p>

                <div class="mt-6 rounded-2xl border border-[#D8DDE1] bg-[#F9FDF7] p-5">
                    <h3 class="font-display text-base font-bold text-[#1A685B] uppercase">
                        Hire the Best Private Detective in Bihar and Other States
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#575C67]">
                        With 7+ years of proven experience in private investigation, Bihar Private Detective Agency delivers highly professional, confidential, and result-driven detective services. Led by experts, we ensure every case is handled with accuracy, dedication, and complete trust.
                    </p>
                </div>

                <div class="mt-7 flex flex-wrap items-center gap-5">
                    <a href="{{ route('services.index') }}" class="font-display inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#1A685B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#122F2A]">
                        Explore Investigation Services &rarr;
                    </a>
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#FFAC00] text-[#1F1F1F]" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </span>
                        <div class="leading-tight">
                            <small class="block text-xs text-[#575C67]">24/7 Confidential Helpline:</small>
                            <a href="{{ $telHref }}" class="font-display text-base font-bold text-[#1F1F1F] hover:text-[#1A685B]">{{ $rawPhone }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY PEOPLE CHOOSE + MOST REQUESTED CASES (Exact Content from biharprivatedetective.in) -->
    <section class="border-y border-[#D8DDE1]/70 bg-[#F6F6F6] py-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div class="rounded-3xl border border-[#D8DDE1] bg-white p-6 shadow-xs sm:p-8">
                <span class="font-script block text-2xl font-bold text-[#1A685B]">Our Core Promise</span>
                <h2 class="font-display mt-1 text-2xl font-bold text-[#1F1F1F]">
                    Why People Choose Bihar Private Detective Agency
                </h2>
                <ul class="mt-6 space-y-4 text-sm text-[#575C67]">
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1A685B] text-xs font-bold text-white">1</span>
                        <div><strong class="text-[#1F1F1F]">High Confidentiality</strong> – Every case is handled with complete secrecy and privacy.</div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1A685B] text-xs font-bold text-white">2</span>
                        <div><strong class="text-[#1F1F1F]">Professional Expertise</strong> – Skilled investigators with solid experience and modern techniques.</div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1A685B] text-xs font-bold text-white">3</span>
                        <div><strong class="text-[#1F1F1F]">Trusted Results</strong> – Accurate, reliable, and evidence-based findings every time.</div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1A685B] text-xs font-bold text-white">4</span>
                        <div><strong class="text-[#1F1F1F]">Quick &amp; Efficient Service</strong> – Fast action and timely case resolution.</div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1A685B] text-xs font-bold text-white">5</span>
                        <div><strong class="text-[#1F1F1F]">Client-Focused Approach</strong> – Honest guidance, clear communication, and full support.</div>
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-[#D8DDE1] bg-white p-6 shadow-xs sm:p-8">
                <span class="font-script block text-2xl font-bold text-[#1A685B]">Top Investigations</span>
                <h2 class="font-display mt-1 text-2xl font-bold text-[#1F1F1F]">
                    Our Most Requested Detective Cases
                </h2>
                <ul class="mt-6 space-y-4 text-sm text-[#575C67]">
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFAC00] text-xs font-extrabold text-[#1F1F1F]">1</span>
                        <div><strong class="text-[#1F1F1F]">Pre-Matrimonial Investigation</strong> – Background checks before marriage.</div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFAC00] text-xs font-extrabold text-[#1F1F1F]">2</span>
                        <div><strong class="text-[#1F1F1F]">Extra-Marital / Loyalty Check</strong> – Verifying relationship doubts.</div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFAC00] text-xs font-extrabold text-[#1F1F1F]">3</span>
                        <div><strong class="text-[#1F1F1F]">Corporate Investigation</strong> – Employee verification, fraud detection, and internal checks.</div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFAC00] text-xs font-extrabold text-[#1F1F1F]">4</span>
                        <div><strong class="text-[#1F1F1F]">Surveillance Cases</strong> – Monitoring activities with evidence.</div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FFAC00] text-xs font-extrabold text-[#1F1F1F]">5</span>
                        <div><strong class="text-[#1F1F1F]">Missing Person / Location Tracking</strong> – Finding individuals with professional methods.</div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Services Grid (Admin-Managed + Vivid Spy Visuals) -->
    <section id="services" class="bg-[#F9FDF7] py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="font-script block text-3xl font-bold text-[#1A685B]">Specialized Investigation</span>
                <h2 class="font-display mt-1 text-3xl font-bold tracking-tight text-[#1F1F1F] sm:text-4xl">
                    Personal, Matrimonial &amp; Corporate Detective Services
                </h2>
                <p class="mt-3 text-base text-[#575C67]">
                    Pre Matrimonial, Divorce Cases, Extra-Marital Affairs, Loyalty Test, Litigation Support, Post Matrimonial, Still Photo &amp; Videography, Undercover Operations &amp; Surveillance Detectives.
                </p>
            </div>

            <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $svc)
                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-[#D8DDE1]/80 bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="relative h-52 overflow-hidden bg-slate-100">
                            <x-picture
                                :src="$svc->imageUrl()"
                                :alt="$svc->title . ' in Patna and Ranchi'"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                            />
                            <span class="absolute top-4 left-4 rounded-full bg-[#1A685B] px-3.5 py-1 text-xs font-bold text-white shadow">
                                {{ $svc->category }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <h3 class="font-display text-xl font-bold text-[#1F1F1F]">
                                    <a href="{{ url('/' . $svc->slug) }}" class="transition group-hover:text-[#1A685B]">
                                        {{ $svc->title }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-[#575C67]">
                                    {{ $svc->short_desc }}
                                </p>
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-[#D8DDE1]/60 pt-4">
                                <a href="{{ url('/' . $svc->slug) }}" class="font-display inline-flex min-h-[36px] items-center gap-2 text-sm font-bold text-[#1A685B] hover:text-[#122F2A]">
                                    <span>View Details<span class="sr-only"> about {{ $svc->title }}</span></span>
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#FFAC00] text-xs text-[#1F1F1F]" aria-hidden="true">&rarr;</span>
                                </a>
                                <a href="#lead-form" class="inline-flex min-h-[36px] items-center text-xs font-bold text-[#575C67] hover:text-[#1F1F1F]">
                                    Get Quote<span class="sr-only"> for {{ $svc->title }}</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- WHAT MAKES US DIFFERENT + SPY SURVEILLANCE BANNER -->
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white sm:py-20">
        <x-picture
            :src="asset('images/spy-surveillance-night.jpg')"
            alt="Covert spy surveillance car with telephoto DSLR and GPS tracking system"
            class="absolute inset-0 h-full w-full object-cover opacity-50"
            sizes="100vw"
        />
        <div class="absolute inset-0 bg-gradient-to-b from-[#0E2420]/90 via-[#122F2A]/80 to-[#0E2420]/95" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="font-script block text-3xl font-bold text-[#FFAC00]">Modern Spy &amp; Surveillance Tech</span>
                <h2 class="font-display mt-1 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    What Makes Bihar Private Detective Agency Different?
                </h2>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-xs">
                    <h3 class="font-display text-base font-bold text-[#FFAC00]">Advanced GPS Tracking</h3>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-50">Real-time location monitoring for accurate results.</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-xs">
                    <h3 class="font-display text-base font-bold text-[#FFAC00]">High-Tech Surveillance</h3>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-50">Clear photo and video evidence with modern gadgets.</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-xs">
                    <h3 class="font-display text-base font-bold text-[#FFAC00]">Digital Investigation Tools</h3>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-50">Enhanced accuracy in background checks and online tracking.</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-xs">
                    <h3 class="font-display text-base font-bold text-[#FFAC00]">Smart Monitoring Systems</h3>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-50">Efficient data collection using updated technology.</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-xs">
                    <h3 class="font-display text-base font-bold text-[#FFAC00]">Modern Field Techniques</h3>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-50">Professional methods ensuring faster and more reliable outcomes.</p>
                </div>
            </div>

            <!-- PERSONAL DETECTIVE SERVICE Quote Block (Exact Copy) -->
            <div class="mx-auto mt-12 max-w-4xl rounded-3xl border border-[#FFAC00]/40 bg-[#0B1F1B]/80 p-6 text-center backdrop-blur-sm sm:p-8">
                <span class="font-script block text-2xl font-bold text-[#FFAC00]">Personal Detective Service</span>
                <p class="mt-2 text-sm italic leading-relaxed text-emerald-50 sm:text-base">
                    "When doubt clouds your relationship, trust Bihar Private Detective Agency to bring clarity. Find the truth you deserve with our reliable support, and don't live in suspicion when reality is just one step away. In every unanswered question, let us be your trusted guide. Choose peace over doubt—choose truth."
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ $telHref }}" class="font-display inline-flex min-h-[46px] items-center justify-center rounded-full bg-[#FFAC00] px-6 py-2.5 text-sm font-bold text-[#1F1F1F] hover:bg-[#e59b00]">
                        Call Helpline: {{ $rawPhone }}
                    </a>
                    <a href="#lead-form" class="font-display inline-flex min-h-[46px] items-center justify-center rounded-full border border-white/60 px-6 py-2.5 text-sm font-bold text-white hover:bg-white hover:text-[#122F2A]">
                        Request Free Consultation
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- LOCAL PRESENCE IN BIHAR & RANCHI + ALL LOCATIONS -->
    <section id="locations" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div class="max-w-3xl">
                <span class="font-script block text-3xl font-bold text-[#1A685B]">Local Presence in Bihar &amp; Jharkhand</span>
                <h2 class="font-display mt-1 text-3xl font-bold tracking-tight text-[#1F1F1F] sm:text-4xl">
                    Local Presence in Bihar, Ranchi &amp; Other States
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[#575C67] sm:text-base">
                    With a strong local presence across Bihar and Jharkhand, our team understands regional routes, local culture, and ground-level realities. This allows Bihar Private Detective Agency to respond quickly, gather accurate information, and deliver faster, more effective investigation results anywhere in the state.
                </p>
            </div>
            <a href="{{ route('locations.index') }}" class="font-display shrink-0 text-sm font-bold text-[#1A685B] hover:underline">
                View All Location Pages &rarr;
            </a>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl border border-[#D8DDE1] bg-[#F9FDF7] p-6">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-display text-lg font-bold text-[#1F1F1F]">Patna, Bihar Coverage</h3>
                    <a href="{{ route('locations.show', 'patna') }}" class="text-xs font-bold text-[#1A685B] hover:underline">Patna Agency Page &rarr;</a>
                </div>
                <p class="mt-2 text-sm text-[#575C67]">
                    Boring Road, Fraser Road, Bailey Road, Kankarbagh, Patliputra Colony, Rajendra Nagar, Danapur, Mithapur &amp; Exhibition Road.
                </p>
            </div>

            <div class="rounded-3xl border border-[#D8DDE1] bg-[#F9FDF7] p-6">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-display text-lg font-bold text-[#1F1F1F]">Ranchi, Jharkhand Coverage</h3>
                    <a href="{{ route('locations.show', 'ranchi') }}" class="text-xs font-bold text-[#1A685B] hover:underline">Ranchi Agency Page &rarr;</a>
                </div>
                <p class="mt-2 text-sm text-[#575C67]">
                    Main Road, Lalpur, Harmu Housing Colony, Doranda, Kanke Road, Hinoo, Bariatu, Morabadi &amp; Argora.
                </p>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="font-display text-sm font-bold text-[#1F1F1F]">Jharkhand Cities</h3>
            <div class="mt-3 flex flex-wrap gap-2.5">
                @foreach($jharkhandLocations as $loc)
                    <a href="{{ route('locations.show', $loc->slug) }}" class="rounded-full border border-[#FFAC00] bg-[#FFAC00]/15 px-4 py-2.5 text-xs font-bold text-[#1F1F1F] transition hover:bg-[#FFAC00]">
                        Detective in {{ $loc->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-8">
            <h3 class="font-display text-sm font-bold text-[#1F1F1F]">All Districts of Bihar</h3>
            <div class="mt-3 grid grid-cols-2 gap-2.5 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                @foreach($biharLocations as $loc)
                    <a href="{{ route('locations.show', $loc->slug) }}" class="truncate rounded-full border border-[#D8DDE1] bg-white px-3 py-2.5 text-center text-xs font-semibold text-[#1F1F1F] transition hover:border-[#1A685B] hover:bg-[#1A685B] hover:text-white">
                        {{ $loc->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- LATEST BLOGS SECTION (Admin-Managed SEO Articles) -->
    @if($blogs->isNotEmpty())
        <section id="blogs" class="border-t border-[#D8DDE1]/70 bg-[#F9FDF7] py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <div>
                        <span class="font-script block text-3xl font-bold text-[#1A685B]">Investigation Insights</span>
                        <h2 class="font-display mt-1 text-3xl font-bold tracking-tight text-[#1F1F1F]">
                            Latest Detective Guides &amp; Blogs
                        </h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="font-display text-sm font-bold text-[#1A685B] hover:underline">
                        Read All Blogs &rarr;
                    </a>
                </div>

                <div class="mt-10 grid gap-7 md:grid-cols-3">
                    @foreach($blogs as $post)
                        <article class="group flex flex-col overflow-hidden rounded-3xl border border-[#D8DDE1] bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-lg">
                            <div class="relative h-48 overflow-hidden bg-slate-100">
                                <x-picture :src="$post->imageUrl()" :alt="$post->title" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" sizes="(max-width: 768px) 100vw, 33vw" />
                                <span class="absolute top-3 left-3 rounded-full bg-[#1A685B] px-3 py-1 text-[11px] font-bold text-white">
                                    {{ $post->category }}
                                </span>
                            </div>
                            <div class="flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <p class="text-xs font-semibold text-[#575C67]">
                                        By {{ $post->author_name }} &middot; {{ $post->published_at?->format('M d, Y') }}
                                    </p>
                                    <h3 class="font-display mt-2 text-lg font-bold text-[#1F1F1F]">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="group-hover:text-[#1A685B]">{{ $post->title }}</a>
                                    </h3>
                                    <p class="mt-2 line-clamp-3 text-sm text-[#575C67]">{{ $post->excerpt }}</p>
                                </div>
                                <div class="mt-5 border-t border-[#D8DDE1]/60 pt-4">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="font-display text-sm font-bold text-[#1A685B] hover:underline">
                                        Read Guide<span class="sr-only">: {{ $post->title }}</span> &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- FAQ Split Section with Forensics Desk Spy Photo -->
    <section id="faq" class="bg-[#F6F6F6] py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-3xl shadow-lg">
                    <x-picture
                        :src="asset('images/spy-forensics-desk.jpg')"
                        alt="Digital forensics and confidential investigation evidence desk"
                        class="h-[340px] w-full object-cover sm:h-[400px]"
                        sizes="(max-width: 1024px) 100vw, 42vw"
                    />
                </div>
            </div>

            <div class="lg:col-span-7">
                <span class="font-script block text-3xl font-bold text-[#1A685B]">Have Questions?</span>
                <h2 class="font-display mt-1 text-3xl font-bold tracking-tight text-[#1F1F1F] sm:text-4xl">
                    Frequently Asked Questions
                </h2>

                <div class="mt-7 space-y-3.5">
                    @foreach($faqs as $faq)
                        <details class="group rounded-2xl border border-[#D8DDE1] bg-white p-5 shadow-2xs">
                            <summary class="font-display flex cursor-pointer list-none items-center justify-between gap-4 text-base font-bold text-[#1F1F1F]">
                                <span>{{ $faq['q'] }}</span>
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F9FDF7] text-[#1A685B] transition group-open:rotate-45 group-open:bg-[#FFAC00] group-open:text-[#1F1F1F]" aria-hidden="true">+</span>
                            </summary>
                            <p class="mt-3 text-sm leading-relaxed text-[#575C67]">{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

@endsection
