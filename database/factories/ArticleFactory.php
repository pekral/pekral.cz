<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ArticleModel>
 */
class ArticleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'slug' => Str::slug($title),
            'title' => rtrim($title, '.'),
            'description' => fake()->sentence(12),
            'markdown' => "## Intro\n\n" . fake()->paragraph() . "\n\n### Detail\n\n" . fake()->paragraph(),
            'published_date' => '2026-01-15',
            'published' => true,
            'image_path' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (): array => ['published' => false]);
    }

    public function withImage(): static
    {
        return $this->state(fn (array $attributes): array => ['image_path' => 'articles/' . $attributes['slug'] . '.jpg']);
    }
}
