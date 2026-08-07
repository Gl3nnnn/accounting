@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Chart of Accounts"
        description="Search and manage general ledger accounts."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Chart of Accounts', 'href' => url('/gl-accounts')]]"
    >
        <a href="{{ url('/gl-accounts/create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">New Account</a>
    </x-page-header>

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3">
            <div class="text-sm font-extrabold text-rose-800">Please fix the following:</div>
            <div class="mt-2 space-y-1 text-sm font-semibold text-rose-700">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        {{-- Search (supports field + search_text) --}}
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ url('/gl-accounts') }}" class="flex flex-wrap items-end gap-4 sm:grid sm:grid-cols-[1.3fr_1fr_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search Text</label>
                    <input
                        type="text"
                        name="search_text"
                        value="{{ request('search_text') }}"
                        placeholder="Search account no., title, or notes..."
                        class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                    />
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Field</label>
                    <select
                        name="field"
                        class="w-full rounded-2xl border border-sky-200 bg-white px-4 py-2 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                    >
                        @php
                            $allowedFields = [
                                'code_gl_account' => 'Account No.',
                                'title_gl_account' => 'Account Title',
                                'gl_account_type' => 'Account Category',
                                'currency' => 'Currency',
                                'notes' => 'Notes',
                                'parent_gl_account_id' => 'Parent Account Id',
                                'dep_gl_account_id' => 'Depreciation Account Id',
                                'contra_gl_account_id' => 'Contra Account Id',
                            ];
                            $currentField = request('field', 'code_gl_account');
                        @endphp
                        @foreach ($allowedFields as $value => $label)
                            <option value="{{ $value }}" {{ $currentField === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-5 sm:pt-0">
                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm shadow-sky-950/10 transition hover:bg-sky-800"
                    >
                        Search
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-sky-50">
                    <tr class="text-left text-sm font-extrabold text-sky-700">
                        <x-sortable-th column="code_gl_account" label="Account No." class="px-5 py-3" />
                        <x-sortable-th column="title_gl_account" label="Account Title" class="px-5 py-3" />
                        <x-sortable-th column="gl_account_type" label="Account Category" class="px-5 py-3" />
                        <x-sortable-th column="currency" label="Currency" class="px-5 py-3" />
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse ($accounts as $acc)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3">{{ $acc->code_gl_account }}</td>
                            <td class="px-5 py-3">{{ $acc->title_gl_account }}</td>
                            <td class="px-5 py-3">{{ $acc->gl_account_type }}</td>
                            <td class="px-5 py-3">{{ $acc->currency }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ url('/gl-accounts/' . $acc->id . '/edit') }}" class="rounded-lg bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">Edit</a>
                                    <form method="POST" action="{{ url('/gl-accounts/' . $acc->id) }}" onsubmit="return confirm('Delete this GL account?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-xl bg-white px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-100 hover:bg-rose-50"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <x-empty-state title="No accounts found." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-sky-100 bg-sky-50/40 px-6 py-4">
            <x-table-summary :paginator="$accounts" />{{ $accounts->links() }}
        </div>
    </x-panel-card>
</div>
@endsection
