<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->numerify('2026-####'),
            'borrowed_at' => now()->subDays(fake()->numberBetween(1, 14))->toDateString(),
            'due_date' => now()->addDays(fake()->numberBetween(3, 14))->toDateString(),
            'returned_at' => null,
        ];
    }

    public function returned(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(14)->toDateString(),
            'due_date' => now()->subDays(7)->toDateString(),
            'returned_at' => now()->subDays(5)->toDateString(),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(14)->toDateString(),
            'due_date' => now()->subDays(3)->toDateString(),
            'returned_at' => null,
        ]);
    }
}
