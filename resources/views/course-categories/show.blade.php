@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="{{ $category->code_course_category }}"
        description="{{ $category->desc_course_category }}"
        :breadcrumbs="[['label' => 'Course Categories', 'href' => route('course-categories.index')], ['label' => $category->code_course_category, 'href' => '#']]"
    >
        <a href="{{ route('course-categories.edit', $category) }}" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Edit</a>
    </x-page-header>

    <x-panel-card title="Assigned courses" description="Courses linked to this category.">
        <div class="divide-y divide-sky-100">
            @forelse($category->courses as $course)
                <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <span class="font-semibold text-slate-900">{{ $course->course_code }}</span>
                    <span class="text-sm text-slate-600">{{ $course->course_desc }}</span>
                </div>
            @empty
                <p class="py-3 text-sm text-slate-600">No courses assigned.</p>
            @endforelse
        </div>
    </x-panel-card>
</div>
@endsection
