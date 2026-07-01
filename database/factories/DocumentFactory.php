<?php

namespace Database\Factories;

use App\Enums\ProcessingStatus;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'original_filename' => fake()->word().'.pdf',
            'path' => 'documents/'.fake()->uuid().'.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(50_000, 2_000_000),
            'processing_status' => ProcessingStatus::Pending,
            'summary' => null,
            'tags' => [fake()->word(), fake()->word()],
            'processed_at' => null,
            'processing_error' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'processing_status' => ProcessingStatus::Completed,
            'processed_at' => now(),
            'summary' => fake()->paragraph(),
        ]);
    }
}
