@extends('layouts.default')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit GL Expense Category</h1>

    <form method="POST" action="{{ route('gl-expense-categories.update', $category->id) }}" class="bg-white rounded-lg shadow p-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category Name *</label>
                <input type="text" name="desc_gl_expense_cat" value="{{ old('desc_gl_expense_cat', $category->desc_gl_expense_cat) }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Parent GL Account</label>
                <select name="parent_gl_account_id" class="w-full border rounded px-3 py-2">
                    <option value="">Select Account</option>
                    @foreach($accounts as $account)
                    <option value="{{ $account->id }}" {{ old('parent_gl_account_id', $category->parent_gl_account_id) == $account->id ? 'selected' : '' }}>{{ $account->code_gl_account }} - {{ $account->title_gl_account }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">Update</button>
            <a href="{{ route('gl-expense-categories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>
@endsection