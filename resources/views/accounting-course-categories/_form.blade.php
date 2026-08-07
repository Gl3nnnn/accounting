@csrf

<div class="grid gap-4 md:grid-cols-[1fr_160px]">
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Name</label>
        <input name="name_acctng_course_cat" value="{{ old('name_acctng_course_cat', $category->name_acctng_course_cat) }}" required class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        @error('name_acctng_course_cat')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Priority</label>
        <input type="number" min="0" name="prio" value="{{ old('prio', $category->prio) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('accounting-course-categories.index') }}" class="rounded-lg border border-slate-700 px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-slate-800">Cancel</a>
    <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save Category</button>
</div>
