@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit CVoucher" description="Update cash voucher header information and manage items." />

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

    <form method="POST" action="{{ route('cvouchers.update', $cvoucher->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-form-section title="CVoucher details" description="Header information for this cash voucher.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">CV No <span class="text-rose-500">*</span></label>
                    <input type="text" name="cv_no" value="{{ old('cv_no', $cvoucher->cv_no) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                    @error('cv_no') <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">CV Date</label>
                    <input type="date" name="cv_date" value="{{ old('cv_date', $cvoucher->cv_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Supplier <span class="text-rose-500">*</span></label>
                    <select name="supplier_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $cvoucher->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->company }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id') <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Amount</label>
                    <input type="number" name="total_amount" value="{{ old('total_amount', $cvoucher->total_amount) }}" step="0.01" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Status</label>
                    <select name="status" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        @foreach(['Pending', 'Posted', 'Cancelled'] as $st)
                            <option value="{{ $st }}" {{ old('status', $cvoucher->status) == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                    <textarea name="remarks" rows="3" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('remarks', $cvoucher->remarks) }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-sky-100/80 pt-4">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Update</button>
            </div>
        </x-form-section>
    </form>

    <x-panel-card title="CVoucher items" description="Invoice allocations included in this cash voucher.">
        <form method="POST" action="{{ route('cvouchers.addItem', $cvoucher->id) }}" class="mb-4 flex flex-wrap items-end gap-4 rounded-xl border border-sky-100 bg-sky-50/60 p-4">
            @csrf
            <div class="min-w-48 flex-1">
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Invoice</label>
                <select name="invoice_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                    <option value="">Select Invoice</option>
                    @foreach($invoices as $inv)
                        <option value="{{ $inv->id }}">{{ $inv->invoice_no }} - ₱{{ number_format($inv->total_amount, 2) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Amount</label>
                <input type="number" name="amount" step="0.01" placeholder="Amount" class="w-32 rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Tax</label>
                <input type="number" name="tax_amount" step="0.01" placeholder="Tax" class="w-24 rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Add</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <th class="px-4 py-3">Invoice No</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Tax</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($cvoucher->details as $detail)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->invoice?->invoice_no }}</td>
                            <td class="px-4 py-3">₱{{ number_format($detail->amount, 2) }}</td>
                            <td class="px-4 py-3">₱{{ number_format($detail->tax_amount, 2) }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">₱{{ number_format($detail->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('cvouchers.deleteItem', [$cvoucher->id, $detail->id]) }}" class="inline" onsubmit="return confirm('Delete this item?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm font-bold text-slate-500">No items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel-card>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection
