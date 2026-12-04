<?php

declare(strict_types=1);

namespace App\Actions\Laporan;

use App\Enums\ReportStatus;
use App\Models\CitizenReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class WithdrawCitizenReportAction
{
    public function handle(CitizenReport $report, User $reporter): CitizenReport
    {
        return DB::transaction(function () use ($report, $reporter): CitizenReport {
            $previousStatus = $report->status;

            $report->update([
                'status' => ReportStatus::Ditolak,
                'rejection_reason' => 'Laporan ditarik kembali oleh warga pelapor.',
            ]);

            $report->updates()->create([
                'actor_id' => $reporter->id,
                'from_status' => $previousStatus,
                'to_status' => ReportStatus::Ditolak,
                'resident_message' => 'Laporan telah ditarik kembali oleh pelapor.',
                'internal_note' => null,
            ]);

            return $report->fresh();
        });
    }
}
