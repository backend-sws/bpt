<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
        <div class="max-w-2xl">
            <span class="font-script block text-3xl font-bold text-[#1A685B]">Client Feedback</span>
            <h2 class="font-display mt-1 text-2xl font-bold tracking-tight text-[#1F1F1F] sm:text-4xl">
                Client Testimonials &amp; Proven Confidentiality
            </h2>
            <p class="mt-2.5 text-sm leading-relaxed text-[#575C67] sm:text-base">
                Read what families, individuals, and corporate clients across Patna, Ranchi, Bihar, and Jharkhand say about our discreet investigation services.
            </p>
        </div>

        <div class="inline-flex shrink-0 items-center gap-3 self-start rounded-2xl border border-[#D8DDE1] bg-[#F9FDF7] px-4 py-3 shadow-2xs md:self-auto">
            <div role="img" class="flex items-center gap-0.5 text-[#FFAC00]" aria-label="5 out of 5 stars">
                @for($star = 0; $star < 5; $star++)
                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                @endfor
            </div>
            <div class="text-xs leading-tight">
                <strong class="font-display block text-sm font-extrabold text-[#122F2A]">4.9 / 5 Trust Rating</strong>
                <span class="text-[#575C67]">1,800+ Confidential Clients</span>
            </div>
        </div>
    </div>

    @php
        $testimonials = [
            [
                'quote' => 'We engaged Bihar Private Detective Agency for a pre-matrimonial verification in Boring Road, Patna. Within 4 days they delivered complete background facts, workplace proof, and family details discreetly without alerting anyone.',
                'client' => 'A. Verma',
                'location' => 'Patna, Bihar',
                'service' => 'Pre-Matrimonial Investigation',
            ],
            [
                'quote' => 'Their Ranchi surveillance team handled a sensitive personal loyalty case with 100% secrecy. We received timestamped photographs and clear daily logs that gave our family the peace and clarity we needed.',
                'client' => 'S. Choudhary',
                'location' => 'Ranchi, Jharkhand',
                'service' => 'Personal Surveillance Check',
            ],
            [
                'quote' => 'For corporate due diligence and employee background verification across our Bihar & Jharkhand branches, their team delivered fast, factual reports that saved our company from major financial risk.',
                'client' => 'R. K. Enterprises',
                'location' => 'Patna & Jamshedpur',
                'service' => 'Corporate Investigation',
            ],
        ];
    @endphp

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($testimonials as $review)
            <article class="flex flex-col justify-between rounded-3xl border border-[#D8DDE1] bg-[#F9FDF7] p-6 shadow-2xs transition hover:-translate-y-0.5 hover:border-[#1A685B]/40 hover:shadow-md">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <div role="img" class="flex items-center gap-0.5 text-[#FFAC00]" aria-label="5 stars">
                            @for($star = 0; $star < 5; $star++)
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                        <span class="rounded-full bg-[#1A685B]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#1A685B]">
                            Verified Case
                        </span>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-[#1F1F1F]">
                        &ldquo;{{ $review['quote'] }}&rdquo;
                    </p>
                </div>

                <div class="mt-6 border-t border-[#D8DDE1]/70 pt-4">
                    <p class="font-display text-sm font-bold text-[#122F2A]">{{ $review['client'] }} &middot; <span class="font-semibold text-[#575C67]">{{ $review['location'] }}</span></p>
                    <p class="mt-0.5 text-xs font-semibold text-[#1A685B]">{{ $review['service'] }} &middot; Identity Protected</p>
                </div>
            </article>
        @endforeach
    </div>
</div>
