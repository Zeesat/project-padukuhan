<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@padukuhan.id'],
            [
                'name' => 'Administrator Padukuhan',
                'password' => bcrypt('password123'),
                'level' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'warga@padukuhan.id'],
            [
                'name' => 'Siti Warga RT 02',
                'password' => bcrypt('password123'),
                'level' => 'user',
            ]
        );

        User::firstOrCreate(
            ['email' => 'budi@padukuhan.id'],
            [
                'name' => 'Budi Santoso',
                'password' => bcrypt('password123'),
                'level' => 'user',
            ]
        );

        User::firstOrCreate(
            ['email' => 'bagas@gmail.com'],
            [
                'name' => 'Bagas Pratama',
                'password' => bcrypt('password123'),
                'level' => 'user',
            ]
        );
    }
}
