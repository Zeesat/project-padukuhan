<?php

declare(strict_types=1);

namespace App\Data\Editorial;

use Illuminate\Http\UploadedFile;

final readonly class KegiatanData
{
    public function __construct(
        public string $namaKegiatan,
        public string $deskripsi,
        public string $lokasi,
        public string $penyelenggara,
        public string $jenisKegiatan,
        public ?int $anggaran,
        public bool $isBudgetPublic,
        public ?string $tanggalKegiatan,
        public ?UploadedFile $foto,
    ) {}
}
