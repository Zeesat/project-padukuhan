<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\CitizenReport;
use App\Models\ReportUpdate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public CitizenReport $report,
        public ReportUpdate $update,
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
        $channels = ['database'];

        if ($notifiable->notify_report_email ?? true) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pembaruan Laporan '.$this->report->reference_number.' — '.$this->update->to_status->label())
            ->view('emails.report-status-updated', [
                'user' => $notifiable,
                'report' => $this->report,
                'update' => $this->update,
            ]);
    }

    /**
     * Strictly excludes internal_note from all resident notification payloads.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $summary = $this->update->resident_message
            ? sprintf('Laporan %s (%s): %s', $this->report->reference_number, $this->update->to_status->label(), $this->update->resident_message)
            : sprintf('Status laporan %s diperbarui menjadi %s.', $this->report->reference_number, $this->update->to_status->label());

        return [
            'title' => 'Pembaruan Laporan '.$this->report->reference_number,
            'message' => $summary,
            'report_id' => $this->report->id,
            'reference_number' => $this->report->reference_number,
            'status' => $this->update->to_status->value,
            'action_url' => '/laporan/'.$this->report->id,
        ];
    }
}
