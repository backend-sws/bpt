<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Lead;
use App\Models\Location;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalLeads = Lead::query()->count();
        $newLeads = Lead::query()->where('status', 'new')->count();
        $qualifiedLeads = Lead::query()->where('status', 'qualified')->count();
        $convertedLeads = Lead::query()->where('status', 'converted')->count();

        $recentLeads = Lead::query()->latest()->limit(6)->get();

        return view('admin.dashboard', [
            'settings' => SiteSetting::allCached(),
            'stats' => [
                'total' => $totalLeads,
                'new' => $newLeads,
                'qualified' => $qualifiedLeads,
                'converted' => $convertedLeads,
                'conversion_rate' => $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 1) : 0,
                'locations_count' => Location::query()->where('is_published', true)->count(),
                'blogs_count' => BlogPost::query()->where('is_published', true)->count(),
                'services_count' => Service::query()->where('is_published', true)->count(),
            ],
            'recentLeads' => $recentLeads,
        ]);
    }
}
