<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::factory()->count(14)->create();

        // No copies left, for testing Business Rule #1
        Book::factory()->create(['copies_available' => 0]);
    }
}