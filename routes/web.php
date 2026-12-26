<?php

use App\Http\Controllers\Admin\AdShieldController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EditorUploadController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\LandingController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Public SEO & Conversion Pages
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/about', [LandingController::class, 'about'])->name('about.show');
Route::get('/services', [LandingController::class, 'services'])->name('services.index');
Route::get('/locations', [LandingController::class, 'locations'])->name('locations.index');
Route::get('/detective-agency-in-{slug}', [LandingController::class, 'location'])
    ->where('slug', '[a-z0-9-]+')
    ->name('locations.show');
Route::get('/blog', [LandingController::class, 'blogs'])->name('blog.index');
Route::get('/blog/{slug}', [LandingController::class, 'blog'])
    ->where('slug', '[a-z0-9-]+')
    ->name('blog.show');
Route::get('/contact', [LandingController::class, 'contact'])->name('contact.show');

Route::post('/leads', [LandingController::class, 'storeLead'])
    ->middleware('throttle:15,1')
    ->name('leads.store');
Route::post('/ad-verify', [LandingController::class, 'verifyAdVisitor'])
    ->middleware('throttle:60,1')
    ->name('ad.verify');

Route::get('/sitemap.xml', [LandingController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [LandingController::class, 'robots'])->name('seo.robots');
Route::get('/llms.txt', [LandingController::class, 'llmsTxt'])->name('seo.llms');

// Legacy URL 301 redirects for SEO preservation
Route::permanentRedirect('/personaldetective', '/personal-detective');
Route::permanentRedirect('/divorce', '/divorce-cases-investigations');

// Serve uploaded public storage files directly via /media/{path} (works with or without symlinks)
Route::get('/media/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');
    abort_if(str_contains($cleanPath, '..'), 404);

    if (Storage::disk('public')->exists($cleanPath)) {
        return Storage::disk('public')->response($cleanPath, null, [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    $fallbacks = [
        'branding/logo.svg' => public_path('images/bpd-logo.svg'),
        'branding/favicon.svg' => public_path('images/bpd-favicon.svg'),
    ];

    if (isset($fallbacks[$cleanPath]) && is_file($fallbacks[$cleanPath])) {
        return response()->file($fallbacks[$cleanPath], [
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    abort(404);
})->where('path', '.*')->name('media.serve');

// Admin Authentication & Panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
        Route::get('/leads/export', [LeadController::class, 'export'])->name('leads.export');
        Route::get('/leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
        Route::patch('/leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
        Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');

        Route::resource('/locations', LocationController::class)->except(['show']);
        Route::resource('/blogs', BlogPostController::class)->except(['show']);
        Route::resource('/services', ServiceController::class)->except(['show']);

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::post('/editor-upload', [EditorUploadController::class, 'store'])->name('editor.upload');

        Route::prefix('/ad-shield')->name('ad-shield.')->group(function () {
            Route::get('/', [AdShieldController::class, 'index'])->name('index');
            Route::put('/settings', [AdShieldController::class, 'updateSettings'])->name('settings');
            Route::post('/block', [AdShieldController::class, 'blockIp'])->name('block');
            Route::delete('/unblock/{blockedIp}', [AdShieldController::class, 'unblockIp'])->name('unblock');
            Route::get('/export', [AdShieldController::class, 'exportExclusions'])->name('export');
            Route::delete('/clicks/{adClick}', [AdShieldController::class, 'destroyClick'])->name('clicks.destroy');
        });
    });
});

// Dynamic Service Pages (preserving exact legacy URLs + supporting admin-created services)
Route::get('/{slug}', [LandingController::class, 'service'])
    ->where('slug', '[a-z0-9-]+')
    ->name('services.show');
