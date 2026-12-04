<?php

declare(strict_types=1);

namespace App\Actions\Laporan;

use App\Data\Laporan\TriageReportData;
use App\Models\CitizenReport;
use App\Models\User;
use App\Notifications\ReportStatusUpdatedNotification;
use Illuminate\Support\Facades\DB;

final class UpdateReportTriageAction
{
    public function handle(CitizenReport $report, User $actor, TriageReportData $data): CitizenReport
    {
        return DB::transaction(function () use ($report, $actor, $data): CitizenReport {
            $previousStatus = $report->status;

            $report->update([
                'status' => $data->status,
                'priority' => $data->priority,
                'assigned_to' => $data->assignedTo,
                'rejection_reason' => $data->status->requiresReason() ? $data->rejectionReason : null,
            ]);

            $update = $report->updates()->create([
                'actor_id' => $actor->id,
                'from_status' => $previousStatus,
                'to_status' => $data->status,
                'resident_message' => $data->residentMessage,
                'internal_note' => $data->internalNote,
            ]);

            $shouldNotifyResident = $previousStatus !== $data->status || $data->residentMessage !== null;

            if ($shouldNotifyResident && $report->reporter !== null) {
                DB::afterCommit(function () use ($report, $update): void {
                    $report->reporter->notify(new ReportStatusUpdatedNotification($report, $update));
                });
            }

            return $report->fresh(['updates', 'assignee', 'reporter']);
        });
    }
}
