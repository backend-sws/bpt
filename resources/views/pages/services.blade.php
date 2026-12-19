@extends('layouts.public')
@section('lcp_image', asset('images/spy-hero-banner.jpg'))

@section('meta_title', 'Investigation Services in Patna & Ranchi | ' . ($settings['site_name'] ?: 'Bihar Private Detective Agency'))
@section('meta_description', 'Explore confidential personal, pre-matrimonial, cheating spouse, divorce, surveillance, loyalty test, background check, undercover, and corporate detective services in Patna, Bihar & Ranchi, Jharkhand.')
@section('canonical', url('/services'))

@php
    $servicesSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Private Investigation Services in Patna & Ranchi',
        'url' => url('/services'),
        'description' => 'Personal, matrimonial, surveillance, loyalty test, divorce, and corporate detective services in Patna, Bihar and Ranchi, Jharkhand.',
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($servicesSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white">
        <x-picture :src="asset('images/spy-hero-banner.jpg')" alt="Investigation services in Patna and Ranchi" class="absolute inset-0 h-full w-full object-cover opacity-50" sizes="100vw" :lcp="true" />
        <div class="absolute inset-0 bg-[#122F2A]/80" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-semibold text-emerald-100">
                <a href="{{ route('landing') }}" class="hover:text-[#FFAC00]">Home</a>
                <span class="mx-2">/</span>
                <span class="text-white">Services</span>
            </nav>
            <span class="font-script block text-3xl font-bold text-[#FFAC00]">What We Investigate</span>
            <h1 class="font-display mt-1 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Private Investigation Services in Patna &amp; Ranchi
            </h1>
            <p class="mt-3 max-w-2xl text-base text-emerald-50/90">
                Confidential, legally compliant, and evidence-based detective solutions for personal, matrimonial, and corporate cases across Bihar &amp; Jharkhand.
            </p>
        </div>
    </section>

    <section class="bg-[#F9FDF7] py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $svc)
                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-[#D8DDE1]/80 bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="relative h-52 overflow-hidden bg-slate-100">
                            <x-picture :src="$svc->imageUrl()" :alt="$svc->title" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw" />
                            <span class="absolute top-4 left-4 rounded-full bg-[#1A685B] px-3.5 py-1 text-xs font-bold text-white">
                                {{ $svc->category }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <h2 class="font-display text-xl font-bold text-[#1F1F1F]">
                                    <a href="{{ url('/' . $svc->slug) }}" class="group-hover:text-[#1A685B]">{{ $svc->title }}</a>
                                </h2>
                                <p class="mt-2 text-sm leading-relaxed text-[#575C67]">{{ $svc->short_desc }}</p>
                                @if(!empty($svc->cases))
                                    <ul class="mt-4 space-y-1.5 text-xs text-[#575C67]">
                                        @foreach(array_slice($svc->cases, 0, 3) as $case)
                                            <li class="flex items-start gap-2">
                                                <span class="font-bold text-[#1A685B]" aria-hidden="true">✓</span>
                                                <span>{{ $case }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                            <div class="mt-6 border-t border-[#D8DDE1]/60 pt-4">
                                <a href="{{ url('/' . $svc->slug) }}" class="font-display inline-flex items-center gap-2 text-sm font-bold text-[#1A685B] hover:text-[#122F2A]">
                                    <span>Explore {{ $svc->title }}</span>
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#FFAC00] text-xs text-[#1F1F1F]" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
