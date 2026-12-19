@extends('admin.layouts.app')

@section('title', 'Lead: ' . $lead->name)
@section('heading', 'Lead Details')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.leads.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
            &larr; Back to all leads
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-7">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 pb-4">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-950">{{ $lead->name }}</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        @if($lead->email)
                            <a href="mailto:{{ $lead->email }}" class="text-blue-700 hover:underline">{{ $lead->email }}</a>
                        @else
                            <span class="text-slate-400">No email provided</span>
                        @endif
                        @if($lead->phone) &middot; <a href="tel:{{ $lead->phone }}" class="hover:underline">{{ $lead->phone }}</a> @endif
                    </p>
                    @if($lead->phone)
                        @php
                            $leadWa = preg_replace('/\D/', '', $lead->phone);
                            if (strlen($leadWa) === 10) {
                                $leadWa = '91' . $leadWa;
                            }
                        @endphp
                        <a href="https://wa.me/{{ $leadWa }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700">
                            Reply on WhatsApp
                        </a>
                    @endif
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">
                    {{ $lead->statusLabel() }}
                </span>
            </div>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Company</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $lead->company ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Service Interest</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $lead->service_interest ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Budget Range</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $lead->budget_range ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Submitted</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $lead->created_at->format('M d, Y H:i') }}</dd>
                </div>
            </dl>

            <div class="mt-6 border-t border-slate-200 pt-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Client Message</h3>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-800">
                    {{ $lead->message ?: 'No message provided.' }}
                </p>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-5">
            <form action="{{ route('admin.leads.update', $lead) }}" method="POST" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                @csrf
                @method('PATCH')
                <h3 class="text-base font-bold text-slate-950">Update Status &amp; Notes</h3>

                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">Pipeline Status</label>
                    <select id="status" name="status" class="mt-1.5 block min-h-[46px] w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900">
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $lead->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-semibold text-slate-700">Internal Notes</label>
                    <textarea id="notes" name="notes" rows="5" placeholder="Add call notes, follow-up dates, proposal details..." class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">{{ old('notes', $lead->notes) }}</textarea>
                </div>

                <button type="submit" class="inline-flex min-h-[46px] w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">
                    Save Lead Updates
                </button>
            </form>

            <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Delete this lead permanently?');" class="rounded-2xl border border-rose-200 bg-rose-50/60 p-5">
                @csrf
                @method('DELETE')
                <p class="text-xs font-semibold text-rose-800">Danger Zone</p>
                <button type="submit" class="mt-3 inline-flex min-h-[42px] items-center justify-center rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white hover:bg-rose-700">
                    Delete Lead
                </button>
            </form>
        </div>
    </div>
@endsection
