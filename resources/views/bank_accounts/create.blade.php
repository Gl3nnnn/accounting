@extends('layouts.default')

@section('content')
    <div class="space-y-6">
        @unless (request()->boolean('modal'))
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-sky-950">Create Bank Account</h1>
                <p class="mt-1 text-sm text-slate-600">Add a new bank account record.</p>
            </div>

            <a
                href="/bank-accounts"
                class="inline-flex items-center justify-center rounded-2xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50"
            >
                Back
            </a>
        </div>
        @endunless

        <div class="rounded-[1.5rem] border border-sky-100 bg-white/90 p-5 shadow-sm">
            <form method="POST" action="/bank-accounts" class="space-y-5">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Account No</label>
                        <input
                            name="bank_acct_no"
                            value="{{ old('bank_acct_no') }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Account Name</label>
                        <input
                            name="bank_acct_name"
                            value="{{ old('bank_acct_name') }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">GL Account ID</label>
                        <input
                            name="gl_account_id"
                            value="{{ old('gl_account_id') }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Name</label>
                        <input
                            name="name_bank"
                            value="{{ old('name_bank') }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Address</label>
                        <input
                            name="bank_address"
                            value="{{ old('bank_address') }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-6 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800"
                    >
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection


