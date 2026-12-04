<?php

declare(strict_types=1);

namespace App\Actions\Survey;

use App\Data\Survey\SaveSurveyData;
use App\Data\Survey\SurveyQuestionData;
use App\Enums\SurveyStatus;
use App\Models\Survey;
use App\Models\SurveyAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class SaveSurveyAction
{
    public function create(SaveSurveyData $data, User $actor): Survey
    {
        return DB::transaction(function () use ($data, $actor): Survey {
            $survey = Survey::query()->create([
                'title' => $data->title,
                'description' => $data->description,
                'purpose' => $data->purpose,
                'organizer' => $data->organizer,
                'status' => $data->status,
                'eligibility_rule' => $data->eligibilityRule,
                'allow_multiple_responses' => $data->allowMultipleResponses,
                'result_visibility' => $data->resultVisibility,
                'starts_at' => $data->startsAt,
                'ends_at' => $data->endsAt,
                'created_by' => $actor->id,
                'published_at' => $data->status === SurveyStatus::Active ? now() : null,
            ]);

            if ($data->questions !== null) {
                $this->syncQuestions($survey, $data->questions);
            }

            SurveyAuditLog::query()->create([
                'survey_id' => $survey->id,
                'actor_id' => $actor->id,
                'action' => 'created',
                'metadata' => ['status' => $survey->status->value],
            ]);

            return $survey->fresh(['questions.options']);
        });
    }

    /**
     * @throws ValidationException
     */
    public function update(Survey $survey, SaveSurveyData $data, User $actor): Survey
    {
        $hasResponses = $survey->hasResponses();

        if ($hasResponses && $data->questions !== null && count($data->questions) > 0) {
            throw ValidationException::withMessages([
                'questions' => 'Struktur pertanyaan terkunci dan tidak dapat diubah karena survei ini sudah memiliki tanggapan warga.',
            ]);
        }

        return DB::transaction(function () use ($survey, $data, $actor, $hasResponses): Survey {
            $previousStatus = $survey->status;

            $survey->update([
                'title' => $data->title,
                'description' => $data->description,
                'purpose' => $data->purpose,
                'organizer' => $data->organizer,
                'status' => $data->status,
                'eligibility_rule' => $data->eligibilityRule,
                'allow_multiple_responses' => $hasResponses ? $survey->allow_multiple_responses : $data->allowMultipleResponses,
                'result_visibility' => $data->resultVisibility,
                'starts_at' => $data->startsAt,
                'ends_at' => $data->endsAt,
                'published_at' => $data->status === SurveyStatus::Active && $survey->published_at === null
                    ? now()
                    : $survey->published_at,
            ]);

            if (! $hasResponses && $data->questions !== null) {
                $survey->questions()->delete();
                $this->syncQuestions($survey, $data->questions);
            }

            SurveyAuditLog::query()->create([
                'survey_id' => $survey->id,
                'actor_id' => $actor->id,
                'action' => $previousStatus !== $data->status ? 'status_changed' : 'updated',
                'metadata' => [
                    'from_status' => $previousStatus->value,
                    'to_status' => $data->status->value,
                    'structure_locked' => $hasResponses,
                ],
            ]);

            return $survey->fresh(['questions.options']);
        });
    }

    /**
     * @param  array<int, SurveyQuestionData>  $questions
     */
    private function syncQuestions(Survey $survey, array $questions): void
    {
        foreach ($questions as $questionData) {
            $question = $survey->questions()->create([
                'question_text' => $questionData->questionText,
                'type' => $questionData->type,
                'is_required' => $questionData->isRequired,
                'display_order' => $questionData->displayOrder,
                'config' => $questionData->config,
            ]);

            foreach ($questionData->options as $idx => $optionText) {
                $question->options()->create([
                    'option_text' => $optionText,
                    'display_order' => $idx + 1,
                ]);
            }
        }
    }
}
