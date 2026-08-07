<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookItem;
use Illuminate\Http\Request;
use App\Support\SortsIndex;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $searchText = $request->input('search_text');

        $query = Book::withCount('copies')
            ->when($searchText, function ($query, $searchText) {
                $query->where('title', 'LIKE', "%{$searchText}%")
                    ->orWhere('author', 'LIKE', "%{$searchText}%")
                    ->orWhere('isbn_no', 'LIKE', "%{$searchText}%")
                    ->orWhere('publisher', 'LIKE', "%{$searchText}%");
            });

        SortsIndex::apply($query, $request, [
            'title' => 'title',
            'author' => 'author',
            'isbn_no' => 'isbn_no',
            'publisher' => 'publisher',
            'last_update' => 'last_update',
        ], 'last_update');

        $books = $query->paginate(20)->withQueryString();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create', ['book' => new Book()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now();

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    public function show(Book $book)
    {
        $book->load('copies');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $this->validated($request);
        $validated['login_id'] = $request->user()->id ?? $book->login_id;
        $validated['last_update'] = now();

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        if ($book->copies()->count() > 0) {
            return redirect()->route('books.index')
                ->withErrors(['delete' => 'Cannot delete book while copies exist. Remove its copies first.']);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }

    public function storeCopy(Request $request, Book $book)
    {
        $validated = $request->validate([
            'prop_code' => 'required|string|max:20|unique:book_item,prop_code',
            'location' => 'nullable|string|max:100',
            'department_id' => 'nullable|uuid',
            'date_acquired' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'warranty_days' => 'nullable|integer|min:0',
            'life_span' => 'nullable|integer|min:0',
            'remarks' => 'nullable|string',
        ]);

        $validated['book_id'] = $book->id;
        $validated['login_id'] = $request->user()->id ?? null;
        $validated['last_update'] = now()->format('Y-m-d H:i:s');

        BookItem::create($validated);

        return redirect()->route('books.show', $book)->with('success', 'Book copy added successfully.');
    }

    public function destroyCopy(BookItem $copy)
    {
        $bookId = $copy->book_id;

        $copy->delete();

        return redirect()->route('books.show', $bookId)->with('success', 'Book copy deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'isbn_no' => 'nullable|string|max:100',
            'title' => 'required|string|max:150',
            'author' => 'nullable|string|max:150',
            'publisher' => 'nullable|string|max:150',
            'purchase_price' => 'nullable|numeric|min:0',
            'format' => 'nullable|string|max:50',
            'date_acquired' => 'nullable|date',
            'ref_no' => 'nullable|string|max:100',
        ]);
    }
}
