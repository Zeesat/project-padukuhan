<?php

declare(strict_types=1);

namespace App\Actions\Notification;

use App\Jobs\BroadcastPengumumanJob;
use Illuminate\Support\Facades\DB;

final class DispatchCommunityBroadcastAction
{
    public function handle(string $title, string $message, string $actionUrl = '/home'): void
    {
        $safeUrl = app(MarkNotificationReadAction::class)->sanitizeInternalPath($actionUrl);

        DB::afterCommit(function () use ($title, $message, $safeUrl): void {
            BroadcastPengumumanJob::dispatch(
                title: $title,
                message: $message,
                actionUrl: $safeUrl,
            );
        });
    }
}
