@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Beginning Inventory"
        description="Set item balances as of a date."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Beginning Inventory', 'href' => route('beginning-inventory.index')]]"
    />

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700">{{ session('error') }}</div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <form method="GET" action="{{ route('beginning-inventory.index') }}" class="border-b border-sky-100/80 p-5">
            <div class="grid gap-4 sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Item Category</label>
                    <select name="item_category_id" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">-- Select --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ ($itemCategoryId ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name_item_category ?? $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Item Code</label>
                    <input type="text" name="item_code" value="{{ $itemCode ?? '' }}" placeholder="Search by code..." class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">As Of</label>
                    <input type="date" name="as_of" value="{{ $asOf ?? '' }}" required class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Refresh</button>
            </div>
        </form>

        @if(isset($rows) && count($rows) > 0)
            <form method="POST" action="{{ route('beginning-inventory.store') }}" id="beginning-inventory-form" class="space-y-6 pb-20">
                @csrf

                <x-panel-card class="overflow-hidden p-0" padding="p-0">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100">
                            <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                                <tr>
                                    <th class="px-4 py-3"> </th>
                                    <th class="px-4 py-3">Item</th>
                                    <th class="px-4 py-3">As Of</th>
                                    <th class="px-4 py-3 text-right">Unit</th>
                                    <th class="px-4 py-3 text-right">Balance</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                                @foreach($rows as $row)
                                    <tr class="hover:bg-sky-50/80">
                                        <td class="px-4 py-3">
                                            <input type="checkbox" name="del_{{ $row->id }}" class="rounded border-sky-300 text-sky-700 focus:ring-sky-300">
                                            <input type="hidden" name="id_{{ $row->id }}" value="{{ $row->id }}">
                                        </td>
                                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $row->code_item ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $row->as_of ? \Carbon\Carbon::parse($row->as_of)->format('M d, Y') : '-' }}</td>
                                        <td class="px-4 py-3 text-right">{{ $row->unit ?? '-' }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <input type="text" class="w-32 text-right rounded-xl border border-sky-200 bg-white px-3 py-1.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" name="bal_{{ $row->id }}" value="{{ number_format((float)$row->bal, 0, '.', '') }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-panel-card>

                <input type="hidden" name="item_category_id" value="{{ $itemCategoryId }}">
                <input type="hidden" name="item_code" value="{{ $itemCode ?? '' }}">
                <input type="hidden" name="as_of" value="{{ $asOf }}">
            </form>
        @else
            <div class="p-8 text-center text-sm font-bold text-slate-500">
                Select an item category or item code and an As Of date to load balances.
            </div>
        @endif
    </x-panel-card>
</div>
@endsection

@section('sticky_footer')
    @if(isset($rows) && count($rows) > 0)
        <div class="fixed bottom-0 left-0 right-0 z-40 border-t border-sky-100 bg-white/95 px-4 py-3 shadow-lg shadow-sky-950/10 backdrop-blur">
            <div class="mx-auto flex w-full max-w-[92rem] flex-wrap items-center justify-between gap-3">
                <span class="text-sm font-bold text-slate-500">{{ count($rows) }} {{ count($rows) === 1 ? 'item' : 'items' }}</span>
                <div class="flex flex-wrap gap-3">
                    <button type="submit" form="beginning-inventory-form" name="delete_bal" value="1" class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-5 py-2.5 text-sm font-extrabold text-rose-600 shadow-sm transition hover:bg-rose-50" onclick="return confirm('Delete selected items?')">Delete</button>
                    <button type="submit" form="beginning-inventory-form" name="save_bal" value="1" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Save</button>
                </div>
            </div>
        </div>
    @endif
@endsection
