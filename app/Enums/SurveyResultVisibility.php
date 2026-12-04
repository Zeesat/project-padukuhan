<?php

declare(strict_types=1);

namespace App\Enums;

enum SurveyResultVisibility: string
{
    case Hidden = 'hidden';
    case AggregateInternal = 'aggregate_internal';
    case AggregatePublic = 'aggregate_public';

    public function label(): string
    {
        return match ($this) {
            self::Hidden => 'Disembunyikan',
            self::AggregateInternal => 'Agregat Internal Pengurus',
            self::AggregatePublic => 'Publikasi Agregat Warga',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Hidden => 'Hasil tidak ditampilkan di portal publik.',
            self::AggregateInternal => 'Ringkasan agregat hanya dapat diakses oleh pengurus Padukuhan.',
            self::AggregatePublic => 'Ringkasan agregat (tanpa identitas responden) dapat dilihat warga.',
        };
    }
}
