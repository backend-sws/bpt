@extends('layouts.public')
@section('lcp_image', asset('images/faq-investigator.jpg'))

@section('meta_title', 'Contact Us | ' . ($settings['site_name'] ?: 'Bihar Private Detective Agency') . ' - Patna & Ranchi')
@section('meta_description', 'Contact Bihar Private Detective Agency in Patna (Mithapur) & Ranchi Desk. Call +91 9471389136 or email support@biharprivatedetective.in for a 100% confidential consultation.')
@section('canonical', url('/contact'))

@php
    $contactSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ContactPage',
        'name' => 'Contact ' . ($settings['site_name'] ?: 'Bihar Private Detective Agency'),
        'url' => url('/contact'),
        'description' => '24/7 confidential consultation desk for Patna Head Office and Ranchi Desk.',
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($contactSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@php
    $rawPhone = $settings['contact_phone'] ?: '+91 9471389136';
    $telHref = 'tel:' . preg_replace('/[^+\d]/', '', $rawPhone);
    $waNumber = preg_replace('/\D/', '', $settings['whatsapp_number'] ?: $rawPhone);
    if (strlen($waNumber) === 10) {
        $waNumber = '91' . $waNumber;
    }
    $waHref = 'https://wa.me/' . $waNumber;
@endphp

@section('content')
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white">
        <x-picture :src="asset('images/faq-investigator.jpg')" alt="Contact Bihar Private Detective Agency" class="absolute inset-0 h-full w-full object-cover opacity-25" sizes="100vw" :lcp="true" />
        <div class="absolute inset-0 bg-[#122F2A]/85" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-semibold text-emerald-100">
                <a href="{{ route('landing') }}" class="hover:text-[#FFAC00]">Home</a>
                <span class="mx-2">/</span>
                <span class="text-white">Contact Us</span>
            </nav>
            <span class="font-script block text-3xl font-bold text-[#FFAC00]">Speak With Us Confidentially</span>
            <h1 class="font-display mt-1 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Contact {{ $settings['site_name'] ?: 'Bihar Private Detective Agency' }}
            </h1>
            <p class="mt-3 max-w-2xl text-base text-emerald-50/90">
                Direct confidential consultation desk for Patna, Ranchi, Bihar &amp; Jharkhand. 100% privacy guaranteed.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-5">
                <div class="overflow-hidden rounded-3xl border border-[#D8DDE1] bg-white shadow-sm">
                    <x-picture :src="asset('images/about-office.jpg')" alt="Patna Head Office consultation room" class="h-48 w-full object-cover" sizes="(max-width: 1024px) 100vw, 42vw" />
                    <div class="p-6">
                        <h2 class="font-display text-xl font-bold text-[#1F1F1F]">Patna Head Office &amp; Ranchi Desk</h2>
                        <dl class="mt-4 space-y-4 text-sm text-[#575C67]">
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-wider text-[#1A685B]">Patna Office Address</dt>
                                <dd class="mt-1 font-semibold text-[#1F1F1F]">{{ $settings['address'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-wider text-[#1A685B]">24/7 Confidential Helpline</dt>
                                <dd class="mt-1">
                                    <a href="{{ $telHref }}" class="font-display text-lg font-extrabold text-[#1F1F1F] hover:text-[#1A685B]">{{ $rawPhone }}</a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-wider text-[#1A685B]">Email</dt>
                                <dd class="mt-1">
                                    <a href="mailto:{{ $settings['contact_email'] }}" class="font-semibold text-[#1A685B] hover:underline">{{ $settings['contact_email'] }}</a>
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer" class="font-display inline-flex min-h-[44px] items-center justify-center rounded-full bg-[#1A685B] px-5 py-2 text-sm font-bold text-white hover:bg-[#122F2A]">
                                Chat on WhatsApp
                            </a>
                            <a href="{{ $telHref }}" class="font-display inline-flex min-h-[44px] items-center justify-center rounded-full bg-[#FFAC00] px-5 py-2 text-sm font-bold text-[#1F1F1F] hover:bg-[#e59b00]">
                                Call Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7" id="lead-form">
                @include('partials.lead-form')
            </div>
        </div>
    </section>
@endsection
