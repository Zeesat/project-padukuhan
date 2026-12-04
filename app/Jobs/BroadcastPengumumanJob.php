<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Kegiatan;
use App\Models\User;
use App\Notifications\CommunityAnnouncementNotification;
use App\Notifications\KegiatanPublishedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class BroadcastPengumumanJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public string $title,
        public string $message,
        public string $actionUrl = '/home',
        public ?int $excludeUserId = null,
        public ?int $kegiatanId = null,
    ) {
        $this->onQueue('broadcasts');
        $this->afterCommit();
    }

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 60, 300];
    }

    public function handle(): void
    {
        $notification = null;

        if ($this->kegiatanId !== null) {
            $kegiatan = Kegiatan::query()->find($this->kegiatanId);
            if ($kegiatan === null) {
                return;
            }
            $notification = new KegiatanPublishedNotification($kegiatan);
        } else {
            $notification = new CommunityAnnouncementNotification(
                title: $this->title,
                message: $this->message,
                actionUrl: $this->actionUrl,
            );
        }

        User::query()
            ->when($this->excludeUserId !== null, fn ($query) => $query->where('id', '!=', $this->excludeUserId))
            ->chunkById(100, function ($users) use ($notification): void {
                Notification::send($users, $notification);
            });
    }
}
