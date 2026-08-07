@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Statements of Account"
        description="Search and manage customer statements."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Statements', 'href' => route('statements.index')]]"
    >
        <a href="/statements/create" data-modal="true" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Create New</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3">
            <div class="text-sm font-extrabold text-rose-800">Please fix the following:</div>
            <div class="mt-2 space-y-1 text-sm font-semibold text-rose-700">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <x-panel-card>
        <form method="GET" action="/statements" class="grid gap-4 sm:grid-cols-[1.3fr_1fr_auto_auto] sm:items-end">
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search Text</label>
                <input type="text" name="search_text" placeholder="Search" value="{{ request('search_text') }}" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Field</label>
                <select name="field" class="w-full rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                    @php
                        $allowedFields = [
                            'soa_no' => 'Statement No.',
                            'status' => 'Status',
                            'remarks' => 'Remarks',
                        ];
                        $currentField = request('field', 'soa_no');
                    @endphp
                    @foreach($allowedFields as $value => $label)
                        <option value="{{ $value }}" {{ $currentField === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Search</button>
            <a href="/statements" class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50">Clear</a>
        </form>
    </x-panel-card>

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-sky-50">
                    <tr class="text-left text-sm font-extrabold text-sky-700">
                        <x-sortable-th column="soa_no" label="Statement No." class="px-5 py-3" />
                        <x-sortable-th column="soa_date" label="Date" class="px-5 py-3" />
                        <x-sortable-th column="customer" label="Customer" class="px-5 py-3" />
                        <x-sortable-th column="status" label="Status" class="px-5 py-3" />
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse($statements as $s)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3">{{ $s->soa_no }}</td>
                            <td class="px-5 py-3">{{ $s->soa_date }}</td>
                            <td class="px-5 py-3">{{ $s->customer->company ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $s->status ?? '-' }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="/statements/{{ $s->id }}" data-modal="true" class="rounded-xl bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">Details</a>
                                    <a href="/statements/{{ $s->id }}/edit" data-modal="true" class="rounded-xl bg-white px-3 py-1 text-xs font-extrabold text-sky-900 ring-1 ring-inset ring-sky-200 hover:bg-sky-50">Edit</a>
                                    <form method="POST" action="/statements/{{ $s->id }}" class="inline" onsubmit="return confirm('Delete this statement of account?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-rose-50 px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-200 hover:bg-rose-100">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <x-empty-state title="No statements found." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-sky-100 bg-sky-50/40 px-6 py-4">
            <x-table-summary :paginator="$statements" />{{ $statements->links() }}
        </div>
    </x-panel-card>
</div>
@endsection
