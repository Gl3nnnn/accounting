@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="no-print">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-100">{{ $viewTitle ?? 'AR Company Charge' }}</h1>
            <p class="text-sm text-slate-400">Month: {{ $period['month'] ?? '-' }} | Year: {{ $period['year'] ?? '-' }}</p>
        </div>
        <div class="flex items-center gap-2">
            @php
                $exportRoute = match ($mode) {
                    'personal' => route('reports.ar-personal-accounts-xlsx', ['month' => $period['month'], 'year' => $period['year']]),
                    'collections' => route('reports.collections-xlsx', ['month' => $period['month'], 'year' => $period['year']]),
                    'ledger' => route('reports.customer-ledger-xlsx', ['month' => $period['month'], 'year' => $period['year']]),
                    default => route('reports.ar-company-charge-xlsx', ['month' => $period['month'], 'year' => $period['year']]),
                };
            @endphp
            <a href="{{ $exportRoute }}"
               class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Export Excel (.xlsx)</a>
            <button type="button" onclick="window.print()" class="rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-600">Print</button>
            <a href="{{ route('reports.index') }}" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-700">Back to Reports</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950/60">
        <div class="p-4 border-b border-slate-800">
            <form method="GET" action="{{ url()->current() }}" class="grid grid-cols-1 md:grid-cols-2 gap-3 md:items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Month</label>
                    <input type="number" name="month" min="1" max="12" value="{{ old('month', $period['month'] ?? '') }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Year</label>
                    <input type="number" name="year" min="2000" max="2100" value="{{ old('year', $period['year'] ?? '') }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100" required>
                </div>
                <div>
                    <button class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-500">Generate</button>
                </div>
            </form>
        </div>
    </div>
    </div>

    @include('reports.partials.print_header', [
        'title' => $viewTitle ?? 'AR Company Charge',
        'periodLabel' => date('F Y', mktime(0, 0, 0, $period['month'], 1, $period['year'])),
    ])

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950/60">
        <div class="p-4">
            @if(!empty($rows) && count($rows))
                <div class="overflow-x-auto">
                    @if($mode === 'collections')
                        <table class="min-w-full divide-y divide-slate-800">
                            <thead class="bg-slate-900/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">AR No.</th>
                                    <th class="px-4 py-3">Date</th>
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3 text-right">Amount</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800 text-sm text-slate-300">
                                @foreach($rows as $r)
                                    <tr class="hover:bg-slate-900/70">
                                        <td class="px-4 py-3 font-semibold text-indigo-200">{{ $r['ar_no'] ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $r['receipt_date'] ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $r['customer'] ?? '-' }}</td>
                                        <td class="px-4 py-3 text-right">{{ number_format((float)($r['amount'] ?? 0), 2) }}</td>
                                        <td class="px-4 py-3">{{ $r['status'] ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $r['remarks'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <table class="min-w-full divide-y divide-slate-800">
                            <thead class="bg-slate-900/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3 text-right">Debit</th>
                                    <th class="px-4 py-3 text-right">Credit</th>
                                    <th class="px-4 py-3 text-right">Balance (Debit - Credit)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800 text-sm text-slate-300">
                                @foreach($rows as $r)
                                    <tr class="hover:bg-slate-900/70">
                                        <td class="px-4 py-3 font-semibold text-indigo-200">{{ $r['name'] ?? '-' }}</td>
                                        <td class="px-4 py-3 text-right">{{ number_format((float)($r['debit'] ?? 0), 2) }}</td>
                                        <td class="px-4 py-3 text-right">{{ number_format((float)($r['credit'] ?? 0), 2) }}</td>
                                        <td class="px-4 py-3 text-right">{{ number_format((float)($r['balance'] ?? 0), 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            @else
                <div class="text-slate-400">No data available for the selected period.</div>
            @endif
        </div>
    </div>
@endsection
