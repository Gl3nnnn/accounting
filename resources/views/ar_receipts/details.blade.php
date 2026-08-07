@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="AR Receipt: {{ $receipt->ar_no }}"
        description="Receipt information and related statement of account allocations."
    />

    <x-panel-card title="Receipt details" description="Header information for this AR receipt.">
        <dl class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">AR No.</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->ar_no }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Receipt Date</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ optional($receipt->receipt_date)->format('M d, Y') ?? '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->status ?? '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Customer</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->customer?->company ?? '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Check No.</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->check_no ?? '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Amount</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">${{ number_format((float) ($receipt->total_amount ?? 0), 2) }}</dd>
            </div>
        </dl>

        @if(!empty($receipt->remarks))
            <div class="mt-5">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</dt>
                <dd class="mt-1 rounded-2xl border border-sky-100 bg-sky-50/70 p-4 text-sm text-slate-700">{{ $receipt->remarks }}</dd>
            </div>
        @endif
    </x-panel-card>

    <x-panel-card title="Applied amounts" description="Statement of account allocations for this receipt.">
        @if($receipt->details && $receipt->details->count())
            @php
                $totalApplied = $receipt->details->sum(fn($d) => (float) ($d->amountApplied ?? 0));
            @endphp
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100">
                    <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            <th class="px-4 py-3">Line</th>
                            <th class="px-4 py-3">SOA / Ref</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                        @foreach($receipt->details as $i => $detail)
                            <tr class="hover:bg-sky-50/80">
                                <td class="px-4 py-3">{{ $i + 1 }}</td>
                                <td class="px-4 py-3">{{ $detail->statementOfAccount?->soa_no ?? '-' }} - {{ $detail->statementOfAccount?->customer?->company ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-900">${{ number_format((float) ($detail->amountApplied ?? 0), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-sky-50/70">
                        <tr class="text-sm font-bold text-slate-900">
                            <td colspan="2" class="px-4 py-3 text-right">Total</td>
                            <td class="px-4 py-3 text-right">${{ number_format($totalApplied, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <p class="text-sm font-bold text-slate-500">No receipt details found.</p>
        @endif
    </x-panel-card>
</div>
@endsection
