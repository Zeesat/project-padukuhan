<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Kegiatan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class KegiatanPublishedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Kegiatan $kegiatan)
    {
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

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if ($notifiable->notify_community_email ?? false) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $dateLabel = $this->kegiatan->tanggal_kegiatan
            ? $this->kegiatan->tanggal_kegiatan->format('d/m/Y')
            : 'Jadwal menyusul';

        return (new MailMessage)
            ->subject('Agenda Kegiatan Baru: '.$this->kegiatan->nama_kegiatan)
            ->view('emails.general-notice', [
                'user' => $notifiable,
                'eyebrow' => 'Agenda Kegiatan Warga',
                'subjectLine' => $this->kegiatan->nama_kegiatan,
                'bodyText' => sprintf(
                    "Kegiatan baru telah dipublikasikan: %s (%s).\nTanggal: %s\nLokasi: %s\nPenyelenggara: %s",
                    $this->kegiatan->nama_kegiatan,
                    $this->kegiatan->jenis_kegiatan,
                    $dateLabel,
                    $this->kegiatan->lokasi,
                    $this->kegiatan->penyelenggara,
                ),
                'ctaLabel' => 'Lihat Rincian Kegiatan',
                'ctaUrl' => route('kegiatan.show', $this->kegiatan->slug ?? $this->kegiatan->id),
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Agenda Kegiatan Baru',
            'message' => sprintf('%s (%s) di %s.', $this->kegiatan->nama_kegiatan, $this->kegiatan->jenis_kegiatan, $this->kegiatan->lokasi),
            'kegiatan_id' => $this->kegiatan->id,
            'action_url' => '/kegiatan/'.($this->kegiatan->slug ?? $this->kegiatan->id),
        ];
    }
}
