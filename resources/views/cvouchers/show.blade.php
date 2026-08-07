@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="CVoucher: {{ $cvoucher->cv_no }}"
        description="Review the cash voucher header, audit details, and linked invoice items."
    />

    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <x-panel-card title="CVoucher details" description="Header information for this cash voucher.">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">CV No</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $cvoucher->cv_no }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">CV Date</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $cvoucher->cv_date?->format('m/d/Y') }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Supplier</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $cvoucher->supplier?->company }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Total Amount</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">₱{{ number_format($cvoucher->total_amount, 2) }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</dt>
                    <dd class="mt-1">
                        <form method="POST" action="{{ route('cvouchers.updateStatus', $cvoucher->id) }}" class="inline">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                                @foreach(['Pending', 'Posted', 'Cancelled'] as $st)
                                    <option value="{{ $st }}" {{ $cvoucher->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </form>
                    </dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $cvoucher->remarks ?? '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>

        <x-panel-card title="Audit trail" description="Who last touched this cash voucher.">
            <dl class="space-y-3">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Created By</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $cvoucher->updater?->login_name ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Last Update</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $cvoucher->last_update ? \Carbon\Carbon::parse($cvoucher->last_update)->setTimezone('Asia/Manila')->format('m/d/Y H:i') : '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>
    </div>

    <x-panel-card title="CVoucher items" description="Invoice allocations included in this cash voucher.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <th class="px-4 py-3">Invoice No</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Tax</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($cvoucher->details as $detail)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->invoice?->invoice_no }}</td>
                            <td class="px-4 py-3">₱{{ number_format($detail->amount, 2) }}</td>
                            <td class="px-4 py-3">₱{{ number_format($detail->tax_amount, 2) }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">₱{{ number_format($detail->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm font-bold text-slate-500">No items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel-card>
</div>
@endsection
