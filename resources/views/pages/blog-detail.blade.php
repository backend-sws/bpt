@extends('layouts.public')
@section('lcp_image', $post->imageUrl())

@section('meta_title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->excerpt)
@if(!empty($post->meta_keywords))
    @section('meta_keywords', $post->meta_keywords)
@endif
@section('canonical', url('/blog/' . $post->slug))

@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Article',
                'headline' => $post->title,
                'description' => $post->meta_description ?: $post->excerpt,
                'image' => $post->imageUrl(),
                'author' => ['@type' => 'Person', 'name' => $post->author_name],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => $settings['site_name'] ?: 'Bihar Private Detective Agency',
                ],
                'datePublished' => ($post->published_at ?? $post->created_at)?->toAtomString(),
                'dateModified' => $post->updated_at?->toAtomString(),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blogs', 'item' => url('/blog')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => url('/blog/' . $post->slug)],
                ],
            ],
        ],
    ];
@endphp

@push('schema')
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section class="relative overflow-hidden bg-[#122F2A] py-16 text-white">
        <x-picture :src="$post->imageUrl()" :alt="$post->title" class="absolute inset-0 h-full w-full object-cover opacity-45" sizes="100vw" :lcp="true" />
        <div class="absolute inset-0 bg-[#122F2A]/85" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs font-semibold text-emerald-100">
                <a href="{{ route('landing') }}" class="hover:text-[#FFAC00]">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-[#FFAC00]">Blogs</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $post->category }}</span>
            </nav>

            <span class="inline-block rounded-full bg-[#FFAC00] px-3.5 py-1 text-xs font-bold text-[#1F1F1F]">{{ $post->category }}</span>
            <h1 class="font-display mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ $post->title }}</h1>
            <p class="mt-3 text-sm text-emerald-100/90">
                By {{ $post->author_name }} &middot; Published {{ $post->published_at?->format('M d, Y') }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <article class="space-y-6 lg:col-span-7">
                <div class="overflow-hidden rounded-3xl shadow-md">
                    <x-picture :src="$post->imageUrl()" :alt="$post->title" class="h-72 w-full object-cover sm:h-96" sizes="(max-width: 1024px) 100vw, 58vw" />
                </div>

                <p class="rounded-2xl border border-[#D8DDE1] bg-[#F9FDF7] p-5 text-base font-semibold text-[#1F1F1F]">
                    {{ $post->excerpt }}
                </p>

                <div class="rich-content text-base leading-relaxed text-[#575C67]">
                    {!! \App\Support\RichText::render($post->content) !!}
                </div>
            </article>

            <aside class="space-y-8 lg:col-span-5" id="lead-form">
                @include('partials.lead-form')

                @if($recentPosts->isNotEmpty())
                    <div class="rounded-3xl border border-[#D8DDE1] bg-[#F9FDF7] p-6">
                        <h2 class="font-display text-base font-bold text-[#1F1F1F]">More Detective Guides</h2>
                        <ul class="mt-4 space-y-3 text-sm">
                            @foreach($recentPosts as $recent)
                                <li>
                                    <a href="{{ route('blog.show', $recent->slug) }}" class="font-semibold text-[#1A685B] hover:underline">
                                        {{ $recent->title }} &rarr;
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection
