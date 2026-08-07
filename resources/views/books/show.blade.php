@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <x-page-header
        title="{{ $book->title }}"
        description="{{ $book->author ?: 'No author recorded' }}"
        :breadcrumbs="[['label' => 'Books', 'href' => route('books.index')], ['label' => $book->title, 'href' => '#']]"
    >
        <a href="{{ route('books.edit', $book) }}" class="inline-flex items-center justify-center rounded-xl bg-sky-950 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-950/20 transition hover:bg-sky-800">Edit</a>
    </x-page-header>

    <x-panel-card title="Book details" description="Reference information for this title.">
        <div class="grid gap-4 md:grid-cols-2">
            @foreach(['isbn_no' => 'ISBN', 'publisher' => 'Publisher', 'format' => 'Format', 'ref_no' => 'Reference No.'] as $field => $label)
                <div class="rounded-2xl border border-sky-100 bg-sky-50/70 p-4">
                    <div class="text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">{{ $label }}</div>
                    <div class="mt-1 text-sm font-semibold text-slate-900">{{ $book->{$field} ?: '-' }}</div>
                </div>
            @endforeach
        </div>
    </x-panel-card>

    <x-panel-card title="Copies" description="Physical copies of this title.">
        <form method="POST" action="{{ route('books.copies.store', $book) }}" class="mb-6 grid gap-4 rounded-2xl border border-sky-100 bg-sky-50/70 p-4 md:grid-cols-3">
            @csrf
            <div>
                <label class="block text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Prop Code *</label>
                <input type="text" name="prop_code" required class="mt-1 w-full rounded-xl border border-sky-200 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Location</label>
                <input type="text" name="location" class="mt-1 w-full rounded-xl border border-sky-200 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Date Acquired</label>
                <input type="date" name="date_acquired" class="mt-1 w-full rounded-xl border border-sky-200 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Purchase Price</label>
                <input type="number" name="purchase_price" step="0.01" min="0" class="mt-1 w-full rounded-xl border border-sky-200 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end">
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-sky-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-800">Add Copy</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-sky-100">
                        <th class="text-left py-3 px-4 text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Prop Code</th>
                        <th class="text-left py-3 px-4 text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Location</th>
                        <th class="text-left py-3 px-4 text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Date Acquired</th>
                        <th class="text-left py-3 px-4 text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Price</th>
                        <th class="text-left py-3 px-4 text-xs font-extrabold uppercase tracking-[0.2em] text-sky-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($book->copies as $copy)
                        <tr class="border-b border-sky-100">
                            <td class="py-3 px-4 text-sm font-semibold text-slate-900">{{ $copy->prop_code }}</td>
                            <td class="py-3 px-4 text-sm text-slate-700">{{ $copy->location ?? '-' }}</td>
                            <td class="py-3 px-4 text-sm text-slate-700">{{ $copy->date_acquired?->format('Y-m-d') ?? '-' }}</td>
                            <td class="py-3 px-4 text-sm text-slate-700">₱{{ number_format($copy->purchase_price ?? 0, 2) }}</td>
                            <td class="py-3 px-4">
                                <form method="POST" action="{{ route('books.copies.destroy', $copy) }}" class="inline" onsubmit="return confirm('Delete this copy?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">No copies recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel-card>
</div>
@endsection
