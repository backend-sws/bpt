@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Executive Dashboard')

@section('content')
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Leads</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-slate-950">{{ $stats['total'] }}</p>
                <a href="{{ route('admin.leads.index') }}" class="mt-2 inline-block text-xs font-bold text-[#1A685B] hover:underline">Manage Leads &rarr;</a>
            </div>
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F9FDF7] text-[#1A685B] ring-1 ring-[#1A685B]/15" aria-hidden="true">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </span>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-amber-600">New Inquiries</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-slate-950">{{ $stats['new'] }}</p>
                <a href="{{ route('admin.leads.index', ['status' => 'new']) }}" class="mt-2 inline-block text-xs font-bold text-[#1A685B] hover:underline">View New &rarr;</a>
            </div>
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-200" aria-hidden="true">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
            </span>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Location SEO Pages</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-slate-950">{{ $stats['locations_count'] }}</p>
                <a href="{{ route('admin.locations.index') }}" class="mt-2 inline-block text-xs font-bold text-[#1A685B] hover:underline">Manage Locations &rarr;</a>
            </div>
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-[#1A685B] ring-1 ring-emerald-200" aria-hidden="true">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </span>
        </div>

        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Blogs &amp; Services</p>
                <p class="font-display mt-2 text-3xl font-extrabold text-slate-950">{{ $stats['blogs_count'] }} <span class="text-base font-semibold text-slate-400">/</span> {{ $stats['services_count'] }}</p>
                <a href="{{ route('admin.blogs.index') }}" class="mt-2 inline-block text-xs font-bold text-[#1A685B] hover:underline">Manage Blogs &rarr;</a>
            </div>
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-50 text-sky-700 ring-1 ring-sky-200" aria-hidden="true">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
            </span>
        </div>
    </div>

    <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <div class="flex items-center gap-2.5">
                <svg class="h-5 w-5 text-[#1A685B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <h2 class="font-display text-base font-bold text-slate-950">Recent Client Inquiries</h2>
            </div>
            <a href="{{ route('admin.leads.index') }}" class="text-xs font-bold text-[#1A685B] hover:underline">
                View all leads &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Client</th>
                        <th class="px-6 py-3.5">Interest</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Received</th>
                        <th class="px-6 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentLeads as $lead)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-950">{{ $lead->name }}</p>
                                <p class="text-xs text-slate-500">{{ $lead->email ?: ($lead->phone ?: 'No email') }} @if($lead->company) &middot; {{ $lead->company }} @endif</p>
                            </td>
                            <td class="px-6 py-4 text-slate-700">{{ $lead->service_interest ?: 'General Inquiry' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ match($lead->status) {
                                    'new' => 'bg-indigo-100 text-indigo-700',
                                    'contacted' => 'bg-sky-100 text-sky-700',
                                    'qualified' => 'bg-amber-100 text-amber-800',
                                    'converted' => 'bg-emerald-100 text-emerald-700',
                                    default => 'bg-slate-100 text-slate-600',
                                } }}">
                                    {{ $lead->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-500">{{ $lead->created_at->diffForHumans() }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.leads.show', $lead) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-[#1A685B] hover:border-[#1A685B] hover:bg-[#F9FDF7]">
                                    Open
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">No leads yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
