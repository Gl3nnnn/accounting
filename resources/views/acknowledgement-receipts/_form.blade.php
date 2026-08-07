@csrf

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">AR No. <span class="font-normal normal-case text-slate-500">(leave blank to auto-generate)</span></label>
        <input name="ack_rec_no" value="{{ old('ack_rec_no', $receipt->ack_rec_no) }}" placeholder="AR-YYYYMM-XXXX" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
        @error('ack_rec_no')<p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Date</label>
        <input type="date" name="date_ack_rec" value="{{ old('date_ack_rec', optional($receipt->date_ack_rec)->format('Y-m-d')) }}" required class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
        @error('date_ack_rec')<p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Supplier</label>
        <select name="supplier_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            <option value="">No supplier</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $receipt->supplier_id) === $supplier->id)>{{ $supplier->company ?? $supplier->supplier_no ?? $supplier->id }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Cost Center</label>
        <select name="cost_center_id" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            <option value="">No cost center</option>
            @foreach($costCenters as $costCenter)
                <option value="{{ $costCenter->id }}" @selected(old('cost_center_id', $receipt->cost_center_id) === $costCenter->id)>{{ $costCenter->code_cost_center }} - {{ $costCenter->name_cost_center }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Supplier SI No.</label>
        <input name="sup_si_no_ar" value="{{ old('sup_si_no_ar', $receipt->sup_si_no_ar) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
    </div>
    <div>
        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Supplier OR No.</label>
        <input name="sup_or_no_ar" value="{{ old('sup_or_no_ar', $receipt->sup_or_no_ar) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
    </div>
    @foreach(['vatable_amt' => 'Vatable Amount', 'input_vat' => 'Input VAT', 'vat_amt' => 'VAT Amount', 'non_vat_amt' => 'Non-VAT Amount'] as $field => $label)
        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">{{ $label }}</label>
            <input type="number" step="0.01" min="0" name="{{ $field }}" value="{{ old($field, $receipt->{$field}) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
        </div>
    @endforeach
    <div class="sm:col-span-2">
        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Particulars</label>
        <textarea name="particulars" rows="4" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('particulars', $receipt->particulars) }}</textarea>
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3 border-t border-sky-100/80 pt-4">
    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Save Receipt</button>
</div>
