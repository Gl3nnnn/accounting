@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-sky-950">Trial Balance</h1>
            <p class="text-sm text-slate-500">Month: {{ $month ?? '-' }} | Year: {{ $year ?? '-' }}</p>
        </div>
        <a href="{{ url('/posting') }}" class="rounded-xl border border-sky-200 bg-white px-4 py-2 text-sm font-bold text-sky-950 shadow-sm transition hover:bg-sky-50">Back to Posting</a>
    </div>

    <div class="overflow-hidden rounded-[1.5rem] border border-sky-100 bg-white/90 shadow-sm">
        <div class="p-5 border-b border-sky-50">
            <form method="GET" action="{{ url('/posting/trial-balance') }}" class="flex flex-col sm:flex-row gap-4 sm:items-end">
                <div class="flex-1">
                    <label class="block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700 mb-1">Month</label>
                    <input type="number" name="month" min="1" max="12" value="{{ old('month', $month ?? '') }}" class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700 mb-1">Year</label>
                    <input type="number" name="year" min="2000" max="2100" value="{{ old('year', $year ?? '') }}" class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                </div>
                <button class="rounded-2xl bg-sky-950 px-6 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Generate</button>
            </form>
        </div>

        <div class="p-0">
            @if(!empty($balances) && is_array($balances) && count($balances))
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead class="bg-sky-50 text-xs font-extrabold uppercase tracking-wider text-sky-700">
                            <tr>
                                <th class="px-6 py-4">Account</th>
                                <th class="px-6 py-4 text-right">Debit</th>
                                <th class="px-6 py-4 text-right">Credit</th>
                                <th class="px-6 py-4 text-right font-black">Balance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sky-50 text-sm font-semibold text-slate-900">
                            @php
                                $totalDebit = 0;
                                $totalCredit = 0;
                            @endphp
                            @foreach($balances as $r)
                                @php
                                    $totalDebit += (float)($r['debit'] ?? 0);
                                    $totalCredit += (float)($r['credit'] ?? 0);
                                @endphp
                                <tr class="hover:bg-sky-50/50 transition">
                                    <td class="px-6 py-4 font-bold text-sky-900">{{ $r['account']->code_gl_account }} - {{ $r['account']->title_gl_account }}</td>
                                    <td class="px-6 py-4 text-right text-slate-600">{{ number_format((float)($r['debit'] ?? 0), 2) }}</td>
                                    <td class="px-6 py-4 text-right text-slate-600">{{ number_format((float)($r['credit'] ?? 0), 2) }}</td>
                                    <td class="px-6 py-4 text-right font-black text-sky-950">{{ number_format((float)($r['balance'] ?? 0), 2) }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-sky-50 font-black">
                                <td class="px-6 py-4 text-sky-900">TOTALS</td>
                                <td class="px-6 py-4 text-right text-sky-900">{{ number_format($totalDebit, 2) }}</td>
                                <td class="px-6 py-4 text-right text-sky-900">{{ number_format($totalCredit, 2) }}</td>
                                <td class="px-6 py-4 text-right text-sky-900">{{ number_format($totalDebit - $totalCredit, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center text-sm font-bold text-slate-500">No trial balance data available for the selected period.</div>
            @endif
        </div>
    </div>
</div>
@endsection
