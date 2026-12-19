@extends('layouts.public')
@section('lcp_image', asset('images/spy-forensics-desk.jpg'))

@section('meta_title', 'Investigation Blogs & Detective Guides | ' . ($settings['site_name'] ?: 'Bihar Private Detective Agency'))
@section('meta_description', 'Read expert guides on pre-matrimonial checks, cheating spouse surveillance, divorce evidence, and corporate verification in Patna, Bihar and Ranchi, Jharkhand.')
@section('canonical', url('/blog'))

@php
    $blogCollectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'Private Investigation Blogs & Case Guides',
        'url' => url('/blog'),
        'description' => 'Expert guides on pre-matrimonial checks, surveillance, divorce evidence, and corporate verification in Patna & Ranchi.',
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($blogCollectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white">
        <x-picture :src="asset('images/spy-forensics-desk.jpg')" alt="Private detective guides and blogs" class="absolute inset-0 h-full w-full object-cover opacity-50" sizes="100vw" :lcp="true" />
        <div class="absolute inset-0 bg-[#122F2A]/80" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-semibold text-emerald-100">
                <a href="{{ route('landing') }}" class="hover:text-[#FFAC00]">Home</a>
                <span class="mx-2">/</span>
                <span class="text-white">Blogs</span>
            </nav>
            <span class="font-script block text-3xl font-bold text-[#FFAC00]">Knowledge &amp; Field Insights</span>
            <h1 class="font-display mt-1 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Private Investigation Blogs &amp; Case Guides
            </h1>
            <p class="mt-3 max-w-2xl text-base text-emerald-50/90">
                Practical advice from our senior Patna and Ranchi investigators.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <article class="group flex flex-col overflow-hidden rounded-3xl border border-[#D8DDE1] bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="relative h-52 overflow-hidden bg-slate-100">
                        <x-picture :src="$post->imageUrl()" :alt="$post->title" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" sizes="(max-width: 768px) 100vw, 33vw" />
                        <span class="absolute top-4 left-4 rounded-full bg-[#1A685B] px-3 py-1 text-xs font-bold text-white">
                            {{ $post->category }}
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <p class="text-xs font-semibold text-[#575C67]">
                                By {{ $post->author_name }} &middot; {{ $post->published_at?->format('M d, Y') }}
                            </p>
                            <h2 class="font-display mt-2 text-xl font-bold text-[#1F1F1F]">
                                <a href="{{ route('blog.show', $post->slug) }}" class="group-hover:text-[#1A685B]">{{ $post->title }}</a>
                            </h2>
                            <p class="mt-2.5 text-sm leading-relaxed text-[#575C67]">{{ $post->excerpt }}</p>
                        </div>
                        <div class="mt-5 border-t border-[#D8DDE1]/60 pt-4">
                            <a href="{{ route('blog.show', $post->slug) }}" class="font-display text-sm font-bold text-[#1A685B] hover:underline">
                                Read Guide<span class="sr-only">: {{ $post->title }}</span> &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-[#575C67]">No blog posts published yet.</p>
            @endforelse
        </div>

        @if($posts->hasPages())
            <div class="mt-10">{{ $posts->links('vendor.pagination.tailwind') }}</div>
        @endif
    </section>
@endsection
