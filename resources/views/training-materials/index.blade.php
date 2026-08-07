@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-100">Training Materials</h1>
            <p class="text-sm text-slate-400">Course files, exercises, guides, and revisions.</p>
        </div>
        <a href="{{ route('training-materials.create') }}" data-modal="true" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">New Material</a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950/60">
        <form method="GET" action="{{ route('training-materials.index') }}" class="border-b border-slate-800 p-4">
            <div class="flex gap-3">
                <input name="search_text" value="{{ request('search_text') }}" placeholder="Search file, category, or course..." class="min-w-0 flex-1 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-700">Search</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800">
                <thead class="bg-slate-900/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <x-sortable-th column="file_name" label="File" />
                        <x-sortable-th column="course" label="Course" />
                        <x-sortable-th column="file_category" label="Category" />
                        <x-sortable-th column="day_no" label="Day" />
                        <x-sortable-th column="revision_no" label="Revision" />
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-sm">
                    @forelse($materials as $material)
                        <tr class="hover:bg-slate-900/70">
                            <td class="px-4 py-3">
                                <a href="{{ route('training-materials.show', $material) }}" class="font-semibold text-indigo-200">{{ $material->file_desc }}</a>
                                <div class="text-xs text-slate-500">{{ $material->file_name }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-300">{{ $material->course?->code_course_h ?? 'Unassigned' }}</td>
                            <td class="px-4 py-3 text-slate-400">{{ $material->file_category }}</td>
                            <td class="px-4 py-3 text-slate-400">{{ $material->day_no }}</td>
                            <td class="px-4 py-3 text-slate-400">{{ $material->revision_no }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('training-materials.edit', $material) }}" data-modal="true" class="text-indigo-300 hover:text-indigo-200">Edit</a>
                                <form method="POST" action="{{ route('training-materials.destroy', $material) }}" class="inline" onsubmit="return confirm('Delete this training material?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 ml-3">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No training materials found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-800 px-4 py-3"><x-table-summary :paginator="$materials" />{{ $materials->links() }}</div>
    </div>
</div>
@endsection
