<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\ReadingHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReadingHistory>
 */
class ReadingHistoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalPages = fake()->numberBetween(10, 200);

        return [
            'user_id' => User::factory(),
            'document_id' => Document::factory(),
            'current_page' => fake()->numberBetween(1, $totalPages),
            'total_pages' => $totalPages,
            'last_read_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
