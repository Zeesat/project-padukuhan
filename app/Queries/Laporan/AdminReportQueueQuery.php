<?php

declare(strict_types=1);

namespace App\Queries\Laporan;

use App\Models\CitizenReport;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class AdminReportQueueQuery
{
    /**
     * @param  array{status?: string, category?: string, priority?: string, search?: string, date_from?: string, date_to?: string}  $filters
     */
    public function execute(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $status = trim((string) ($filters['status'] ?? ''));
        $category = trim((string) ($filters['category'] ?? ''));
        $priority = trim((string) ($filters['priority'] ?? ''));
        $search = trim((string) ($filters['search'] ?? ''));
        $dateFrom = trim((string) ($filters['date_from'] ?? ''));
        $dateTo = trim((string) ($filters['date_to'] ?? ''));

        return CitizenReport::query()
            ->with(['reporter', 'assignee'])
            ->withCount('attachments')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($priority !== '', fn ($q) => $q->where('priority', $priority))
            ->when($dateFrom !== '', fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('reference_number', 'like', '%'.$search.'%')
                        ->orWhere('title', 'like', '%'.$search.'%')
                        ->orWhere('location', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
