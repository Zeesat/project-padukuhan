<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
        'lokasi',
        'penyelenggara',
        'foto',
        'anggaran',
        'jenis_kegiatan',
        'tanggal_kegiatan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'anggaran' => 'integer',
            'tanggal_kegiatan' => 'date',
        ];
    }
}
