<?php

declare(strict_types=1);

namespace App\Queries\Editorial;

use App\Data\Editorial\KegiatanFilterData;
use App\Models\Kegiatan;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class PublicKegiatanIndexQuery
{
    /**
     * @return array{
     *     kegiatans: LengthAwarePaginator,
     *     categories: Collection<int, string>,
     *     filter: KegiatanFilterData
     * }
     */
    public function execute(KegiatanFilterData $filter, int $perPage = 9): array
    {
        $today = now('Asia/Jakarta')->toDateString();

        $query = Kegiatan::query()->with('owner');

        if ($filter->tab === 'upcoming') {
            $query->where(function ($subQuery) use ($today): void {
                $subQuery->whereNull('tanggal_kegiatan')
                    ->orWhereDate('tanggal_kegiatan', '>=', $today);
            })->orderBy('tanggal_kegiatan')->orderByDesc('id');
        } elseif ($filter->tab === 'past') {
            $query->whereNotNull('tanggal_kegiatan')
                ->whereDate('tanggal_kegiatan', '<', $today)
                ->orderByDesc('tanggal_kegiatan')
                ->orderByDesc('id');
        } else {
            $query->orderByDesc('tanggal_kegiatan')->orderByDesc('id');
        }

        if ($filter->category !== '') {
            $query->where('jenis_kegiatan', $filter->category);
        }

        if ($filter->search !== '') {
            $search = $filter->search;
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('nama_kegiatan', 'like', '%'.$search.'%')
                    ->orWhere('lokasi', 'like', '%'.$search.'%')
                    ->orWhere('penyelenggara', 'like', '%'.$search.'%');
            });
        }

        $categories = Kegiatan::query()
            ->select('jenis_kegiatan')
            ->distinct()
            ->orderBy('jenis_kegiatan')
            ->pluck('jenis_kegiatan');

        return [
            'kegiatans' => $query->paginate($perPage)->withQueryString(),
            'categories' => $categories,
            'filter' => $filter,
        ];
    }
}
