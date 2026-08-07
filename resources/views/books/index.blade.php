@extends('layouts.default')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-100">Books</h1>
            <p class="text-sm text-slate-400">Training library titles and book inventory master records.</p>
        </div>
        <a href="{{ route('books.create') }}" data-modal="true" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">New Book</a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-950/60">
        <form method="GET" action="{{ route('books.index') }}" class="border-b border-slate-800 p-4">
            <div class="flex gap-3">
                <input name="search_text" value="{{ request('search_text') }}" placeholder="Search title, author, ISBN..." class="min-w-0 flex-1 rounded-lg border border-slate-700 bg-slate-900 px-3 py-2 text-slate-100 placeholder:text-slate-500 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-700">Search</button>
            </div>
        </form>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800">
                <thead class="bg-slate-900/80 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <x-sortable-th column="title" label="Title" />
                        <x-sortable-th column="author" label="Author" />
                        <x-sortable-th column="isbn_no" label="ISBN" />
                        <th class="px-4 py-3 text-right">Copies</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-sm">
                    @forelse($books as $book)
                        <tr class="hover:bg-slate-900/70">
                            <td class="px-4 py-3 font-semibold text-indigo-200"><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                            <td class="px-4 py-3 text-slate-300">{{ $book->author ?: '-' }}</td>
                            <td class="px-4 py-3 text-slate-400">{{ $book->isbn_no ?: '-' }}</td>
                            <td class="px-4 py-3 text-right text-slate-300">{{ $book->copies_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('books.edit', $book) }}" data-modal="true" class="text-indigo-300 hover:text-indigo-200">Edit</a>
                                <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline" onsubmit="return confirm('Delete this book?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 ml-3">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No books found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-800 px-4 py-3"><x-table-summary :paginator="$books" />{{ $books->links() }}</div>
    </div>
</div>
@endsection
