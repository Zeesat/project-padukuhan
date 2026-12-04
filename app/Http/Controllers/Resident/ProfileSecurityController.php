<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\UpdatePasswordRequest;
use App\Http\Requests\Resident\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileSecurityController extends Controller
{
    public function edit(Request $request): View
    {
        return view('pages.resident.profile', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $emailChanged = $request->string('email')->toString() !== $user->email;

        $user->forceFill([
            'name' => trim($request->string('name')->toString()),
            'email' => $request->string('email')->toString(),
            'email_verified_at' => $emailChanged ? null : $user->email_verified_at,
        ])->save();

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return to_route('profile.edit')->with(
            'success',
            $emailChanged
                ? 'Profil diperbarui. Tautan verifikasi baru telah dikirim ke alamat email Anda.'
                : 'Informasi profil berhasil diperbarui.'
        );
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $wasPasswordless = ! $user->hasLocalPassword();

        $user->forceFill([
            'password' => Hash::make($request->string('password')->toString()),
        ])->save();

        return to_route('profile.edit')->with(
            'success',
            $wasPasswordless
                ? 'Kata sandi lokal pertama Anda berhasil diatur.'
                : 'Kata sandi akun berhasil diperbarui.'
        );
    }
}
