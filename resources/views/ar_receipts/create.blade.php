@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="New AR Receipt" description="Create an accounts receivable receipt." />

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

    <form method="POST" action="{{ route('ar-receipts.store') }}" class="space-y-6">
        @csrf

        <x-form-section title="Receipt details" description="AR receipt header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">AR No. <span class="font-normal normal-case text-slate-500">(leave blank to auto-generate)</span></label>
                    <input type="text" name="ar_no" value="{{ old('ar_no') }}" placeholder="AR-YYYYMM-XXXX" maxlength="20" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Customer <span class="text-rose-500">*</span></label>
                    <select name="customer_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                        <option value="">-- Select --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->company }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Receipt Date</label>
                    <input type="date" name="receipt_date" value="{{ old('receipt_date') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Check No.</label>
                    <input type="text" name="check_no" value="{{ old('check_no') }}" maxlength="20" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Check Date</label>
                    <input type="date" name="check_date" value="{{ old('check_date') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Name</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name') }}" maxlength="100" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Amount</label>
                    <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Status</label>
                    <select name="status" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        @foreach(['Draft', 'Pending', 'Posted', 'Paid', 'Cancelled'] as $st)
                            <option value="{{ $st }}" {{ old('status', 'Draft') == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                    <textarea name="remarks" rows="3" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('remarks') }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-sky-100/80 pt-4">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Save</button>
            </div>
        </x-form-section>
    </form>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection
