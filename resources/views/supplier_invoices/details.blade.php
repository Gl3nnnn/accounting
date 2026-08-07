@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-black tracking-tight text-sky-950">Supplier Invoice: {{ $invoice->invoice_no }}</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <x-panel-card title="Invoice details" description="Header information for this supplier invoice.">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Invoice No</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $invoice->invoice_no }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Invoice Date</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ optional($invoice->invoice_date)->format('M d, Y') ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Due Date</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ optional($invoice->due_date)->format('M d, Y') ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Supplier</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $invoice->supplier?->company ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Total Amount</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">₱{{ number_format((float)($invoice->total_amount ?? 0), 2) }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Tax Amount</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">₱{{ number_format((float)($invoice->tax_amount ?? 0), 2) }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Discount Amount</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">₱{{ number_format((float)($invoice->discount_amount ?? 0), 2) }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</dt>
                    <dd class="mt-1"><x-status-badge :tone="$invoice->status === 'Posted' ? 'emerald' : 'amber'" :value="$invoice->status ?? 'Pending'" /></dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4 sm:col-span-2">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $invoice->remarks ?? '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>

        <x-panel-card title="Audit trail" description="Who last touched this supplier invoice.">
            <dl class="space-y-3">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Created By</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $invoice->updater?->login_name ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Last Update</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $invoice->last_update ? \Carbon\Carbon::parse($invoice->last_update)->setTimezone('Asia/Manila')->format('m/d/Y H:i') : '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h2 class="text-lg font-semibold text-gray-700">Invoice Items</h2>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($invoice->items as $item)
                <tr>
                    <td class="px-6 py-4 text-gray-900">{{ $item->item?->desc_item ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-900">{{ number_format($item->quantity, 3) }}</td>
                    <td class="px-6 py-4 text-gray-900">₱{{ number_format((float)($item->unit_price ?? 0), 2) }}</td>
                    <td class="px-6 py-4 text-gray-900 font-medium text-right">₱{{ number_format((float)($item->total_price ?? 0), 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No items found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
