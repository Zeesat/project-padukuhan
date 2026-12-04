<?php

declare(strict_types=1);

namespace App\Enums;

enum SurveyQuestionType: string
{
    case SingleChoice = 'single_choice';
    case MultipleChoice = 'multiple_choice';
    case ShortText = 'short_text';
    case LongText = 'long_text';
    case RatingScale = 'rating_scale';

    public function label(): string
    {
        return match ($this) {
            self::SingleChoice => 'Pilihan Tunggal',
            self::MultipleChoice => 'Pilihan Ganda',
            self::ShortText => 'Teks Singkat',
            self::LongText => 'Uraian Panjang',
            self::RatingScale => 'Skala Penilaian',
        };
    }

    public function requiresOptions(): bool
    {
        return in_array($this, [self::SingleChoice, self::MultipleChoice], true);
    }
}
