<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id', 'borrower_name', 'borrower_id_number',
        'borrowed_at', 'due_date', 'returned_at',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_date'    => 'date',
            'returned_at' => 'date',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    protected function status(): Attribute
    {
        return Attribute::get(function () {
            if ($this->returned_at) {
                return 'Returned';
            }

            return $this->due_date->lt(today()) ? 'Overdue' : 'Borrowed';
        });
    }
}