@php
    $siteName = $settings['site_name'] ?? 'Bihar Private Detective Agency';
    $logoUrl = !empty($settings['logo_path']) ? url('/media/' . ltrim($settings['logo_path'], '/')) : asset('images/bpd-logo.svg');
    $faviconUrl = !empty($settings['favicon_path']) ? url('/media/' . ltrim($settings['favicon_path'], '/')) : asset('images/bpd-favicon.svg');
    $newLeadsBadge = \App\Models\Lead::query()->where('status', 'new')->count();
    $suspiciousAdsBadge = \App\Models\AdClick::query()->where('is_suspicious', true)->distinct('ip_address')->count('ip_address');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="editor-upload-url" content="{{ route('admin.editor.upload') }}">
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <title>@yield('title', 'Admin Panel') — {{ $siteName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-dvh overflow-hidden bg-[#F4F7F6] text-slate-900 antialiased">
    <!-- Mobile Sidebar Backdrop -->
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-xs lg:hidden" aria-hidden="true"></div>

    <div class="flex h-full overflow-hidden">
        <!-- Fixed-Height Collapsible Dark Executive Sidebar -->
        <aside
            id="admin-sidebar"
            aria-label="Admin sidebar"
            class="fixed inset-y-0 left-0 z-50 flex h-full w-64 -translate-x-full shrink-0 flex-col bg-[#0F231F] text-slate-300 shadow-xl transition-all duration-200 lg:static lg:translate-x-0"
        >
            <!-- Brand Header inside Sidebar -->
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $siteName }} logo" class="h-9 w-auto max-w-[120px] shrink-0 object-contain">
                    @endif
                    <div class="sidebar-label min-w-0 leading-tight">
                        <span class="font-display block truncate text-sm font-bold text-white">Admin Console</span>
                        <span class="block truncate text-[11px] text-emerald-200/75">{{ $siteName }}</span>
                    </div>
                </a>
                <button type="button" id="admin-mobile-close" aria-label="Close sidebar" class="rounded-lg p-1.5 text-slate-300 hover:bg-white/10 lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Sidebar Menu Links with Icons -->
            <nav aria-label="Admin navigation" class="flex-1 space-y-1.5 overflow-y-auto px-3 py-5">
                <p class="sidebar-label px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-200/50">Overview</p>

                <a href="{{ route('admin.dashboard') }}" title="Dashboard"
                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1A685B] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-[#FFAC00]' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="sidebar-label truncate">Dashboard</span>
                </a>

                <a href="{{ route('admin.leads.index') }}" title="Client Leads"
                   class="group flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.leads.*') ? 'bg-[#1A685B] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.leads.*') ? 'text-[#FFAC00]' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="sidebar-label truncate">Client Leads</span>
                    </span>
                    @if($newLeadsBadge > 0)
                        <span class="sidebar-label rounded-full bg-[#FFAC00] px-2 py-0.5 text-[10px] font-extrabold text-[#1F1F1F]">{{ $newLeadsBadge }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.ad-shield.index') }}" title="Ad Click Shield"
                   class="group flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.ad-shield.*') ? 'bg-[#1A685B] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.ad-shield.*') ? 'text-[#FFAC00]' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span class="sidebar-label truncate">Ad Click Shield</span>
                    </span>
                    @if($suspiciousAdsBadge > 0)
                        <span class="sidebar-label rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-extrabold text-white">{{ $suspiciousAdsBadge }}</span>
                    @endif
                </a>

                <p class="sidebar-label px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-200/50">CMS &amp; SEO Pages</p>

                <a href="{{ route('admin.locations.index') }}" title="Location Pages"
                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.locations.*') ? 'bg-[#1A685B] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.locations.*') ? 'text-[#FFAC00]' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="sidebar-label truncate">Location Pages</span>
                </a>

                <a href="{{ route('admin.blogs.index') }}" title="Blog Posts"
                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.blogs.*') ? 'bg-[#1A685B] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.blogs.*') ? 'text-[#FFAC00]' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <span class="sidebar-label truncate">Blog Posts</span>
                </a>

                <a href="{{ route('admin.services.index') }}" title="Services Pages"
                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.services.*') ? 'bg-[#1A685B] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.services.*') ? 'text-[#FFAC00]' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span class="sidebar-label truncate">Services Pages</span>
                </a>

                <p class="sidebar-label px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-emerald-200/50">Configuration</p>

                <a href="{{ route('admin.settings.edit') }}" title="Website & SEO Settings"
                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#1A685B] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.settings.*') ? 'text-[#FFAC00]' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="sidebar-label truncate">Website &amp; SEO</span>
                </a>

                <a href="{{ route('admin.profile.edit') }}" title="Admin Profile & Password"
                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.profile.*') ? 'bg-[#1A685B] text-white shadow-sm' : 'text-slate-300 hover:bg-white/8 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.profile.*') ? 'text-[#FFAC00]' : 'text-slate-400 group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="sidebar-label truncate">Profile &amp; Password</span>
                </a>

                <a href="{{ route('landing') }}" target="_blank" rel="noopener" title="View Live Website"
                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-emerald-200/80 transition hover:bg-white/8 hover:text-[#FFAC00]">
                    <svg class="h-5 w-5 shrink-0 text-emerald-300/70 group-hover:text-[#FFAC00]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span class="sidebar-label truncate">View Live Site</span>
                </a>
            </nav>

            <!-- Sidebar Footer User Card -->
            <div class="border-t border-white/10 p-3">
                <a href="{{ route('admin.profile.edit') }}" title="Edit Profile & Password" class="flex items-center gap-3 rounded-xl bg-white/5 p-2.5 transition hover:bg-white/10">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#1A685B] text-xs font-extrabold text-[#FFAC00]">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                    </span>
                    <div class="sidebar-label min-w-0 flex-1 leading-tight">
                        <p class="truncate text-xs font-bold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-[11px] text-slate-400">{{ auth()->user()->email }}</p>
                    </div>
                </a>
            </div>
        </aside>

        <!-- Main Column (Pinned Top Header + Independently Scrollable Workspace & Footer) -->
        <div class="flex h-full min-w-0 flex-1 flex-col overflow-hidden">
            <!-- Executive Top Header Bar -->
            <header class="z-30 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 shadow-2xs sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        id="admin-sidebar-toggle"
                        aria-label="Toggle sidebar navigation"
                        aria-expanded="true"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-700 transition hover:border-[#1A685B] hover:bg-[#F9FDF7] hover:text-[#1A685B]"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="hidden text-[11px] font-bold uppercase tracking-wider text-slate-400 sm:block">
                            Admin Console / @yield('title', 'Dashboard')
                        </p>
                        <h1 class="font-display truncate text-base font-bold text-slate-950 sm:text-lg">@yield('heading', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2.5">
                    <a href="{{ route('admin.blogs.create') }}" class="hidden items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-[#1A685B] hover:text-[#1A685B] md:inline-flex">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        <span>New Blog</span>
                    </a>

                    <a href="{{ route('landing') }}" target="_blank" rel="noopener" class="hidden items-center gap-1.5 rounded-xl bg-[#F9FDF7] px-3 py-2 text-xs font-bold text-[#1A685B] ring-1 ring-[#1A685B]/20 transition hover:bg-[#1A685B] hover:text-white sm:inline-flex">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        <span>Live Site</span>
                    </a>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="hidden sm:inline">Sign Out</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Scrollable Main Content + Footer Container -->
            <div class="flex flex-1 flex-col overflow-y-auto">
                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    <div class="mx-auto max-w-7xl">
                        @if(session('success'))
                            <div role="status" class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-2xs">
                                <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if($errors->any())
                            <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-2xs">
                                <p class="font-bold">Please fix the following errors:</p>
                                <ul class="mt-1 list-disc pl-5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </main>

                <!-- Executive Admin Footer -->
                <footer class="mt-auto shrink-0 border-t border-slate-200 bg-white px-4 py-4 text-xs text-slate-500 sm:px-6 lg:px-8">
                    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 sm:flex-row">
                        <p>&copy; {{ date('Y') }} <strong class="text-slate-800">{{ $siteName }}</strong> Admin CMS &middot; Patna &amp; Ranchi SEO Platform</p>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('admin.leads.index') }}" class="hover:text-[#1A685B]">Leads</a>
                            <a href="{{ route('admin.locations.index') }}" class="hover:text-[#1A685B]">Locations</a>
                            <a href="{{ route('admin.blogs.index') }}" class="hover:text-[#1A685B]">Blogs</a>
                            <a href="{{ route('admin.settings.edit') }}" class="hover:text-[#1A685B]">Settings</a>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('admin-sidebar');
            const toggleBtn = document.getElementById('admin-sidebar-toggle');
            const closeBtn = document.getElementById('admin-mobile-close');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const labels = () => document.querySelectorAll('#admin-sidebar .sidebar-label');

            const applyDesktopCollapsed = (collapsed) => {
                if (!sidebar) return;
                if (collapsed) {
                    sidebar.classList.remove('lg:w-64');
                    sidebar.classList.add('lg:w-20');
                    labels().forEach((el) => el.classList.add('lg:hidden'));
                } else {
                    sidebar.classList.remove('lg:w-20');
                    sidebar.classList.add('lg:w-64');
                    labels().forEach((el) => el.classList.remove('lg:hidden'));
                }
            };

            if (localStorage.getItem('bpd_admin_sidebar_collapsed') === '1') {
                applyDesktopCollapsed(true);
            }

            const openMobile = () => {
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
            };
            const closeMobile = () => {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
            };

            toggleBtn?.addEventListener('click', () => {
                if (window.innerWidth >= 1024) {
                    const isCollapsed = sidebar.classList.contains('lg:w-20');
                    applyDesktopCollapsed(!isCollapsed);
                    localStorage.setItem('bpd_admin_sidebar_collapsed', !isCollapsed ? '1' : '0');
                    toggleBtn.setAttribute('aria-expanded', String(isCollapsed));
                } else {
                    const isOpen = !sidebar.classList.contains('-translate-x-full');
                    isOpen ? closeMobile() : openMobile();
                }
            });

            closeBtn?.addEventListener('click', closeMobile);
            backdrop?.addEventListener('click', closeMobile);
        });
    </script>
    @stack('scripts')
</body>
</html>
