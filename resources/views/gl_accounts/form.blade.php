@php
    $isEdit = isset($account) && $account;
@endphp

<form method="POST" action="{{ $isEdit ? url('/gl-accounts/'.$account->id) : url('/gl-accounts') }}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-y-5 gap-x-8 p-5 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Account No.</label>
            <input
                type="text"
                name="code_gl_account"
                value="{{ old('code_gl_account', $account->code_gl_account ?? '') }}"
                class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
            />
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Account Title</label>
            <input
                type="text"
                name="title_gl_account"
                value="{{ old('title_gl_account', $account->title_gl_account ?? '') }}"
                class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
            />
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Account Category</label>
            <select
                name="gl_account_type"
                class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
            >
                <option value="">-- Select Category --</option>
                <option value="AC" {{ old('gl_account_type', $account->gl_account_type ?? '') == 'AC' ? 'selected' : '' }}>AC - Asset Current</option>
                <option value="AL" {{ old('gl_account_type', $account->gl_account_type ?? '') == 'AL' ? 'selected' : '' }}>AL - Asset Long</option>
                <option value="LC" {{ old('gl_account_type', $account->gl_account_type ?? '') == 'LC' ? 'selected' : '' }}>LC - Liability Current</option>
                <option value="LL" {{ old('gl_account_type', $account->gl_account_type ?? '') == 'LL' ? 'selected' : '' }}>LL - Liability Long</option>
                <option value="EC" {{ old('gl_account_type', $account->gl_account_type ?? '') == 'EC' ? 'selected' : '' }}>EC - Equity</option>
                <option value="X" {{ old('gl_account_type', $account->gl_account_type ?? '') == 'X' ? 'selected' : '' }}>X - Expense</option>
                <option value="R" {{ old('gl_account_type', $account->gl_account_type ?? '') == 'R' ? 'selected' : '' }}>R - Revenue</option>
                <option value="AO" {{ old('gl_account_type', $account->gl_account_type ?? '') == 'AO' ? 'selected' : '' }}>AO - Asset Other</option>
            </select>
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Parent Account Id</label>
            <input
                type="text"
                name="parent_gl_account_id"
                value="{{ old('parent_gl_account_id', $account->parent_gl_account_id ?? '') }}"
                class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
            />
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Depreciation Account Id</label>
            <input
                type="text"
                name="dep_gl_account_id"
                value="{{ old('dep_gl_account_id', $account->dep_gl_account_id ?? '') }}"
                class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
            />
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Contra Account Id</label>
            <input
                type="text"
                name="contra_gl_account_id"
                value="{{ old('contra_gl_account_id', $account->contra_gl_account_id ?? '') }}"
                class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
            />
        </div>

        <div class="sm:col-span-2">
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Notes</label>
            <textarea
                name="notes"
                rows="3"
                class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
            >{{ old('notes', $account->notes ?? '') }}</textarea>
        </div>

        <div>
            <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Currency</label>
            <select
                name="currency"
                class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
            >
                <option value="">-- Select Currency --</option>
                <option value="PHP" {{ old('currency', $account->currency ?? '') == 'PHP' ? 'selected' : '' }}>PHP - Philippine Peso</option>
                <option value="USD" {{ old('currency', $account->currency ?? '') == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                <option value="EUR" {{ old('currency', $account->currency ?? '') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                <option value="JPY" {{ old('currency', $account->currency ?? '') == 'JPY' ? 'selected' : '' }}>JPY - Japanese Yen</option>
                <option value="GBP" {{ old('currency', $account->currency ?? '') == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                <option value="CNY" {{ old('currency', $account->currency ?? '') == 'CNY' ? 'selected' : '' }}>CNY - Chinese Yuan</option>
            </select>
        </div>
    </div>

    <div class="flex justify-end gap-3 border-t border-sky-100/80 p-5">
        <a href="{{ url('/gl-accounts') }}" class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-6 py-2 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Cancel</a>
        <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">{{ $isEdit ? 'Update' : 'Save' }}</button>
    </div>
</form>
