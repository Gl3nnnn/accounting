@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Payment: {{ $payment->pay_no }}"
        description="Review the payment header, audit details, and linked invoice items."
    />

    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <x-panel-card title="Payment details" description="Header information for this payment.">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Payment No</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $payment->pay_no }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Payment Date</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $payment->payment_date?->format('m/d/Y') ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Supplier</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $payment->supplier?->company ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Check No</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $payment->check_no ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Check Date</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $payment->check_date?->format('m/d/Y') ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Bank Name</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $payment->bank_name ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Total Amount</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">${{ number_format((float)($payment->total_amount ?? 0), 2) }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</dt>
                    <dd class="mt-1"><x-status-badge :tone="$payment->status === 'Posted' ? 'emerald' : 'amber'" :value="$payment->status ?? 'Pending'" /></dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4 sm:col-span-2">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $payment->remarks ?? '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>

        <x-panel-card title="Audit trail" description="Who last touched this payment.">
            <dl class="space-y-3">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Created By</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $payment->updater?->login_name ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Last Update</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $payment->last_update?->setTimezone('Asia/Manila')->format('m/d/Y H:i') ?? '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>
    </div>

    <x-panel-card title="Payment items" description="Invoice allocations included in this payment.">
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
                    @forelse($payment->details as $detail)
                        @php
                            $detailAmount = (float)($detail->amount ?? 0);
                            $detailTax = (float)($detail->invoice?->tax_amount ?? 0);
                            $detailTotal = $detailAmount + $detailTax;
                        @endphp
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->invoice?->invoice_no ?? '-' }}</td>
                            <td class="px-4 py-3">${{ number_format($detailAmount, 2) }}</td>
                            <td class="px-4 py-3">${{ number_format($detailTax, 2) }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">${{ number_format($detailTotal, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-600">No items found.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($payment->details->count() > 0)
                    @php
                        $totalAmount = $payment->details->sum(fn($d) => (float)($d->amount ?? 0));
                        $totalTax = $payment->details->sum(fn($d) => (float)($d->invoice?->tax_amount ?? 0));
                        $grandTotal = $totalAmount + $totalTax;
                    @endphp
                    <tfoot class="bg-sky-50/70">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-semibold text-slate-900">Total</td>
                            <td class="px-4 py-3 font-bold text-slate-900">${{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </x-panel-card>
</div>
@endsection