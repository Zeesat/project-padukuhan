<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public User $userBaru)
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
        return (new MailMessage)
            ->subject('Pengguna Baru Mendaftar via Google — '.config('padukuhan.name', config('app.name')))
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Ada warga baru yang mendaftar menggunakan akun Google:')
            ->line('Nama : '.$this->userBaru->name)
            ->line('Email : '.$this->userBaru->email)
            ->action('Buka Kelola Pengguna', route('users.show', $this->userBaru))
            ->line('Terima kasih.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->userBaru->id,
            'nama' => $this->userBaru->name,
            'email' => $this->userBaru->email,
            'title' => 'Pendaftaran Warga Baru',
            'message' => 'Pengguna baru mendaftar via Google: '.$this->userBaru->name.' ('.$this->userBaru->email.')',
            'pesan' => 'Pengguna baru mendaftar via Google: '.$this->userBaru->name.' ('.$this->userBaru->email.')',
            'action_url' => '/users/'.$this->userBaru->id,
        ];
    }
}
