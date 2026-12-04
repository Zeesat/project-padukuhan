<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminAccountProvisionedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public string $setupToken)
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
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $setupUrl = url(route('password.reset', [
            'token' => $this->setupToken,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Akun Anda Telah Dibuat — '.config('padukuhan.name', config('app.name')))
            ->view('emails.general-notice', [
                'user' => $notifiable,
                'eyebrow' => 'Undangan Aktivasi Akun',
                'subjectLine' => 'Akun Anda Telah Dibuat',
                'bodyText' => 'Administrator '.config('padukuhan.name').' telah membuatkan akun portal warga untuk email '.$notifiable->email.". Demi keamanan, kata sandi tidak dikirimkan melalui email.\n\nSilakan tekan tombol di bawah ini untuk mengatur kata sandi pribadi Anda.",
                'ctaLabel' => 'Atur Kata Sandi Akun',
                'ctaUrl' => $setupUrl,
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Akun Portal Dibuat oleh Pengurus',
            'message' => 'Akun Anda telah dibuat oleh Administrator Padukuhan. Anda dapat mengatur kata sandi melalui menu Profil & Keamanan.',
            'action_url' => '/profil-akun',
        ];
    }
}
