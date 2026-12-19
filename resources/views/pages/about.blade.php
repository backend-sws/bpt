@extends('layouts.public')
@section('lcp_image', asset('images/spy-magnifying-clue.jpg'))

@section('meta_title', 'About Us | ' . ($settings['site_name'] ?: 'Bihar Private Detective Agency'))
@section('meta_description', 'Learn about Bihar Private Detective Agency with 7+ years of proven experience in personal, matrimonial, surveillance & corporate investigations in Patna & Ranchi.')
@section('canonical', url('/about'))

@php
    $aboutSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'AboutPage',
                'name' => 'About ' . ($settings['site_name'] ?: 'Bihar Private Detective Agency'),
                'url' => url('/about'),
                'description' => 'Learn about Bihar Private Detective Agency with 7+ years of proven experience across Patna, Ranchi, Bihar and Jharkhand.',
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'About Us', 'item' => url('/about')],
                ],
            ],
        ],
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($aboutSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@php
    $rawPhone = $settings['contact_phone'] ?: '+91 9471389136';
    $telHref = 'tel:' . preg_replace('/[^+\d]/', '', $rawPhone);
@endphp

@section('content')
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white">
        <x-picture :src="asset('images/spy-magnifying-clue.jpg')" alt="About Bihar Private Detective Agency" class="absolute inset-0 h-full w-full object-cover opacity-45" sizes="100vw" :lcp="true" />
        <div class="absolute inset-0 bg-[#122F2A]/80" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-semibold text-emerald-100">
                <a href="{{ route('landing') }}" class="hover:text-[#FFAC00]">Home</a>
                <span class="mx-2">/</span>
                <span class="text-white">About Us</span>
            </nav>
            <span class="font-script block text-3xl font-bold text-[#FFAC00]">About Our Agency</span>
            <h1 class="font-display mt-1 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                About Bihar Private Detective Agency
            </h1>
            <p class="mt-3 max-w-3xl text-base text-emerald-50/90">
                With 7+ years of proven field experience, we deliver confidential, accurate, and result-driven personal, matrimonial, surveillance, and corporate investigation services across Patna, Bihar, Ranchi &amp; neighboring states.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl space-y-16 px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            <div class="overflow-hidden rounded-3xl shadow-xl lg:col-span-6">
                <x-picture :src="asset('images/faq-investigator.jpg')" alt="Senior private investigator consultation" class="h-[380px] w-full object-cover" sizes="(max-width: 1024px) 100vw, 50vw" />
            </div>

            <div class="space-y-4 lg:col-span-6">
                <span class="font-script block text-3xl font-bold text-[#1A685B]">Confidentiality &amp; Integrity</span>
                <h2 class="font-display text-2xl font-bold text-[#1F1F1F] sm:text-3xl">
                    Why Families &amp; Corporates Trust Us
                </h2>
                <p class="text-base leading-relaxed text-[#575C67]">
                    Looking for a trusted detective agency? Rely on <strong>Bihar Private Detective Agency</strong>, led by <strong>Rakesh Mishra</strong>. Known for confidentiality, professionalism, and precise investigation solutions, we ensure every case is handled with utmost dedication and integrity.
                </p>
                <p class="text-base leading-relaxed text-[#575C67]">
                    With a strong local presence across Patna, Ranchi, and all 38 districts of Bihar, our team understands regional routes, local culture, and ground-level realities—delivering faster, evidence-based reports backed by HD photos, videos, and GPS tracking.
                </p>
                <div class="pt-3 flex flex-wrap gap-3">
                    <a href="{{ $telHref }}" class="font-display inline-flex min-h-[46px] items-center justify-center rounded-full bg-[#FFAC00] px-6 py-2.5 text-sm font-bold text-[#1F1F1F] hover:bg-[#e59b00]">
                        Call: {{ $rawPhone }}
                    </a>
                    <a href="{{ route('contact.show') }}#lead-form" class="font-display inline-flex min-h-[46px] items-center justify-center rounded-full bg-[#1A685B] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#122F2A]">
                        Book Consultation
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
