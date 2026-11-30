<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // Day 5
    public function index() {}

    public function create()
    {
        // Only books with copies left appear in the dropdown
        $books = Book::where('copies_available', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'borrower_name' => ['required', 'string', 'max:255'],
            'borrower_id_number' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date', 'after:today'], // Business Rule #2
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Business Rule #1
        if ($book->copies_available < 1) {
            return back()->withInput()
                ->with('error', 'No copies of this book are available.');
        }

        // Both changes succeed together, or neither does
        DB::transaction(function () use ($book, $validated) {
            $book->borrowings()->create($validated + ['borrowed_at' => today()]);
            $book->decrement('copies_available');
        });

        return redirect()->route('books.show', $book)
            ->with('success', 'Book borrowed successfully.');
    }

    // Day 5
    public function returnBook(Borrowing $borrowing) {}
}