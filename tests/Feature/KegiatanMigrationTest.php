<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KegiatanMigrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_kegiatan_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('kegiatan'));

        $expectedColumns = [
            'id',
            'nama_kegiatan',
            'deskripsi',
            'lokasi',
            'penyelenggara',
            'foto',
            'anggaran',
            'jenis_kegiatan',
            'tanggal_kegiatan',
            'created_at',
            'updated_at',
        ];

        foreach ($expectedColumns as $column) {
            $this->assertTrue(
                Schema::hasColumn('kegiatan', $column),
                "Column '{$column}' is missing in table 'kegiatan'."
            );
        }
    }

    public function test_can_create_kegiatan_via_model_and_factory(): void
    {
        $kegiatan = Kegiatan::factory()->create([
            'nama_kegiatan' => 'Kerja Bakti Bersih Selokan RT 02',
            'deskripsi' => 'Gotong royong membersihkan selokan menjelang musim hujan.',
            'lokasi' => 'Wilayah RT 02 Padukuhan',
            'penyelenggara' => 'Karang Taruna RT 02',
            'foto' => 'kegiatan/kerja-bakti.jpg',
            'anggaran' => 500000,
            'jenis_kegiatan' => 'Gotong Royong',
            'tanggal_kegiatan' => '2026-11-15',
        ]);

        $this->assertDatabaseHas('kegiatan', [
            'id' => $kegiatan->id,
            'nama_kegiatan' => 'Kerja Bakti Bersih Selokan RT 02',
            'penyelenggara' => 'Karang Taruna RT 02',
            'foto' => 'kegiatan/kerja-bakti.jpg',
            'anggaran' => 500000,
            'jenis_kegiatan' => 'Gotong Royong',
        ]);
    }

    public function test_nullable_columns_can_be_omitted_or_null(): void
    {
        $kegiatan = Kegiatan::create([
            'nama_kegiatan' => 'Rapat Koordinasi Pengurus RT',
            'deskripsi' => 'Membahas agenda kerja tahunan.',
            'lokasi' => 'Balai Pertemuan',
            'penyelenggara' => 'Pengurus RT',
            'jenis_kegiatan' => 'Musyawarah Warga',
            'foto' => null,
            'anggaran' => null,
            'tanggal_kegiatan' => null,
        ]);

        $this->assertDatabaseHas('kegiatan', [
            'id' => $kegiatan->id,
            'nama_kegiatan' => 'Rapat Koordinasi Pengurus RT',
            'foto' => null,
            'anggaran' => null,
            'tanggal_kegiatan' => null,
        ]);
    }
}
