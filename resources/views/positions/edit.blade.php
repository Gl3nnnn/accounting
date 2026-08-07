@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header title="Edit Position" description="Adjust the position details below.">
        <a href="{{ route('positions.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">← Back</a>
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

    <form method="POST" action="{{ route('positions.update', $position->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-form-section title="Position details" description="Update the code, name, description, or rate for this position.">
            <x-form-field label="Code" name="code_position" :required="true" :value="old('code_position', $position->code_position)" :maxlength="20" />
            <x-form-field label="Position Name" name="name_position" :required="true" :value="old('name_position', $position->name_position)" />
            <x-form-field label="Description" name="desc_position" type="textarea" :value="old('desc_position', $position->desc_position)" />
            <x-form-field label="Rate" name="rate" type="number" :value="old('rate', $position->rate)" :min="0" :step="0.01" />

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Update Position</button>
                <a href="{{ route('positions.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Cancel</a>
            </div>
        </x-form-section>
    </form>
</div>
@endsection