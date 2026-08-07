@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Acknowledgement Receipt: {{ $receipt->ack_rec_no }}"
        description="Supplier acknowledgement and VAT receipt details."
    />

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    <x-panel-card title="Receipt details" description="Supplier acknowledgement and VAT information.">
        <dl class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">AR No.</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->ack_rec_no }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Date</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ optional($receipt->date_ack_rec)->format('M d, Y') }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Supplier</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->supplier->company ?? $receipt->supplier->supplier_no ?? 'No supplier' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Cost Center</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->costCenter->name_cost_center ?? '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Supplier SI No.</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->sup_si_no_ar ?: '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Supplier OR No.</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $receipt->sup_or_no_ar ?: '-' }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Vatable Amount</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">${{ number_format((float) $receipt->vatable_amt, 2) }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Input VAT</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">${{ number_format((float) $receipt->input_vat, 2) }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">VAT Amount</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">${{ number_format((float) $receipt->vat_amt, 2) }}</dd>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Non-VAT Amount</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">${{ number_format((float) $receipt->non_vat_amt, 2) }}</dd>
            </div>
        </dl>

        @if($receipt->particulars)
            <div class="mt-5">
                <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Particulars</dt>
                <dd class="mt-1 rounded-2xl border border-sky-100 bg-sky-50/70 p-4 text-sm whitespace-pre-line text-slate-700">{{ $receipt->particulars }}</dd>
            </div>
        @endif
    </x-panel-card>
</div>
@endsection
