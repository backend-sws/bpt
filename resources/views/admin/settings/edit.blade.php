@extends('admin.layouts.app')

@section('title', 'Website & SEO Settings')
@section('heading', 'Website & SEO Settings')

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- Brand & Contact Details -->
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-950">Brand, Logo &amp; Contact Information</h2>
            <p class="mt-1 text-sm text-slate-600">Controls your website logo, favicon, public contact email, phone, and social links.</p>

            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="site_name" class="block text-sm font-semibold text-slate-700">Website / Brand Name</label>
                    <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="tagline" class="block text-sm font-semibold text-slate-700">Tagline</label>
                    <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $settings['tagline']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="contact_email" class="block text-sm font-semibold text-slate-700">Public Contact Email</label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="contact_phone" class="block text-sm font-semibold text-slate-700">Contact Phone</label>
                    <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="whatsapp_number" class="block text-sm font-semibold text-slate-700">WhatsApp Number (with country code, e.g. 919471389136)</label>
                    <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" placeholder="919471389136" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="address" class="block text-sm font-semibold text-slate-700">Office Address</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $settings['address']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div class="sm:col-span-2">
                    <label for="google_map_embed_url" class="block text-sm font-semibold text-slate-700">Google Map Embed Iframe URL</label>
                    <input type="url" id="google_map_embed_url" name="google_map_embed_url" value="{{ old('google_map_embed_url', $settings['google_map_embed_url']) }}" placeholder="https://www.google.com/maps?q=Patna+Bihar&output=embed" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    <p class="mt-1 text-xs text-slate-500">Paste Google Maps embed iframe URL (or leave default for Mithapur, Patna HQ).</p>
                </div>

                <!-- Logo Upload -->
                <div>
                    <label for="logo" class="block text-sm font-semibold text-slate-700">Website Logo (PNG/JPG/WebP/SVG, max 2MB)</label>
                    <input type="file" id="logo" name="logo" accept="image/*" class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#F9FDF7] file:px-3.5 file:py-2 file:text-xs file:font-bold file:text-[#1A685B] hover:file:bg-[#1A685B] hover:file:text-white">
                    @if(!empty($settings['logo_path']))
                        <div class="mt-3 flex items-center gap-4">
                            <img src="{{ url('/media/' . ltrim($settings['logo_path'], '/')) }}" alt="Current logo" class="h-10 rounded border border-slate-200 bg-slate-50 p-1">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-rose-600">
                                <input type="checkbox" name="remove_logo" value="1"> Remove current logo
                            </label>
                        </div>
                    @endif
                </div>

                <!-- Favicon Upload -->
                <div>
                    <label for="favicon" class="block text-sm font-semibold text-slate-700">Favicon (PNG/ICO/SVG, max 1MB)</label>
                    <input type="file" id="favicon" name="favicon" accept=".png,.ico,.svg,.webp,.jpg,.jpeg" class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#F9FDF7] file:px-3.5 file:py-2 file:text-xs file:font-bold file:text-[#1A685B] hover:file:bg-[#1A685B] hover:file:text-white">
                    @if(!empty($settings['favicon_path']))
                        <div class="mt-3 flex items-center gap-4">
                            <img src="{{ url('/media/' . ltrim($settings['favicon_path'], '/')) }}" alt="Current favicon" class="h-8 w-8 rounded border border-slate-200 bg-slate-50 p-1">
                            <label class="inline-flex items-center gap-2 text-xs font-medium text-rose-600">
                                <input type="checkbox" name="remove_favicon" value="1"> Remove favicon
                            </label>
                        </div>
                    @endif
                </div>

                <div>
                    <label for="linkedin_url" class="block text-sm font-semibold text-slate-700">LinkedIn URL</label>
                    <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $settings['linkedin_url']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="twitter_url" class="block text-sm font-semibold text-slate-700">X / Twitter URL</label>
                    <input type="url" id="twitter_url" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>
            </div>
        </section>

        <!-- SEO & Analytics -->
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-950">SEO, Open Graph &amp; Indexing</h2>
            <p class="mt-1 text-sm text-slate-600">Optimize how your landing page appears in Google search results and social shares.</p>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="meta_title" class="block text-sm font-semibold text-slate-700">SEO Meta Title (recommended 50–60 chars)</label>
                    <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $settings['meta_title']) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="meta_description" class="block text-sm font-semibold text-slate-700">SEO Meta Description (recommended 140–160 chars)</label>
                    <textarea id="meta_description" name="meta_description" rows="3" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('meta_description', $settings['meta_description']) }}</textarea>
                </div>

                <div>
                    <label for="meta_keywords" class="block text-sm font-semibold text-slate-700">Meta Keywords (comma-separated)</label>
                    <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $settings['meta_keywords']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="og_image" class="block text-sm font-semibold text-slate-700">Open Graph Share Image (1200x630 recommended)</label>
                        <input type="file" id="og_image" name="og_image" accept="image/*" class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#F9FDF7] file:px-3.5 file:py-2 file:text-xs file:font-bold file:text-[#1A685B] hover:file:bg-[#1A685B] hover:file:text-white">
                        @if(!empty($settings['og_image_path']))
                            <div class="mt-3 flex items-center gap-4">
                                <img src="{{ url('/media/' . ltrim($settings['og_image_path'], '/')) }}" alt="Current OG image" class="h-12 rounded border border-slate-200 object-cover">
                                <label class="inline-flex items-center gap-2 text-xs font-medium text-rose-600">
                                    <input type="checkbox" name="remove_og_image" value="1"> Remove OG image
                                </label>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="robots_index" class="block text-sm font-semibold text-slate-700">Search Engine Indexing</label>
                        <select id="robots_index" name="robots_index" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm">
                            <option value="1" @selected(old('robots_index', $settings['robots_index']) === '1')>Allow Indexing (index, follow)</option>
                            <option value="0" @selected(old('robots_index', $settings['robots_index']) === '0')>Discourage Indexing (noindex, nofollow)</option>
                        </select>
                    </div>

                    <div>
                        <label for="google_analytics_id" class="block text-sm font-semibold text-slate-700">Google Analytics 4 Measurement ID</label>
                        <input type="text" id="google_analytics_id" name="google_analytics_id" value="{{ old('google_analytics_id', $settings['google_analytics_id']) }}" placeholder="G-XXXXXXXXXX" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>

                    <div>
                        <label for="google_site_verification" class="block text-sm font-semibold text-slate-700">Google Search Console Verification Code</label>
                        <input type="text" id="google_site_verification" name="google_site_verification" value="{{ old('google_site_verification', $settings['google_site_verification']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                </div>
            </div>
        </section>

        <!-- Landing Page Hero Copy -->
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-950">Landing Page Hero &amp; Conversion Copy</h2>
            <p class="mt-1 text-sm text-slate-600">Edit your primary headline and CTA copy directly without touching code.</p>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="hero_badge" class="block text-sm font-semibold text-slate-700">Hero Badge</label>
                    <input type="text" id="hero_badge" name="hero_badge" value="{{ old('hero_badge', $settings['hero_badge']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="hero_title" class="block text-sm font-semibold text-slate-700">Hero H1 Headline</label>
                    <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                </div>

                <div>
                    <label for="hero_subtitle" class="block text-sm font-semibold text-slate-700">Hero Subtitle</label>
                    <textarea id="hero_subtitle" name="hero_subtitle" rows="3" required class="mt-1.5 block w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="hero_cta_text" class="block text-sm font-semibold text-slate-700">Primary CTA Button Text</label>
                        <input type="text" id="hero_cta_text" name="hero_cta_text" value="{{ old('hero_cta_text', $settings['hero_cta_text']) }}" required class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>

                    <div>
                        <label for="hero_secondary_cta_text" class="block text-sm font-semibold text-slate-700">Secondary CTA Button Text</label>
                        <input type="text" id="hero_secondary_cta_text" name="hero_secondary_cta_text" value="{{ old('hero_secondary_cta_text', $settings['hero_secondary_cta_text']) }}" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 px-4 py-2 text-sm">
                    </div>
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex min-h-[48px] items-center justify-center rounded-xl bg-[#1A685B] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#122F2A]">
                Save All Settings
            </button>
        </div>
    </form>
@endsection
