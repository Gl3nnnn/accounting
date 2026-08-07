@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-100">{{ $course->code_course_h }}</h1>
            <p class="text-slate-400">{{ $course->desc_course_h }}</p>
        </div>
        <a href="{{ route('courses.edit', $course) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Edit</a>
    </div>

    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4"><div class="text-xs uppercase text-slate-500">Standard Fee</div><div class="mt-1 text-xl font-semibold text-slate-100">{{ number_format((float) $course->std_fee, 2) }}</div></div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4"><div class="text-xs uppercase text-slate-500">Duration</div><div class="mt-1 text-xl font-semibold text-slate-100">{{ $course->no_of_days ?? 0 }} days</div></div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4"><div class="text-xs uppercase text-slate-500">Students</div><div class="mt-1 text-xl font-semibold text-slate-100">{{ $course->min_students ?? 0 }} - {{ $course->max_students ?? 0 }}</div></div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4"><div class="text-xs uppercase text-slate-500">Materials</div><div class="mt-1 text-xl font-semibold text-slate-100">{{ $course->materials->count() }}</div></div>
    </div>

    <section class="rounded-xl border border-slate-800 bg-slate-950/60 p-5">
        <h2 class="mb-3 text-lg font-semibold text-slate-100">Training Materials</h2>
        <div class="divide-y divide-slate-800">
            @forelse($course->materials as $material)
                <div class="flex items-center justify-between py-3 text-sm">
                    <div>
                        <a href="{{ route('training-materials.show', $material) }}" class="font-semibold text-indigo-200">{{ $material->file_desc }}</a>
                        <div class="text-slate-500">{{ $material->file_name }}</div>
                    </div>
                    <span class="text-slate-400">Day {{ $material->day_no }}</span>
                </div>
            @empty
                <div class="py-6 text-center text-sm text-slate-500">No materials attached.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
