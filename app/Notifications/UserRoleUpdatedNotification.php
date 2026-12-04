<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Enums\UserRole;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserRoleUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public UserRole $oldRole,
        public UserRole $newRole,
        public string $updatedByName,
    ) {
        $this->onQueue('default');
        $this->afterCommit();
    }

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 60, 300];
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Perubahan Hak Akses Akun — '.config('padukuhan.name', config('app.name')))
            ->view('emails.general-notice', [
                'user' => $notifiable,
                'eyebrow' => 'Pembaruan Hak Akses',
                'subjectLine' => 'Perubahan Hak Akses Akun',
                'bodyText' => sprintf(
                    'Hak akses akun Anda pada %s telah diperbarui oleh %s dari %s menjadi %s.',
                    config('padukuhan.name'),
                    $this->updatedByName,
                    $this->oldRole->label(),
                    $this->newRole->label(),
                ),
                'ctaLabel' => 'Buka Beranda Warga',
                'ctaUrl' => route('home'),
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Perubahan Hak Akses Akun',
            'message' => sprintf('Hak akses Anda diperbarui dari %s menjadi %s oleh %s.', $this->oldRole->label(), $this->newRole->label(), $this->updatedByName),
            'old_level' => $this->oldRole->value,
            'new_level' => $this->newRole->value,
            'updated_by' => $this->updatedByName,
            'action_url' => '/home',
        ];
    }
}
