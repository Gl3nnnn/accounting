@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="no-print">
    <x-page-header
        title="Income Statement"
        description="Review revenue, expense, and net income for the selected period."
        :breadcrumbs="[['label' => 'Reports', 'href' => route('reports.index')], ['label' => 'Income Statement', 'href' => '#']]"
    >
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.income-statement.xlsx', ['month' => $period['month'], 'year' => $period['year']]) }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-100">Export Excel (.xlsx)</a>
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Print</button>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Back to Reports</a>
        </div>
    </x-page-header>

    <x-panel-card title="Report controls" description="Choose the period to generate the statement.">
        <form method="GET" action="{{ route('reports.income-statement') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label class="mb-1 block text-sm font-semibold text-slate-700">Month</label>
                <input type="number" name="month" min="1" max="12" value="{{ old('month', $period['month'] ?? '') }}" class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm" required>
            </div>
            <div class="flex-1">
                <label class="mb-1 block text-sm font-semibold text-slate-700">Year</label>
                <input type="number" name="year" min="2000" max="2100" value="{{ old('year', $period['year'] ?? '') }}" class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm" required>
            </div>
            <button class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Generate</button>
        </form>
    </x-panel-card>
    </div>

    @include('reports.partials.print_header', [
        'title' => 'Income Statement',
        'periodLabel' => date('F Y', mktime(0, 0, 0, $period['month'], 1, $period['year'])),
    ])

    <x-panel-card title="Statement output" description="The financial statement result for the selected period." class="overflow-hidden p-0" padding="p-0">
        @if((!empty($revenues) || !empty($expenses)) && (count($revenues ?? []) || count($expenses ?? [])))
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100">
                    <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                        <tr class="print-section-row bg-sky-50/70">
                            <td colspan="2" class="px-4 py-2 font-bold text-emerald-700">REVENUES</td>
                        </tr>
                        @foreach($revenues ?? [] as $r)
                            <tr class="hover:bg-sky-50/70">
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $r['account']->code_gl_account }} - {{ $r['account']->title_gl_account }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format((float)($r['amount'] ?? 0), 2) }}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-sky-50/80 font-semibold">
                            <td class="px-4 py-3 text-emerald-700">Total Revenue</td>
                            <td class="px-4 py-3 text-right text-emerald-700">{{ number_format((float)($total_revenue ?? 0), 2) }}</td>
                        </tr>
                        <tr class="print-section-row bg-sky-50/70">
                            <td colspan="2" class="px-4 py-2 font-bold text-rose-700">EXPENSES</td>
                        </tr>
                        @foreach($expenses ?? [] as $e)
                            <tr class="hover:bg-sky-50/70">
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $e['account']->code_gl_account }} - {{ $e['account']->title_gl_account }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format((float)($e['amount'] ?? 0), 2) }}</td>
                            </tr>
                        @endforeach
                        <tr class="bg-sky-50/80 font-semibold">
                            <td class="px-4 py-3 text-rose-700">Total Expense</td>
                            <td class="px-4 py-3 text-right text-rose-700">{{ number_format((float)($total_expense ?? 0), 2) }}</td>
                        </tr>
                        <tr class="bg-sky-100 font-semibold">
                            <td class="px-4 py-3 text-slate-900">NET INCOME</td>
                            <td class="px-4 py-3 text-right {{ ($net_income ?? 0) >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ number_format((float)($net_income ?? 0), 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-sm font-bold text-slate-500">No income statement data available for the selected period.</div>
        @endif
    </x-panel-card>
</div>
@endsection
