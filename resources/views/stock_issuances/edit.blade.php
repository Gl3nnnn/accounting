@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit Stock Issuance" description="Update the issuance header and manage issued items." />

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

    <form method="POST" action="{{ route('stock-issuances.update', $issuance->id) }}" class="space-y-6 max-w-3xl">
        @csrf
        @method('PUT')

        <x-form-section title="Issuance details" description="Stock issuance header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">SI No. <span class="text-rose-500">*</span></label>
                    <input type="text" name="si_no" value="{{ old('si_no', $issuance->si_no) }}" required maxlength="20" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Stock Requisition</label>
                    <select name="requisition_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">Select Requisition</option>
                        @foreach($requisitions as $req)
                            <option value="{{ $req->id }}" {{ old('requisition_id', $issuance->requisition_id) == $req->id ? 'selected' : '' }}>{{ $req->req_no }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Department <span class="text-rose-500">*</span></label>
                    <select name="department_id" data-searchable required class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">Select Department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $issuance->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name_department }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Issuance Date</label>
                    <input type="date" name="issuance_date" value="{{ old('issuance_date', optional($issuance->issuance_date)->format('Y-m-d')) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Amount</label>
                    <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $issuance->total_amount) }}" min="0" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Status</label>
                    @php
                        $issuanceStatus = old('status', $issuance->status ?? 'Pending');
                        $statusOptions = ['Pending', 'Posted', 'On Hold', 'Closed', 'Cancelled'];
                        if (!empty($issuance->status) && !in_array($issuance->status, $statusOptions, true)) {
                            $statusOptions[] = $issuance->status;
                        }
                    @endphp
                    <select name="status" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        @foreach($statusOptions as $st)
                            <option value="{{ $st }}" {{ $issuanceStatus == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                    <textarea name="remarks" rows="3" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('remarks', $issuance->remarks) }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-sky-100/80 pt-4">
                <a href="{{ route('stock-issuances.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Save Changes</button>
            </div>
        </x-form-section>
    </form>

    <x-panel-card title="Issued Items" description="Add or remove item lines on this issuance. The header Total Amount is recomputed automatically.">
        <form method="POST" action="{{ route('stock-issuances.addItem', $issuance->id) }}" id="add-item-form" class="mb-6 grid gap-4 rounded-xl border border-sky-100 bg-sky-50/60 p-4 sm:grid-cols-[2fr_1fr_1fr_auto] sm:items-end">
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
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Unit Cost</label>
                <input type="number" name="unit_cost" step="0.01" min="0" required class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Add Item</button>
        </form>

        <div id="stock-issuance-items-wrap">
            @include('stock_issuances._items', compact('issuance'))
        </div>
    </x-panel-card>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>

<script>
(function () {
    'use strict';

    function itemToast(message, type) {
        var stack = document.querySelector('.bb-toast-stack');
        if (!stack) {
            stack = document.createElement('div');
            stack.className = 'bb-toast-stack';
            document.body.appendChild(stack);
        }
        var toast = document.createElement('div');
        toast.className = 'bb-toast bb-toast--' + (type || 'success');
        toast.innerHTML = '<strong></strong><span></span>';
        toast.querySelector('strong').textContent = type === 'error' ? 'Error' : 'Success';
        toast.querySelector('span').textContent = message;
        stack.appendChild(toast);
        requestAnimationFrame(function () { toast.classList.add('is-visible'); });
        window.setTimeout(function () {
            toast.classList.remove('is-visible');
            window.setTimeout(function () { toast.remove(); }, 180);
        }, 3600);
    }

    function applyItems(data) {
        var wrap = document.getElementById('stock-issuance-items-wrap');
        if (wrap) wrap.innerHTML = data.html;
        if (typeof data.total_amount !== 'undefined') {
            var total = document.querySelector('input[name="total_amount"]');
            if (total) total.value = data.total_amount;
        }
    }

    var addForm = document.getElementById('add-item-form');
    if (addForm) {
        addForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var form = e.target;
            var btn = form.querySelector('button[type=submit]');
            btn.disabled = true;
            btn.textContent = 'Adding...';
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            }).then(function (res) {
                return res.json().then(function (data) {
                    if (!res.ok) {
                        var err = new Error(data.message || 'Could not add item.');
                        err.data = data;
                        throw err;
                    }
                    return data;
                });
            }).then(function (data) {
                applyItems(data);
                itemToast(data.message || 'Item added.', 'success');
                form.querySelector('input[name="quantity"]').value = '';
                form.querySelector('input[name="unit_cost"]').value = '';
            }).catch(function (err) {
                if (err.data) {
                    itemToast(err.data.message || 'Could not add item.', 'error');
                } else {
                    itemToast(err.message || 'Could not add item.', 'error');
                }
            }).finally(function () {
                btn.disabled = false;
                btn.textContent = 'Add Item';
            });
        });
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (!form.classList.contains('delete-item-form')) return;
        e.preventDefault();
        var message = form.getAttribute('data-confirm') || 'Delete this item?';
        if (!window.confirm(message)) return;
        var btn = form.querySelector('button[type=submit]');
        btn.disabled = true;
        btn.textContent = 'Deleting...';
        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (res) { return res.json(); }).then(function (data) {
            applyItems(data);
            itemToast(data.message || 'Deleted.', 'success');
        }).catch(function () {
            itemToast('Delete failed. Please try again.', 'error');
        }).finally(function () {
            btn.disabled = false;
            btn.textContent = 'Delete';
        });
    });
})();
</script>
@endsection
