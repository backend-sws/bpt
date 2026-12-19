@extends('layouts.public')
@section('lcp_image', asset('images/spy-hero-banner.jpg'))

@section('meta_title', $location->meta_title ?: ($location->headline ?: "Best Private Detective Agency in {$location->name}, {$location->state}"))
@section('meta_description', $location->meta_description ?: $location->note)
@if(!empty($location->meta_keywords))
    @section('meta_keywords', $location->meta_keywords)
@endif
@section('canonical', url('/detective-agency-in-' . $location->slug))

@php
    $rawPhone = $settings['contact_phone'] ?: '+91 9471389136';
    $telHref = 'tel:' . preg_replace('/[^+\d]/', '', $rawPhone);
    $cityName = $location->name;
    $stateName = $location->state ?: 'Bihar';

    $localSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'LocalBusiness',
                'name' => ($settings['site_name'] ?: 'Bihar Private Detective Agency') . ' - ' . $cityName,
                'description' => $location->meta_description ?: $location->note,
                'url' => url('/detective-agency-in-' . $location->slug),
                'image' => asset('images/spy-hero-banner.jpg'),
                'telephone' => $rawPhone,
                'email' => $settings['contact_email'] ?? 'support@biharprivatedetective.in',
                'areaServed' => $cityName . ', ' . $stateName . ', India',
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => url('/locations')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => 'Detective Agency in ' . $cityName, 'item' => url('/detective-agency-in-' . $location->slug)],
                ],
            ],
        ],
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($localSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white">
        <x-picture :src="asset('images/spy-hero-banner.jpg')" alt="Best Private Detective Agency in {{ $cityName }}" class="absolute inset-0 h-full w-full object-cover opacity-50" sizes="100vw" :lcp="true" />
        <div class="absolute inset-0 bg-[#122F2A]/80" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-semibold text-emerald-100">
                <a href="{{ route('landing') }}" class="hover:text-[#FFAC00]">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('locations.index') }}" class="hover:text-[#FFAC00]">Locations</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $cityName }}</span>
            </nav>

            <span class="inline-block rounded-full bg-[#FFAC00] px-3.5 py-1 text-xs font-bold text-[#1F1F1F]">
                {{ $location->region ?: $stateName }}
            </span>
            <h1 class="font-display mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                {{ $location->headline ?: "Best Private Detective Agency in {$cityName}, {$stateName}" }}
            </h1>
            <p class="mt-4 max-w-3xl text-base leading-relaxed text-emerald-50/90 sm:text-lg">
                {{ $location->note }}
            </p>

            <div class="mt-7 flex flex-wrap gap-3.5">
                <a href="{{ $telHref }}" class="font-display inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#FFAC00] px-6 py-2.5 text-sm font-bold text-[#1F1F1F] hover:bg-[#e59b00]">
                    Call {{ $cityName }} Desk: {{ $rawPhone }}
                </a>
                <a href="#lead-form" class="font-display inline-flex min-h-[48px] items-center justify-center rounded-full border-2 border-white/60 px-6 py-2.5 text-sm font-bold text-white hover:bg-white hover:text-[#122F2A]">
                    Book Confidential Consultation
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-7">
                @if(!empty($location->localities))
                    <div class="rounded-3xl border border-[#D8DDE1] border-l-4 border-l-[#1A685B] bg-[#F9FDF7] p-6">
                        <h2 class="font-display text-base font-bold text-[#1F1F1F]">
                            Areas &amp; Neighborhoods Covered in {{ $cityName }}
                        </h2>
                        <p class="mt-1.5 text-sm text-[#575C67]">{{ $location->localities }}</p>
                    </div>
                @endif

                @if(!empty($location->content))
                    <div class="rich-content text-base leading-relaxed text-[#575C67]">
                        {!! \App\Support\RichText::render($location->content) !!}
                    </div>
                @endif

                <div>
                    <h2 class="font-display text-2xl font-bold text-[#1F1F1F]">
                        Investigation Services Available in {{ $cityName }}
                    </h2>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        @foreach($services as $svc)
                            <a href="{{ url('/' . $svc->slug) }}" class="rounded-2xl border border-[#D8DDE1] bg-white p-5 transition hover:border-[#1A685B] hover:shadow-md">
                                <p class="font-display text-base font-bold text-[#1F1F1F]">{{ $svc->title }} in {{ $cityName }}</p>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#575C67]">{{ $svc->short_desc }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="font-display text-xl font-bold text-[#1F1F1F]">Other Bihar &amp; Jharkhand Cities We Serve</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($nearbyLocations as $near)
                            <a href="{{ route('locations.show', $near->slug) }}" class="rounded-full border border-[#D8DDE1] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#1F1F1F] transition hover:border-[#1A685B] hover:bg-[#1A685B] hover:text-white">
                                Detective in {{ $near->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5" id="lead-form">
                @include('partials.lead-form', ['defaultCity' => $cityName])
            </div>
        </div>
    </section>
@endsection
