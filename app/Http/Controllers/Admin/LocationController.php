<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $state = (string) $request->query('state', '');
        $status = (string) $request->query('status', '');
        $perPage = in_array((int) $request->query('per_page', 15), [10, 15, 25, 50], true)
            ? (int) $request->query('per_page', 15)
            : 15;

        $locations = Location::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('region', 'like', "%{$search}%")
                        ->orWhere('localities', 'like', "%{$search}%");
                });
            })
            ->when($state !== '', fn ($query) => $query->where('state', $state))
            ->when($status !== '', fn ($query) => $query->where('is_published', $status === '1'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        $states = Location::query()->distinct()->orderBy('state')->pluck('state');

        return view('admin.locations.index', [
            'settings' => SiteSetting::allCached(),
            'locations' => $locations,
            'states' => $states,
            'search' => $search,
            'state' => $state,
            'status' => $status,
            'perPage' => $perPage,
        ]);
    }

    public function create(): View
    {
        return view('admin.locations.form', [
            'settings' => SiteSetting::allCached(),
            'location' => new Location(['state' => 'Bihar', 'is_published' => true, 'sort_order' => 50]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLocation($request);

        Location::query()->create($validated);

        return redirect()->route('admin.locations.index')->with('success', 'Location page created successfully.');
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.form', [
            'settings' => SiteSetting::allCached(),
            'location' => $location,
        ]);
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $validated = $this->validateLocation($request, $location);

        $location->update($validated);

        return redirect()->route('admin.locations.index')->with('success', 'Location page updated successfully.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();

        return redirect()->route('admin.locations.index')->with('success', 'Location page deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateLocation(Request $request, ?Location $location = null): array
    {
        $slugInput = Str::slug((string) ($request->input('slug') ?: $request->input('name')));
        $request->merge(['slug' => $slugInput]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('locations', 'slug')->ignore($location?->id)],
            'state' => ['required', 'string', 'max:80'],
            'region' => ['nullable', 'string', 'max:120'],
            'localities' => ['nullable', 'string', 'max:1000'],
            'headline' => ['nullable', 'string', 'max:200'],
            'note' => ['required', 'string', 'max:1000'],
            'content' => ['nullable', 'string', 'max:30000'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:350'],
            'meta_keywords' => ['nullable', 'string', 'max:400'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
