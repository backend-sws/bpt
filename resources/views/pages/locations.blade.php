@extends('layouts.public')
@section('lcp_image', asset('images/spy-surveillance-night.jpg'))

@section('meta_title', 'Detective Agency in Patna, Ranchi, Bihar & Jharkhand | ' . ($settings['site_name'] ?: 'Bihar Private Detective Agency'))
@section('meta_description', 'Find trusted private detective services in Patna, Ranchi, Jamshedpur, Dhanbad, Gaya, Muzaffarpur, Bhagalpur, Darbhanga, and all 44 Bihar & Jharkhand hubs. Call +91 9471389136.')
@section('canonical', url('/locations'))

@php
    $locationsSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Private Detective Agency Locations in Bihar & Jharkhand',
        'url' => url('/locations'),
        'description' => 'Private detective coverage across Patna, Ranchi, Jamshedpur, Dhanbad, Gaya, Muzaffarpur, and 44 districts of Bihar & Jharkhand.',
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($locationsSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@php
    $jharkhandLocations = $locations->where('state', 'Jharkhand');
    $biharLocations = $locations->where('state', 'Bihar');
    $otherLocations = $locations->whereNotIn('state', ['Bihar', 'Jharkhand']);
@endphp

@section('content')
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white">
        <x-picture :src="asset('images/spy-surveillance-night.jpg')" alt="Patna, Ranchi, Bihar and Jharkhand detective network" class="absolute inset-0 h-full w-full object-cover opacity-50" sizes="100vw" :lcp="true" />
        <div class="absolute inset-0 bg-[#122F2A]/80" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-semibold text-emerald-100">
                <a href="{{ route('landing') }}" class="hover:text-[#FFAC00]">Home</a>
                <span class="mx-2">/</span>
                <span class="text-white">Bihar &amp; Jharkhand Locations</span>
            </nav>
            <span class="font-script block text-3xl font-bold text-[#FFAC00]">Regional Presence</span>
            <h1 class="font-display mt-1 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Private Detective Agency Across Patna, Ranchi &amp; All Districts
            </h1>
            <p class="mt-3 max-w-2xl text-base text-emerald-50/90">
                Headquartered in Patna with a dedicated Ranchi regional desk and rapid field investigators across Bihar, Jharkhand &amp; neighboring states.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl space-y-12 px-4 py-16 sm:px-6 lg:px-8">
        @if($jharkhandLocations->isNotEmpty())
            <div>
                <h2 class="font-display text-2xl font-bold text-[#1F1F1F]">Jharkhand Major Cities (Ranchi Desk)</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 md:grid-cols-3">
                    @foreach($jharkhandLocations as $loc)
                        <a href="{{ route('locations.show', $loc->slug) }}" class="group rounded-3xl border border-[#FFAC00]/60 bg-[#FFAC00]/10 p-6 transition hover:-translate-y-0.5 hover:bg-[#FFAC00]/20 hover:shadow-md">
                            <span class="text-xs font-bold text-[#1A685B]">{{ $loc->region }}</span>
                            <h3 class="font-display mt-1 text-lg font-bold text-[#1F1F1F] group-hover:text-[#1A685B]">
                                Detective Agency in {{ $loc->name }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-[#575C67]">{{ $loc->note }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if($biharLocations->isNotEmpty())
            <div>
                <h2 class="font-display text-2xl font-bold text-[#1F1F1F]">All Districts of Bihar (Patna HQ)</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @foreach($biharLocations as $loc)
                        <a href="{{ route('locations.show', $loc->slug) }}" class="group rounded-3xl border border-[#D8DDE1] bg-white p-5 shadow-2xs transition hover:-translate-y-0.5 hover:border-[#1A685B] hover:shadow-md">
                            <span class="text-xs font-bold text-[#1A685B]">{{ $loc->region }}</span>
                            <h3 class="font-display mt-1 text-base font-bold text-[#1F1F1F] group-hover:text-[#1A685B]">
                                Detective Agency in {{ $loc->name }}
                            </h3>
                            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-[#575C67]">{{ $loc->note }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if($otherLocations->isNotEmpty())
            <div>
                <h2 class="font-display text-2xl font-bold text-[#1F1F1F]">Other Regional Branches</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @foreach($otherLocations as $loc)
                        <a href="{{ route('locations.show', $loc->slug) }}" class="group rounded-3xl border border-[#D8DDE1] bg-white p-5 shadow-2xs transition hover:-translate-y-0.5 hover:border-[#1A685B] hover:shadow-md">
                            <span class="text-xs font-bold text-[#1A685B]">{{ $loc->state }}</span>
                            <h3 class="font-display mt-1 text-base font-bold text-[#1F1F1F] group-hover:text-[#1A685B]">
                                Detective Agency in {{ $loc->name }}
                            </h3>
                            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-[#575C67]">{{ $loc->note }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
