<?php

namespace App\Listeners;

use App\Jobs\SendLoginEmailJob;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Str;

class SendLoginNotification
{
    /**
     * Handle the user login event by dispatching a queued email notification.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;

        if (! $user instanceof User || blank($user->email)) {
            return;
        }

        if (request()?->routeIs('register*')) {
            return;
        }

        $loginTime = now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i:s').' WIB';
        $ipAddress = request()?->ip() ?? '127.0.0.1';
        $userAgent = Str::limit((string) (request()?->userAgent() ?: 'Perangkat tidak diketahui'), 255);

        SendLoginEmailJob::dispatch($user, $loginTime, $ipAddress, $userAgent);
    }
}
