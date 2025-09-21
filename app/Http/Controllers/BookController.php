<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\repositories\BookRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookController extends Controller
{
    private BookRepository $bookRepository;
    public function __construct(BookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    public function index()
    {
        $books = $this->bookRepository->all();
        return Inertia::render('Books/Index', [
            'books' => $books
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required'],
            'code' => ['required'],
            'year' => ['required', 'integer'],
            'country' => ['required'],
            'type' => ['required'],
        ]);

        Book::create($data);

        return redirect()->route('books.index');
    }

    public function edit(Book $book)
    {
        return  Inertia::render('Books/Edit', [
            'book' => $book
        ]);
    }

    public function create()
    {
        return  Inertia::render('Books/Create');
    }

    public function show(Book $book)
    {
        return Inertia::render('Books/Show', [
            'book' => $book
    ]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => ['required'],
            'code' => ['required'],
            'year' => ['required', 'integer'],
            'country' => ['required'],
            'type' => ['required'],
        ]);

        $book->update($data);

        return redirect()->route('books.index');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index');
    }
}
