@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="AR Receipt: {{ $receipt->ar_no }}"
        description="Review the AR receipt header information."
    />

    <x-panel-card title="Receipt details" description="Header information for this AR receipt.">
        <dl class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">AR No.</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->ar_no }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Receipt Date</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ optional($receipt->receipt_date)->format('M d, Y') ?? '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Customer</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->customer?->company ?? '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Total Amount</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">${{ number_format((float) ($receipt->total_amount ?? 0), 2) }}</dd>
            </div>
        </dl>
    </x-panel-card>
</div>
@endsection
