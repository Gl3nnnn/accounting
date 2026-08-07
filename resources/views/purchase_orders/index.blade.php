@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-100">Purchase Orders</h1>
            <p class="text-sm text-slate-400">Manage purchase order records.</p>
        </div>
        <a href="{{ route('purchase-orders.create') }}" data-modal="true" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">New PO</a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950/60">
        <form method="GET" action="{{ route('purchase-orders.index') }}" class="border-b border-slate-800 p-4">
            <div class="flex flex-col md:flex-row gap-3">
                <input name="search_text" value="{{ request('search_text') }}" placeholder="Search PO no., status, remarks..." class="min-w-0 flex-1 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                <select name="field" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    @php($currentField = request('field','po_no'))
                    <option value="po_no" {{ $currentField === 'po_no' ? 'selected' : '' }}>PO No.</option>
                    <option value="status" {{ $currentField === 'status' ? 'selected' : '' }}>Status</option>
                    <option value="remarks" {{ $currentField === 'remarks' ? 'selected' : '' }}>Remarks</option>
                </select>
                <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-700">Search</button>
                <a href="{{ route('purchase-orders.index') }}" class="rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-600 text-center">Clear</a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800">
                <thead class="bg-slate-900/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <x-sortable-th column="po_no" label="PO No." />
                        <x-sortable-th column="po_date" label="PO Date" />
                        <x-sortable-th column="supplier" label="Supplier" />
                        <x-sortable-th column="total_amount" label="Total Amount" class="text-right" />
                        <x-sortable-th column="status" label="Status" />
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-sm">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-900/70">
                            <td class="px-4 py-3 font-semibold text-indigo-200">
                                <a href="{{ route('purchase-orders.details', $order->id) }}">{{ $order->po_no }}</a>
                            </td>
                            <td class="px-4 py-3 text-slate-300">{{ optional($order->po_date)->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $order->supplier?->company ?? '-' }}</td>
                            <td class="px-4 py-3 text-right text-slate-300">₱{{ number_format((float)($order->total_amount ?? 0), 2) }}</td>
                            <td class="px-4 py-3 text-slate-300">{{ $order->status ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('purchase-orders.edit', $order->id) }}" data-modal="true" class="text-indigo-300 hover:text-indigo-200 mr-3">Edit</a>
                                <a href="{{ route('purchase-orders.details', $order->id) }}" data-modal="true" class="text-indigo-300 hover:text-indigo-200 mr-3">Details</a>
                                <form method="POST" action="{{ route('purchase-orders.destroy', $order->id) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300" onclick="return confirm('Delete this purchase order?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">No purchase orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-800 px-4 py-3"><x-table-summary :paginator="$orders" />{{ $orders->links() }}</div>
    </div>
</div>
@endsection

