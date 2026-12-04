<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class UpdateBookRequest extends StoreBookRequest
{
    /**
     * Build the uniqueness rule for ISBN while ignoring the current book.
     */
    protected function isbnUniqueRule(): Unique
    {
        /** @var Book $book */
        $book = $this->route('book');

        return Rule::unique('books', 'isbn')->ignore($book->book_id, 'book_id');
    }
}
