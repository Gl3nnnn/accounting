@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="no-print">
    <x-page-header
        :title="$title"
        :description="$description"
        :breadcrumbs="[['label' => 'Reports', 'href' => route('reports.index')], ['label' => $title, 'href' => '#']]"
    >
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.' . $reportKey . '-xlsx', ['month' => $period['month'], 'year' => $period['year']]) }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-100">Export Excel (.xlsx)</a>
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Print</button>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Back to Reports</a>
        </div>
    </x-page-header>

    <x-panel-card title="Report controls" description="Choose a period to generate the report.">
        <form method="GET" action="{{ route('reports.' . $reportKey) }}" class="grid grid-cols-1 gap-3 md:grid-cols-3 md:items-end">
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

    <x-panel-card title="Source tables" description="Legacy table availability and record counts.">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($summaries as $summary)
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <div class="text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">{{ $summary['table'] }}</div>
                    <div class="mt-1 text-lg font-bold {{ $summary['exists'] ? 'text-sky-950' : 'text-rose-700' }}">
                        {{ $summary['exists'] ? number_format($summary['count']) . ' records' : 'Missing table' }}
                    </div>
                </div>
            @endforeach
        </div>
    </x-panel-card>
    </div>

    @include('reports.partials.print_header', [
        'title' => $title,
        'periodLabel' => date('F Y', mktime(0, 0, 0, $period['month'], 1, $period['year'])),
    ])

    <x-panel-card title="Report output" description="Results for {{ $period['month'] ?? '-' }}/{{ $period['year'] ?? '-' }}." class="overflow-hidden p-0" padding="p-0">
        @if(!empty($rows))
            @php($headers = $columns ?? ['Account', 'Debit', 'Credit', 'Balance'])
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-sky-100 text-left text-sm">
                    <thead class="bg-white text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                        <tr>
                            @foreach($headers as $i => $header)
                                <th class="px-4 py-3 {{ $i === 0 ? '' : 'text-right' }}">{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sky-100 text-slate-700">
                        @php($lastGroup = null)
                        @foreach($rows as $row)
                            @if(!empty($row['group']) && $row['group'] !== $lastGroup)
                                <tr class="print-section-row bg-sky-50/70">
                                    <td colspan="{{ count($headers) }}" class="px-4 py-2 text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">{{ $row['group'] }}</td>
                                </tr>
                                @php($lastGroup = $row['group'])
                            @endif
                            <tr class="hover:bg-white/80">
                                <td class="px-4 py-2 font-bold text-sky-900">{{ $row['account_name'] }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($row['debit'], 2) }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($row['credit'], 2) }}</td>
                                <td class="px-4 py-2 text-right font-black text-sky-950">{{ number_format($row['balance'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-sm font-bold text-slate-500">No ledger rows matched this report for the selected period. The source table cards above show whether the legacy tables are available.</div>
        @endif
    </x-panel-card>
</div>
@endsection
