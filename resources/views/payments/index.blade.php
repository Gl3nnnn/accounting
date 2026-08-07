@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Payments"
        description="Search and review payment transactions."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Payments', 'href' => route('payments.index')]]"
    >
        <a href="{{ route('payments.create') }}" data-modal="true" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">New Payment</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ route('payments.index') }}" class="grid gap-4 sm:grid-cols-[1fr_auto_auto_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search Field</label>
                    <select name="field" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                        <option value="pay_no" {{ request('field') == 'pay_no' ? 'selected' : '' }}>Payment No</option>
                        <option value="check_no" {{ request('field') == 'check_no' ? 'selected' : '' }}>Check No</option>
                        <option value="status" {{ request('field') == 'status' ? 'selected' : '' }}>Status</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search</label>
                    <input type="text" name="search_text" value="{{ request('search_text') }}" placeholder="Search payments..." class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                </div>
                <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Search</button>
                <a href="{{ route('payments.index') }}" class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Clear</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <x-sortable-th column="pay_no" label="Payment No" />
                        <x-sortable-th column="or_date" label="Date" />
                        <x-sortable-th column="supplier" label="Supplier" />
                        <x-sortable-th column="check_no" label="Check No" />
                        <x-sortable-th column="total_amount" label="Amount" class="text-right" />
                        <x-sortable-th column="status" label="Status" />
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3 font-semibold text-slate-900">
                                <a href="{{ route('payments.show', $payment->id) }}" data-modal="true" class="text-sky-700 hover:underline">{{ $payment->pay_no }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $payment->payment_date?->format('m/d/Y') }}</td>
                            <td class="px-4 py-3">{{ $payment->supplier?->company ?? $payment->customer?->company ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $payment->check_no ?: '-' }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900">${{ number_format($payment->total_amount, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $payment->status === 'Posted' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $payment->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('payments.show', $payment->id) }}" data-modal="true" class="text-sky-700 hover:underline">View</a>
                                    <a href="{{ route('payments.edit', $payment->id) }}" data-modal="true" class="text-emerald-700 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('payments.destroy', $payment->id) }}" class="inline" onsubmit="return confirm('Delete this payment?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm font-bold text-slate-500">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="border-t border-sky-100/80 px-4 py-3"><x-table-summary :paginator="$payments" />{{ $payments->links() }}</div>
        @endif
    </x-panel-card>
</div>
@endsection
