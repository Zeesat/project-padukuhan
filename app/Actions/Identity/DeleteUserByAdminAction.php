<?php

declare(strict_types=1);

namespace App\Actions\Identity;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class DeleteUserByAdminAction
{
    /**
     * @return array{deleted: bool, message: string}
     */
    public function handle(User $target, User $actor): array
    {
        if ($target->id === $actor->id) {
            return [
                'deleted' => false,
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri.',
            ];
        }

        if ($target->isAdmin() && User::query()->where('level', UserRole::Admin->value)->count() <= 1) {
            return [
                'deleted' => false,
                'message' => 'Tidak dapat menghapus administrator terakhir pada sistem.',
            ];
        }

        DB::transaction(function () use ($target): void {
            $target->delete();
        });

        return [
            'deleted' => true,
            'message' => 'Pengguna berhasil dihapus.',
        ];
    }
}
