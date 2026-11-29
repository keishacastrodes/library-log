<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::all();

        Borrowing::factory()->count(4)->recycle($books)->returned()->create();
        Borrowing::factory()->count(4)->recycle($books)->create();
        Borrowing::factory()->count(3)->recycle($books)->overdue()->create();

        // The 0-copy book has its last copy out
        Borrowing::factory()
            ->for(Book::where('copies_available', 0)->first())
            ->create();
    }
}