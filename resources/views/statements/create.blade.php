@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Create Statement of Account" description="Add a new customer statement." />

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3">
            <div class="text-sm font-extrabold text-rose-800">Please fix the following:</div>
            <div class="mt-2 space-y-1 text-sm font-semibold text-rose-700">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="/statements" class="space-y-6">
        @csrf
        <x-form-section title="Statement details" description="Customer statement header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Statement No. <span class="font-semibold normal-case tracking-normal text-slate-500">(leave blank to auto-generate)</span></label>
                    <input type="text" name="soa_no" value="{{ old('soa_no') }}" placeholder="SOA-YYYYMM-XXXX" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Customer</label>
                    <select name="customer_h_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">Select customer</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_h_id') == $c->id ? 'selected' : '' }}>{{ $c->company }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Statement Date</label>
                    <input type="date" name="soa_date" value="{{ old('soa_date') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Status</label>
                    <select name="status" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">Select status</option>
                        @foreach(['Draft', 'Posted', 'Paid', 'Overdue', 'Cancelled'] as $status)
                            <option value="{{ $status }}" {{ old('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">From Date</label>
                    <input type="date" name="period_from" value="{{ old('period_from') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">To Date</label>
                    <input type="date" name="period_to" value="{{ old('period_to') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Charges</label>
                    <input type="number" step="0.01" name="total_charges" value="{{ old('total_charges') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Credits</label>
                    <input type="number" step="0.01" name="total_credits" value="{{ old('total_credits') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Amount Due</label>
                    <input type="number" step="0.01" name="total_amount_due" value="{{ old('total_amount_due') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
            </div>
            <div class="mt-4">
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                <textarea name="soa_h_remarks" rows="4" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('soa_h_remarks') }}</textarea>
            </div>
        </x-form-section>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Save</button>
        </div>
    </form>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection
