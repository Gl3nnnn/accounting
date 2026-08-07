@csrf

<div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Course Code *</label>
        <input name="code_course_h" value="{{ old('code_course_h', $course->code_course_h) }}" required maxlength="20" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        @error('code_course_h') <p class="mt-1 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>

<div class="lg:col-span-2">
        <label class="mb-1 block text-sm font-medium text-slate-300">Course Name</label>
        <input name="desc_course_h" value="{{ old('desc_course_h', $course->desc_course_h) }}" maxlength="200" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Course Category</label>
        <select name="course_category_id" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">-- Select Category --</option>
            @foreach ($categories ?? [] as $category)
                <option value="{{ $category->id }}" @selected(old('course_category_id', $course->course_category_id) == $category->id)>
                    {{ $category->code_course_category }} - {{ $category->desc_course_category }}
                </option>
            @endforeach
        </select>
        @error('course_category_id') <p class="mt-1 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Accounting Course Category</label>
        <select name="acctng_course_cat_id" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">-- Select Accounting Category --</option>
            @foreach ($accountingCategories ?? [] as $cat)
                <option value="{{ $cat->id }}" @selected(old('acctng_course_cat_id', $course->acctng_course_cat_id) == $cat->id)>
                    {{ $cat->name_acctng_course_cat }}
                </option>
            @endforeach
        </select>
        @error('acctng_course_cat_id') <p class="mt-1 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>

<div>
        <label class="mb-1 block text-sm font-medium text-slate-300">TCROA</label>
        <input name="tcroa" value="{{ old('tcroa', $course->tcroa) }}" maxlength="20" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Document ID</label>
        <input name="doc_id" value="{{ old('doc_id', $course->doc_id) }}" maxlength="20" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Days</label>
        <input type="number" step="0.01" min="0" name="no_of_days" value="{{ old('no_of_days', $course->no_of_days) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Hours</label>
        <input type="number" min="0" name="no_of_hours" value="{{ old('no_of_hours', $course->no_of_hours) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Standard Fee *</label>
        <input type="number" step="0.01" min="0" name="std_fee" value="{{ old('std_fee', $course->std_fee ?? 0) }}" required class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Minimum Students</label>
        <input type="number" min="0" name="min_students" value="{{ old('min_students', $course->min_students) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Maximum Students</label>
        <input type="number" min="0" name="max_students" value="{{ old('max_students', $course->max_students) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Member Rate</label>
        <input type="number" step="0.01" min="0" name="mem_rate" value="{{ old('mem_rate', $course->mem_rate) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Non-Member Rate</label>
        <input type="number" step="0.01" min="0" name="non_mem_rate" value="{{ old('non_mem_rate', $course->non_mem_rate) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Max Discount</label>
        <input type="number" step="0.01" min="0" name="max_discount" value="{{ old('max_discount', $course->max_discount ?? 0) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div class="lg:col-span-3 grid grid-cols-2 gap-3 md:grid-cols-4 lg:grid-cols-8">
        @foreach (['active' => 'Active', 'on_hold' => 'On Hold', 'allow_promo' => 'Allow Promo', 'dollar' => 'Dollar', 'w_sat' => 'With Saturday', 'in_quota' => 'In Quota', 'featured' => 'Featured'] as $field => $label)
            <label class="rounded-lg border border-slate-800 bg-slate-950/60 p-3 text-sm text-slate-300">
                <span class="mb-2 block">{{ $label }}</span>
                <select name="{{ $field }}" class="w-full rounded border border-slate-700 bg-slate-900 px-2 py-1 text-slate-100">
                    <option value="Y" @selected(old($field, $course->{$field} ?? ($field === 'active' || $field === 'allow_promo' || $field === 'in_quota' ? 'Y' : 'N')) === 'Y')>Yes</option>
                    <option value="N" @selected(old($field, $course->{$field} ?? 'N') === 'N')>No</option>
                </select>
            </label>
        @endforeach
    </div>

    <div class="lg:col-span-3">
        <label class="mb-1 block text-sm font-medium text-slate-300">Short Description</label>
        <textarea name="desc_short" rows="2" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">{{ old('desc_short', $course->desc_short) }}</textarea>
    </div>

    <div class="lg:col-span-3">
        <label class="mb-1 block text-sm font-medium text-slate-300">Modules</label>
        <textarea name="modules" rows="3" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">{{ old('modules', $course->modules) }}</textarea>
    </div>

    <div class="lg:col-span-3">
        <label class="mb-1 block text-sm font-medium text-slate-300">Remarks</label>
        <textarea name="remarks" rows="3" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">{{ old('remarks', $course->remarks) }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save Course</button>
</div>
