@extends('layouts.public')
@section('lcp_image', $service->imageUrl())

@section('meta_title', $service->meta_title ?: $service->headline)
@section('meta_description', $service->meta_description ?: $service->short_desc)
@if(!empty($service->meta_keywords))
    @section('meta_keywords', $service->meta_keywords)
@endif
@section('canonical', url('/' . $service->slug))

@php
    $rawPhone = $settings['contact_phone'] ?: '+91 9471389136';
    $telHref = 'tel:' . preg_replace('/[^+\d]/', '', $rawPhone);

    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                'name' => $service->title,
                'description' => $service->meta_description ?: $service->short_desc,
                'image' => $service->imageUrl(),
                'provider' => [
                    '@type' => 'LocalBusiness',
                    'name' => $settings['site_name'] ?: 'Bihar Private Detective Agency',
                    'telephone' => $rawPhone,
                    'url' => url('/'),
                ],
                'areaServed' => ['Patna, Bihar', 'Ranchi, Jharkhand', 'Bihar', 'Jharkhand'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => url('/services')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $service->title, 'item' => url('/' . $service->slug)],
                ],
            ],
        ],
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white">
        <x-picture :src="$service->imageUrl()" :alt="$service->headline" class="absolute inset-0 h-full w-full object-cover opacity-50" sizes="100vw" :lcp="true" />
        <div class="absolute inset-0 bg-[#122F2A]/80" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-semibold text-emerald-100">
                <a href="{{ route('landing') }}" class="hover:text-[#FFAC00]">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-[#FFAC00]">Services</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $service->title }}</span>
            </nav>
            <span class="inline-block rounded-full bg-[#FFAC00] px-3.5 py-1 text-xs font-bold text-[#1F1F1F]">{{ $service->category }}</span>
            <h1 class="font-display mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                {{ $service->headline }}
            </h1>
            <p class="mt-4 max-w-3xl text-base text-emerald-50/90 sm:text-lg">{{ $service->short_desc }}</p>

            <div class="mt-7 flex flex-wrap gap-3.5">
                <a href="{{ $telHref }}" class="font-display inline-flex min-h-[48px] items-center justify-center rounded-full bg-[#FFAC00] px-6 py-2.5 text-sm font-bold text-[#1F1F1F] hover:bg-[#e59b00]">
                    Call Confidentially: {{ $rawPhone }}
                </a>
                <a href="#lead-form" class="font-display inline-flex min-h-[48px] items-center justify-center rounded-full border-2 border-white/60 px-6 py-2.5 text-sm font-bold text-white hover:bg-white hover:text-[#122F2A]">
                    Request Case Quote
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-7">
                <div class="overflow-hidden rounded-3xl shadow-md">
                    <x-picture :src="$service->imageUrl()" :alt="$service->title . ' in Bihar and Jharkhand'" class="h-72 w-full object-cover" sizes="(max-width: 1024px) 100vw, 58vw" />
                </div>

                <div>
                    <h2 class="font-display text-2xl font-bold text-[#1F1F1F]">How We Handle {{ $service->title }}</h2>
                    <div class="rich-content mt-3 text-base leading-relaxed text-[#575C67]">
                        {!! \App\Support\RichText::render($service->overview) !!}
                    </div>
                </div>

                @if(!empty($service->highlights))
                    <div class="rounded-3xl border border-[#D8DDE1] bg-[#F9FDF7] p-6">
                        <h2 class="font-display text-lg font-bold text-[#1F1F1F]">Key Highlights &amp; Guarantees</h2>
                        <ul class="mt-4 space-y-2.5 text-sm text-[#1F1F1F]">
                            @foreach($service->highlights as $item)
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 font-bold text-[#1A685B]" aria-hidden="true">✓</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!empty($service->cases))
                    <div>
                        <h2 class="font-display text-xl font-bold text-[#1F1F1F]">Cases Covered Under {{ $service->title }}</h2>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach($service->cases as $case)
                                <div class="rounded-2xl border border-[#D8DDE1] bg-white p-4 text-sm font-semibold text-[#1F1F1F]">
                                    {{ $case }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h2 class="font-display text-xl font-bold text-[#1F1F1F]">Available Across Patna, Ranchi &amp; Bihar Cities</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($locations as $loc)
                            <a href="{{ route('locations.show', $loc->slug) }}" class="rounded-full border border-[#D8DDE1] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#1F1F1F] transition hover:border-[#1A685B] hover:bg-[#1A685B] hover:text-white">
                                {{ $service->title }} in {{ $loc->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-8 lg:col-span-5" id="lead-form">
                @include('partials.lead-form', ['defaultService' => $service->title])

                <div class="rounded-3xl border border-[#D8DDE1] bg-[#F9FDF7] p-6">
                    <h3 class="font-display text-base font-bold text-[#1F1F1F]">Related Investigation Services</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach($otherServices as $other)
                            <li>
                                <a href="{{ url('/' . $other->slug) }}" class="font-semibold text-[#1A685B] hover:underline">
                                    {{ $other->title }} &rarr;
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
