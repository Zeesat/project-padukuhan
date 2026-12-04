<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use App\Notifications\LoginDetectedNotification;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Str;

class SendLoginNotification
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        if (! $user instanceof User || blank($user->email)) {
            return;
        }

        if (request()?->routeIs('register*') || (bool) request()?->attributes->get('skip_login_notification', false)) {
            return;
        }

        $loginTime = now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i:s').' WIB';
        $ipAddress = request()?->ip() ?? '127.0.0.1';
        $userAgent = Str::limit((string) (request()?->userAgent() ?: 'Perangkat tidak diketahui'), 255);
        $authMethod = (string) (request()?->attributes->get('auth_via') ?: 'Email & Kata Sandi');

        $user->notify(new LoginDetectedNotification(
            loginTime: $loginTime,
            ipAddress: $ipAddress,
            userAgent: $userAgent,
            authMethod: $authMethod,
        ));
    }
}
