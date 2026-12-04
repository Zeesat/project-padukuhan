<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeWargaNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public string $provider = 'Email & Kata Sandi')
    {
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
            ->subject('Selamat Datang di '.config('padukuhan.name', config('app.name')))
            ->view('emails.welcome', [
                'user' => $notifiable,
                'provider' => $this->provider,
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Selamat Datang di '.config('padukuhan.name', config('app.name')),
            'message' => sprintf('Akun Anda berhasil didaftarkan melalui %s. Selamat menggunakan portal warga.', $this->provider),
            'action_url' => '/home',
        ];
    }
}
