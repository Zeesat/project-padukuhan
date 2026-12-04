<?php

declare(strict_types=1);

namespace App\Data\Identity;

use App\Models\User;

final readonly class GoogleAuthResult
{
    public function __construct(
        public ?User $user,
        public bool $isNewUser = false,
        public ?string $errorMessage = null,
    ) {}

    public function failed(): bool
    {
        return $this->user === null;
    }
}
