@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Expense Items"
        description="Manage expense item definitions and budget baselines."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Expense Items', 'href' => url('/expense-items')]]"
    >
        <a href="{{ route('expense-items.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Create New</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        {{-- Search --}}
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ route('expense-items.index') }}" class="flex gap-3">
                <input
                    type="text"
                    name="search_text"
                    value="{{ request('search_text') }}"
                    placeholder="Search expense items..."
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
                        <x-sortable-th column="code_expense_item" label="Code" class="px-5 py-3" />
                        <x-sortable-th column="desc_expense_item" label="Description" class="px-5 py-3" />
                        <x-sortable-th column="max_budget" label="Max Budget" class="px-5 py-3 text-right" />
                        <x-sortable-th column="std_budget" label="Std Budget" class="px-5 py-3 text-right" />
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse($expenseItems as $item)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3">{{ $item->code_expense_item }}</td>
                            <td class="px-5 py-3">{{ $item->desc_expense_item }}</td>
                            <td class="px-5 py-3 text-right">₱{{ number_format($item->max_budget, 2) }}</td>
                            <td class="px-5 py-3 text-right">₱{{ number_format($item->std_budget, 2) }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('expense-items.edit', $item->id) }}" class="rounded-lg bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">Edit</a>
                                    <form method="POST" action="{{ route('expense-items.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Delete this expense item?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-white px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-100 hover:bg-rose-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <x-empty-state title="No expense items found." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-sky-100 bg-sky-50/40 px-6 py-4">
            <x-table-summary :paginator="$expenseItems" />{{ $expenseItems->links() }}
        </div>
    </x-panel-card>
</div>
@endsection
