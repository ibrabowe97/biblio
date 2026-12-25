<?php

namespace Database\Factories;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\Domain;
use App\Models\License;
use App\Models\Publisher;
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
            'publisher_id' => Publisher::factory(),
            'license_id' => License::factory(),
            'title' => fake()->sentence(4),
            'author' => fake()->name(),
            'published_year' => fake()->numberBetween(1995, (int) date('Y')),
            'description' => fake()->paragraphs(2, true),
            'cover_path' => null,
            'pdf_path' => 'pdfs/demo-sample.pdf',
            'page_count' => fake()->numberBetween(12, 320),
            'views_count' => fake()->numberBetween(0, 500),
            'status' => DocumentStatus::Approved,
            'moderation_note' => null,
            'moderated_by' => null,
            'moderated_at' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DocumentStatus::Approved,
            'moderated_at' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DocumentStatus::Pending,
            'moderation_note' => null,
            'moderated_by' => null,
            'moderated_at' => null,
        ]);
    }

    public function changesRequested(string $note = 'Merci de compléter la description et les métadonnées.'): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DocumentStatus::ChangesRequested,
            'moderation_note' => $note,
            'moderated_at' => now(),
        ]);
    }

    public function rejected(string $note = 'Document non conforme à la charte éditoriale.'): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DocumentStatus::Rejected,
            'moderation_note' => $note,
            'moderated_at' => now(),
        ]);
    }
}
