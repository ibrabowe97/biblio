<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\Domain;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'domain_id' => Domain::factory(),
            'title' => fake()->sentence(4),
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'published_year' => fake()->numberBetween(1995, (int) date('Y')),
            'description' => fake()->paragraphs(2, true),
            'cover_path' => null,
            'pdf_path' => 'pdfs/demo-sample.pdf',
            'page_count' => fake()->numberBetween(12, 320),
            'views_count' => fake()->numberBetween(0, 500),
        ];
    }
}
