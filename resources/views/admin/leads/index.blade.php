@extends('admin.layouts.app')

@section('title', 'Client Leads')
@section('heading', 'Client Leads')

@section('content')
    <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs lg:flex-row lg:items-center lg:justify-between">
        <search class="flex-1">
            <form action="{{ route('admin.leads.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
                    <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0011.01 11.01z" /></svg>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, city, phone..." class="min-h-[42px] w-full rounded-xl border border-slate-300 bg-slate-50 py-2 pr-3 pl-10 text-sm focus:border-[#1A685B] focus:bg-white focus:outline-none">
                </div>

                <select name="status" class="min-h-[42px] rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="per_page" class="min-h-[42px] rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm" aria-label="Rows per page">
                    @foreach([10, 15, 25, 50] as $size)
                        <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }} / page</option>
                    @endforeach
                </select>

                <button type="submit" class="inline-flex min-h-[42px] items-center gap-1.5 rounded-xl bg-[#1A685B] px-4 py-2 text-sm font-bold text-white hover:bg-[#122F2A]">
                    Filter
                </button>
                @if($search !== '' || $status !== '')
                    <a href="{{ route('admin.leads.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-900">Reset</a>
                @endif
            </form>
        </search>

        <a href="{{ route('admin.leads.export') }}" class="inline-flex min-h-[42px] shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">
            <svg class="h-4 w-4 text-[#1A685B]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
            <span>Export CSV</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Lead</th>
                        <th class="px-6 py-3.5">Phone</th>
                        <th class="px-6 py-3.5">Service &amp; City</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Date</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leads as $lead)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-950">{{ $lead->name }}</p>
                                <p class="text-xs text-slate-500">{{ $lead->email ?: 'No email provided' }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-700">{{ $lead->phone ?: '—' }}</td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-900">{{ $lead->service_interest ?: 'General' }}</p>
                                @if($lead->company)
                                    <p class="text-xs text-slate-500">{{ $lead->company }}</p>
                                @endif
                            </td>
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
                            <td class="px-6 py-4 text-xs text-slate-500">{{ $lead->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.leads.show', $lead) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-[#1A685B] hover:border-[#1A685B] hover:bg-[#F9FDF7]">
                                        View / Edit
                                    </a>
                                    <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Delete this lead permanently?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-600 hover:text-white">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">No leads match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
            <div class="border-t border-slate-200 bg-slate-50/50 px-6 py-4">
                {{ $leads->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>
@endsection
