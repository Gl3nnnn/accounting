@extends('layouts.default')

@section('content')
<div class="space-y-6">
    @unless (request()->boolean('modal'))
    <x-page-header title="Edit Expense Item" description="Update the expense item details below.">
        <a href="{{ route('expense-items.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-sky-200 bg-white px-3.5 py-2 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">← Back</a>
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

    <form method="POST" action="{{ route('expense-items.update', $expenseItem->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <x-form-section title="Expense item details" description="Refine the budget values or reference text for this expense item.">
            <x-form-field label="Code" name="code_expense_item" :required="true" :value="old('code_expense_item', $expenseItem->code_expense_item)" />
            <x-form-field label="Description" name="desc_expense_item" :required="true" :value="old('desc_expense_item', $expenseItem->desc_expense_item)" />
            <div class="grid gap-4 md:grid-cols-2">
                <x-form-field label="Max Budget" name="max_budget" type="number" :value="old('max_budget', $expenseItem->max_budget)" :step="0.01" />
                <x-form-field label="Std Budget" name="std_budget" type="number" :value="old('std_budget', $expenseItem->std_budget)" :step="0.01" />
            </div>
            <x-form-field label="Active" name="active" type="checkbox" :checked="$expenseItem->active === 'Y'" />

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Update Expense Item</button>
                <a href="{{ route('expense-items.index') }}" class="inline-flex items-center justify-center rounded-xl border border-sky-200 bg-white px-4 py-2.5 text-sm font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-50">Cancel</a>
            </div>
        </x-form-section>
    </form>
</div>
@endsection