@extends('layouts.default')

@section('content')
    <div class="space-y-6">
        @unless (request()->boolean('modal'))
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-sky-950">Edit Bank Account</h1>
                <p class="mt-1 text-sm text-slate-600">Update bank account details.</p>
            </div>

            <a href="/bank-accounts" class="inline-flex items-center justify-center rounded-2xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Back to Bank Accounts</a>
        </div>
        @endunless

        <div class="rounded-[1.5rem] border border-sky-100 bg-white/90 p-5 shadow-sm">
            <form method="POST" action="/bank-accounts/{{ $account->id }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Account No</label>
                        <input
                            type="text"
                            name="bank_acct_no"
                            value="{{ old('bank_acct_no', $account->bank_acct_no) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        />
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Account Name</label>
                        <input
                            type="text"
                            name="bank_acct_name"
                            value="{{ old('bank_acct_name', $account->bank_acct_name) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        />
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">GL Account</label>
                        <input
                            type="text"
                            name="gl_account_id"
                            value="{{ old('gl_account_id', $account->gl_account_id) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        />
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Name</label>
                        <input
                            type="text"
                            name="name_bank"
                            value="{{ old('name_bank', $account->name_bank) }}"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        />
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Bank Address</label>
                        <textarea
                            name="bank_address"
                            rows="3"
                            class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                        >{{ old('bank_address', $account->bank_address) }}</textarea>
                    </div>

                    <div class="sm:col-span-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-6 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800"
                        >
                            Update
                        </button>

                        <button
                            type="button"
                            class="inline-flex items-center justify-center rounded-2xl border border-rose-200 bg-white px-6 py-2.5 text-sm font-extrabold text-rose-700 shadow-sm transition hover:bg-rose-50"
                            onclick="if(confirm('Delete this bank account?')) { document.getElementById('bb-delete-form').submit(); }"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </form>

            <form id="bb-delete-form" method="POST" action="/bank-accounts/{{ $account->id }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
@endsection
