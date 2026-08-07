@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-sky-950">Posting Engine</h1>
            <p class="text-sm text-slate-500">Select a month and year to post journal vouchers.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm font-bold text-emerald-600">{{ session('success') }}</div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-sky-100 bg-white/90 p-1 shadow-sm">
        <form method="POST" action="{{ url('/posting') }}" class="p-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700 mb-1">Month</label>
                    <select name="month" class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                        @for($m=1;$m<=12;$m++)
                            <option value="{{ $m }}" {{ old('month') == $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700 mb-1">Year</label>
                    <input type="number" name="year" value="{{ old('year', date('Y')) }}" min="2000" max="2100" class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70" required>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800">Post</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

