@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="no-print">
    <x-page-header
        title="Cash Flow"
        description="Preview cash movements for the selected period, classified by activity."
        :breadcrumbs="[['label' => 'Reports', 'href' => route('reports.index')], ['label' => 'Cash Flow', 'href' => '#']]"
    >
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.cash-flow.xlsx', ['month' => $period['month'], 'year' => $period['year']]) }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-100">Export Excel (.xlsx)</a>
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Print</button>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Back to Reports</a>
        </div>
    </x-page-header>

    <x-panel-card title="Report controls" description="Select the period to calculate cash flow.">
        <form method="GET" action="{{ route('reports.cash-flow') }}" class="grid grid-cols-1 gap-3 md:grid-cols-2 md:items-end">
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Month</label>
                <input type="number" name="month" min="1" max="12" value="{{ old('month', $period['month'] ?? '') }}" class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Year</label>
                <input type="number" name="year" min="2000" max="2100" value="{{ old('year', $period['year'] ?? '') }}" class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm" required>
            </div>
            <div>
                <button class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Generate</button>
            </div>
        </form>
    </x-panel-card>
    </div>

    @include('reports.partials.print_header', [
        'title' => 'Cash Flow Statement',
        'periodLabel' => date('F Y', mktime(0, 0, 0, $period['month'], 1, $period['year'])),
    ])

    @if(!empty($sections) && is_array($sections) && count($sections))
        @foreach($sections as $section)
            <x-panel-card :title="$section['section']" description="Cash movements in this activity section." class="overflow-hidden p-0" padding="p-0">
                @if(!empty($section['rows']) && count($section['rows']))
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-sky-100">
                            <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                                <tr>
                                    <th class="px-4 py-3">GL Account</th>
                                    <th class="px-4 py-3 text-right">Debit</th>
                                    <th class="px-4 py-3 text-right">Credit</th>
                                    <th class="px-4 py-3 text-right">Net</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                                @foreach($section['rows'] as $r)
                                    <tr class="hover:bg-sky-50/70">
                                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $r['account_name'] ?? '-' }}</td>
                                        <td class="px-4 py-3 text-right">{{ number_format((float)($r['debit'] ?? 0), 2) }}</td>
                                        <td class="px-4 py-3 text-right">{{ number_format((float)($r['credit'] ?? 0), 2) }}</td>
                                        <td class="px-4 py-3 text-right {{ ($r['net'] ?? 0) >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format((float)($r['net'] ?? 0), 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-sky-50 font-bold text-slate-900">
                                    <td class="px-4 py-3" colspan="3">Section total</td>
                                    <td class="px-4 py-3 text-right">{{ number_format((float)($section['total'] ?? 0), 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="p-8 text-center text-sm font-bold text-slate-500">No activity in this section for the selected period.</div>
                @endif
            </x-panel-card>
        @endforeach

        <x-panel-card title="Cash flow summary" description="Reconciliation of activity sections against the cash & bank movement." class="overflow-hidden p-0" padding="p-0">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100 text-sm text-slate-700">
                    <tbody class="divide-y divide-sky-100">
                        <tr class="hover:bg-sky-50/70">
                            <td class="px-4 py-3 font-semibold text-slate-900">Net cash flow (Operating + Investing + Financing)</td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900">{{ number_format((float)($net_activities ?? 0), 2) }}</td>
                        </tr>
                        <tr class="hover:bg-sky-50/70">
                            <td class="px-4 py-3 font-semibold text-slate-900">Net change in cash & bank</td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900">{{ number_format((float)($net_cash_change ?? 0), 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-panel-card>
    @else
        <x-panel-card title="Cash flow results" description="No data for the selected period." class="overflow-hidden p-0" padding="p-0">
            <div class="p-8 text-center text-sm font-bold text-slate-500">No cash flow data available for the selected period.</div>
        </x-panel-card>
    @endif
</div>
@endsection
