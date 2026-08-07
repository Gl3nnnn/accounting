@extends('layouts.default')

@section('content')
<div class="space-y-6">
    @unless (request()->boolean('modal'))
    <x-page-header
        title="New Exchange Rate"
        description="Add a new USD to PHP exchange rate."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Exchange Rates', 'href' => url('/rates')], ['label' => 'New Rate', 'href' => url('/rates/create')]]"
    >
        <a href="{{ route('rates.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Back</a>
    </x-page-header>
    @endunless

    <x-panel-card>
        <form method="POST" action="{{ route('rates.store') }}" class="grid grid-cols-1 gap-y-5 gap-x-8 sm:grid-cols-2">
            @csrf

            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Date</label>
                <input
                    type="date"
                    name="as_of"
                    value="{{ old('as_of', date('Y-m-d')) }}"
                    class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                />
            </div>

            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Rate (₱/USD)</label>
                <input
                    type="number"
                    name="dollar_rate"
                    value="{{ old('dollar_rate') }}"
                    step="0.01"
                    placeholder="e.g. 50.00"
                    class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                    required
                />
            </div>

            <div class="sm:col-span-2 flex justify-end gap-3">
                <a href="{{ route('rates.index') }}" class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-6 py-2 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Cancel</a>
                <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Save</button>
            </div>
        </form>
    </x-panel-card>
</div>
@endsection
