<?php

namespace Tests\Feature;

use App\Models\AdClick;
use App\Models\BlockedIp;
use App\Models\BlogPost;
use App\Models\Lead;
use App\Models\Location;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function createAdmin(): User
    {
        return User::query()->where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_landing_page_renders_exact_content_spy_images_seo_and_ctas(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Bihar Private Detective Agency');
        $response->assertSee('7+ Years');
        $response->assertSee('2,500+');
        $response->assertSee('Cases Solved');
        $response->assertSee('1,800+');
        $response->assertSee('Trusted Clients');
        $response->assertSee('35+');
        $response->assertSee('Field Investigators');
        $response->assertSee('Client Testimonials');
        $response->assertDontSee('5+ Years');
        $response->assertDontSee('5 years');
        $response->assertSee('Why People Choose Bihar Private Detective Agency');
        $response->assertSee('Our Most Requested Detective Cases');
        $response->assertSee('What Makes Bihar Private Detective Agency Different?');
        $response->assertSee('Personal Detective Service');
        $response->assertSee('images/spy-hero-banner.jpg', false);
        $response->assertSee('images/opt/spy-hero-banner-500.webp', false);
        $response->assertSee('images/opt/spy-hero-banner-800.webp', false);
        $response->assertSee('fonts/onest-latin.woff2', false);
        $response->assertDontSee('fonts.googleapis.com', false);
        $response->assertSee('images/spy-magnifying-clue.jpg', false);
        $response->assertSee('images/spy-surveillance-night.jpg', false);
        $response->assertSee('office-interactive-map', false);
        $response->assertSee('data-map-tab="google"', false);
        $response->assertSee('<iframe', false);
        $response->assertSee('maps.google.com/maps?q=', false);
        $response->assertSee('mobile-nav-drawer', false);
        $response->assertSee('branding/logo.svg', false);
        $response->assertSee('branding/favicon.svg', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('https://wa.me/919471389136', false);
        $response->assertSee('Contact Now');
    }

    public function test_about_and_contact_pages_include_google_map_and_logo(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('Bihar Private Detective Agency')
            ->assertSee('<iframe', false)
            ->assertSee('maps?q=', false);

        $this->get('/media/branding/logo.svg')->assertOk();
        $this->get('/media/branding/favicon.svg')->assertOk();

        $this->get('/contact')
            ->assertOk()
            ->assertSee('9471389136')
            ->assertSee('<iframe', false);
    }

    public function test_all_service_pages_and_legacy_redirects_work(): void
    {
        $this->get('/services')->assertOk()->assertSee('Personal Detective');
        $this->get('/contact')->assertOk()->assertSee('9471389136');

        foreach (Service::query()->where('is_published', true)->get() as $service) {
            $this->get('/'.$service->slug)
                ->assertOk()
                ->assertSee($service->headline)
                ->assertSee('application/ld+json', false);
        }

        $this->get('/personaldetective')->assertStatus(301)->assertRedirect('/personal-detective');
        $this->get('/divorce')->assertStatus(301)->assertRedirect('/divorce-cases-investigations');
    }

    public function test_location_and_blog_public_pages_and_sitemap_work(): void
    {
        $this->get('/locations')
            ->assertOk()
            ->assertSee('Detective Agency in Patna')
            ->assertSee('Detective Agency in Ranchi');

        $this->get('/detective-agency-in-patna')->assertOk()->assertSee('Boring Road');
        $this->get('/detective-agency-in-ranchi')->assertOk()->assertSee('Lalpur');

        $this->get('/blog')->assertOk()->assertSee('Pre-Matrimonial Verification Checklist');

        $firstPost = BlogPost::query()->firstOrFail();
        $this->get('/blog/'.$firstPost->slug)->assertOk()->assertSee($firstPost->title);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemap->assertSee('/matrimonial-detectives', false);
        $sitemap->assertSee('/detective-agency-in-patna', false);
        $sitemap->assertSee('/detective-agency-in-ranchi', false);
        $sitemap->assertSee('/blog/'.$firstPost->slug, false);

        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $robots->assertSee('Disallow: /admin');

        $llms = $this->get('/llms.txt');
        $llms->assertOk();
        $llms->assertSee('Bihar Private Detective Agency');
        $llms->assertSee('/personal-detective', false);
    }

    public function test_testimonials_and_office_map_render_once_on_every_public_page(): void
    {
        $firstPost = BlogPost::query()->firstOrFail();

        $pages = [
            '/',
            '/about',
            '/contact',
            '/services',
            '/personal-detective',
            '/locations',
            '/detective-agency-in-patna',
            '/blog',
            '/blog/'.$firstPost->slug,
        ];

        foreach ($pages as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertSee('<link rel="canonical"', false);
            $response->assertSee('<meta name="description"', false);
            $response->assertSee('application/ld+json', false);
            $response->assertSee('id="testimonials"', false);
            $response->assertSee('Client Testimonials', false);
            $response->assertSee('id="office-map"', false);
            $response->assertSee('id="office-interactive-map"', false);
            $response->assertSee('role="region"', false);
            $response->assertSee('role="img"', false);
            $response->assertSee('min-h-[340px]', false);

            $html = $response->getContent();
            $this->assertSame(1, substr_count($html, 'id="office-map"'), "Expected exactly 1 map section on {$url}");
            $this->assertSame(1, substr_count($html, 'id="testimonials"'), "Expected exactly 1 testimonials section on {$url}");
        }
    }

    public function test_visitor_can_submit_lead_and_honeypot_blocks_bots(): void
    {
        $response = $this->postJson('/leads', [
            'name' => 'Rohan Sharma',
            'email' => 'rohan@example.com',
            'phone' => '+91 9876543210',
            'company' => 'Patna',
            'service_interest' => 'Matrimonial Detectives',
            'message' => 'Need pre-matrimonial check in Patna.',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('leads', [
            'email' => 'rohan@example.com',
            'status' => 'new',
        ]);

        // Email is optional: lead without email succeeds cleanly
        $phoneOnlyResponse = $this->postJson('/leads', [
            'name' => 'Amit Kumar',
            'email' => '',
            'phone' => '+91 9123456789',
            'company' => 'Ranchi',
            'service_interest' => 'Personal Detective',
        ]);
        $phoneOnlyResponse->assertCreated();
        $this->assertDatabaseHas('leads', [
            'name' => 'Amit Kumar',
            'email' => null,
            'phone' => '+91 9123456789',
        ]);

        $botResponse = $this->postJson('/leads', [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.test',
            'website' => 'http://spam.example.com',
        ]);
        $botResponse->assertOk();
        $this->assertDatabaseMissing('leads', ['email' => 'bot@spam.test']);
    }

    public function test_admin_can_create_location_blog_and_service_pages(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $this->actingAs($admin)->get('/admin')->assertOk();

        // Admin creates a new Location page
        $this->actingAs($admin)->post('/admin/locations', [
            'name' => 'Varanasi',
            'slug' => 'varanasi',
            'state' => 'Uttar Pradesh',
            'region' => 'Purvanchal Desk',
            'localities' => 'Sigra, Lanka, Godowlia',
            'headline' => 'Best Private Detective Agency in Varanasi',
            'note' => 'Confidential investigation desk in Varanasi.',
            'content' => 'Full surveillance and matrimonial checks in Varanasi.',
            'meta_title' => 'Best Detective Agency in Varanasi | 9471389136',
            'meta_description' => 'Private detective in Varanasi.',
            'is_published' => '1',
        ])->assertRedirect('/admin/locations');

        $this->get('/detective-agency-in-varanasi')
            ->assertOk()
            ->assertSee('Best Private Detective Agency in Varanasi')
            ->assertSee('Sigra, Lanka, Godowlia');

        // Admin creates a new Blog Post
        $this->actingAs($admin)->post('/admin/blogs', [
            'title' => 'Cyber Forensics & Digital Background Check in Patna',
            'slug' => 'cyber-forensics-patna',
            'category' => 'Digital Forensics',
            'author_name' => 'Senior Investigation Desk',
            'excerpt' => 'How digital screening protects families and corporates.',
            'content' => 'Full guide on digital verification and corporate screening.',
            'featured_image_file' => UploadedFile::fake()->image('blog-cover.jpg', 800, 450),
            'is_published' => '1',
        ])->assertRedirect('/admin/blogs');

        $this->get('/blog/cyber-forensics-patna')
            ->assertOk()
            ->assertSee('Cyber Forensics & Digital Background Check in Patna');

        // Admin creates a new Service page
        $this->actingAs($admin)->post('/admin/services', [
            'title' => 'NRI Background Check',
            'slug' => 'nri-background-check',
            'category' => 'Matrimonial',
            'headline' => 'NRI Marriage & Overseas Background Verification',
            'short_desc' => 'Verify NRI groom and bride credentials.',
            'overview' => 'Detailed overseas and hometown verification.',
            'highlights_text' => "Employment verification\nVisa & residential check",
            'cases_text' => "NRI groom verification\nDual marriage check",
            'is_published' => '1',
        ])->assertRedirect('/admin/services');

        $this->get('/nri-background-check')
            ->assertOk()
            ->assertSee('NRI Marriage & Overseas Background Verification');

        // Confirm sitemap automatically includes newly created pages
        $this->get('/sitemap.xml')
            ->assertSee('/detective-agency-in-varanasi', false)
            ->assertSee('/blog/cyber-forensics-patna', false)
            ->assertSee('/nri-background-check', false);
    }

    public function test_admin_ui_ckeditor_search_filters_and_pagination_work(): void
    {
        $admin = $this->createAdmin();

        // Executive admin layout: sidebar toggle, footer, and search/pagination on all index pages
        $this->actingAs($admin)->get('/admin/locations?q=Patna&per_page=10')
            ->assertOk()
            ->assertSee('admin-sidebar-toggle', false)
            ->assertSee('Admin CMS')
            ->assertSee('Patna');

        $this->actingAs($admin)->get('/admin/services?q=Matrimonial&category=Matrimonial&per_page=10')
            ->assertOk()
            ->assertSee('Matrimonial Detectives');

        $this->actingAs($admin)->get('/admin/blogs?q=Patna&per_page=10')
            ->assertOk()
            ->assertSee('How to Choose the Best Private Detective Agency');

        $this->actingAs($admin)->get('/admin/leads?per_page=10')
            ->assertOk()
            ->assertSee('Amitabh Verma');

        // CKEditor data attribute present on Blog, Location, and Service forms
        $this->actingAs($admin)->get('/admin/blogs/create')->assertOk()->assertSee('data-ckeditor', false);
        $this->actingAs($admin)->get('/admin/locations/create')->assertOk()->assertSee('data-ckeditor', false);
        $this->actingAs($admin)->get('/admin/services/create')->assertOk()->assertSee('data-ckeditor', false);

        // Rich CKEditor HTML (including uploaded image figure) renders cleanly while stripping unsafe scripts
        $uploadResponse = $this->actingAs($admin)->postJson('/admin/editor-upload', [
            'upload' => UploadedFile::fake()->image('evidence-photo.jpg', 800, 500),
        ]);
        $uploadResponse->assertCreated()->assertJsonStructure(['url']);
        $uploadedUrl = $uploadResponse->json('url');

        $this->actingAs($admin)->post('/admin/blogs', [
            'title' => 'Rich HTML Blog Test',
            'slug' => 'rich-html-blog-test',
            'category' => 'Investigation Guide',
            'author_name' => 'Senior Investigation Desk',
            'excerpt' => 'Testing CKEditor HTML output.',
            'content' => '<h2>Key Findings</h2><figure class="image"><img src="'.$uploadedUrl.'" alt="Patna surveillance"></figure><p>Verified <strong>Patna</strong> evidence.</p><script>alert(1)</script>',
            'is_published' => '1',
        ])->assertRedirect('/admin/blogs');

        $this->get('/blog/rich-html-blog-test')
            ->assertOk()
            ->assertSee('<h2>Key Findings</h2>', false)
            ->assertSee($uploadedUrl, false)
            ->assertSee('<strong>Patna</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_admin_routes_require_authentication_and_settings_update_works(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/locations')->assertRedirect('/admin/login');
        $this->get('/admin/blogs')->assertRedirect('/admin/login');
        $this->get('/admin/services')->assertRedirect('/admin/login');

        Storage::fake('public');
        $admin = $this->createAdmin();

        $this->actingAs($admin)->put('/admin/settings', [
            'site_name' => 'Bihar Private Detective Agency',
            'tagline' => 'Trusted Investigation Services',
            'contact_email' => 'support@biharprivatedetective.in',
            'contact_phone' => '+91 9471389136',
            'whatsapp_number' => '919471389136',
            'address' => 'Shakim Niwas, Khasmahal, Mithapur, Patna, Bihar 800020',
            'meta_title' => 'Best Detective Agency in Patna & Ranchi | 9471389136',
            'meta_description' => 'Confidential private investigation services.',
            'robots_index' => '1',
            'hero_title' => 'Best Private Detective Agency in Patna, Bihar & Ranchi',
            'hero_subtitle' => 'Confidential personal & corporate investigations.',
            'hero_cta_text' => 'Book Confidential Consultation',
            'logo' => UploadedFile::fake()->image('bpd-logo.png', 240, 80),
        ])->assertRedirect();

        $logoPath = SiteSetting::getValue('logo_path');
        $this->assertNotNull($logoPath);
        Storage::disk('public')->assertExists($logoPath);
    }

    public function test_ad_click_shield_detects_blocks_and_manages_fake_clicks(): void
    {
        BlockedIp::clearCache();
        SiteSetting::setValue('ad_shield_enabled', '1', 'ad_shield');
        SiteSetting::setValue('ad_shield_max_clicks', '2', 'ad_shield');
        SiteSetting::setValue('ad_shield_auto_block', '1', 'ad_shield');

        $humanUa = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
        $attackerIp = '203.0.113.55';

        // 1. First Google Ads click from attacker IP is tracked cleanly
        $this->withServerVariables(['REMOTE_ADDR' => $attackerIp, 'HTTP_USER_AGENT' => $humanUa])
            ->get('/?gclid=TestGclid123&utm_campaign=patna_detective')
            ->assertOk()
            ->assertSee('ad-click-id', false);

        $click = AdClick::query()->where('ip_address', $attackerIp)->firstOrFail();
        $this->assertSame('google_ads', $click->ad_platform);
        $this->assertFalse($click->is_suspicious);

        // Human beacon marks verified
        $this->withServerVariables(['REMOTE_ADDR' => $attackerIp])
            ->postJson('/ad-verify', ['ad_click_id' => $click->id, 'human' => true, 'webdriver' => false])
            ->assertOk()
            ->assertJson(['status' => 'ok']);
        $this->assertTrue($click->fresh()->human_verified);

        // 2. Second click hits threshold (flagged suspicious)
        $this->withServerVariables(['REMOTE_ADDR' => $attackerIp, 'HTTP_USER_AGENT' => $humanUa])
            ->get('/?gclid=TestGclid124')
            ->assertOk();
        $this->assertTrue(AdClick::query()->where('ip_address', $attackerIp)->latest('id')->firstOrFail()->is_suspicious);

        // 3. Third click exceeds threshold -> auto-blocks IP, next visit returns HTTP 429
        $this->withServerVariables(['REMOTE_ADDR' => $attackerIp, 'HTTP_USER_AGENT' => $humanUa])
            ->get('/?gclid=TestGclid125')
            ->assertOk();
        $this->assertTrue(BlockedIp::isBlocked($attackerIp));

        $this->withServerVariables(['REMOTE_ADDR' => $attackerIp, 'HTTP_USER_AGENT' => $humanUa])
            ->get('/')
            ->assertStatus(429);

        // 4. Bot User-Agent on ad click is immediately flagged & auto-blocked
        $botIp = '198.51.100.77';
        $this->withServerVariables(['REMOTE_ADDR' => $botIp, 'HTTP_USER_AGENT' => 'curl/8.4.0'])
            ->get('/?fbclid=BotFbclid')
            ->assertOk();
        $this->assertTrue(BlockedIp::isBlocked($botIp));
        $this->withServerVariables(['REMOTE_ADDR' => $botIp])
            ->get('/')
            ->assertStatus(429);

        // 5. Admin Ad Shield dashboard, CSV export, manual block & unblock
        $admin = $this->createAdmin();
        $this->actingAs($admin)
            ->get('/admin/ad-shield')
            ->assertOk()
            ->assertSee($attackerIp)
            ->assertSee($botIp);

        $csvResponse = $this->actingAs($admin)->get('/admin/ad-shield/export');
        $csvResponse->assertOk();
        $this->assertStringContainsString($attackerIp, $csvResponse->streamedContent());

        $blockedRecord = BlockedIp::query()->where('ip_address', $attackerIp)->firstOrFail();
        $this->actingAs($admin)->delete('/admin/ad-shield/unblock/'.$blockedRecord->id)->assertRedirect();
        $this->assertFalse(BlockedIp::isBlocked($attackerIp));

        $this->withServerVariables(['REMOTE_ADDR' => $attackerIp, 'HTTP_USER_AGENT' => $humanUa])
            ->get('/')
            ->assertOk();
    }

    public function test_admin_can_update_profile_email_and_password(): void
    {
        $this->get('/admin/profile')->assertRedirect('/admin/login');

        $admin = $this->createAdmin();
        $admin->update(['password' => Hash::make('OldPassword123!')]);

        $this->actingAs($admin)
            ->get('/admin/profile')
            ->assertOk()
            ->assertSee('Account Name &amp; Login Email', false)
            ->assertSee('Change Password');

        // Wrong password blocks email change
        $this->actingAs($admin)->put('/admin/profile', [
            'name' => 'Updated Admin',
            'email' => 'newadmin@example.com',
            'current_password_for_email' => 'WrongPass123!',
        ])->assertSessionHasErrors('current_password_for_email');

        // Valid current password updates name & email
        $this->actingAs($admin)->put('/admin/profile', [
            'name' => 'Updated Admin',
            'email' => 'newadmin@example.com',
            'current_password_for_email' => 'OldPassword123!',
        ])->assertRedirect();

        $admin->refresh();
        $this->assertSame('Updated Admin', $admin->name);
        $this->assertSame('newadmin@example.com', $admin->email);

        // Wrong current password blocks password change
        $this->actingAs($admin)->put('/admin/profile/password', [
            'current_password' => 'WrongPass123!',
            'password' => 'NewSecretPass99!',
            'password_confirmation' => 'NewSecretPass99!',
        ])->assertSessionHasErrors('current_password');

        // Valid password change works and allows verifying new hash
        $this->actingAs($admin)->put('/admin/profile/password', [
            'current_password' => 'OldPassword123!',
            'password' => 'NewSecretPass99!',
            'password_confirmation' => 'NewSecretPass99!',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('NewSecretPass99!', $admin->fresh()->password));
    }

    public function test_admin_can_delete_client_lead_from_leads_list(): void
    {
        $admin = $this->createAdmin();
        $lead = Lead::query()->create([
            'name' => 'Delete Me Lead',
            'email' => null,
            'phone' => '+91 9000011111',
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->get('/admin/leads')
            ->assertOk()
            ->assertSee('Delete Me Lead')
            ->assertSee(route('admin.leads.destroy', $lead), false);

        $this->actingAs($admin)
            ->delete(route('admin.leads.destroy', $lead))
            ->assertRedirect(route('admin.leads.index'));

        $this->assertDatabaseMissing('leads', ['id' => $lead->id]);
    }
}
