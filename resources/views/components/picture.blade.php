@props([
    'src',
    'alt',
    'class' => '',
    'sizes' => '(max-width: 768px) 100vw, 50vw',
    'lcp' => false,
])

@php
    $meta = \App\Support\MediaAsset::resolve($src);
    $imgAttributes = $attributes->merge([
        'src' => $meta['src'],
        'alt' => $alt,
        'class' => $class,
        'width' => $meta['width'],
        'height' => $meta['height'],
        'decoding' => $lcp ? 'sync' : 'async',
    ]);
@endphp

@if($meta['webp_srcset'])
    <picture class="contents">
        <source type="image/webp" srcset="{{ $meta['webp_srcset'] }}" sizes="{{ $sizes }}">
        <img
            {{ $imgAttributes }}
            @if($lcp)
                fetchpriority="high"
            @else
                loading="lazy"
            @endif
        >
    </picture>
@else
    <img
        {{ $imgAttributes }}
        @if($lcp)
            fetchpriority="high"
        @else
            loading="lazy"
        @endif
    >
@endif
