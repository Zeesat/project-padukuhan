<?php

declare(strict_types=1);

namespace App\Queries\Survey;

use App\Enums\SurveyQuestionType;
use App\Models\Survey;
use App\Models\SurveyAnswer;

final class SurveyAggregateResultQuery
{
    /**
     * Returns strictly aggregate-only statistics. Never returns individual respondent answers or identities.
     *
     * @return array{
     *     total_responses: int,
     *     questions: array<int, array<string, mixed>>
     * }
     */
    public function execute(Survey $survey): array
    {
        $survey->loadMissing(['questions.options']);
        $totalResponses = $survey->responses()->count();

        $answersByQuestion = SurveyAnswer::query()
            ->whereIn('survey_question_id', $survey->questions->pluck('id'))
            ->get()
            ->groupBy('survey_question_id');

        $questionSummaries = [];

        foreach ($survey->questions as $question) {
            $answers = $answersByQuestion->get($question->id, collect());
            $answeredCount = $answers->count();

            $entry = [
                'id' => $question->id,
                'question_text' => $question->question_text,
                'type' => $question->type,
                'answered_count' => $answeredCount,
                'bars' => [],
                'average_rating' => null,
            ];

            if ($question->type === SurveyQuestionType::SingleChoice) {
                $counts = [];
                foreach ($answers as $answer) {
                    $optId = (int) ($answer->answer_payload['option_id'] ?? 0);
                    $counts[$optId] = ($counts[$optId] ?? 0) + 1;
                }

                foreach ($question->options as $option) {
                    $count = $counts[$option->id] ?? 0;
                    $percentage = $answeredCount > 0 ? round(($count / $answeredCount) * 100, 1) : 0.0;
                    $entry['bars'][] = [
                        'label' => $option->option_text,
                        'count' => $count,
                        'percentage' => $percentage,
                    ];
                }
            } elseif ($question->type === SurveyQuestionType::MultipleChoice) {
                $counts = [];
                foreach ($answers as $answer) {
                    foreach ((array) ($answer->answer_payload['option_ids'] ?? []) as $optId) {
                        $id = (int) $optId;
                        $counts[$id] = ($counts[$id] ?? 0) + 1;
                    }
                }

                foreach ($question->options as $option) {
                    $count = $counts[$option->id] ?? 0;
                    $percentage = $answeredCount > 0 ? round(($count / $answeredCount) * 100, 1) : 0.0;
                    $entry['bars'][] = [
                        'label' => $option->option_text,
                        'count' => $count,
                        'percentage' => $percentage,
                    ];
                }
            } elseif ($question->type === SurveyQuestionType::RatingScale) {
                $min = $question->ratingMin();
                $max = $question->ratingMax();
                $counts = array_fill($min, ($max - $min) + 1, 0);
                $sum = 0;

                foreach ($answers as $answer) {
                    $rating = (int) ($answer->answer_payload['rating'] ?? 0);
                    if (isset($counts[$rating])) {
                        $counts[$rating]++;
                        $sum += $rating;
                    }
                }

                $entry['average_rating'] = $answeredCount > 0 ? round($sum / $answeredCount, 2) : null;

                foreach ($counts as $score => $count) {
                    $percentage = $answeredCount > 0 ? round(($count / $answeredCount) * 100, 1) : 0.0;
                    $entry['bars'][] = [
                        'label' => 'Skala '.$score,
                        'count' => $count,
                        'percentage' => $percentage,
                    ];
                }
            }

            $questionSummaries[] = $entry;
        }

        return [
            'total_responses' => $totalResponses,
            'questions' => $questionSummaries,
        ];
    }
}
