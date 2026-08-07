@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Exchange Rate Details"
        description="View exchange rate details."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Exchange Rates', 'href' => url('/rates')], ['label' => 'Details', 'href' => url('/rates/' . $rate->id)]]"
    >
        <div class="flex items-center gap-2">
            <a href="{{ route('rates.edit', $rate->id) }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Edit</a>
            <a href="{{ route('rates.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Back</a>
        </div>
    </x-page-header>

    <x-panel-card>
        <dl class="grid grid-cols-1 gap-x-8 gap-y-4 sm:grid-cols-2 sm:gap-y-5">
            <div>
                <dt class="text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Date</dt>
                <dd class="mt-1 text-sm font-semibold text-sky-950">
                    @php
                        $rawDate = $rate->getRawOriginal('as_of');
                        echo ($rawDate && $rawDate !== '0000-00-00')
                            ? \Carbon\Carbon::parse($rawDate)->format('m/d/Y')
                            : '-';
                    @endphp
                </dd>
            </div>

            <div>
                <dt class="text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Rate (₱/USD)</dt>
                <dd class="mt-1 text-sm font-semibold text-sky-950">₱{{ number_format($rate->dollar_rate, 2) }}</dd>
            </div>
        </dl>
    </x-panel-card>
</div>
@endsection
