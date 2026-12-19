<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Lead;
use App\Models\Location;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\InvestigationCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        foreach (SiteSetting::defaults() as $key => $config) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $config['value'], 'group' => $config['group']]
            );
        }

        SiteSetting::clearCache();

        // Seed Services from Catalog (idempotent by slug)
        $serviceImages = [
            'personal-detective' => '/images/spy-magnifying-clue.jpg',
            'matrimonial-detectives' => '/images/service-matrimonial.jpg',
            'sextra-marital-affair' => '/images/spy-surveillance-night.jpg',
            'divorce-cases-investigations' => '/images/spy-forensics-desk.jpg',
            'surveillance-detective' => '/images/service-surveillance.jpg',
            'loyalty-test-investigation' => '/images/faq-investigator.jpg',
            'still-photo-videography' => '/images/spy-surveillance-night.jpg',
            'background-check' => '/images/spy-magnifying-clue.jpg',
            'undercover-operations' => '/images/spy-hero-banner.jpg',
            'corporate-detective' => '/images/service-corporate.jpg',
        ];

        $order = 1;
        foreach (InvestigationCatalog::services() as $slug => $svc) {
            Service::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $svc['title'],
                    'headline' => $svc['headline'],
                    'category' => $svc['category'],
                    'image_path' => $serviceImages[$slug] ?? ($svc['image'] ?? '/images/spy-magnifying-clue.jpg'),
                    'short_desc' => $svc['short_desc'],
                    'overview' => $svc['overview'],
                    'highlights' => $svc['highlights'],
                    'cases' => $svc['cases'],
                    'meta_title' => $svc['meta_title'],
                    'meta_description' => $svc['meta_description'],
                    'meta_keywords' => $svc['title'].', '.$svc['title'].' Patna, '.$svc['title'].' Ranchi, Bihar Private Detective Agency',
                    'is_published' => true,
                    'sort_order' => $order++,
                ]
            );
        }

        // Seed All 44 Locations (Patna, Ranchi, 38 Bihar Districts, Jharkhand Hubs)
        $locOrder = 1;
        foreach (InvestigationCatalog::locations() as $slug => $loc) {
            $cityName = $loc['name'];
            $stateName = $loc['state'] ?? 'Bihar';

            Location::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $cityName,
                    'state' => $stateName,
                    'region' => $loc['region'],
                    'localities' => $loc['localities'] ?? '',
                    'headline' => "Best Private Detective Agency in {$cityName}, {$stateName}",
                    'note' => $loc['note'],
                    'content' => "Looking for a trusted private detective agency in {$cityName}, {$stateName}? Bihar Private Detective Agency, backed by 7+ years of proven investigation experience, provides 100% confidential personal, pre-matrimonial, post-matrimonial, extra-marital affair, loyalty test, surveillance, divorce litigation support, background verification, and corporate detective services across {$cityName}. Our ground operatives understand local routes and deliver accurate photo and video evidence with strict client privacy.",
                    'meta_title' => $loc['meta_title'],
                    'meta_description' => $loc['meta_description'],
                    'meta_keywords' => "Detective Agency in {$cityName}, Private Detective in {$cityName}, Matrimonial Detective {$cityName}, Surveillance Detective {$cityName}, Corporate Investigation {$cityName}",
                    'is_published' => true,
                    'sort_order' => $locOrder++,
                ]
            );
        }

        // Seed SEO Blog Posts
        $blogs = [
            [
                'slug' => 'how-to-choose-best-private-detective-agency-in-patna-and-ranchi',
                'title' => 'How to Choose the Best Private Detective Agency in Patna & Ranchi',
                'category' => 'Investigation Guide',
                'author_name' => 'Senior Investigation Desk',
                'featured_image' => '/images/spy-hero-banner.jpg',
                'excerpt' => 'Learn the 6 essential checks before hiring a confidential private investigator in Patna, Bihar or Ranchi, Jharkhand for matrimonial, surveillance, or corporate cases.',
                'content' => "Hiring a private investigator requires absolute trust. Whether you are verifying a marriage proposal in Boring Road Patna or investigating corporate pilferage in Lalpur Ranchi, secrecy and verified proof matter most.\n\n1. Verify Local Field Presence: An agency with active local operatives in Patna and Ranchi completes surveillance faster without raising suspicion.\n2. Demand Time-Stamped Visual Proof: Always ask for HD photographs, video documentation, and chronological movement logs.\n3. Strict Confidentiality Protocol: Reputable agencies like Bihar Private Detective Agency never reveal client identity to subjects or third parties.\n4. Clear Scope & Honest Reporting: Avoid agencies making unrealistic promises; choose an experienced team with 7+ years of proven ground investigations.",
                'meta_title' => 'How to Choose the Best Private Detective Agency in Patna & Ranchi',
                'meta_description' => 'Essential checklist for hiring a reliable, confidential private detective agency in Patna, Bihar and Ranchi, Jharkhand. Learn about evidence, privacy & pricing.',
                'meta_keywords' => 'best detective agency in patna, private detective agency in ranchi, hire private investigator patna ranchi',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'pre-matrimonial-verification-checklist-bihar-jharkhand',
                'title' => 'Pre-Matrimonial Verification Checklist Before Marriage in Bihar & Jharkhand',
                'category' => 'Matrimonial Check',
                'author_name' => 'Senior Investigation Desk',
                'featured_image' => '/images/service-matrimonial.jpg',
                'excerpt' => 'Protect your family from misrepresentation. Discover what a thorough pre-marriage background check verifies across Patna, Gaya, Muzaffarpur & Ranchi.',
                'content' => "Before finalizing an arranged or NRI marriage alliance in Bihar or Jharkhand, families often rely only on references provided by mediators. A discreet pre-matrimonial background check independently confirms:\n\n- Actual Job Role, Employer & Salary Package\n- Permanent Residence & Family Social Reputation\n- Previous Marriage, Divorce, or Hidden Relationship History\n- Financial Debts, Business Authenticity & Legal Disputes\n- Personal Lifestyle, Habits & Social Circle\n\nOur Patna and Ranchi matrimonial detectives complete most pre-marriage checks within 48 to 72 hours with complete discretion.",
                'meta_title' => 'Pre-Matrimonial Verification Checklist in Patna, Bihar & Ranchi',
                'meta_description' => 'Complete pre-matrimonial investigation checklist in Patna & Ranchi. Verify job, income, family background & past records discreetly before wedding.',
                'meta_keywords' => 'pre matrimonial investigation patna, matrimonial detective ranchi, marriage background check bihar',
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'surveillance-and-photo-evidence-for-divorce-cases-patna',
                'title' => 'How Discreet Surveillance & Visual Evidence Help in Divorce & Alimony Cases',
                'category' => 'Legal & Surveillance',
                'author_name' => 'Senior Investigation Desk',
                'featured_image' => '/images/spy-surveillance-night.jpg',
                'excerpt' => 'Understand how factual observation logs, hidden income verification, and covert photo/videography support family court proceedings.',
                'content' => "In contested divorce, alimony, maintenance, or child custody cases, verbal claims carry little weight without verifiable proof. Experienced surveillance detectives document real-world facts ethically and discreetly:\n\n- Undisclosed Income & Hidden Business Verification\n- Chronological Movement & Lifestyle Logs\n- Time-Stamped Still Photographs & Video Evidence\n- Child Welfare & Living Environment Checks\n\nBihar Private Detective Agency supports clients and advocates across Patna, Ranchi, Darbhanga, Bhagalpur, and Muzaffarpur with structured, confidential dossiers.",
                'meta_title' => 'Surveillance & Evidence for Divorce Cases in Patna & Ranchi',
                'meta_description' => 'Learn how legal surveillance, hidden income proof & covert photo/video evidence support divorce and alimony cases in Patna, Bihar & Ranchi.',
                'meta_keywords' => 'divorce case investigation patna, surveillance detective bihar, cheating spouse proof ranchi',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'corporate-employee-background-check-and-fraud-prevention',
                'title' => 'Corporate Employee Background Checks & Internal Fraud Prevention in Bihar & Jharkhand',
                'category' => 'Corporate Investigation',
                'author_name' => 'Senior Investigation Desk',
                'featured_image' => '/images/spy-forensics-desk.jpg',
                'excerpt' => 'How businesses in Patna, Begusarai, Ranchi, Jamshedpur & Dhanbad stop inventory pilferage, fake resumes, and vendor kickbacks.',
                'content' => "Growing enterprises across Patna, Begusarai, Ranchi, Jamshedpur, and Dhanbad face rising risks from unverified hires, moonlighting employees, warehouse pilferage, and distributor fraud.\n\nOur Corporate Detective Division protects your margins through:\n- Pre-Employment Physical Address & Previous Employer Verification\n- Undercover Operatives Inside Warehouses & Factories\n- Vendor, Franchise & Business Partner Due Diligence\n- TSCM Counter-Surveillance & Data-Leak Investigations\n\nContact our Patna & Ranchi corporate desk at +91 9471389136 for confidential risk assessment.",
                'meta_title' => 'Corporate Background Check & Fraud Investigation in Patna & Ranchi',
                'meta_description' => 'Protect your business in Patna, Ranchi, Jamshedpur & Dhanbad with employee screening, undercover operations, and corporate due diligence.',
                'meta_keywords' => 'corporate detective agency patna, employee verification ranchi, undercover operations bihar jharkhand',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($blogs as $blog) {
            BlogPost::query()->firstOrCreate(
                ['slug' => $blog['slug']],
                $blog
            );
        }

        if (Lead::query()->count() === 0) {
            $sampleLeads = [
                [
                    'name' => 'Amitabh Verma',
                    'email' => 'amitabh.v@example.com',
                    'phone' => '+91 98350 11223',
                    'company' => 'Patna (Boring Road)',
                    'service_interest' => 'Matrimonial Detectives',
                    'budget_range' => 'Confidential Consultation',
                    'message' => 'Need pre-matrimonial background & employment verification for a prospective match in Patna.',
                    'status' => 'new',
                    'notes' => null,
                    'source_url' => url('/matrimonial-detectives'),
                    'created_at' => now()->subHours(2),
                ],
                [
                    'name' => 'Sneha Kumari',
                    'email' => 'sneha.k@example.com',
                    'phone' => '+91 99341 55678',
                    'company' => 'Ranchi (Lalpur)',
                    'service_interest' => 'Surveillance Detective',
                    'budget_range' => 'Standard Investigation',
                    'message' => 'Looking for discreet 5-day surveillance and photographic report in Ranchi.',
                    'status' => 'contacted',
                    'notes' => 'Spoke on call, shared initial briefing.',
                    'source_url' => url('/detective-agency-in-ranchi'),
                    'created_at' => now()->subDays(1),
                ],
                [
                    'name' => 'Rajeshwar Singh',
                    'email' => 'rajeshwar@magadhtraders.in',
                    'phone' => '+91 94310 77890',
                    'company' => 'Gaya',
                    'service_interest' => 'Corporate Detective',
                    'budget_range' => 'Corporate Retainer',
                    'message' => 'Suspecting inventory pilferage at our Gaya warehouse; need undercover check.',
                    'status' => 'qualified',
                    'notes' => 'Meeting scheduled at Patna Mithapur office.',
                    'source_url' => url('/corporate-detective'),
                    'created_at' => now()->subDays(3),
                ],
            ];

            foreach ($sampleLeads as $lead) {
                Lead::query()->create($lead);
            }
        }
    }
}
