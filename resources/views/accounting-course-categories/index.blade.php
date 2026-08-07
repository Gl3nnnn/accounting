@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-100">Accounting Course Categories</h1>
            <p class="text-sm text-slate-400">Revenue and accounting groupings for course setup.</p>
        </div>
        <a href="{{ route('accounting-course-categories.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">New Category</a>
    </div>
    @if(session('success'))
        <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif
    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950/60">
        <form method="GET" action="{{ route('accounting-course-categories.index') }}" class="border-b border-slate-800 p-4">
            <div class="flex gap-3">
                <input name="search_text" value="{{ request('search_text') }}" placeholder="Search accounting category..." class="min-w-0 flex-1 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-700">Search</button>
            </div>
        </form>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800">
                <thead class="bg-slate-900/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <x-sortable-th column="name_acctng_course_cat" label="Name" />
                        <x-sortable-th column="prio" label="Priority" class="text-right" />
                        <th class="px-4 py-3 text-right">Courses</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-sm">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-900/70">
                            <td class="px-4 py-3 font-semibold text-slate-100">{{ $category->name_acctng_course_cat }}</td>
                            <td class="px-4 py-3 text-right text-slate-300">{{ $category->prio ?? '-' }}</td>
                            <td class="px-4 py-3 text-right text-slate-300">{{ $category->courses_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('accounting-course-categories.edit', $category) }}" class="text-indigo-300 hover:text-indigo-200">Edit</a>
                                <form method="POST" action="{{ route('accounting-course-categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete this accounting course category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 ml-3">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">No accounting course categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-800 px-4 py-3"><x-table-summary :paginator="$categories" />{{ $categories->links() }}</div>
    </div>
</div>
@endsection
