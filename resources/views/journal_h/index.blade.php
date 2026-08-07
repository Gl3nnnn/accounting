@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Journal Entries"
        description="Search and review journal transactions."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Journal Entries', 'href' => url('/journal-h')]]"
    >
        <a href="/journal-h/create" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Create New</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700">{{ session('error') }}</div>
    @endif

    <!-- Search & Filter Panel -->
    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="/journal-h" class="grid gap-4 sm:grid-cols-[2fr_1.2fr_auto_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search</label>
                    <input
                        type="text"
                        name="search_text"
                        placeholder="Search journal entries..."
                        value="{{ request('search_text') }}"
                        class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search Field</label>
                    <select
                        name="field"
                        class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70"
                    >
                        @php $field = request('field', 'jv_no'); @endphp
                        @foreach(['jv_no' => 'JV No', 'trans_date' => 'Date', 'remarks' => 'Remarks', 'last_update' => 'Last Update'] as $val => $label)
                            <option value="{{ $val }}" @selected($field === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <button
                    type="submit"
                    class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800"
                >
                    Search
                </button>

                <a
                    href="/journal-h"
                    class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50"
                >
                    Clear
                </a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sky-100">
                <thead class="bg-sky-50 text-left text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">
                    <tr>
                        <x-sortable-th column="jv_no" label="JV No" />
                        <x-sortable-th column="trans_date" label="Date" />
                        <x-sortable-th column="remarks" label="Remarks" />
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 text-sm text-slate-700">
                    @forelse($journals as $j)
                        <tr class="hover:bg-sky-50/80">
                            <td class="px-4 py-3 font-semibold text-slate-900">
                                <a href="/journal-h/{{ $j->id }}/details" data-modal="true" class="text-sky-700 hover:underline">{{ $j->jv_no }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $j->trans_date ? \Carbon\Carbon::parse($j->trans_date)->format('M d, Y') : '-' }}</td>
                            <td class="px-4 py-3">{{ $j->remarks ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <x-status-badge :tone="($j->is_posted ?? 'N') === 'Y' ? 'emerald' : 'slate'" :value="($j->is_posted ?? 'N') === 'Y' ? 'Posted' : 'Unposted'" />
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="/journal-h/{{ $j->id }}/details" data-modal="true" class="text-sky-700 hover:underline">View</a>
                                    <a href="/journal-h/{{ $j->id }}/edit" class="text-emerald-700 hover:underline">Edit</a>
@if(($j->is_posted ?? 'N') === 'Y')
                                        <form method="POST" action="/journal-h/{{ $j->id }}/unpost" class="inline" data-confirm="danger" onsubmit="return confirm('Unpost this journal entry?')">
                                            @csrf
                                            <button type="submit" class="text-amber-600 hover:underline">Unpost</button>
                                        </form>
                                    @else
                                        <form method="POST" action="/journal-h/{{ $j->id }}/post" class="inline" data-confirm="primary" onsubmit="return confirm('Post this journal entry to the General Ledger?')">
                                            @csrf
                                            <button type="submit" class="text-emerald-600 hover:underline">Post</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="/journal-h/{{ $j->id }}" class="inline" onsubmit="return confirm('Delete this journal entry?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm font-bold text-slate-500">No journal entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($journals->hasPages())
            <div class="border-t border-sky-100/80 px-4 py-3"><x-table-summary :paginator="$journals" />{{ $journals->links() }}</div>
        @endif
    </x-panel-card>
</div>
@endsection
