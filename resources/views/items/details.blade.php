@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-100">Item Details</h1>
        <a href="{{ route('items.index') }}" class="text-indigo-400 hover:text-indigo-300">← Back to Items</a>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Code</div>
            <div class="mt-1 text-lg font-semibold text-slate-100">{{ $item->code_item }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Description</div>
            <div class="mt-1 text-lg font-semibold text-slate-100">{{ $item->desc_item }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Brand</div>
            <div class="mt-1 text-slate-200">{{ $item->brand ?? '-' }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Unit</div>
            <div class="mt-1 text-slate-200">{{ $item->unit ?? '-' }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Category</div>
            <div class="mt-1 text-slate-200">{{ $item->category->name_item_category ?? '-' }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Unit Cost</div>
            <div class="mt-1 text-slate-200">₱{{ number_format($item->unit_cost ?? 0, 2) }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">On Hand</div>
            <div class="mt-1 text-slate-200">{{ $item->on_hand ?? 0 }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Reorder Level</div>
            <div class="mt-1 text-slate-200">{{ $item->reorder ?? 0 }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Overstock Level</div>
            <div class="mt-1 text-slate-200">{{ $item->overstock ?? 0 }}</div>
        </div>
        <div class="rounded-2xl border border-slate-700 bg-slate-800/50 p-4">
            <div class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Active</div>
            <div class="mt-1 text-slate-200">{{ $item->active === 'Y' ? 'Yes' : ($item->active === 'N' ? 'No' : '-') }}</div>
        </div>
    </div>

    <div class="flex gap-4">
        <a href="{{ route('items.edit', $item->id) }}"
            class="px-6 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-medium">Edit Item</a>
        <a href="{{ route('items.index') }}"
            class="px-6 py-2 rounded-lg border border-slate-700 hover:border-slate-600 text-slate-300 font-medium">Back</a>
    </div>
</div>
@endsection
