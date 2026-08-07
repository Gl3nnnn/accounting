@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Stock Issuance: {{ $issuance->si_no }}"
        description="Review the issuance header and issued items."
    />

    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <x-panel-card title="Issuance details" description="Header information for this issuance.">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">SI No</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuance->si_no }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Issuance Date</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ optional($issuance->issuance_date)->format('M d, Y') ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Department</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuance->department?->name_department ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Stock Requisition</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuance->requisition?->req_no ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Total Amount</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">₱{{ number_format((float)($issuance->total_amount ?? 0), 2) }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</dt>
                    <dd class="mt-1"><x-status-badge :tone="$issuance->status === 'Posted' ? 'emerald' : 'amber'" :value="$issuance->status ?? 'Pending'" /></dd>
                </div>
                @if(!empty($issuance->remarks))
                    <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4 sm:col-span-2">
                        <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</dt>
                        <dd class="mt-1 text-sm text-slate-700">{{ $issuance->remarks }}</dd>
                    </div>
                @endif
            </dl>
        </x-panel-card>

        <x-panel-card title="Audit trail" description="Who last touched this issuance.">
            <dl class="space-y-3">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Created By</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuance->updater?->login_name ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Last Update</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $issuance->last_update ? \Carbon\Carbon::parse($issuance->last_update)->setTimezone('Asia/Manila')->format('m/d/Y H:i') : '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>
    </div>

    <x-panel-card title="Issued Items" description="Items included in this issuance.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Item</th>
                        <th class="px-4 py-3">Quantity</th>
                        <th class="px-4 py-3 text-right">Unit Cost</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($issuance->details as $i => $detail)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3">{{ $i + 1 }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->item?->desc_item ?? '-' }}</td>
                            <td class="px-4 py-3">{{ rtrim(rtrim(number_format((float)$detail->quantity, 3), '0'), '.') }}</td>
                            <td class="px-4 py-3 text-right">₱{{ number_format((float)($detail->unit_cost ?? 0), 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900">₱{{ number_format((float)($detail->total_cost ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-600">No items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel-card>
</div>
@endsection
