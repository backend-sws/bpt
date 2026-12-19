<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');
        $status = (string) $request->query('status', '');
        $perPage = in_array((int) $request->query('per_page', 10), [10, 15, 25, 50], true)
            ? (int) $request->query('per_page', 10)
            : 10;

        $services = Service::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('headline', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status !== '', fn ($query) => $query->where('is_published', $status === '1'))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate($perPage)
            ->withQueryString();

        $categories = Service::query()->distinct()->orderBy('category')->pluck('category');

        return view('admin.services.index', [
            'settings' => SiteSetting::allCached(),
            'services' => $services,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'perPage' => $perPage,
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'settings' => SiteSetting::allCached(),
            'service' => new Service([
                'category' => 'Personal Investigation',
                'image_path' => '/images/spy-magnifying-clue.jpg',
                'is_published' => true,
                'sort_order' => 20,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);

        Service::query()->create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service page created successfully.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'settings' => SiteSetting::allCached(),
            'service' => $service,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request, $service);

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service page updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if ($service->image_path && ! str_starts_with($service->image_path, '/') && ! str_starts_with($service->image_path, 'http')) {
            Storage::disk('public')->delete($service->image_path);
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request, ?Service $service = null): array
    {
        $slugInput = Str::slug((string) ($request->input('slug') ?: $request->input('title')));
        $request->merge(['slug' => $slugInput]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:180', 'alpha_dash', Rule::unique('services', 'slug')->ignore($service?->id)],
            'headline' => ['required', 'string', 'max:220'],
            'category' => ['required', 'string', 'max:80'],
            'short_desc' => ['required', 'string', 'max:500'],
            'overview' => ['required', 'string', 'max:25000'],
            'highlights_text' => ['nullable', 'string', 'max:4000'],
            'cases_text' => ['nullable', 'string', 'max:4000'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:3072'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:350'],
            'meta_keywords' => ['nullable', 'string', 'max:400'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('image_file')) {
            if ($service?->image_path && ! str_starts_with($service->image_path, '/') && ! str_starts_with($service->image_path, 'http')) {
                Storage::disk('public')->delete($service->image_path);
            }
            $validated['image_path'] = $request->file('image_file')->store('services', 'public');
        }

        $validated['highlights'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['highlights_text'] ?? '')))));
        $validated['cases'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['cases_text'] ?? '')))));

        unset($validated['highlights_text'], $validated['cases_text'], $validated['image_file']);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
