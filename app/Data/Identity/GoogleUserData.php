<?php

declare(strict_types=1);

namespace App\Data\Identity;

final readonly class GoogleUserData
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public ?string $avatar,
        public bool $emailVerified,
    ) {}
}
