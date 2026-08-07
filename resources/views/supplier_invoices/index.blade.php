@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Supplier Invoices"
        description="Search and review supplier invoice records."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Supplier Invoices', 'href' => route('supplier-invoices.index')]]"
    >
        <a href="{{ route('supplier-invoices.create') }}" data-modal="true" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">New Invoice</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ route('supplier-invoices.index') }}" class="grid gap-4 sm:grid-cols-[1fr_auto_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search</label>
                    <input type="text" name="search_text" value="{{ request('search_text') }}" placeholder="Search invoices..." class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Search</button>
                <a href="{{ route('supplier-invoices.index') }}" class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Clear</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <x-sortable-th column="invoice_no" label="Invoice No" />
                        <x-sortable-th column="supplier" label="Supplier" />
                        <x-sortable-th column="invoice_date" label="Date" />
                        <x-sortable-th column="total_amount" label="Amount" class="text-right" />
                        <x-sortable-th column="status" label="Status" />
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($invoices as $inv)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3 font-semibold text-slate-900">
                                <a href="{{ route('supplier-invoices.details', $inv->id) }}" data-modal="true" class="text-sky-700 hover:underline">{{ $inv->invoice_no }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $inv->supplier->company ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $inv->invoice_date?->format('m/d/Y') }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900">₱{{ number_format($inv->total_amount, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $inv->status === 'Posted' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $inv->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('supplier-invoices.details', $inv->id) }}" data-modal="true" class="text-sky-700 hover:underline">View</a>
                                    <a href="{{ route('supplier-invoices.edit', $inv->id) }}" data-modal="true" class="text-emerald-700 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('supplier-invoices.destroy', $inv->id) }}" class="inline" onsubmit="return confirm('Delete this invoice?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm font-bold text-slate-500">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="border-t border-sky-100/80 px-4 py-3"><x-table-summary :paginator="$invoices" />{{ $invoices->links() }}</div>
        @endif
    </x-panel-card>
</div>
@endsection
