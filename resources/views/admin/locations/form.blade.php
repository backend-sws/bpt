@extends('admin.layouts.app')

@section('title', $location->exists ? 'Edit Location: ' . $location->name : 'Add Location Page')
@section('heading', $location->exists ? 'Edit Location: ' . $location->name : 'Add Location Page')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.locations.index') }}" class="text-sm font-semibold text-[#1A685B] hover:underline">&larr; Back to Locations</a>
    </div>

    <form action="{{ $location->exists ? route('admin.locations.update', $location) : route('admin.locations.store') }}" method="POST" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        @csrf
        @if($location->exists) @method('PUT') @endif

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">City / District Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $location->name) }}" required placeholder="e.g. Jamshedpur" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="slug" class="block text-sm font-semibold text-slate-700">URL Slug (auto-generated if blank)</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $location->slug) }}" placeholder="e.g. jamshedpur" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-500">Live URL: <code>/detective-agency-in-{slug}</code></p>
            </div>

            <div>
                <label for="state" class="block text-sm font-semibold text-slate-700">State *</label>
                <input type="text" id="state" name="state" value="{{ old('state', $location->state) }}" required placeholder="Bihar / Jharkhand" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="region" class="block text-sm font-semibold text-slate-700">Region / Division</label>
                <input type="text" id="region" name="region" value="{{ old('region', $location->region) }}" placeholder="e.g. Magadh Division, Bihar" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label for="headline" class="block text-sm font-semibold text-slate-700">Page H1 Headline</label>
                <input type="text" id="headline" name="headline" value="{{ old('headline', $location->headline) }}" placeholder="Best Private Detective Agency in..." class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label for="localities" class="block text-sm font-semibold text-slate-700">Neighborhoods / Localities Covered (great for local SEO)</label>
                <input type="text" id="localities" name="localities" value="{{ old('localities', $location->localities) }}" placeholder="Boring Road, Kankarbagh, Bailey Road, Fraser Road..." class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label for="note" class="block text-sm font-semibold text-slate-700">Short Summary / Hero Description *</label>
                <textarea id="note" name="note" rows="2" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('note', $location->note) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="content" class="mb-2 block text-sm font-semibold text-slate-700">Detailed Location SEO Content (Rich CKEditor)</label>
                <textarea id="content" name="content" data-ckeditor rows="10" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('content', \App\Support\RichText::render($location->content)) }}</textarea>
            </div>

            <div class="sm:col-span-2 border-t border-slate-200 pt-4">
                <h2 class="text-base font-extrabold text-slate-950">SEO Meta Tags</h2>
            </div>

            <div class="sm:col-span-2">
                <label for="meta_title" class="block text-sm font-semibold text-slate-700">Meta Title</label>
                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $location->meta_title) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label for="meta_description" class="block text-sm font-semibold text-slate-700">Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('meta_description', $location->meta_description) }}</textarea>
            </div>

            <div>
                <label for="meta_keywords" class="block text-sm font-semibold text-slate-700">Meta Keywords</label>
                <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $location->meta_keywords) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-semibold text-slate-700">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $location->sort_order) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $location->is_published)) class="h-4 w-4 rounded border-slate-300 text-[#1A685B]">
                    <span>Publish this location page &amp; include in sitemap.xml</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex min-h-[46px] items-center justify-center rounded-xl bg-[#1A685B] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#122F2A]">
                {{ $location->exists ? 'Update Location Page' : 'Create Location Page' }}
            </button>
        </div>
    </form>
@endsection
