<?php

declare(strict_types=1);

namespace App\Data\Survey;

final readonly class SubmitSurveyResponseData
{
    /**
     * @param  array<int, mixed>  $answers
     */
    public function __construct(
        public array $answers,
    ) {}
}
