@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-100">Edit Item</h1>
        <a href="{{ route('items.index') }}" class="text-indigo-400 hover:text-indigo-300">← Back to Items</a>
    </div>

    <form method="POST" action="{{ route('items.update', $item->id) }}" class="space-y-6 max-w-2xl">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Item Code *</label>
                <input type="text" name="code_item" value="{{ old('code_item', $item->code_item) }}" required
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Unit</label>
                <input type="text" name="unit" value="{{ old('unit', $item->unit) }}"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Description *</label>
            <input type="text" name="desc_item" value="{{ old('desc_item', $item->desc_item) }}" required
                class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Unit Cost</label>
                <input type="number" name="unit_cost" step="0.01" min="0" value="{{ old('unit_cost', $item->unit_cost) }}"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Category</label>
                <select name="item_category_id" class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $item->item_category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name_item_category }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Brand</label>
                <input type="text" name="brand" value="{{ old('brand', $item->brand) }}"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Reorder Level</label>
                <input type="number" name="reorder" min="0" value="{{ old('reorder', $item->reorder) }}"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">On Hand</label>
                <input type="number" name="on_hand" min="0" value="{{ old('on_hand', $item->on_hand) }}"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Overstock Level</label>
                <input type="number" name="overstock" min="0" value="{{ old('overstock', $item->overstock) }}"
                    class="w-full px-4 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>
        </div>

        <div class="flex gap-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="active" value="Y" {{ $item->active == 'Y' ? 'checked' : '' }}
                    class="w-4 h-4 rounded bg-slate-800 border-slate-700 text-indigo-500 focus:indigo-500">
                <span class="text-slate-300">Active</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-medium">
                Update Item
            </button>
            <a href="{{ route('items.index') }}" class="px-6 py-2 rounded-lg border border-slate-700 hover:border-slate-600 text-slate-300 font-medium">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection