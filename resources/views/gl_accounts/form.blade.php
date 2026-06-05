@php
    /** @var bool $isEdit */
    $isEdit = isset($account) && $account;
@endphp

<h2>{{ $isEdit ? 'Edit GL Account' : 'New GL Account' }}</h2>

<form method="POST" action="{{ $isEdit ? url('/gl-accounts/'.$account->id) : url('/gl-accounts') }}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div style="display:grid; grid-template-columns: 200px 1fr; gap: 8px; max-width: 720px">
        <label>Account No.</label>
        <input type="text" name="code_gl_account" value="{{ old('code_gl_account', $account->code_gl_account ?? '') }}" />

        <label>Account Title</label>
        <input type="text" name="title_gl_account" value="{{ old('title_gl_account', $account->title_gl_account ?? '') }}" />

        <label>Account Category</label>
        <input type="text" name="gl_account_type" value="{{ old('gl_account_type', $account->gl_account_type ?? '') }}" />

        <label>Parent Account Id</label>
        <input type="text" name="parent_gl_account_id" value="{{ old('parent_gl_account_id', $account->parent_gl_account_id ?? '') }}" />

        <label>Depreciation Account Id</label>
        <input type="text" name="dep_gl_account_id" value="{{ old('dep_gl_account_id', $account->dep_gl_account_id ?? '') }}" />

        <label>Contra Account Id</label>
        <input type="text" name="contra_gl_account_id" value="{{ old('contra_gl_account_id', $account->contra_gl_account_id ?? '') }}" />

        <label>Notes</label>
        <textarea name="notes" rows="3">{{ old('notes', $account->notes ?? '') }}</textarea>

        <label>Currency</label>
        <input type="text" name="currency" value="{{ old('currency', $account->currency ?? '') }}" />

        <label>Login Id</label>
        <input type="text" name="login_id" value="{{ old('login_id', $account->login_id ?? '') }}" />
    </div>

    <div style="margin-top: 12px">
        <button type="submit">{{ $isEdit ? 'Update' : 'Save' }}</button>
    </div>
</form>

