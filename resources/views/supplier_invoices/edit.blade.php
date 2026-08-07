@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit Supplier Invoice" description="Update supplier invoice header information." />

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <div class="font-semibold">Please fix the following:</div>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('supplier-invoices.update', $invoice->id) }}" class="space-y-6 max-w-3xl">
        @csrf
        @method('PUT')

        <x-form-section title="Invoice details" description="Supplier invoice header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Invoice No <span class="text-rose-500">*</span></label>
                    <input type="text" name="invoice_no" required value="{{ old('invoice_no', $invoice->invoice_no) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Supplier <span class="text-rose-500">*</span></label>
                    <select name="supplier_id" data-searchable required class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ (string)$invoice->supplier_id === (string)$sup->id ? 'selected' : '' }}>
                                {{ $sup->company }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Invoice Date</label>
                    <input type="date" name="invoice_date" value="{{ old('invoice_date', optional($invoice->invoice_date)->format('Y-m-d')) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date', optional($invoice->due_date)->format('Y-m-d')) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Amount</label>
                    <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $invoice->total_amount) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Tax Amount</label>
                    <input type="number" step="0.01" name="tax_amount" value="{{ old('tax_amount', $invoice->tax_amount) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Terms (days)</label>
                    <input type="number" name="terms" min="0" value="{{ old('terms', $invoice->terms) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Status</label>
                    @php
                        $invoiceStatus = old('status', $invoice->status ?? 'Pending');
                        $statusOptions = ['Pending', 'Posted', 'On Hold', 'Closed', 'Cancelled'];
                        if (!empty($invoice->status) && !in_array($invoice->status, $statusOptions, true)) {
                            $statusOptions[] = $invoice->status;
                        }
                    @endphp
                    <select name="status" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        @foreach($statusOptions as $st)
                            <option value="{{ $st }}" {{ $invoiceStatus == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                    <input type="text" name="remarks" value="{{ old('remarks', $invoice->remarks) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-sky-100/80 pt-4">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Save Changes</button>
            </div>
        </x-form-section>
    </form>

    <x-panel-card title="Invoice Items" description="Add or remove item lines on this invoice. The header Total Amount is recomputed automatically.">
        <form method="POST" action="{{ route('supplier-invoices.addItem', $invoice->id) }}" class="mb-6 grid gap-4 rounded-xl border border-sky-100 bg-sky-50/60 p-4 sm:grid-cols-[2fr_1fr_1fr_auto] sm:items-end">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Item</label>
                <select name="item_id" data-searchable required class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                    <option value="">Select Item</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->desc_item }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Quantity</label>
                <input type="number" name="quantity" step="0.001" min="0.001" required class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Unit Price</label>
                <input type="number" name="unit_price" step="0.01" min="0" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Add Item</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <th class="px-4 py-3">Item</th>
                        <th class="px-4 py-3">Quantity</th>
                        <th class="px-4 py-3">Unit Price</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($invoice->items as $line)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $line->item?->desc_item ?? '-' }}</td>
                            <td class="px-4 py-3">{{ number_format((float)$line->quantity, 3) }}</td>
                            <td class="px-4 py-3">₱{{ number_format((float)($line->unit_price ?? 0), 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900">₱{{ number_format((float)($line->total_price ?? 0), 2) }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('supplier-invoices.deleteItem', [$invoice->id, $line->id]) }}" class="inline" onsubmit="return confirm('Delete this item?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-600">No items added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel-card>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection
