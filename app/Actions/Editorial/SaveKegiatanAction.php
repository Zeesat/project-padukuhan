<?php

declare(strict_types=1);

namespace App\Actions\Editorial;

use App\Data\Editorial\KegiatanData;
use App\Jobs\BroadcastPengumumanJob;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final class SaveKegiatanAction
{
    public function create(KegiatanData $data, User $actor): Kegiatan
    {
        return DB::transaction(function () use ($data, $actor): Kegiatan {
            $fotoPath = $data->foto?->store('kegiatan', 'public');

            $kegiatan = Kegiatan::query()->create([
                'user_id' => $actor->id,
                'nama_kegiatan' => $data->namaKegiatan,
                'deskripsi' => $data->deskripsi,
                'lokasi' => $data->lokasi,
                'penyelenggara' => $data->penyelenggara,
                'jenis_kegiatan' => $data->jenisKegiatan,
                'anggaran' => $data->anggaran,
                'is_budget_public' => $data->isBudgetPublic,
                'tanggal_kegiatan' => $data->tanggalKegiatan,
                'foto' => $fotoPath,
            ]);

            DB::afterCommit(function () use ($kegiatan, $actor): void {
                BroadcastPengumumanJob::dispatch(
                    title: 'Agenda Kegiatan Baru: '.$kegiatan->nama_kegiatan,
                    message: $kegiatan->deskripsi,
                    actionUrl: '/kegiatan/'.($kegiatan->slug ?? $kegiatan->id),
                    excludeUserId: $actor->id,
                    kegiatanId: $kegiatan->id,
                );
            });

            return $kegiatan;
        });
    }

    public function update(Kegiatan $kegiatan, KegiatanData $data): Kegiatan
    {
        return DB::transaction(function () use ($kegiatan, $data): Kegiatan {
            $fotoPath = $kegiatan->foto;

            if ($data->foto !== null) {
                $oldPhoto = $kegiatan->foto;
                $fotoPath = $data->foto->store('kegiatan', 'public');

                if ($oldPhoto !== null && Storage::disk('public')->exists($oldPhoto)) {
                    DB::afterCommit(function () use ($oldPhoto): void {
                        Storage::disk('public')->delete($oldPhoto);
                    });
                }
            }

            $kegiatan->update([
                'nama_kegiatan' => $data->namaKegiatan,
                'deskripsi' => $data->deskripsi,
                'lokasi' => $data->lokasi,
                'penyelenggara' => $data->penyelenggara,
                'jenis_kegiatan' => $data->jenisKegiatan,
                'anggaran' => $data->anggaran,
                'is_budget_public' => $data->isBudgetPublic,
                'tanggal_kegiatan' => $data->tanggalKegiatan,
                'foto' => $fotoPath,
            ]);

            return $kegiatan->fresh();
        });
    }
}
