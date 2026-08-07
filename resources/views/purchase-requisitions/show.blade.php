@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Purchase Requisition" description="View purchase requisition #{{ $requisition->req_no }}">
        <a href="{{ route('purchase-requisitions.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-sm font-semibold text-sky-700 shadow-sm transition hover:bg-sky-50">← Back</a>
    </x-page-header>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-panel-card title="Requisition details" description="Header information for this requisition.">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Req No</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->req_no }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Req Date</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->req_date?->format('M d, Y') ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Department</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->department?->name_department ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Employee</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->employee?->emp_name ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</dt>
                    <dd class="mt-1">
                        @php($status = $requisition->status ?? 'Pending')
                        <x-status-badge :tone="match($status) { 'Closed' => 'emerald', 'Open' => 'sky', 'On Hold' => 'amber', 'Pending' => 'amber', default => 'slate' }" :value="$status" />
                    </dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Void</dt>
                    <dd class="mt-1">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $requisition->void === 'Y' ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $requisition->void === 'Y' ? 'Void' : 'Active' }}
                        </span>
                    </dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4 sm:col-span-2">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $requisition->remarks ?? '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>

        <x-panel-card title="Audit trail" description="Who last touched this requisition.">
            <dl class="space-y-3">
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Created By</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->updater?->login_name ?? '-' }}</dd>
                </div>
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <dt class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Last Update</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->last_update ? \Carbon\Carbon::parse($requisition->last_update)->setTimezone('Asia/Manila')->format('M d, Y H:i') : '-' }}</dd>
                </div>
            </dl>
        </x-panel-card>
    </div>

    <x-panel-card title="Requested items" description="Line items requested for this purchase requisition.">
        @if($requisition->items && $requisition->items->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100">
                    <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Quantity</th>
                            <th class="px-4 py-3 text-right">Est. Price</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                        @foreach($requisition->items as $i => $item)
                            <tr class="hover:bg-sky-50/80">
                                <td class="px-4 py-3">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $item->item?->desc_item ?? '-' }}</td>
                                <td class="px-4 py-3">{{ rtrim(rtrim(number_format((float)$item->quantity, 3), '0'), '.') }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format((float)$item->estimated_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-sky-200 bg-sky-50/60 p-4 text-sm text-slate-600">No requested items found.</div>
        @endif
    </x-panel-card>
</div>
@endsection
