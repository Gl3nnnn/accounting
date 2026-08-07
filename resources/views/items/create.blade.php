@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-100">New Item</h1>
        <a href="{{ route('items.index') }}" class="text-indigo-400 hover:text-indigo-300">← Back to Items</a>
    </div>

    <form method="POST" action="{{ route('items.store') }}" class="space-y-6 max-w-2xl">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Item Code *</label>
                <input type="text" name="code_item" required
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
                @error('code_item') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Unit</label>
                <input type="text" name="unit"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Description *</label>
            <input type="text" name="desc_item" required
                class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            @error('desc_item') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Unit Cost</label>
                <input type="number" name="unit_cost" step="0.01" min="0"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Category</label>
                <select name="item_category_id" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name_item_category }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Brand</label>
                <input type="text" name="brand"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Reorder Level</label>
                <input type="number" name="reorder" min="0" value="0"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">On Hand</label>
                <input type="number" name="on_hand" min="0" value="0"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Overstock Level</label>
                <input type="number" name="overstock" min="0" value="0"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
        </div>

        <div class="flex gap-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="active" value="Y" checked
                    class="w-4 h-4 rounded bg-slate-800 border-slate-700 text-indigo-500 focus:indigo-500">
                <span class="text-slate-300">Active</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-medium">
                Create Item
            </button>
            <a href="{{ route('items.index') }}" class="px-6 py-2 rounded-lg border border-slate-700 hover:border-slate-600 text-slate-300 font-medium">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection