@extends('admin.layouts.app')

@section('title', $service->exists ? 'Edit Service: ' . $service->title : 'Add Service Page')
@section('heading', $service->exists ? 'Edit Service: ' . $service->title : 'Add Service Page')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.services.index') }}" class="text-sm font-semibold text-[#1A685B] hover:underline">&larr; Back to Services</a>
    </div>

    <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        @csrf
        @if($service->exists) @method('PUT') @endif

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700">Service Name *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $service->title) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="slug" class="block text-sm font-semibold text-slate-700">URL Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $service->slug) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-slate-700">Category *</label>
                <input type="text" id="category" name="category" value="{{ old('category', $service->category) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="sort_order" class="block text-sm font-semibold text-slate-700">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label for="headline" class="block text-sm font-semibold text-slate-700">H1 Headline *</label>
                <input type="text" id="headline" name="headline" value="{{ old('headline', $service->headline) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label for="image_file" class="block text-sm font-semibold text-slate-700">Upload Image (or keep path below)</label>
                <input type="file" id="image_file" name="image_file" accept="image/*" class="mt-1.5 block w-full text-xs text-slate-600">
                <input type="text" name="image_path" value="{{ old('image_path', $service->image_path) }}" class="mt-2 block min-h-[40px] w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
            </div>

            <div class="sm:col-span-2">
                <label for="short_desc" class="block text-sm font-semibold text-slate-700">Short Summary *</label>
                <textarea id="short_desc" name="short_desc" rows="2" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('short_desc', $service->short_desc) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="overview" class="mb-2 block text-sm font-semibold text-slate-700">Full Service Overview (Rich CKEditor) *</label>
                <textarea id="overview" name="overview" data-ckeditor rows="10" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('overview', \App\Support\RichText::render($service->overview)) }}</textarea>
            </div>

            <div>
                <label for="highlights_text" class="block text-sm font-semibold text-slate-700">Key Highlights (one per line)</label>
                <textarea id="highlights_text" name="highlights_text" rows="4" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('highlights_text', implode("\n", $service->highlights ?? [])) }}</textarea>
            </div>

            <div>
                <label for="cases_text" class="block text-sm font-semibold text-slate-700">Cases Covered (one per line)</label>
                <textarea id="cases_text" name="cases_text" rows="4" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('cases_text', implode("\n", $service->cases ?? [])) }}</textarea>
            </div>

            <div class="sm:col-span-2 border-t border-slate-200 pt-4">
                <h2 class="text-base font-extrabold text-slate-950">SEO Meta Tags</h2>
            </div>

            <div class="sm:col-span-2">
                <label for="meta_title" class="block text-sm font-semibold text-slate-700">Meta Title</label>
                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $service->meta_title) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label for="meta_description" class="block text-sm font-semibold text-slate-700">Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('meta_description', $service->meta_description) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="meta_keywords" class="block text-sm font-semibold text-slate-700">Meta Keywords</label>
                <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $service->meta_keywords) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published)) class="h-4 w-4 rounded border-slate-300 text-[#1A685B]">
                    <span>Publish this service page &amp; include in sitemap.xml</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex min-h-[46px] items-center justify-center rounded-xl bg-[#1A685B] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#122F2A]">
                {{ $service->exists ? 'Update Service Page' : 'Create Service Page' }}
            </button>
        </div>
    </form>
@endsection
