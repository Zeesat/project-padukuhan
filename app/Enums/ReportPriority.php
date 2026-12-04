<?php

declare(strict_types=1);

namespace App\Enums;

enum ReportPriority: string
{
    case Rendah = 'rendah';
    case Sedang = 'sedang';
    case Tinggi = 'tinggi';

    public function label(): string
    {
        return match ($this) {
            self::Rendah => 'Rendah',
            self::Sedang => 'Sedang',
            self::Tinggi => 'Tinggi',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Rendah => 'neutral',
            self::Sedang => 'warning',
            self::Tinggi => 'danger',
        };
    }
}
