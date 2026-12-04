<?php

declare(strict_types=1);

namespace App\Enums;

enum SurveyStatus: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Active = 'active';
    case Closed = 'closed';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Scheduled => 'Akan Datang',
            self::Active => 'Aktif',
            self::Closed => 'Ditutup',
            self::Archived => 'Diarsipkan',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Draft, self::Archived => 'neutral',
            self::Scheduled => 'warning',
            self::Active => 'success',
            self::Closed => 'info',
        };
    }

    public function isPubliclyDiscoverable(): bool
    {
        return in_array($this, [self::Scheduled, self::Active, self::Closed], true);
    }
}
