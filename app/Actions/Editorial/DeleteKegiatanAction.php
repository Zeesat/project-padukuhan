<?php

declare(strict_types=1);

namespace App\Actions\Editorial;

use App\Models\Kegiatan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final class DeleteKegiatanAction
{
    public function handle(Kegiatan $kegiatan): void
    {
        $photoPath = $kegiatan->foto;

        DB::transaction(function () use ($kegiatan, $photoPath): void {
            $kegiatan->delete();

            if ($photoPath !== null) {
                DB::afterCommit(function () use ($photoPath): void {
                    if (Storage::disk('public')->exists($photoPath)) {
                        Storage::disk('public')->delete($photoPath);
                    }
                });
            }
        });
    }
}
