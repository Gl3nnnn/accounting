@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Departments"
        description="Maintain department master data and organization structure."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Departments', 'href' => url('/departments')]]"
    >
        <a href="{{ route('departments.create', [], false) }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Create New</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ url('/departments') }}" class="grid gap-4 sm:grid-cols-[2fr_1.2fr_auto_auto] sm:items-end">
                <div>
                    <label class="mb-1 block text-xs font-extrabold uppercase tracking-[0.16em] text-sky-700">Search</label>
                    <input
                        type="text"
                        name="search_text"
                        placeholder="Search departments..."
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
                        @php $field = request('field', 'code_department'); @endphp
                        @foreach(['code_department' => 'Code', 'name_department' => 'Department Name'] as $val => $label)
                            <option value="{{ $val }}" {{ $field === $val ? 'selected' : '' }}>{{ $label }}</option>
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
                    href="{{ url('/departments') }}"
                    class="inline-flex h-[42px] items-center justify-center rounded-xl border border-sky-200 bg-white px-5 text-sm font-extrabold text-sky-950 shadow-sm transition hover:bg-sky-50"
                >
                    Clear
                </a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-sky-50">
                    <tr class="text-left text-sm font-extrabold text-sky-700">
                        <x-sortable-th column="name_department" label="Department Name" class="px-5 py-3" />
                        <x-sortable-th column="code_department" label="Code" class="px-5 py-3" />
                        <th class="px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse($departments as $dept)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3">{{ $dept->name_department }}</td>
                            <td class="px-5 py-3">{{ $dept->code_department ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('departments.edit', $dept->id, false) }}" class="rounded-xl bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">Edit</a>
                                    <form method="POST" action="{{ route('departments.destroy', $dept->id, false) }}" class="inline" onsubmit="return confirm('Delete this department?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-white px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-100 hover:bg-rose-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-10 text-center text-sm font-bold text-slate-500">No departments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel-card>

    <div class="flex justify-center"><x-table-summary :paginator="$departments" />{{ $departments->links() }}</div>
</div>
@endsection
