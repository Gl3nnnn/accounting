@csrf

<div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <label class="mb-1 block text-sm font-medium text-slate-300">File {{ $material->id ? '' : '*' }}</label>
        <input type="file" name="file" id="fileInput" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.mp4,.avi,.mov,.txt,.zip" 
            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 file:mr-4 file:px-3 file:py-1 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white file:cursor-pointer">
        <p class="mt-1 text-xs text-slate-500">PDF, Word, Excel, PowerPoint, Images, Video, Text, ZIP (Max 50MB)</p>
        @if($material->file_name)
        <p class="mt-1 text-xs text-green-400">Current: {{ $material->file_name }}</p>
        @endif
        @error('file') <p class="mt-1 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">File Name</label>
        <input name="file_name" id="fileName" value="{{ old('file_name', $material->file_name) }}" readonly placeholder="Auto-generated from file" class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-slate-400 cursor-not-allowed">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Category</label>
        <input name="file_category" value="{{ old('file_category', $material->file_category) }}" maxlength="50" placeholder="Document, Video, Image, etc." class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div class="lg:col-span-3">
        <label class="mb-1 block text-sm font-medium text-slate-300">Description *</label>
        <input name="file_desc" value="{{ old('file_desc', $material->file_desc) }}" required class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        @error('file_desc') <p class="mt-1 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Course</label>
        <select name="course_h_id" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">Unassigned</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" @selected(old('course_h_id', $material->course_h_id) === $course->id)>
                    {{ $course->code_course_h }} - {{ $course->desc_course_h }}
                </option>
            @endforeach
        </select>
        @error('course_h_id') <p class="mt-1 text-sm text-red-300">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Day No.</label>
        <input type="number" min="1" name="day_no" value="{{ old('day_no', $material->day_no ?? 1) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Revision</label>
        <input name="revision_no" value="{{ old('revision_no', $material->revision_no ?? '1') }}" maxlength="10" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Added</label>
        <input type="date" name="added" value="{{ old('added', optional($material->added)->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save Material</button>
</div>

<script>
document.getElementById('fileInput').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (file) {
        document.getElementById('fileName').value = file.name;
    }
});
</script>
