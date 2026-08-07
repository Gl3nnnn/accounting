@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="GL Expense Categories"
        description="Manage expense category groupings linked to GL accounts."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'GL Expense Categories', 'href' => url('/gl-expense-categories')]]"
    >
        <a href="{{ route('gl-expense-categories.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">New Category</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        {{-- Search --}}
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ route('gl-expense-categories.index') }}" class="flex gap-3">
                <input
                    type="text"
                    name="search_text"
                    value="{{ request('search_text') }}"
                    placeholder="Search expense categories..."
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
                        <x-sortable-th column="desc_gl_expense_cat" label="Category Name" class="px-5 py-3" />
                        <x-sortable-th column="parent" label="Parent Account" class="px-5 py-3" />
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse($categories as $category)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3 font-bold text-sky-950"><a href="{{ route('gl-expense-categories.show', $category->id) }}">{{ $category->desc_gl_expense_cat }}</a></td>
                            <td class="px-5 py-3 text-slate-700">
                                @if($category->parentAccount)
                                    {{ $category->parentAccount->code_gl_account }} — {{ $category->parentAccount->title_gl_account }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('gl-expense-categories.edit', $category->id) }}" class="rounded-lg bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">Edit</a>
                                    <form method="POST" action="{{ route('gl-expense-categories.destroy', $category->id) }}" class="inline" onsubmit="return confirm('Delete this GL expense category?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-white px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-100 hover:bg-rose-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center">
                                <x-empty-state title="No categories found." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-sky-100 bg-sky-50/40 px-6 py-4">
            <x-table-summary :paginator="$categories" />{{ $categories->links() }}
        </div>
    </x-panel-card>
</div>
@endsection
