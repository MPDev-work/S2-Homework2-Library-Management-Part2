<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxYear = (int) date('Y');

        return [
            'isbn' => ['required', 'string', 'max:20', $this->isbnUniqueRule()],
            'category' => ['required', 'string', Rule::in(Book::categories())],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publication_year' => ['required', 'integer', 'min:1900', "max:{$maxYear}"],
            'available_copies' => ['required', 'integer', 'min:0'],
            'shelf' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Get custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $yearRange = 'Must be 1900 to '.date('Y').'.';

        return [
            'publication_year.integer' => $yearRange,
            'publication_year.min' => $yearRange,
            'publication_year.max' => $yearRange,
        ];
    }

    /**
     * Build the uniqueness rule for ISBN.
     */
    protected function isbnUniqueRule(): Unique
    {
        return Rule::unique('books', 'isbn');
    }
}
