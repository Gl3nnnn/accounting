@csrf

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Code</label>
        <input name="code_course_category" value="{{ old('code_course_category', $category->code_course_category) }}" required class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        @error('code_course_category')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Description</label>
        <input name="desc_course_category" value="{{ old('desc_course_category', $category->desc_course_category) }}" required class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        @error('desc_course_category')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Photo File</label>
        <input name="photo_file" value="{{ old('photo_file', $category->photo_file) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Remarks</label>
        <input name="remarks" value="{{ old('remarks', $category->remarks) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('course-categories.index') }}" class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-slate-800">Cancel</a>
    <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save Category</button>
</div>
