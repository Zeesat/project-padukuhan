<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'author' => fake()->name(),
            'content' => fake()->paragraph(),
            'date_published' => '2026-10-20 00:00:00',
            'jumlah_dibaca' => 0,
        ];
    }
}
