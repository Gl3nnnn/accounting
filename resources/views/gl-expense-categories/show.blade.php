@extends('layouts.default')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">GL Expense Category: {{ $category->desc_gl_expense_cat }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('gl-expense-categories.edit', $category->id) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('gl-expense-categories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <dl class="grid grid-cols-2 gap-4">
            <dt class="text-gray-500">Category Name</dt>
            <dd class="text-gray-900">{{ $category->desc_gl_expense_cat }}</dd>

            <dt class="text-gray-500">Parent GL Account</dt>
            <dd class="text-gray-900">{{ $category->parentAccount?->code_gl_account ?? '-' }} - {{ $category->parentAccount?->title_gl_account ?? '-' }}</dd>
        </dl>
    </div>
</div>
@endsection