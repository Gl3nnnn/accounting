@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Stock Requisition Details"
        description="Review the requisition summary and manage its items."
    />

    <x-panel-card title="Requisition summary" description="Header information for this requisition.">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Req No.</div>
                <div class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->req_no }}</div>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Req Date</div>
                <div class="mt-1 text-sm font-semibold text-slate-900">{{ optional($requisition->req_date)->format('M d, Y') ?? '-' }}</div>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Department</div>
                <div class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->department?->name_department ?? '-' }}</div>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Status</div>
                <div class="mt-1 text-sm font-semibold text-slate-900">{{ $requisition->status ?? '-' }}</div>
            </div>
        </div>

        @if(!empty($requisition->remarks))
            <div class="mt-5 rounded-2xl border border-sky-100 bg-white p-4">
                <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Remarks</div>
                <div class="mt-1 text-sm text-slate-700">{{ $requisition->remarks }}</div>
            </div>
        @endif
    </x-panel-card>

    <x-panel-card title="Requisition items" description="Items included in this requisition.">
        @if($requisition->details && $requisition->details->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100">
                    <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Quantity</th>
                            <th class="px-4 py-3">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                        @foreach($requisition->details as $i => $detail)
                            <tr class="hover:bg-sky-50/80">
                                <td class="px-4 py-3">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $detail->item?->desc_item ?? '-' }}</td>
                                <td class="px-4 py-3">{{ rtrim(rtrim(number_format($detail->quantity, 3), '0'), '.') }}</td>
                                <td class="px-4 py-3">{{ $detail->remarks ?? '-' }}</td>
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
@endsection
