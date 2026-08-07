@csrf

<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Title</label>
        <input name="title" value="{{ old('title', $book->title) }}" required class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        @error('title')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">ISBN</label>
        <input name="isbn_no" value="{{ old('isbn_no', $book->isbn_no) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Author</label>
        <input name="author" value="{{ old('author', $book->author) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Publisher</label>
        <input name="publisher" value="{{ old('publisher', $book->publisher) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Format</label>
        <input name="format" value="{{ old('format', $book->format) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Reference No.</label>
        <input name="ref_no" value="{{ old('ref_no', $book->ref_no) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Purchase Price</label>
        <input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', $book->purchase_price) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-300">Date Acquired</label>
        <input type="date" name="date_acquired" value="{{ old('date_acquired', optional($book->date_acquired)->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save Book</button>
</div>
