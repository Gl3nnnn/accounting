@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-100">{{ $material->file_desc }}</h1>
            <p class="text-slate-400">{{ $material->file_name }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('training-materials.download', $material) }}" target="_blank" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-500">Open/Download</a>
            <a href="{{ route('training-materials.edit', $material) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Edit</a>
        </div>
    </div>

    <dl class="grid gap-4 md:grid-cols-2">
        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
            <dt class="text-xs uppercase tracking-wide text-slate-500">Course</dt>
            <dd class="mt-1 text-slate-100">{{ $material->course?->code_course_h }} {{ $material->course?->desc_course_h }}</dd>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
            <dt class="text-xs uppercase tracking-wide text-slate-500">Category</dt>
            <dd class="mt-1 text-slate-100">{{ $material->file_category ?: 'Uncategorized' }}</dd>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
            <dt class="text-xs uppercase tracking-wide text-slate-500">Day / Revision</dt>
            <dd class="mt-1 text-slate-100">Day {{ $material->day_no }} / Rev. {{ $material->revision_no }}</dd>
        </div>
        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
            <dt class="text-xs uppercase tracking-wide text-slate-500">Added</dt>
            <dd class="mt-1 text-slate-100">{{ $material->added?->format('m/d/Y') ?: 'Not set' }}</dd>
        </div>
    </dl>
</div>
@endsection
