@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="no-print">
        <x-page-header
            title="Trial Balance"
            description="Account balances summarized for {{ $period['month'] }}/{{ $period['year'] }}."
            :breadcrumbs="[['label' => 'Reports', 'href' => route('reports.index')], ['label' => 'Trial Balance', 'href' => '#']]"
        >
            <div class="flex items-center gap-2">
                <a href="{{ route('reports.trial-balance.xlsx', ['month' => $period['month'], 'year' => $period['year']]) }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-100">Export Excel (.xlsx)</a>
                <button type="button" onclick="window.print()" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Print</button>
                <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Back to Reports</a>
            </div>
        </x-page-header>

        <x-panel-card title="Report controls" description="Choose a month and year.">
            <form method="GET" action="{{ route('reports.trial-balance') }}" class="grid grid-cols-1 gap-3 md:grid-cols-3 md:items-end">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Month</label>
                    <input type="number" name="month" min="1" max="12" value="{{ old('month', $period['month'] ?? '') }}" class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm" required>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-slate-700">Year</label>
                    <input type="number" name="year" min="2000" max="2100" value="{{ old('year', $period['year'] ?? '') }}" class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm" required>
                </div>
                <div>
                    <button class="inline-flex w-full items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Generate</button>
                </div>
            </form>
        </x-panel-card>
    </div>

    @include('reports.partials.print_header', [
        'title' => 'Trial Balance',
        'periodLabel' => date('F Y', mktime(0, 0, 0, $period['month'], 1, $period['year'])),
    ])

    <x-panel-card title="Trial balance results" description="Balances grouped by account." class="overflow-hidden p-0" padding="p-0">
        @if(!empty($accounts) && is_array($accounts) && count($accounts))
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                    <thead class="bg-white text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            <th class="px-4 py-3">Account</th>
                            <th class="px-4 py-3 text-right">Debit</th>
                            <th class="px-4 py-3 text-right">Credit</th>
                            <th class="px-4 py-3 text-right font-black">Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-slate-700">
                        @foreach($accounts as $r)
                            <tr class="hover:bg-white/80">
                                <td class="px-4 py-2 font-bold text-sky-900">{{ $r['account']->code_gl_account }} - {{ $r['account']->title_gl_account }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format((float)($r['debit'] ?? 0), 2) }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format((float)($r['credit'] ?? 0), 2) }}</td>
                                <td class="px-4 py-2 text-right font-black text-sky-950">{{ number_format((float)($r['balance'] ?? 0), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-sky-50 font-black">
                            <td class="px-4 py-3 text-sky-900">TOTALS</td>
                            <td class="px-4 py-3 text-right text-sky-900">{{ number_format((float)($totals['debit'] ?? 0), 2) }}</td>
                            <td class="px-4 py-3 text-right text-sky-900">{{ number_format((float)($totals['credit'] ?? 0), 2) }}</td>
                            <td class="px-4 py-3 text-right text-sky-900">{{ number_format((float)(($totals['debit'] ?? 0) - ($totals['credit'] ?? 0)), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-sm font-bold text-slate-500">No trial balance data available for the selected period.</div>
        @endif
    </x-panel-card>
</div>
@endsection
