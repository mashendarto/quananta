<?php

namespace Database\Factories;

use App\Enums\Status;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(4),
            'excerpt' => fake()->paragraph(2),
            'content' => [
                [
                    'type' => 'paragraph',
                    'data' => ['text' => fake()->paragraph()],
                ],
            ],
            'tags' => fake()->randomElements(
                ['finansial', 'investasi', 'pendanaan', 'perbankan', 'strategi'],
                fake()->numberBetween(1, 3)
            ),
            'meta_title' => null,
            'meta_description' => null,
            'og_image' => null,
            'status' => Status::DRAFT->value,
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
