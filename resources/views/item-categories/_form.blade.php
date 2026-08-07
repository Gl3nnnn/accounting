@csrf

<div class="space-y-5">
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Category Name *</label>
        <input name="name_item_category" value="{{ old('name_item_category', $category->name_item_category) }}" required maxlength="100" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        @error('name_item_category') <p class="mt-1 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Description</label>
        <textarea name="desc_item_category" rows="4" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">{{ old('desc_item_category', $category->desc_item_category) }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save Category</button>
    <a href="{{ route('item-categories.index') }}" class="rounded-lg border border-slate-700 px-5 py-2 text-sm font-semibold text-slate-300 hover:bg-slate-800">Cancel</a>
</div>
