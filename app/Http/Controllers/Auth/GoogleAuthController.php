<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Identity\LinkOrCreateGoogleUserAction;
use App\Data\Identity\GoogleUserData;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request, LinkOrCreateGoogleUserAction $action): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('login')
                ->with('error', 'Autentikasi Google dibatalkan atau kedaluwarsa. Silakan coba kembali.');
        }

        try {
            $providerUser = Socialite::driver('google')->user();
        } catch (\Throwable) {
            return redirect()->route('login')
                ->with('error', 'Autentikasi Google dibatalkan atau kedaluwarsa. Silakan coba kembali.');
        }

        $raw = is_array($providerUser->user ?? null) ? $providerUser->user : [];
        $emailVerified = ($raw['email_verified'] ?? $raw['verified_email'] ?? false) === true;

        $result = $action->handle(new GoogleUserData(
            id: (string) $providerUser->getId(),
            name: (string) ($providerUser->getName() ?? ''),
            email: (string) ($providerUser->getEmail() ?? ''),
            avatar: $providerUser->getAvatar(),
            emailVerified: $emailVerified,
        ));

        if ($result->failed() || $result->user === null) {
            return redirect()->route('login')->with('error', $result->errorMessage ?? 'Login dengan Google gagal.');
        }

        $request->attributes->set('auth_via', 'Google SSO');
        if ($result->isNewUser) {
            $request->attributes->set('skip_login_notification', true);
        }

        Auth::login($result->user, remember: (bool) config('fortify.remember', true));
        $request->session()->regenerate();

        return redirect()->intended(config('fortify.home', '/home'))
            ->with('success', 'Selamat datang, '.$result->user->name.'!');
    }
}
