@extends('admin.layouts.app')

@section('title', 'Location Pages')
@section('heading', 'Location-Wise SEO Pages')

@section('content')
    <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs lg:flex-row lg:items-center lg:justify-between">
        <search class="flex-1">
            <form action="{{ route('admin.locations.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
                    <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0011.01 11.01z" /></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search city, slug, localities..." class="min-h-[42px] w-full rounded-xl border border-slate-300 bg-slate-50 py-2 pr-3 pl-10 text-sm focus:border-[#1A685B] focus:bg-white focus:outline-none">
                </div>

                <select name="state" class="min-h-[42px] rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                    <option value="">All States</option>
                    @foreach($states as $st)
                        <option value="{{ $st }}" @selected($state === $st)>{{ $st }}</option>
                    @endforeach
                </select>

                <select name="status" class="min-h-[42px] rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                    <option value="">All Status</option>
                    <option value="1" @selected($status === '1')>Published</option>
                    <option value="0" @selected($status === '0')>Draft</option>
                </select>

                <select name="per_page" class="min-h-[42px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm" aria-label="Rows per page">
                    @foreach([10, 15, 25, 50] as $size)
                        <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }} / page</option>
                    @endforeach
                </select>

                <button type="submit" class="inline-flex min-h-[42px] items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800">
                    Filter
                </button>
                @if($search !== '' || $state !== '' || $status !== '')
                    <a href="{{ route('admin.locations.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-900">Reset</a>
                @endif
            </form>
        </search>

        <a href="{{ route('admin.locations.create') }}" class="inline-flex min-h-[42px] shrink-0 items-center justify-center gap-2 rounded-xl bg-[#1A685B] px-4 py-2 text-sm font-bold text-white shadow-xs hover:bg-[#122F2A]">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            <span>Add Location Page</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">City / District</th>
                        <th class="px-6 py-3.5">State &amp; Region</th>
                        <th class="px-6 py-3.5">SEO URL</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($locations as $loc)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4 font-bold text-slate-950">{{ $loc->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $loc->state }} &middot; <span class="text-xs text-slate-500">{{ $loc->region }}</span></td>
                            <td class="px-6 py-4 text-xs">
                                <a href="{{ route('locations.show', $loc->slug) }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-[#1A685B] hover:underline">
                                    <span>/detective-agency-in-{{ $loc->slug }}</span>
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $loc->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $loc->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.locations.edit', $loc) }}" title="Edit location" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-bold text-[#1A685B] hover:border-[#1A685B] hover:bg-[#F9FDF7]">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.locations.destroy', $loc) }}" method="POST" class="inline" onsubmit="return confirm('Delete this location page?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete location" class="inline-flex items-center gap-1 rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            <span>Delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">No locations match your search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($locations->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/50 px-6 py-4">
                {{ $locations->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>
@endsection
