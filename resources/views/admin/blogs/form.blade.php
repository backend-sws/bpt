@extends('admin.layouts.app')

@section('title', $post->exists ? 'Edit Blog Post' : 'Write New Blog Post')
@section('heading', $post->exists ? 'Edit Blog Post' : 'Write New Blog Post')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.blogs.index') }}" class="text-sm font-semibold text-[#1A685B] hover:underline">&larr; Back to Blogs</a>
    </div>

    <form action="{{ $post->exists ? route('admin.blogs.update', $post) : route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        @csrf
        @if($post->exists) @method('PUT') @endif

        <div class="grid gap-6 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="title" class="block text-sm font-semibold text-slate-700">Article Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="slug" class="block text-sm font-semibold text-slate-700">URL Slug (auto-generated if blank)</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-slate-700">Category *</label>
                <input type="text" id="category" name="category" value="{{ old('category', $post->category) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="author_name" class="block text-sm font-semibold text-slate-700">Author Name *</label>
                <input type="text" id="author_name" name="author_name" value="{{ old('author_name', $post->author_name) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div>
                <label for="featured_image_file" class="block text-sm font-semibold text-slate-700">Upload Cover Image (or choose path below)</label>
                <input type="file" id="featured_image_file" name="featured_image_file" accept="image/*" class="mt-1.5 block w-full text-xs text-slate-600">
                <input type="text" name="featured_image" value="{{ old('featured_image', $post->featured_image) }}" placeholder="/images/spy-magnifying-clue.jpg" class="mt-2 block min-h-[40px] w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs">
            </div>

            <div class="sm:col-span-2">
                <label for="excerpt" class="block text-sm font-semibold text-slate-700">Short Excerpt *</label>
                <textarea id="excerpt" name="excerpt" rows="2" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="content" class="mb-2 block text-sm font-semibold text-slate-700">Article Content (Rich CKEditor) *</label>
                <textarea id="content" name="content" data-ckeditor rows="12" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('content', \App\Support\RichText::render($post->content)) }}</textarea>
            </div>

            <div class="sm:col-span-2 border-t border-slate-200 pt-4">
                <h2 class="text-base font-extrabold text-slate-950">SEO Meta Tags</h2>
            </div>

            <div class="sm:col-span-2">
                <label for="meta_title" class="block text-sm font-semibold text-slate-700">SEO Meta Title</label>
                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label for="meta_description" class="block text-sm font-semibold text-slate-700">SEO Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('meta_description', $post->meta_description) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="meta_keywords" class="block text-sm font-semibold text-slate-700">Meta Keywords</label>
                <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $post->meta_keywords) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published)) class="h-4 w-4 rounded border-slate-300 text-[#1A685B]">
                    <span>Publish blog post &amp; include in sitemap.xml</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex min-h-[46px] items-center justify-center rounded-xl bg-[#1A685B] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#122F2A]">
                {{ $post->exists ? 'Update Blog Post' : 'Publish Blog Post' }}
            </button>
        </div>
    </form>
@endsection
