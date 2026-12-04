<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Padukuhan extends Model
{
    use HasFactory;

    protected $table = 'padukuhan';

    protected $primaryKey = 'id_padukuhan';

    protected $fillable = [
        'nama_padukuhan',
        'ringkasan',
        'sejarah',
        'alamat_sekretariat',
        'jam_layanan',
        'email_kontak',
        'telepon_kontak',
        'jumlah_rt',
        'jumlah_warga',
        'struktur_pengurus',
        'rincian_rt',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_rt' => 'integer',
            'jumlah_warga' => 'integer',
            'struktur_pengurus' => 'array',
            'rincian_rt' => 'array',
        ];
    }

    public static function current(): self
    {
        $record = Schema::hasTable('padukuhan')
            ? static::query()->orderBy('id_padukuhan')->first()
            : null;

        if ($record !== null) {
            return $record;
        }

        return new self([
            'nama_padukuhan' => config('padukuhan.name', 'Padukuhan Mancokuto'),
            'ringkasan' => 'Portal informasi dan layanan warga Padukuhan Mancokuto yang menghimpun kabar lingkungan, jadwal kegiatan, survei partisipatif, dan layanan pelaporan warga.',
            'sejarah' => null,
            'alamat_sekretariat' => config('padukuhan.secretariat.address'),
            'jam_layanan' => config('padukuhan.secretariat.service_hours'),
            'email_kontak' => config('padukuhan.secretariat.email'),
            'telepon_kontak' => config('padukuhan.secretariat.phone'),
            'jumlah_rt' => 0,
            'jumlah_warga' => 0,
            'struktur_pengurus' => [],
            'rincian_rt' => [],
        ]);
    }
}
