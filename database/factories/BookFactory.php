<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'category' => fake()->randomElement(Book::categories()),
            'isbn' => fake()->unique()->numerify('978-#-##-######-#'),
            'publication_year' => fake()->numberBetween(1990, (int) date('Y')),
            'available_copies' => fake()->numberBetween(0, 6),
            'shelf' => fake()->randomElement(['A', 'B', 'C', 'D']).'-'.str_pad((string) fake()->numberBetween(1, 20), 2, '0', STR_PAD_LEFT),
        ];
    }
}
