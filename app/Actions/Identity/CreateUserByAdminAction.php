<?php

declare(strict_types=1);

namespace App\Actions\Identity;

use App\Data\Identity\SaveUserData;
use App\Models\User;
use App\Notifications\AdminAccountProvisionedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

final class CreateUserByAdminAction
{
    public function handle(SaveUserData $data): User
    {
        return DB::transaction(function () use ($data): User {
            $user = User::query()->create([
                'name' => $data->name,
                'email' => $data->email,
                'level' => $data->role->value,
                'password' => $data->password !== null ? Hash::make($data->password) : null,
                'email_verified_at' => now(),
            ]);

            if ($data->password === null) {
                DB::afterCommit(function () use ($user): void {
                    $token = Password::broker()->createToken($user);
                    $user->notify(new AdminAccountProvisionedNotification($token));
                });
            }

            return $user;
        });
    }
}
