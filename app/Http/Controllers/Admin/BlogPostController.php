<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');
        $status = (string) $request->query('status', '');
        $perPage = in_array((int) $request->query('per_page', 10), [10, 15, 25, 50], true)
            ? (int) $request->query('per_page', 10)
            : 10;

        $posts = BlogPost::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('author_name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status !== '', fn ($query) => $query->where('is_published', $status === '1'))
            ->latest('published_at')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $categories = BlogPost::query()->distinct()->orderBy('category')->pluck('category');

        return view('admin.blogs.index', [
            'settings' => SiteSetting::allCached(),
            'posts' => $posts,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'perPage' => $perPage,
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', [
            'settings' => SiteSetting::allCached(),
            'post' => new BlogPost([
                'author_name' => 'Senior Investigation Desk',
                'category' => 'Investigation Guide',
                'is_published' => true,
                'featured_image' => '/images/spy-magnifying-clue.jpg',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);

        BlogPost::query()->create($validated);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blog): View
    {
        return view('admin.blogs.form', [
            'settings' => SiteSetting::allCached(),
            'post' => $blog,
        ]);
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $validated = $this->validatePost($request, $blog);

        $blog->update($validated);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        if ($blog->featured_image && ! str_starts_with($blog->featured_image, '/') && ! str_starts_with($blog->featured_image, 'http')) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePost(Request $request, ?BlogPost $post = null): array
    {
        $slugInput = Str::slug((string) ($request->input('slug') ?: $request->input('title')));
        $request->merge(['slug' => $slugInput]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:220', 'alpha_dash', Rule::unique('blog_posts', 'slug')->ignore($post?->id)],
            'category' => ['required', 'string', 'max:80'],
            'author_name' => ['required', 'string', 'max:120'],
            'excerpt' => ['required', 'string', 'max:600'],
            'content' => ['required', 'string', 'max:50000'],
            'featured_image' => ['nullable', 'string', 'max:255'],
            'featured_image_file' => ['nullable', 'image', 'max:3072'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:350'],
            'meta_keywords' => ['nullable', 'string', 'max:400'],
        ]);

        if ($request->hasFile('featured_image_file')) {
            if ($post?->featured_image && ! str_starts_with($post->featured_image, '/') && ! str_starts_with($post->featured_image, 'http')) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image_file')->store('blogs', 'public');
        }

        unset($validated['featured_image_file']);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published']
            ? ($post?->published_at ?? now())
            : $post?->published_at;

        return $validated;
    }
}
