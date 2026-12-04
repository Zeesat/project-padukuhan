<?php

declare(strict_types=1);

namespace App\Data\Identity;

use App\Enums\UserRole;

final readonly class SaveUserData
{
    public function __construct(
        public string $name,
        public string $email,
        public UserRole $role,
        public ?string $password = null,
    ) {}
}
