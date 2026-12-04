<?php

declare(strict_types=1);

namespace App\Actions\Survey;

use App\Enums\SurveyStatus;
use App\Models\Survey;
use Illuminate\Support\Facades\DB;

final class DeleteSurveyAction
{
    /**
     * @return array{deleted: bool, message: string}
     */
    public function handle(Survey $survey): array
    {
        if ($survey->hasResponses()) {
            return [
                'deleted' => false,
                'message' => 'Survei yang sudah memiliki tanggapan warga tidak dapat dihapus. Arsipkan survei untuk menjaga rekam jejak data.',
            ];
        }

        if (! in_array($survey->status, [SurveyStatus::Draft, SurveyStatus::Archived], true)) {
            return [
                'deleted' => false,
                'message' => 'Hanya survei berstatus Draf atau Diarsipkan yang dapat dihapus.',
            ];
        }

        DB::transaction(function () use ($survey): void {
            $survey->delete();
        });

        return [
            'deleted' => true,
            'message' => 'Survei berhasil dihapus.',
        ];
    }
}
