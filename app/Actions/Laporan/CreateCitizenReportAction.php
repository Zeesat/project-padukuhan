<?php

declare(strict_types=1);

namespace App\Actions\Laporan;

use App\Data\Laporan\CreateReportData;
use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Models\CitizenReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class CreateCitizenReportAction
{
    public function __construct(private StoreReportAttachmentAction $storeAttachment) {}

    public function handle(CreateReportData $data, User $reporter): CitizenReport
    {
        return DB::transaction(function () use ($data, $reporter): CitizenReport {
            $report = CitizenReport::query()->create([
                'user_id' => $reporter->id,
                'category' => $data->category,
                'title' => $data->title,
                'description' => $data->description,
                'location' => $data->location,
                'status' => ReportStatus::Diterima,
                'priority' => ReportPriority::Sedang,
            ]);

            foreach ($data->attachments as $file) {
                $this->storeAttachment->handle($report, $file, $reporter);
            }

            $report->updates()->create([
                'actor_id' => $reporter->id,
                'from_status' => null,
                'to_status' => ReportStatus::Diterima,
                'resident_message' => 'Laporan berhasil dikirim dan menunggu peninjauan pengurus Padukuhan.',
                'internal_note' => null,
            ]);

            return $report->fresh(['attachments', 'updates']);
        });
    }
}
