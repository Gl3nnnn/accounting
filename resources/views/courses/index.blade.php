@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="Courses"
        description="Legacy training course master file."
        :breadcrumbs="[['label' => 'Dashboard', 'href' => url('/')], ['label' => 'Courses', 'href' => url('/courses')]]"
    >
        <a href="{{ route('courses.create') }}" data-modal="true" class="inline-flex items-center justify-center rounded-2xl bg-sky-950 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">New Course</a>
    </x-page-header>

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <x-panel-card class="overflow-hidden p-0" padding="p-0">
        <div class="border-b border-sky-100/80 p-5">
            <form method="GET" action="{{ route('courses.index') }}" class="flex gap-3">
                <input name="search_text" value="{{ request('search_text') }}" placeholder="Search code, description, or category..." class="min-w-0 flex-1 rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-950 shadow-sm outline-none focus:ring-2 focus:ring-sky-300/70">
                <button class="inline-flex h-[42px] items-center justify-center rounded-xl bg-sky-950 px-6 py-2 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-800">Search</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-sky-50">
                    <tr class="text-left text-sm font-extrabold text-sky-700">
                        <x-sortable-th column="code_course_h" label="Code" class="px-5 py-3" />
                        <x-sortable-th column="desc_course_h" label="Course" class="px-5 py-3" />
                        <x-sortable-th column="course_category_id" label="Category" class="px-5 py-3" />
                        <x-sortable-th column="std_fee" label="Fee" class="px-5 py-3 text-right" />
                        <x-sortable-th column="active" label="Status" class="px-5 py-3" />
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm font-semibold text-slate-900">
                    @forelse($courses as $course)
                        <tr class="border-t border-sky-100/70 hover:bg-sky-50/50">
                            <td class="px-5 py-3"><a href="{{ route('courses.show', $course) }}" class="font-bold text-sky-950">{{ $course->code_course_h }}</a></td>
                            <td class="px-5 py-3 text-slate-700">{{ $course->desc_course_h }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $course->category?->desc_course_category ?: '-' }}</td>
                            <td class="px-5 py-3 text-right text-slate-700">{{ number_format((float) $course->std_fee, 2) }}</td>
                            <td class="px-5 py-3">
                                @if($course->active === 'Y')
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Active</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/10">Inactive</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('courses.edit', $course) }}" data-modal="true" class="rounded-lg bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-950 ring-1 ring-inset ring-sky-200 hover:bg-sky-100">Edit</a>
                                    <form method="POST" action="{{ route('courses.destroy', $course) }}" class="inline" onsubmit="return confirm('Delete this course?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-white px-3 py-1 text-xs font-extrabold text-rose-700 ring-1 ring-inset ring-rose-100 hover:bg-rose-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <x-empty-state title="No courses found." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-sky-100 bg-sky-50/40 px-6 py-4">
            <x-table-summary :paginator="$courses" />{{ $courses->links() }}
        </div>
    </x-panel-card>
</div>
@endsection
