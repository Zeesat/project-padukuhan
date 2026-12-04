<?php

declare(strict_types=1);

namespace App\Queries\Identity;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class AdminUserIndexQuery
{
    public function execute(string $search = '', string $role = '', int $perPage = 10): LengthAwarePaginator
    {
        return User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($role, ['admin', 'user'], true), fn ($query) => $query->where('level', $role))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
