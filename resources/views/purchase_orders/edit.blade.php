@extends('layouts.default')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-black tracking-tight text-sky-950 mb-6">Edit Purchase Order</h1>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <ul class="list-disc pl-5 text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('purchase-orders.update', $order->id) }}" class="bg-white rounded-lg shadow p-6 mb-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">PO No. *</label>
                <input type="text" name="po_no" value="{{ old('po_no', $order->po_no) }}" class="w-full border rounded px-3 py-2" required maxlength="20">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Supplier *</label>
                <select name="supplier_id" data-searchable class="w-full border rounded px-3 py-2" required>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $order->supplier_id) == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->company }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">PO Date</label>
                <input type="date" name="po_date" value="{{ old('po_date', optional($order->po_date)->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Date</label>
                <input type="date" name="delivery_date" value="{{ old('delivery_date', optional($order->delivery_date)->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Terms</label>
                <input type="number" name="terms" value="{{ old('terms', $order->terms) }}" class="w-full border rounded px-3 py-2" min="0">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Total Amount</label>
                <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $order->total_amount) }}" class="w-full border rounded px-3 py-2" min="0">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="Pending" {{ old('status', $order->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Open" {{ old('status', $order->status) == 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="On Hold" {{ old('status', $order->status) == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                    <option value="Closed" {{ old('status', $order->status) == 'Closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                <textarea name="remarks" rows="3" class="w-full border rounded px-3 py-2">{{ old('remarks', $order->remarks) }}</textarea>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Update</button>
        </div>
    </form>

    <!-- Order Items Section -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Order Items</h2>

        <!-- Add Item Form -->
        <form method="POST" action="{{ route('purchase-orders.addItem', $order->id) }}" class="mb-6 rounded-xl border border-sky-100 bg-sky-50/60 p-4">
            @csrf
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-[2fr_1fr_1fr_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Item</label>
                    <select name="item_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-3 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                        <option value="">Select Item</option>
                        @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->desc_item }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Quantity</label>
                    <input type="number" name="quantity" step="0.001" min="0.001" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Unit Price</label>
                    <input type="number" name="unit_price" step="0.01" min="0" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-emerald-600 px-4 text-sm font-extrabold text-white shadow-sm transition hover:bg-emerald-500">Add Item</button>
            </div>
        </form>

        <!-- Items Table -->
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($order->items as $item)
                <tr>
                    <td class="px-4 py-3">{{ $item->item?->desc_item ?? '-' }}</td>
                    <td class="px-4 py-3">{{ number_format($item->quantity, 0) }}</td>
                    <td class="px-4 py-3">₱{{ number_format((float)($item->unit_price ?? 0), 2) }}</td>
                    <td class="px-4 py-3 text-right">
                        <form method="POST" action="{{ route('purchase-orders.deleteItem', [$order->id, $item->id]) }}" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Delete this item?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">No items added yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection