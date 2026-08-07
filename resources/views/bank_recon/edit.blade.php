@extends('layouts.default')

@section('content')
    <div class="space-y-6">
        @unless (request()->boolean('modal'))
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-sky-950">Edit Bank Reconciliation</h1>
                <p class="mt-1 text-sm text-slate-600">Update reconciliation details.</p>
            </div>

            <a
                href="/bank-recon"
                class="inline-flex items-center justify-center rounded-2xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50"
            >
                Back
            </a>
        </div>
        @endunless

        <div class="rounded-[1.5rem] border border-sky-100 bg-white/90 p-5 shadow-sm">
            <form method="POST" action="/bank-recon/{{ $recon->id }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Statement Date</label>
                        <input
                            type="date"
                            name="date_stmnt"
                            value="{{ old('date_stmnt', $recon->date_stmnt) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Account ID</label>
                        <input
                            type="text"
                            name="bank_account_id"
                            value="{{ old('bank_account_id', $recon->bank_account_id) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Beginning Date</label>
                        <input
                            type="date"
                            name="date_begin"
                            value="{{ old('date_begin', $recon->date_begin) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Beginning Balance</label>
                        <input
                            type="number"
                            name="balance_beg"
                            value="{{ old('balance_beg', $recon->balance_beg) }}"
                            step="0.01"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Ending Balance</label>
                        <input
                            type="number"
                            name="balance_end"
                            value="{{ old('balance_end', $recon->balance_end) }}"
                            step="0.01"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Service Charges</label>
                        <input
                            type="number"
                            name="service_charge"
                            value="{{ old('service_charge', $recon->service_charge) }}"
                            step="0.01"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Service GL Account ID</label>
                        <input
                            type="text"
                            name="service_gl_account_id"
                            value="{{ old('service_gl_account_id', $recon->service_gl_account_id) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Interest Earned</label>
                        <input
                            type="number"
                            name="interest_earned"
                            value="{{ old('interest_earned', $recon->interest_earned) }}"
                            step="0.01"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Interest GL Account ID</label>
                        <input
                            type="text"
                            name="interest_gl_account_id"
                            value="{{ old('interest_gl_account_id', $recon->interest_gl_account_id) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-6 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800"
                    >
                        Update
                    </button>

                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-2xl border border-rose-200 bg-white px-6 py-2.5 text-sm font-extrabold text-rose-700 shadow-sm transition hover:bg-rose-50"
                        onclick="if(confirm('Delete this bank reconciliation?')) { document.getElementById('bb-delete-form').submit(); }"
                    >
                        Delete
                    </button>
                </div>
            </form>

            <form id="bb-delete-form" method="POST" action="/bank-recon/{{ $recon->id }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
@endsection

