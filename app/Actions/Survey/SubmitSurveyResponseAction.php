<?php

declare(strict_types=1);

namespace App\Actions\Survey;

use App\Data\Survey\SubmitSurveyResponseData;
use App\Enums\SurveyQuestionType;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class SubmitSurveyResponseAction
{
    /**
     * @throws ValidationException
     */
    public function handle(Survey $survey, User $user, SubmitSurveyResponseData $data): SurveyResponse
    {
        return DB::transaction(function () use ($survey, $user, $data): SurveyResponse {
            /** @var Survey $lockedSurvey */
            $lockedSurvey = Survey::query()->with('questions')->lockForUpdate()->findOrFail($survey->id);

            if (! $lockedSurvey->isAcceptingResponses()) {
                throw ValidationException::withMessages([
                    'survey' => 'Survei ini tidak sedang menerima tanggapan.',
                ]);
            }

            if (! $lockedSurvey->isUserEligible($user)) {
                throw ValidationException::withMessages([
                    'survey' => 'Akun Anda tidak memenuhi kriteria responden untuk survei ini.',
                ]);
            }

            $singleKey = $lockedSurvey->allow_multiple_responses
                ? null
                : $lockedSurvey->id.':'.$user->id;

            if (! $lockedSurvey->allow_multiple_responses && $lockedSurvey->hasUserResponded($user)) {
                throw ValidationException::withMessages([
                    'survey' => 'Anda sudah mengirimkan tanggapan untuk survei ini.',
                ]);
            }

            try {
                $response = SurveyResponse::query()->create([
                    'survey_id' => $lockedSurvey->id,
                    'user_id' => $user->id,
                    'single_response_key' => $singleKey,
                    'submitted_at' => now(),
                    'version_metadata' => [
                        'question_count' => $lockedSurvey->questions->count(),
                    ],
                ]);
            } catch (QueryException) {
                throw ValidationException::withMessages([
                    'survey' => 'Anda sudah mengirimkan tanggapan untuk survei ini.',
                ]);
            }

            foreach ($lockedSurvey->questions as $question) {
                if (! array_key_exists($question->id, $data->answers)) {
                    continue;
                }

                $rawValue = $data->answers[$question->id];
                if ($rawValue === null || $rawValue === '' || $rawValue === []) {
                    continue;
                }

                $payload = match ($question->type) {
                    SurveyQuestionType::SingleChoice => ['option_id' => (int) $rawValue],
                    SurveyQuestionType::MultipleChoice => [
                        'option_ids' => array_values(array_unique(array_map('intval', (array) $rawValue))),
                    ],
                    SurveyQuestionType::RatingScale => ['rating' => (int) $rawValue],
                    SurveyQuestionType::ShortText, SurveyQuestionType::LongText => ['text' => trim((string) $rawValue)],
                };

                $response->answers()->create([
                    'survey_question_id' => $question->id,
                    'answer_payload' => $payload,
                ]);
            }

            return $response->fresh('answers');
        });
    }
}
