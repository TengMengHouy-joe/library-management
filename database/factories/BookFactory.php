<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'isbn' => fake()->unique()->isbn13(),
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'category' => fake()->randomElement([
                'Technology',
                'Science',
                'Business',
                'History',
                'Literature',
            ]),
            'publication_year' => fake()->numberBetween(2000, 2026),
            'quantity' => fake()->numberBetween(0, 20),
            'shelf' => fake()->bothify('S-##'),
        ];
    }
}
