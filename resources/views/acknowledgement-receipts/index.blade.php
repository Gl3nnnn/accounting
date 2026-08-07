@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Acknowledgement Receipts"
        description="Supplier acknowledgement and VAT receipt records."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Acknowledgement Receipts', 'href' => route('acknowledgement-receipts.index')]]"
    >
        <a href="{{ route('acknowledgement-receipts.create') }}" data-modal="true" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">New Receipt</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ route('acknowledgement-receipts.index') }}" class="grid gap-4 sm:grid-cols-[1fr_auto_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search</label>
                    <input type="text" name="search_text" value="{{ request('search_text') }}" placeholder="Search AR no." class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Search</button>
                <a href="{{ route('acknowledgement-receipts.index') }}" class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Clear</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <x-sortable-th column="ack_rec_no" label="AR No." />
                        <x-sortable-th column="date_ack_rec" label="Date" />
                        <x-sortable-th column="supplier" label="Supplier" />
                        <x-sortable-th column="vatable" label="Vatable" class="text-right" />
                        <x-sortable-th column="input_vat" label="Input VAT" class="text-right" />
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($receipts as $receipt)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3 font-semibold text-slate-900">
                                <a href="{{ route('acknowledgement-receipts.show', $receipt) }}" data-modal="true" class="text-sky-700 hover:underline">{{ $receipt->ack_rec_no }}</a>
                            </td>
                            <td class="px-4 py-3">{{ optional($receipt->date_ack_rec)->format('M d, Y') }}</td>
                            <td class="px-4 py-3">{{ $receipt->supplier->company ?? $receipt->supplier->supplier_no ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">${{ number_format((float) $receipt->vatable_amt, 2) }}</td>
                            <td class="px-4 py-3 text-right">${{ number_format((float) $receipt->input_vat, 2) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('acknowledgement-receipts.show', $receipt) }}" data-modal="true" class="text-sky-700 hover:underline">View</a>
                                    <a href="{{ route('acknowledgement-receipts.edit', $receipt) }}" data-modal="true" class="text-emerald-700 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('acknowledgement-receipts.destroy', $receipt) }}" class="inline" onsubmit="return confirm('Delete this acknowledgement receipt?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm font-bold text-slate-500">No acknowledgement receipts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($receipts->hasPages())
            <div class="border-t border-sky-100/80 px-4 py-3"><x-table-summary :paginator="$receipts" />{{ $receipts->links() }}</div>
        @endif
    </x-panel-card>
</div>
@endsection
