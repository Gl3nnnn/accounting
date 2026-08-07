@extends('layouts.default')

@section('content')
<div class="space-y-6">
    @unless (request()->boolean('modal'))
    <x-page-header
        title="Edit GL Account"
        description="Update general ledger account details."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Chart of Accounts', 'href' => url('/gl-accounts')], ['label' => 'Edit', 'href' => url('/gl-accounts/' . $account->id . '/edit')]]"
    >
        <a href="{{ url('/gl-accounts') }}" class="inline-flex items-center justify-center rounded-2xl border border-sky-200 bg-white px-5 py-2.5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Back</a>
    </x-page-header>
    @endunless

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        @include('gl_accounts.form', ['account' => $account, 'accountTypes' => $accountTypes])
    </x-panel-card>
</div>
@endsection
