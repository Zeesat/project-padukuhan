<?php

declare(strict_types=1);

namespace App\Queries\Laporan;

use App\Models\CitizenReport;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ResidentReportListQuery
{
    public function execute(User $resident, string $status = '', int $perPage = 10): LengthAwarePaginator
    {
        return CitizenReport::query()
            ->where('user_id', $resident->id)
            ->with(['assignee'])
            ->withCount('attachments')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
