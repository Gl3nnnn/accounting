@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit Department" description="Update the department details below.">
        <a href="{{ route('departments.index', [], false) }}" class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">← Back</a>
    </x-page-header>

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <div class="font-semibold">Please fix the following:</div>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('departments.update', $department->id, false) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-form-section title="Department details" description="Adjust the department name or code as needed.">
            <x-form-field label="Department Name" name="name_department" :required="true" :value="old('name_department', $department->name_department)" />
            <x-form-field label="Code" name="code_department" :value="old('code_department', $department->code_department)" />

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Update Department</button>
                <a href="{{ route('departments.index', [], false) }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Cancel</a>
            </div>
        </x-form-section>
    </form>
</div>
@endsection