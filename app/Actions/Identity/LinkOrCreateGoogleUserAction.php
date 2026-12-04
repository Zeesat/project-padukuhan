<?php

declare(strict_types=1);

namespace App\Actions\Identity;

use App\Data\Identity\GoogleAuthResult;
use App\Data\Identity\GoogleUserData;
use App\Enums\UserRole;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use App\Notifications\WelcomeWargaNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Laravel\Fortify\Features;

final class LinkOrCreateGoogleUserAction
{
    public function handle(GoogleUserData $googleUser): GoogleAuthResult
    {
        $email = Str::lower(trim($googleUser->email));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return new GoogleAuthResult(
                user: null,
                errorMessage: 'Akun Google tidak menyertakan alamat email yang valid.'
            );
        }

        if (! $googleUser->emailVerified) {
            return new GoogleAuthResult(
                user: null,
                errorMessage: 'Alamat email Google Anda belum terverifikasi. Verifikasi akun Google terlebih dahulu sebelum masuk.'
            );
        }

        return DB::transaction(function () use ($googleUser, $email): GoogleAuthResult {
            // Lookup order: 1) google_id first, 2) normalized lowercase verified email
            $user = User::query()->where('google_id', $googleUser->id)->first();

            if ($user === null) {
                $user = User::query()->where('email', $email)->first();
            }

            if ($user !== null) {
                $user->update([
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar ?: $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);

                return new GoogleAuthResult(user: $user->fresh(), isNewUser: false);
            }

            if (! Features::enabled(Features::registration())) {
                return new GoogleAuthResult(
                    user: null,
                    errorMessage: 'Pendaftaran akun baru sedang ditutup. Hubungi Administrator Padukuhan.'
                );
            }

            $newUser = User::query()->create([
                'name' => trim($googleUser->name) !== '' ? trim($googleUser->name) : Str::before($email, '@'),
                'email' => $email,
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'password' => null,
                'level' => UserRole::User->value,
                'email_verified_at' => now(),
            ]);

            DB::afterCommit(function () use ($newUser): void {
                $newUser->notify(new WelcomeWargaNotification('Google SSO'));

                $admins = User::query()->where('level', UserRole::Admin->value)->get();
                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new UserBaruNotification($newUser));
                }
            });

            return new GoogleAuthResult(user: $newUser, isNewUser: true);
        });
    }
}
