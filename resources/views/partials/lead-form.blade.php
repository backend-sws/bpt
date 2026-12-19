@php
    $servicesList = \App\Models\Service::query()->where('is_published', true)->orderBy('sort_order')->get();
    $preselectedService = $defaultService ?? '';
    $preselectedCity = $defaultCity ?? '';
@endphp

<div class="rounded-3xl border border-[#D8DDE1] bg-white p-5 text-[#1F1F1F] shadow-xl sm:p-7">
    @if(session('lead_success'))
        <div role="status" class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('lead_success') }}
        </div>
    @endif

    <div id="lead-ajax-status" role="status" aria-live="polite" class="mb-4 hidden rounded-2xl px-4 py-3 text-sm font-medium"></div>

    <form id="conversion-lead-form" action="{{ route('leads.store') }}" method="POST" class="space-y-3.5" aria-labelledby="lead-form-heading">
        @csrf
        <div class="border-b border-[#D8DDE1]/70 pb-3">
            <span class="font-script block text-2xl font-bold text-[#1A685B]">100% Private Consultation</span>
            <h2 id="lead-form-heading" class="font-display text-lg font-bold text-[#1F1F1F] sm:text-xl">
                Start Your Confidential Inquiry
            </h2>
            <p class="mt-0.5 text-xs text-[#575C67]">Non-disclosure guaranteed. Rapid response from Patna &amp; Ranchi team.</p>
        </div>

        <div class="hidden" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div class="grid gap-3.5 sm:grid-cols-2">
            <div>
                <label for="lead-name" class="block text-xs font-bold text-[#1F1F1F] sm:text-sm">
                    Your Name <span aria-hidden="true" class="text-rose-600">*</span>
                </label>
                <input
                    type="text"
                    id="lead-name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    placeholder="Enter your name"
                    class="mt-1 block min-h-[46px] w-full rounded-xl border border-[#D8DDE1] bg-[#F9FDF7] px-3.5 py-2 text-[#1F1F1F] placeholder-slate-400 focus:border-[#1A685B] focus:bg-white focus:outline-none"
                >
            </div>

            <div>
                <label for="lead-phone" class="block text-xs font-bold text-[#1F1F1F] sm:text-sm">
                    Phone / WhatsApp <span aria-hidden="true" class="text-rose-600">*</span>
                </label>
                <input
                    type="tel"
                    id="lead-phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    required
                    autocomplete="tel"
                    inputmode="tel"
                    placeholder="+91 94713 89136"
                    class="mt-1 block min-h-[46px] w-full rounded-xl border border-[#D8DDE1] bg-[#F9FDF7] px-3.5 py-2 text-[#1F1F1F] placeholder-slate-400 focus:border-[#1A685B] focus:bg-white focus:outline-none"
                >
            </div>
        </div>

        <div class="grid gap-3.5 sm:grid-cols-2">
            <div>
                <label for="lead-email" class="block text-xs font-bold text-[#1F1F1F] sm:text-sm">
                    Email Address <span aria-hidden="true" class="text-rose-600">*</span>
                </label>
                <input
                    type="email"
                    id="lead-email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                    placeholder="you@example.com"
                    class="mt-1 block min-h-[46px] w-full rounded-xl border border-[#D8DDE1] bg-[#F9FDF7] px-3.5 py-2 text-[#1F1F1F] placeholder-slate-400 focus:border-[#1A685B] focus:bg-white focus:outline-none"
                >
            </div>

            <div>
                <label for="lead-company" class="block text-xs font-bold text-[#1F1F1F] sm:text-sm">
                    City (Patna / Ranchi / District)
                </label>
                <input
                    type="text"
                    id="lead-company"
                    name="company"
                    autocomplete="address-level2"
                    value="{{ old('company', $preselectedCity) }}"
                    placeholder="Patna, Ranchi, Gaya..."
                    class="mt-1 block min-h-[46px] w-full rounded-xl border border-[#D8DDE1] bg-[#F9FDF7] px-3.5 py-2 text-[#1F1F1F] placeholder-slate-400 focus:border-[#1A685B] focus:bg-white focus:outline-none"
                >
            </div>
        </div>

        <div>
            <label for="lead-service" class="block text-xs font-bold text-[#1F1F1F] sm:text-sm">
                Investigation Service Needed
            </label>
            <select
                id="lead-service"
                name="service_interest"
                class="mt-1 block min-h-[46px] w-full rounded-xl border border-[#D8DDE1] bg-[#F9FDF7] px-3.5 py-2 text-[#1F1F1F] focus:border-[#1A685B] focus:bg-white focus:outline-none"
            >
                @foreach($servicesList as $svc)
                    <option value="{{ $svc->title }}" @selected(old('service_interest', $preselectedService) === $svc->title)>
                        {{ $svc->title }}
                    </option>
                @endforeach
                <option value="Other Investigation">Other Confidential Inquiry</option>
            </select>
        </div>

        <div>
            <label for="lead-message" class="block text-xs font-bold text-[#1F1F1F] sm:text-sm">
                Brief Case Details (Private)
            </label>
            <textarea
                id="lead-message"
                name="message"
                rows="2"
                placeholder="Share brief context and preferred time to call..."
                class="mt-1 block w-full rounded-xl border border-[#D8DDE1] bg-[#F9FDF7] px-3.5 py-2 text-[#1F1F1F] placeholder-slate-400 focus:border-[#1A685B] focus:bg-white focus:outline-none"
            >{{ old('message') }}</textarea>
        </div>

        <button
            type="submit"
            id="lead-submit-btn"
            class="font-display inline-flex min-h-[48px] w-full items-center justify-center rounded-full bg-[#1A685B] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#122F2A] disabled:cursor-not-allowed disabled:opacity-60 sm:text-base"
        >
            Submit Confidential Inquiry &rarr;
        </button>
    </form>
</div>
