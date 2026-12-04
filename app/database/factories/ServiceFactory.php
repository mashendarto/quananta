<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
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
            'icon' => null,
            'short_description' => fake()->sentence(),
            'full_content' => [
                [
                    'type' => 'paragraph',
                    'data' => ['text' => fake()->paragraph()],
                ],
            ],
            'meta_title' => null,
            'meta_description' => null,
            'og_image' => null,
            'status' => Status::DRAFT->value,
            'sort_order' => 0,
            'author_id' => User::factory(),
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
