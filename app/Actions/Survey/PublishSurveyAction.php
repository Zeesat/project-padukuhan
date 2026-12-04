<?php

declare(strict_types=1);

namespace App\Actions\Survey;

use App\Enums\SurveyStatus;
use App\Models\Survey;
use App\Models\SurveyAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class PublishSurveyAction
{
    public function handle(Survey $survey, SurveyStatus $newStatus, User $actor): Survey
    {
        return DB::transaction(function () use ($survey, $newStatus, $actor): Survey {
            $previousStatus = $survey->status;

            $survey->update([
                'status' => $newStatus,
                'published_at' => $newStatus === SurveyStatus::Active && $survey->published_at === null
                    ? now()
                    : $survey->published_at,
            ]);

            SurveyAuditLog::query()->create([
                'survey_id' => $survey->id,
                'actor_id' => $actor->id,
                'action' => 'status_changed',
                'metadata' => [
                    'from_status' => $previousStatus->value,
                    'to_status' => $newStatus->value,
                ],
            ]);

            return $survey->fresh();
        });
    }
}
