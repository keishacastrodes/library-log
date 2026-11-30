<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with('book')->latest('borrowed_at')->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::where('copies_available', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrower_id_number' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date', 'after:today'],
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Business Rule #1
        if ($book->copies_available < 1) {
            return back()->withInput()
                ->with('error', 'No copies of this book are available.');
        }

        DB::transaction(function () use ($book, $validated) {
            $book->borrowings()->create($validated + ['borrowed_at' => today()]);
            $book->decrement('copies_available');
        });

        return redirect()->route('books.show', $book)
            ->with('success', 'Book borrowed successfully.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        // Business Rule #5
        if ($borrowing->returned_at) {
            return back()->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update(['returned_at' => today()]);
            $borrowing->book->increment('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully.');
    }
}