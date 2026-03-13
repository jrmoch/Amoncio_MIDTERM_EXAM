<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\BookRequest;


class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('books.index', compact('books'));
           
    }


    public function create()
    {
        return view('books.create');
    }

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'author' => 'required',
        'isbn' => 'required|unique:books',
        'genre' => 'required|string', 
        'published_year' => 'required|integer',
        'status' => 'required|in:available,checked_out,archived',
    ]);

    Book::create($request->all());

    return redirect()->route('books.index')
        ->with('success', 'Book created successfully.');
}


    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

public function update(Request $request, Book $book)
{
    $request->validate([
        'title' => 'required',
        'author' => 'required',
        'isbn' => 'required|unique:books,isbn,' . $book->id,
        'genre' => 'required|string', 
        'published_year' => 'required|integer',
        'status' => 'required|in:available,checked_out,archived',
    ]);

    $book->update($request->all());

    return redirect()->route('books.index')
        ->with('success', 'Book updated successfully.');
}

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }


        public function search(Request $request)
    {
        $query = $request->input('query');
        if (!$query) {
            return redirect()->route('books.index');
        }

        $books = Book::where('title', 'like', "%$query%")
            ->orWhere('author', 'like', "%$query%")
            ->orWhere('isbn', 'like', "%$query%")
            ->paginate(10);

        return view('books.index', compact('books'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }


}
