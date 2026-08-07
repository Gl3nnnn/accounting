@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Cost Centers"
        description="Track cost allocation buckets and their current status."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Cost Centers', 'href' => url('/cost-centers')]]"
    >
        <a href="{{ route('cost-centers.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Create New</a>
    </x-page-header>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        {{-- Search --}}
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ route('cost-centers.index') }}" class="flex gap-3">
                <input
                    type="text"
                    name="search_text"
                    value="{{ request('search_text') }}"
                    placeholder="Search cost centers..."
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
                        <x-sortable-th column="code_cost_center" label="Code" class="px-5 py-3" />
                        <x-sortable-th column="name_cost_center" label="Name" class="px-5 py-3" />
                        <x-sortable-th column="active" label="Status" class="px-5 py-3" />
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse($costCenters as $cc)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3">{{ $cc->code_cost_center }}</td>
                            <td class="px-5 py-3">{{ $cc->name_cost_center }}</td>
                            <td class="px-5 py-3"><x-status-badge :tone="$cc->active === 'Y' ? 'emerald' : 'slate'" :value="$cc->active === 'Y' ? 'Active' : 'Inactive'" /></td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('cost-centers.edit', $cc->id) }}" class="rounded-lg bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">Edit</a>
                                    <form method="POST" action="{{ route('cost-centers.destroy', $cc->id) }}" class="inline" onsubmit="return confirm('Delete this cost center?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-white px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-100 hover:bg-rose-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <x-empty-state title="No cost centers found." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-sky-100 bg-sky-50/40 px-6 py-4">
            <x-table-summary :paginator="$costCenters" />{{ $costCenters->links() }}
        </div>
    </x-panel-card>
</div>
@endsection
