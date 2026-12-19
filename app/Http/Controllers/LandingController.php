<?php

namespace App\Http\Controllers;

use App\Models\AdClick;
use App\Models\BlockedIp;
use App\Models\BlogPost;
use App\Models\Lead;
use App\Models\Location;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing', [
            'settings' => SiteSetting::allCached(),
            'services' => Service::query()->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
            'locations' => Location::query()->where('is_published', true)->orderBy('sort_order')->orderBy('name')->get(),
            'blogs' => BlogPost::query()->where('is_published', true)->latest('published_at')->limit(3)->get(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'settings' => SiteSetting::allCached(),
            'services' => Service::query()->where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function service(string $slug): View
    {
        $service = Service::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.service-detail', [
            'settings' => SiteSetting::allCached(),
            'service' => $service,
            'otherServices' => Service::query()->where('is_published', true)->where('id', '!=', $service->id)->orderBy('sort_order')->limit(6)->get(),
            'locations' => Location::query()->where('is_published', true)->orderBy('sort_order')->limit(12)->get(),
        ]);
    }

    public function locations(): View
    {
        return view('pages.locations', [
            'settings' => SiteSetting::allCached(),
            'locations' => Location::query()->where('is_published', true)->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function location(string $slug): View
    {
        $location = Location::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.location-detail', [
            'settings' => SiteSetting::allCached(),
            'location' => $location,
            'services' => Service::query()->where('is_published', true)->orderBy('sort_order')->get(),
            'nearbyLocations' => Location::query()->where('is_published', true)->where('id', '!=', $location->id)->orderBy('sort_order')->limit(12)->get(),
        ]);
    }

    public function blogs(): View
    {
        return view('pages.blogs', [
            'settings' => SiteSetting::allCached(),
            'posts' => BlogPost::query()->where('is_published', true)->latest('published_at')->paginate(9),
        ]);
    }

    public function blog(string $slug): View
    {
        $post = BlogPost::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.blog-detail', [
            'settings' => SiteSetting::allCached(),
            'post' => $post,
            'recentPosts' => BlogPost::query()->where('is_published', true)->where('id', '!=', $post->id)->latest('published_at')->limit(4)->get(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'settings' => SiteSetting::allCached(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'settings' => SiteSetting::allCached(),
        ]);
    }

    public function storeLead(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->filled('website')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Thank you! Your confidential inquiry has been received.']);
            }

            return back()->with('lead_success', 'Thank you! Your confidential inquiry has been received.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:120'],
            'service_interest' => ['nullable', 'string', 'max:120'],
            'budget_range' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        Lead::query()->create([
            ...$validated,
            'status' => 'new',
            'source_url' => $request->headers->get('referer') ?: url('/'),
            'ip_address' => $request->ip(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Thank you! Your confidential inquiry is confirmed. Our Patna team will contact you shortly.',
            ], 201);
        }

        return back()->with('lead_success', 'Thank you! Your confidential inquiry is confirmed. Our Patna team will contact you shortly.');
    }

    public function verifyAdVisitor(Request $request): JsonResponse
    {
        $clickId = (int) $request->input('ad_click_id', 0);
        if ($clickId <= 0) {
            return response()->json(['ok' => false], 400);
        }

        $click = AdClick::query()->find($clickId);
        if (! $click || $click->ip_address !== (string) $request->ip()) {
            return response()->json(['ok' => false], 404);
        }

        if ($request->boolean('webdriver')) {
            $click->update([
                'is_bot' => true,
                'is_suspicious' => true,
                'flag_reason' => trim(($click->flag_reason ? $click->flag_reason . ' • ' : '') . 'Headless WebDriver Automation'),
            ]);

            if (SiteSetting::getValue('ad_shield_auto_block', '1') === '1') {
                BlockedIp::query()->firstOrCreate(
                    ['ip_address' => $click->ip_address],
                    [
                        'ip_subnet' => $click->ip_subnet,
                        'reason' => 'Auto-blocked: Headless WebDriver detected on Ad click',
                        'is_active' => true,
                    ]
                );
                BlockedIp::clearCache();
            }

            return response()->json(['status' => 'flagged']);
        }

        if ($request->boolean('human') && ! $click->is_bot) {
            $click->update(['human_verified' => true]);
        }

        return response()->json(['status' => 'ok']);
    }

    public function sitemap(): Response
    {
        $now = now()->toAtomString();
        $urls = [
            ['loc' => url('/'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => url('/about'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.85'],
            ['loc' => url('/services'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => url('/locations'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => url('/blog'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.85'],
            ['loc' => url('/contact'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        foreach (Service::query()->where('is_published', true)->get() as $service) {
            $urls[] = [
                'loc' => url('/'.$service->slug),
                'lastmod' => $service->updated_at?->toAtomString() ?? $now,
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }

        foreach (Location::query()->where('is_published', true)->get() as $location) {
            $urls[] = [
                'loc' => url('/detective-agency-in-'.$location->slug),
                'lastmod' => $location->updated_at?->toAtomString() ?? $now,
                'changefreq' => 'weekly',
                'priority' => '0.80',
            ];
        }

        foreach (BlogPost::query()->where('is_published', true)->get() as $post) {
            $urls[] = [
                'loc' => url('/blog/'.$post->slug),
                'lastmod' => ($post->updated_at ?? $post->published_at)?->toAtomString() ?? $now,
                'changefreq' => 'weekly',
                'priority' => '0.75',
            ];
        }

        $xml = view('seo.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $allowIndex = SiteSetting::getValue('robots_index', '1') === '1';

        $lines = [
            'User-agent: *',
            $allowIndex ? 'Allow: /' : 'Disallow: /',
            'Disallow: /admin',
            'Disallow: /admin/*',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function llmsTxt(): Response
    {
        $siteName = SiteSetting::getValue('site_name', 'Bihar Private Detective Agency');
        $phone = SiteSetting::getValue('contact_phone', '+91 9471389136');
        $email = SiteSetting::getValue('contact_email', 'support@biharprivatedetective.in');
        $address = SiteSetting::getValue('address', 'Shakim Niwas, Khasmahal, Mithapur, Patna, Bihar 800020');

        $services = Service::query()->where('is_published', true)->orderBy('sort_order')->get();
        $locations = Location::query()->where('is_published', true)->orderBy('sort_order')->limit(12)->get();

        $lines = [
            "# {$siteName}",
            '',
            "> Confidential personal, pre-matrimonial, surveillance, loyalty test, divorce litigation, and corporate investigation agency serving Patna, Ranchi, Bihar, and Jharkhand with 7+ years of experience.",
            '',
            "- Phone / 24x7 Helpline: {$phone}",
            "- Email: {$email}",
            "- Head Office: {$address}",
            '- Website: ' . url('/'),
            '- Sitemap: ' . url('/sitemap.xml'),
            '',
            '## Core Pages',
            '- [Home](' . url('/') . '): Confidential consultation and investigation overview',
            '- [Services](' . url('/services') . '): All investigation services',
            '- [Locations](' . url('/locations') . '): Bihar and Jharkhand district coverage',
            '- [About Us](' . url('/about') . '): Agency credentials and Patna office map',
            '- [Blogs & Case Guides](' . url('/blog') . '): Investigation guides',
            '- [Contact Us](' . url('/contact') . '): Direct confidential inquiry form',
            '',
            '## Investigation Services',
        ];

        foreach ($services as $service) {
            $lines[] = "- [{$service->title}](" . url('/' . $service->slug) . "): {$service->short_desc}";
        }

        $lines[] = '';
        $lines[] = '## Key Cities Served';
        foreach ($locations as $loc) {
            $lines[] = "- [Detective Agency in {$loc->name}](" . url('/detective-agency-in-' . $loc->slug) . "): {$loc->region}";
        }

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
