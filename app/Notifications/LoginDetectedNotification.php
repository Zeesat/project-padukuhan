<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginDetectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public string $loginTime,
        public string $ipAddress,
        public string $userAgent,
        public string $authMethod = 'Email & Kata Sandi',
    ) {
        $this->onQueue('high');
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
        $channels = ['database'];

        if ($notifiable->notify_login_email ?? true) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Notifikasi Login Baru — '.config('padukuhan.name', config('app.name')))
            ->view('emails.login-detected', [
                'user' => $notifiable,
                'loginTime' => $this->loginTime,
                'ipAddress' => $this->ipAddress,
                'userAgent' => $this->userAgent,
                'authMethod' => $this->authMethod,
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Aktivitas Masuk Baru',
            'message' => sprintf('Akun Anda masuk melalui %s pada %s dari IP %s.', $this->authMethod, $this->loginTime, $this->ipAddress),
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'auth_provider' => $this->authMethod,
            'login_at' => $this->loginTime,
            'action_url' => '/profil-akun',
        ];
    }
}
