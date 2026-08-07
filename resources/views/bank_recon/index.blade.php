@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Bank Reconciliation"
        description="Manage reconciliation records."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Bank Reconciliation', 'href' => url('/bank-recon')]]"
    >
        <a href="{{ url('/bank-recon/create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Create New</a>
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
        {{-- Search --}}
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ url('/bank-recon') }}" class="flex gap-3">
                <input
                    type="text"
                    name="search_text"
                    value="{{ request('search_text') }}"
                    placeholder="Search bank account ID..."
                    class="min-w-0 flex-1 rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                />
                <button
                    type="submit"
                    class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800"
                >
                    Search
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-sky-50">
                    <tr class="text-left text-sm font-extrabold text-sky-700">
                        <th class="px-5 py-3">ID</th>
                        <x-sortable-th column="date_stmnt" label="Statement Date" class="px-5 py-3" />
                        <x-sortable-th column="bank_account_id" label="Bank Account ID" class="px-5 py-3" />
                        <x-sortable-th column="balance_beg" label="Beginning Balance" class="px-5 py-3" />
                        <x-sortable-th column="balance_end" label="Ending Balance" class="px-5 py-3" />
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse ($recons as $r)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3">{{ $r->id }}</td>
                            <td class="px-5 py-3">{{ $r->date_stmnt }}</td>
                            <td class="px-5 py-3">{{ $r->bank_account_id }}</td>
                            <td class="px-5 py-3">{{ $r->balance_beg }}</td>
                            <td class="px-5 py-3">{{ $r->balance_end }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ url('/bank-recon/' . $r->id . '/edit') }}" class="rounded-lg bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">Edit</a>
                                    <form method="POST" action="{{ url('/bank-recon/' . $r->id) }}" onsubmit="return confirm('Delete this bank reconciliation?');" class="inline">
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
                            <td colspan="6" class="px-5 py-12 text-center">
                                <x-empty-state title="No bank reconciliations found." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-sky-100 bg-sky-50/40 px-6 py-4">
            <x-table-summary :paginator="$recons" />{{ $recons->links() }}
        </div>
    </x-panel-card>
</div>
@endsection
