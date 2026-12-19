<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::allCached(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'contact_email' => ['required', 'email', 'max:160'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'google_map_embed_url' => ['nullable', 'url', 'max:1000'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],

            'meta_title' => ['required', 'string', 'max:160'],
            'meta_description' => ['required', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:400'],
            'robots_index' => ['nullable', 'in:0,1'],
            'google_analytics_id' => ['nullable', 'string', 'max:60'],
            'google_site_verification' => ['nullable', 'string', 'max:120'],

            'hero_badge' => ['nullable', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_subtitle' => ['required', 'string', 'max:500'],
            'hero_cta_text' => ['required', 'string', 'max:80'],
            'hero_secondary_cta_text' => ['nullable', 'string', 'max:80'],

            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,svg,webp,jpg,jpeg', 'max:1024'],
            'og_image' => ['nullable', 'image', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
            'remove_og_image' => ['nullable', 'boolean'],
        ]);

        $defaults = SiteSetting::defaults();

        foreach ($defaults as $key => $config) {
            if (in_array($key, ['logo_path', 'favicon_path', 'og_image_path'], true)) {
                continue;
            }

            if ($key === 'robots_index') {
                SiteSetting::setValue($key, $request->input('robots_index', '0') === '1' ? '1' : '0', $config['group']);
                continue;
            }

            if (array_key_exists($key, $validated)) {
                SiteSetting::setValue($key, $validated[$key] ?? '', $config['group']);
            }
        }

        $this->handleUpload($request, 'logo', 'logo_path', 'general', 'remove_logo');
        $this->handleUpload($request, 'favicon', 'favicon_path', 'general', 'remove_favicon');
        $this->handleUpload($request, 'og_image', 'og_image_path', 'seo', 'remove_og_image');

        SiteSetting::clearCache();

        return back()->with('success', 'Website & SEO settings saved.');
    }

    private function handleUpload(
        Request $request,
        string $inputName,
        string $settingKey,
        string $group,
        string $removeKey
    ): void {
        $existingPath = SiteSetting::getValue($settingKey);

        if ($request->boolean($removeKey) && $existingPath) {
            Storage::disk('public')->delete($existingPath);
            SiteSetting::setValue($settingKey, null, $group);
            $existingPath = null;
        }

        if ($request->hasFile($inputName)) {
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }

            $storedPath = $request->file($inputName)->store('branding', 'public');
            SiteSetting::setValue($settingKey, $storedPath, $group);
        }
    }
}
