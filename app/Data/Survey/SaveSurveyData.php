<?php

declare(strict_types=1);

namespace App\Data\Survey;

use App\Enums\SurveyResultVisibility;
use App\Enums\SurveyStatus;

final readonly class SaveSurveyData
{
    /**
     * @param  array<int, SurveyQuestionData>|null  $questions
     */
    public function __construct(
        public string $title,
        public ?string $description,
        public ?string $purpose,
        public string $organizer,
        public SurveyStatus $status,
        public string $eligibilityRule,
        public bool $allowMultipleResponses,
        public SurveyResultVisibility $resultVisibility,
        public ?string $startsAt,
        public ?string $endsAt,
        public ?array $questions = null,
    ) {}
}
