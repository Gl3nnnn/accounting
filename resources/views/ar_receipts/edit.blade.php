@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit AR Receipt" description="Update AR receipt details and manage applied amounts." />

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

    <form method="POST" action="{{ route('ar-receipts.update', $receipt->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-form-section title="Receipt details" description="AR receipt header information.">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">AR No. <span class="text-rose-500">*</span></label>
                    <input type="text" name="ar_no" value="{{ old('ar_no', $receipt->ar_no) }}" required maxlength="20" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Customer <span class="text-rose-500">*</span></label>
                    <select name="customer_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                        <option value="">-- Select --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $receipt->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->company }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Receipt Date</label>
                    <input type="date" name="receipt_date" value="{{ old('receipt_date', optional($receipt->receipt_date)->format('Y-m-d')) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Check No.</label>
                    <input type="text" name="check_no" value="{{ old('check_no', $receipt->check_no) }}" maxlength="20" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Check Date</label>
                    <input type="date" name="check_date" value="{{ old('check_date', optional($receipt->check_date)->format('Y-m-d')) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Name</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $receipt->bank_name) }}" maxlength="100" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Total Amount</label>
                    <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $receipt->total_amount) }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Status</label>
                    <select name="status" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        @foreach(['Draft', 'Pending', 'Posted', 'Paid', 'Cancelled'] as $st)
                            <option value="{{ $st }}" {{ old('status', $receipt->status) == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Remarks</label>
                    <textarea name="remarks" rows="3" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">{{ old('remarks', $receipt->remarks) }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-sky-100/80 pt-4">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Update</button>
            </div>
        </x-form-section>
    </form>

    <x-panel-card title="Applied amounts" description="Statement of account allocations for this receipt.">
        @if($receipt->details && $receipt->details->count())
            @php
                $totalApplied = $receipt->details->sum(fn($d) => (float) ($d->amountApplied ?? 0));
            @endphp
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100">
                    <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            <th class="px-4 py-3">Line</th>
                            <th class="px-4 py-3">SOA / Ref</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                        @foreach($receipt->details as $i => $detail)
                            <tr class="hover:bg-sky-50/80">
                                <td class="px-4 py-3">{{ $i + 1 }}</td>
                                <td class="px-4 py-3">{{ $detail->statementOfAccount?->soa_no ?? '-' }} - {{ $detail->statementOfAccount?->customer?->company ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-900">${{ number_format((float) ($detail->amountApplied ?? 0), 2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form method="POST" action="{{ route('ar-receipts.details.destroy', [$receipt->id, $detail->id]) }}" class="inline" onsubmit="return confirm('Remove this detail?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-sky-50/70">
                        <tr class="text-sm font-bold text-slate-900">
                            <td colspan="2" class="px-4 py-3 text-right">Total</td>
                            <td class="px-4 py-3 text-right">${{ number_format($totalApplied, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <p class="text-sm font-bold text-slate-500">No receipt details found. Add one below.</p>
        @endif

        <form method="POST" action="{{ route('ar-receipts.details.store', $receipt->id) }}" class="mt-4 flex flex-wrap items-end gap-4 rounded-xl border border-sky-100 bg-sky-50/60 p-4">
            @csrf
            <div class="min-w-48 flex-1">
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Statement of Account</label>
                <select name="soa_h_id" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                    <option value="">Select SOA</option>
                    @foreach($statements as $soa)
                        <option value="{{ $soa->id }}">{{ $soa->soa_no }} - {{ $soa->customer?->company ?? '-' }} ({{ optional($soa->soa_date)->format('M d, Y') ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Amount Applied</label>
                <input type="number" name="amountApplied" step="0.01" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Add Detail</button>
        </form>
    </x-panel-card>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection
