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
        $penulis_list = [
            'Budi Santoso',
            'Siti Aminah',
            'Rahmat Hidayat',
            'Dewi Lestari',
            'Eko Prasetyo'
        ];

        for ($i = 0; $i < 20; $i++) {
            Article::create([
                'title' => fake()->sentence(6),
                'author' => fake()->randomElement($penulis_list),
                'date_published' => fake()->dateTimeBetween('-1 year', 'now'), 
                'content' => fake()->paragraphs(3, true),
                'jumlah_dibaca' => fake()->numberBetween(25, 1250),
            ]);
        }
    }
}
