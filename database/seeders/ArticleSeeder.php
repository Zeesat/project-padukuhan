<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            Article::create([
                'title' => fake()->sentence(6),
                'author' => fake()->name(),
                'date_published' => fake()->dateTime(), 
                'content' => fake()->paragraphs(3, true),
            ]);
        }
    }
}
