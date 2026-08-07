@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-100">New Purchase Order</h1>
        <p class="text-sm text-slate-400">Create a purchase order record.</p>
    </div>

    @if(session('success'))
        <div class="text-emerald-700">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="text-rose-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950/60">
        <form method="POST" action="{{ route('purchase-orders.store') }}" class="p-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1">PO No. <span class="text-slate-400 font-normal">(leave blank to auto-generate)</span></label>
                    <input type="text" name="po_no" value="{{ old('po_no') }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100" maxlength="20" placeholder="PO-YYYYMM-XXXX">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1">Supplier</label>
                    <select name="supplier_id" data-searchable class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100" required>
                        <option value="">-- Select --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->company }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1">PO Date</label>
                    <input type="date" name="po_date" value="{{ old('po_date') }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1">Delivery Date</label>
                    <input type="date" name="delivery_date" value="{{ old('delivery_date') }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1">Terms</label>
                    <input type="number" name="terms" value="{{ old('terms') }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100" min="0">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1">Total Amount</label>
                    <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount') }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100" min="0">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100">
                        <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Open" {{ old('status') == 'Open' ? 'selected' : '' }}>Open</option>
                        <option value="On Hold" {{ old('status') == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                        <option value="Closed" {{ old('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-200 mb-1">Remarks</label>
                    <textarea name="remarks" rows="3" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100">{{ old('remarks') }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save</button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection