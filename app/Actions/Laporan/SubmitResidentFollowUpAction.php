<?php

declare(strict_types=1);

namespace App\Actions\Laporan;

use App\Data\Laporan\FollowUpReportData;
use App\Enums\ReportStatus;
use App\Models\CitizenReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class SubmitResidentFollowUpAction
{
    public function __construct(private StoreReportAttachmentAction $storeAttachment) {}

    public function handle(CitizenReport $report, User $reporter, FollowUpReportData $data): CitizenReport
    {
        return DB::transaction(function () use ($report, $reporter, $data): CitizenReport {
            $previousStatus = $report->status;
            $nextStatus = $previousStatus === ReportStatus::MenungguInformasi
                ? ReportStatus::Ditinjau
                : $previousStatus;

            if ($nextStatus !== $previousStatus) {
                $report->update(['status' => $nextStatus]);
            }

            foreach ($data->attachments as $file) {
                $this->storeAttachment->handle($report, $file, $reporter);
            }

            $report->updates()->create([
                'actor_id' => $reporter->id,
                'from_status' => $previousStatus,
                'to_status' => $nextStatus,
                'resident_message' => $data->message,
                'internal_note' => null,
            ]);

            return $report->fresh(['attachments', 'updates']);
        });
    }
}
