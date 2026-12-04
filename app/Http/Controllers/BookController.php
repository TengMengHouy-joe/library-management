<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ilike', "%{$search}%")
                        ->orWhere('author', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->input('category'));
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $categories = Book::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $totalBooks = Book::count();

        return view('books.index', compact(
            'books',
            'categories',
            'totalBooks'
        ));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(BookRequest $request)
    {
        $book = Book::create($request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', 'Book "' . $book->title . '" created successfully.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(BookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()
            ->route('books.index')
            ->with('success', 'Book "' . $book->title . '" updated successfully.');
    }

    public function destroy(Book $book)
    {
        $title = $book->title;

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Book "' . $title . '" deleted successfully.');
    }
}
