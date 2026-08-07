@extends('layouts.default')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-sky-950">Bank Account Details</h1>
                <p class="mt-1 text-sm text-slate-600">View bank account details.</p>
            </div>
        </div>

        <a href="/bank-accounts" class="text-sm font-bold text-sky-700 hover:text-sky-900">Back to Bank Accounts</a>

        <div class="rounded-xl border border-slate-200 bg-white p-6">
            <dl class="grid grid-cols-2 gap-4">
                <dt class="text-sm font-bold text-slate-500">Bank Account No</dt>
                <dd class="text-slate-900">{{ $account->bank_acct_no }}</dd>

                <dt class="text-sm font-bold text-slate-500">Bank Account Name</dt>
                <dd class="text-slate-900">{{ $account->bank_acct_name }}</dd>

                <dt class="text-sm font-bold text-slate-500">GL Account</dt>
                <dd class="text-slate-900">{{ $account->gl_account_id }}</dd>

                <dt class="text-sm font-bold text-slate-500">Bank Name</dt>
                <dd class="text-slate-900">{{ $account->name_bank }}</dd>

                <dt class="text-sm font-bold text-slate-500">Bank Address</dt>
                <dd class="text-slate-900">{{ $account->bank_address }}</dd>
            </dl>
        </div>

        <a href="/bank-accounts/{{ $account->id }}/edit" class="inline-flex items-center justify-center rounded-2xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Edit</a>
    </div>
@endsection