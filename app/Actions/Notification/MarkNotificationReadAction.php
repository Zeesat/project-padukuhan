<?php

declare(strict_types=1);

namespace App\Actions\Notification;

use App\Models\User;

final class MarkNotificationReadAction
{
    public function handle(User $user, string $notificationId): string
    {
        $notification = $user->notifications()->where('id', $notificationId)->firstOrFail();

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        $candidate = $notification->data['action_url'] ?? null;

        return $this->sanitizeInternalPath(is_string($candidate) ? $candidate : null);
    }

    public function sanitizeInternalPath(?string $url): string
    {
        $fallback = route('notifications.index', absolute: false);

        if ($url === null) {
            return $fallback;
        }

        $trimmed = trim($url);
        if (
            $trimmed === ''
            || ! str_starts_with($trimmed, '/')
            || str_starts_with($trimmed, '//')
            || str_starts_with($trimmed, '/\\')
            || str_contains($trimmed, '://')
            || str_contains($trimmed, '\\')
            || preg_match('/[\r\n]/', $trimmed) === 1
        ) {
            return $fallback;
        }

        $parsed = parse_url($trimmed);
        if (! is_array($parsed) || isset($parsed['scheme']) || isset($parsed['host'])) {
            return $fallback;
        }

        return $trimmed;
    }
}
