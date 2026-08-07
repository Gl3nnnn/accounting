@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit Statement" description="Update the statement information." />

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

    <form method="POST" action="/statements/{{ $statement->id }}" class="space-y-6">
        @csrf
        @method('PUT')
        <x-form-section title="Statement details" description="Customer statement header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Statement No.</label>
                    <input type="text" name="soa_no" value="{{ old('soa_no', $statement->soa_no) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Customer</label>
                    <select name="customer_h_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_h_id', $statement->customer_h_id) == $c->id ? 'selected' : '' }}>{{ $c->company }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Statement Date</label>
                    <input type="date" name="soa_date" value="{{ old('soa_date', $statement->soa_date) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Status</label>
                    <select name="status" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="">Select status</option>
                        @foreach(['Draft', 'Posted', 'Paid', 'Overdue', 'Cancelled'] as $status)
                            <option value="{{ $status }}" {{ old('status', $statement->status) == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">From Date</label>
                    <input type="date" name="period_from" value="{{ old('period_from', $statement->period_from) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">To Date</label>
                    <input type="date" name="period_to" value="{{ old('period_to', $statement->period_to) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Charges</label>
                    <input type="number" step="0.01" name="total_charges" value="{{ old('total_charges', $statement->total_charges) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Credits</label>
                    <input type="number" step="0.01" name="total_credits" value="{{ old('total_credits', $statement->total_credits) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Amount Due</label>
                    <input type="number" step="0.01" name="total_amount_due" value="{{ old('total_amount_due', $statement->total_amount_due) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
            </div>
            <div class="mt-4">
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                <textarea name="soa_h_remarks" rows="4" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('soa_h_remarks', $statement->soa_h_remarks) }}</textarea>
            </div>
        </x-form-section>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Update</button>
        </div>
    </form>

    <x-panel-card title="Ledger Lines" description="Lines associated with this statement.">
        @if($statement->details && $statement->details->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100">
                    <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Reference</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3 text-right">Debit</th>
                            <th class="px-4 py-3 text-right">Credit</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                        @foreach($statement->details as $d)
                            <tr class="hover:bg-sky-50/80">
                                <td class="px-4 py-3">{{ $d->trans_type ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $d->trans_no ?? '-' }}</td>
                                <td class="px-4 py-3">{{ optional($d->trans_date)->format('M d, Y') ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-900">${{ number_format((float) ($d->charges ?? 0), 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-900">${{ number_format((float) ($d->credits ?? 0), 2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('statements.details.destroy', [$statement->id, $d->id]) }}" class="inline" onsubmit="return confirm('Remove this ledger line?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm font-bold text-slate-500">No ledger lines found. Add one below.</p>
        @endif

        <form method="POST" action="{{ route('statements.details.store', $statement->id) }}" class="mt-4 grid gap-4 rounded-xl border border-sky-100 bg-sky-50/60 p-4 sm:grid-cols-2 lg:grid-cols-5">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Type</label>
                <select name="trans_type" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                    <option value="">Select type</option>
                    @foreach(['Charge', 'Credit', 'Payment'] as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Reference</label>
                <input type="text" name="trans_no" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Date</label>
                <input type="date" name="trans_date" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Debit</label>
                <input type="number" name="charges" step="0.01" min="0" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Credit</label>
                <input type="number" name="credits" step="0.01" min="0" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <div class="sm:col-span-2 lg:col-span-5">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Add Ledger Line</button>
            </div>
        </form>
    </x-panel-card>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection
