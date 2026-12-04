<?php

declare(strict_types=1);

namespace App\Data\Survey;

use App\Enums\SurveyQuestionType;

final readonly class SurveyQuestionData
{
    /**
     * @param  array<int, string>  $options
     * @param  array<string, mixed>  $config
     */
    public function __construct(
        public string $questionText,
        public SurveyQuestionType $type,
        public bool $isRequired,
        public int $displayOrder,
        public array $options = [],
        public array $config = [],
    ) {}
}
