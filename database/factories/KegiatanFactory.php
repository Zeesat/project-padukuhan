<?php

namespace Database\Factories;

use App\Models\Kegiatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kegiatan>
 */
class KegiatanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_kegiatan' => fake()->sentence(3),
            'deskripsi' => fake()->paragraph(),
            'lokasi' => fake()->randomElement(['Balai Padukuhan', 'Lapangan RT 01', 'Masjid Al-Ikhlas', 'Pos Ronda RT 03']),
            'penyelenggara' => fake()->randomElement(['Karang Taruna', 'PKK Padukuhan', 'Pengurus RT 01', 'Pengurus RW 02']),
            'foto' => null,
            'anggaran' => fake()->numberBetween(100000, 5000000),
            'jenis_kegiatan' => fake()->randomElement(['Gotong Royong', 'Sosial', 'Keagamaan', 'Kesehatan', 'Rapat Warga']),
            'tanggal_kegiatan' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
        ];
    }
}
