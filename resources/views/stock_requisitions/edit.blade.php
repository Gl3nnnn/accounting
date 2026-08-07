@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit Stock Requisition" description="Update the requisition header and manage its items." />

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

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

    <form method="POST" action="{{ route('stock-requisitions.update', $requisition->id) }}" class="space-y-6 max-w-3xl">
        @csrf
        @method('PUT')

        <x-form-section title="Requisition details" description="Stock requisition header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Req No. <span class="text-rose-500">*</span></label>
                    <input type="text" name="req_no" value="{{ old('req_no', $requisition->req_no) }}" required maxlength="20" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Department <span class="text-rose-500">*</span></label>
                    <select name="department_id" data-searchable required class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">Select Department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $requisition->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name_department }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Req Date</label>
                    <input type="date" name="req_date" value="{{ old('req_date', optional($requisition->req_date)->format('Y-m-d')) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Status</label>
                    @php
                        $reqStatus = old('status', $requisition->status ?? 'Pending');
                        $reqStatusOptions = ['Pending', 'Open', 'On Hold', 'Closed'];
                        if (!empty($requisition->status) && !in_array($requisition->status, $reqStatusOptions, true)) {
                            $reqStatusOptions[] = $requisition->status;
                        }
                    @endphp
                    <select name="status" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        @foreach($reqStatusOptions as $st)
                            <option value="{{ $st }}" {{ $reqStatus == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                    <textarea name="remarks" rows="3" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('remarks', $requisition->remarks) }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-sky-100/80 pt-4">
                <a href="{{ route('stock-requisitions.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Save Changes</button>
            </div>
        </x-form-section>
    </form>

    <x-panel-card title="Requisition items" description="Add, edit, or remove requisition line items.">
        <form method="POST" action="{{ route('stock-requisitions.addItem', $requisition->id) }}" class="mb-5 grid gap-3 rounded-2xl border border-sky-100 bg-sky-50/60 p-4 sm:grid-cols-[2fr_1fr_1fr_auto] sm:items-end">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Item</label>
                <select name="item_id" data-searchable required class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                    <option value="">Select Item</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->desc_item }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Quantity</label>
                <input type="number" name="quantity" step="0.001" min="0.001" placeholder="Quantity" required class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                <input type="text" name="remarks" placeholder="Remarks" class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-emerald-600 px-5 text-sm font-extrabold text-white shadow-sm transition hover:bg-emerald-500">Add Item</button>
        </form>

        @if($requisition->details && $requisition->details->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100">
                    <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Quantity</th>
                            <th class="px-4 py-3">Remarks</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                        @foreach($requisition->details as $i => $detail)
                            <tr class="hover:bg-sky-50/80">
                                <td class="px-4 py-3">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->item?->desc_item ?? '-' }}</td>
                                <td class="px-4 py-3">{{ rtrim(rtrim(number_format((float)$detail->quantity, 3), '0'), '.') }}</td>
                                <td class="px-4 py-3">{{ $detail->remarks ?? '-' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('stock-requisitions.items.edit', [$requisition->id, $detail->id]) }}" data-modal="true" class="text-emerald-700 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('stock-requisitions.deleteItem', [$requisition->id, $detail->id]) }}" class="inline" onsubmit="return confirm('Delete this item?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-sky-200 bg-sky-50/60 p-4 text-sm text-slate-600">No requisition items found.</div>
        @endif
    </x-panel-card>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection
