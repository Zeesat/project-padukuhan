<?php

declare(strict_types=1);

namespace App\Actions\Identity;

use App\Data\Identity\SaveUserData;
use App\Enums\UserRole;
use App\Models\User;
use App\Notifications\UserRoleUpdatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class UpdateUserByAdminAction
{
    /**
     * @throws ValidationException
     */
    public function handle(User $target, SaveUserData $data, User $actor): User
    {
        $oldRole = $target->role();

        if ($target->isAdmin() && $data->role !== UserRole::Admin) {
            $adminCount = User::query()->where('level', UserRole::Admin->value)->count();
            if ($adminCount <= 1) {
                throw ValidationException::withMessages([
                    'level' => 'Tidak dapat menurunkan hak akses administrator terakhir pada sistem.',
                ]);
            }
        }

        return DB::transaction(function () use ($target, $data, $actor, $oldRole): User {
            $payload = [
                'name' => $data->name,
                'email' => $data->email,
                'level' => $data->role->value,
            ];

            if ($data->password !== null) {
                $payload['password'] = Hash::make($data->password);
            }

            $target->update($payload);
            $fresh = $target->fresh();

            if ($oldRole !== $data->role) {
                DB::afterCommit(function () use ($fresh, $oldRole, $data, $actor): void {
                    $fresh->notify(new UserRoleUpdatedNotification($oldRole, $data->role, $actor->name));
                });
            }

            return $fresh;
        });
    }
}
