@extends('layouts.default')

@section('content')
<div class="space-y-6">
    @unless (request()->boolean('modal'))
    <x-page-header title="Edit Customer Tax Type" description="Update the customer tax type details below.">
        <a href="{{ route('customer-tax-types.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">← Back</a>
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

    <form method="POST" action="{{ route('customer-tax-types.update', $customerTaxType->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-form-section title="Tax type details" description="Adjust the code, description, rate, or active status.">
            <x-form-field label="Code" name="code_customer_tax_type" :required="true" :value="old('code_customer_tax_type', $customerTaxType->code_customer_tax_type)" />
            <x-form-field label="Description" name="desc_customer_tax_type" :required="true" :value="old('desc_customer_tax_type', $customerTaxType->desc_customer_tax_type)" />
            <x-form-field label="Tax Percentage" name="tax_pct" type="number" :value="old('tax_pct', $customerTaxType->tax_pct)" :min="0" :max="100" :step="0.01" />
            <x-form-field label="Active" name="active" type="checkbox" :checked="$customerTaxType->active === 'Y'" />

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Update Customer Tax Type</button>
                <a href="{{ route('customer-tax-types.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Cancel</a>
            </div>
        </x-form-section>
    </form>
</div>
@endsection