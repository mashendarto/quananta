<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\CaseStudy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CaseStudy>
 */
class CaseStudyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'results' => [
                'nilai_proyek' => 'Rp '.fake()->numberBetween(50, 500).' miliar',
                'durasi' => fake()->numberBetween(6, 36).' bulan',
            ],
            'client_name' => fake()->company(),
            'project_duration' => null,
            'project_value' => null,
            'meta_title' => null,
            'meta_description' => null,
            'og_image' => null,
            'status' => Status::DRAFT->value,
            'author_id' => null,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Status::ACTIVE->value,
            'published_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Status::DRAFT->value,
            'published_at' => null,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Status::ARCHIVED->value,
        ]);
    }
}
