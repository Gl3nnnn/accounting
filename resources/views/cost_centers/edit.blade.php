@extends('layouts.default')

@section('content')
<div class="space-y-6">
    @unless (request()->boolean('modal'))
    <x-page-header title="Edit Cost Center" description="Update the cost center information below.">
        <a href="{{ route('cost-centers.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">← Back</a>
    </x-page-header>
    @endunless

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

    <form method="POST" action="{{ route('cost-centers.update', $costCenter->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-form-section title="Cost center details" description="Adjust the code, name, or active status for this cost center.">
            <x-form-field label="Code" name="code_cost_center" :required="true" :value="old('code_cost_center', $costCenter->code_cost_center)" />
            <x-form-field label="Name" name="name_cost_center" :required="true" :value="old('name_cost_center', $costCenter->name_cost_center)" />
            <x-form-field label="Active" name="active" type="checkbox" :checked="$costCenter->active === 'Y'" />

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Update Cost Center</button>
                <a href="{{ route('cost-centers.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Cancel</a>
            </div>
        </x-form-section>
    </form>
</div>
@endsection