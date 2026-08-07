@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="no-print">
    <x-page-header
        title="General Ledger"
        description="Inspect posted journal entries for the selected month and account."
        :breadcrumbs="[['label' => 'Reports', 'href' => route('reports.index')], ['label' => 'General Ledger', 'href' => '#']]"
    >
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.general-ledger.xlsx', ['month' => $period['month'], 'year' => $period['year'], 'account_id' => $account_id ?? '']) }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-100">Export Excel (.xlsx)</a>
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">Print</button>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Back to Reports</a>
        </div>
    </x-page-header>

    <x-panel-card title="Report controls" description="Choose a period and optional account filter.">
        <form method="GET" action="{{ route('reports.general-ledger') }}" class="grid grid-cols-1 gap-3 md:grid-cols-4 md:items-end">
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Month</label>
                <input type="number" name="month" min="1" max="12" value="{{ old('month', $period['month'] ?? '') }}" class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Year</label>
                <input type="number" name="year" min="2000" max="2100" value="{{ old('year', $period['year'] ?? '') }}" class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm" required>
            </div>
            <div>
                <label class="mb-1 block text-sm font-semibold text-slate-700">Account</label>
                <select name="account_id" data-searchable class="w-full rounded-xl border border-sky-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm">
                    <option value="">All accounts</option>
                    @foreach($glAccounts as $gl)
                        <option value="{{ $gl->id }}" @selected((string)($account_id ?? '') === (string)$gl->id)>{{ $gl->code_gl_account }} - {{ $gl->title_gl_account }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button class="inline-flex w-full items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Generate</button>
            </div>
        </form>
    </x-panel-card>
    </div>

    @include('reports.partials.print_header', [
        'title' => 'General Ledger',
        'periodLabel' => date('F Y', mktime(0, 0, 0, $period['month'], 1, $period['year'])),
    ])

    <x-panel-card title="Ledger results" description="Posted entries grouped by account." class="overflow-hidden p-0" padding="p-0">
        @if(!empty($result) && is_array($result) && count($result))
            <div class="p-4 sm:p-5">
                @foreach($result as $accountGroup)
                    <div class="mb-6 rounded-2xl border border-sky-100 bg-sky-50/50 p-4">
                        <h3 class="text-lg font-black text-sky-950">
                            {{ $accountGroup['account']->code_gl_account ?? '-' }} - {{ $accountGroup['account']->title_gl_account ?? 'Unknown' }}
                        </h3>
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-sky-100">
                                <thead class="bg-white text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                                    <tr>
                                        <th class="px-4 py-3">Date</th>
                                        <th class="px-4 py-3">Ref</th>
                                        <th class="px-4 py-3 text-right">Debit</th>
                                        <th class="px-4 py-3 text-right">Credit</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                                    @foreach($accountGroup['entries'] as $entry)
                                        <tr class="hover:bg-white/80">
                                            <td class="px-4 py-2">{{ $entry->trans_date }}</td>
                                            <td class="px-4 py-2">{{ $entry->source_no ?? '-' }}</td>
                                            <td class="px-4 py-2 text-right">{{ number_format((float)($entry->deb_amount ?? 0), 2) }}</td>
                                            <td class="px-4 py-2 text-right">{{ number_format((float)($entry->cred_amount ?? 0), 2) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="bg-white font-semibold">
                                        <td class="px-4 py-2" colspan="2">Total</td>
                                        <td class="px-4 py-2 text-right">{{ number_format((float)($accountGroup['total_debit'] ?? 0), 2) }}</td>
                                        <td class="px-4 py-2 text-right">{{ number_format((float)($accountGroup['total_credit'] ?? 0), 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-8 text-center text-sm font-bold text-slate-500">No general ledger data available for the selected period.</div>
        @endif
    </x-panel-card>
</div>

<script src="{{ asset('js/searchable-select.js') }}?v=20260805-2"></script>
@endsection