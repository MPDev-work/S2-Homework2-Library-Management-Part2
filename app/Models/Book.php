<?php

namespace App\Models;

use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'author',
    'category',
    'isbn',
    'publication_year',
    'available_copies',
    'shelf',
])]
class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory;

    protected $table = 'books';

    protected $primaryKey = 'book_id';

    public $timestamps = false;

    /**
     * Get the supported book categories.
     *
     * @return list<string>
     */
    public static function categories(): array
    {
        return [
            'Computer Science',
            'Engineering',
            'Mathematics',
            'Khmer Literature',
            'English',
        ];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'available_copies' => 'integer',
        ];
    }

    /**
     * Get all borrowings for this book.
     *
     * @return HasMany<Borrowing, $this>
     */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'book_id', 'book_id');
    }
}
