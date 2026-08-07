@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Statement Details"
        description="Review statement information and its ledger lines."
    />

    <div class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
        <x-panel-card title="Statement" description="Header information for this statement.">
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Statement No.</dt>
                    <dd class="mt-1 text-2xl font-black tracking-tight text-sky-950">{{ $statement->soa_no }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Date</dt>
                    <dd class="mt-1 text-sm font-extrabold text-slate-900">{{ $statement->soa_date }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Customer</dt>
                    <dd class="mt-1 text-sm font-bold text-slate-900">{{ $statement->customer->company ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</dt>
                    <dd class="mt-1 text-sm font-bold text-slate-900">{{ $statement->status ?? '-' }}</dd>
                </div>
            </div>
            @if($statement->soa_h_remarks)
                <div class="mt-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</dt>
                    <dd class="mt-1 rounded-2xl border border-sky-100 bg-sky-50/70 p-4 text-sm font-semibold text-slate-700">{{ $statement->soa_h_remarks }}</dd>
                </div>
            @endif
        </x-panel-card>

        <x-panel-card title="Totals" description="Summary balances for this statement.">
            <div class="mt-4 space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-bold text-slate-700">Charges</span>
                    <span class="text-sm font-extrabold text-slate-950">{{ $statement->total_charges ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-bold text-slate-700">Credits</span>
                    <span class="text-sm font-extrabold text-slate-950">{{ $statement->total_credits ?? 0 }}</span>
                </div>
                <div class="h-px bg-sky-100"></div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-bold text-slate-700">Amount Due</span>
                    <span class="text-sm font-extrabold text-sky-950">{{ $statement->total_amount_due ?? 0 }}</span>
                </div>
            </div>
        </x-panel-card>
    </div>

    <x-panel-card class="overflow-hidden p-0" padding="p-0" title="Ledger Lines" description="Lines associated with this statement.">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-sky-50">
                    <tr class="text-left text-sm font-extrabold text-sky-700">
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Reference</th>
                        <th class="px-5 py-3">Date</th>
                        <th class="px-5 py-3">Debit</th>
                        <th class="px-5 py-3">Credit</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-semibold text-slate-900">
                    @php
                        $details = $statement->details ?? collect();
                    @endphp
                    @forelse($details as $d)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3">{{ $d->trans_type ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $d->trans_no ?? '-' }}</td>
                            <td class="px-5 py-3">{{ optional($d->trans_date)->format('M d, Y') ?? '-' }}</td>
                            <td class="px-5 py-3">${{ number_format((float) ($d->charges ?? 0), 2) }}</td>
                            <td class="px-5 py-3">${{ number_format((float) ($d->credits ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm font-bold text-slate-500">No ledger lines found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel-card>
</div>
@endsection
