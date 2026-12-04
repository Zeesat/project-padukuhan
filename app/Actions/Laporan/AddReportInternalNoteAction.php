<?php

declare(strict_types=1);

namespace App\Actions\Laporan;

use App\Models\CitizenReport;
use App\Models\ReportUpdate;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class AddReportInternalNoteAction
{
    public function handle(CitizenReport $report, User $actor, string $note): ReportUpdate
    {
        return DB::transaction(function () use ($report, $actor, $note): ReportUpdate {
            return $report->updates()->create([
                'actor_id' => $actor->id,
                'from_status' => $report->status,
                'to_status' => $report->status,
                'resident_message' => null,
                'internal_note' => $note,
            ]);
        });
    }
}
