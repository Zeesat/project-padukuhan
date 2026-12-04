<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function view(User $actor, User $target): bool
    {
        return $actor->isAdmin();
    }

    public function create(User $actor): bool
    {
        return $actor->isAdmin();
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->isAdmin();
    }

    public function demote(User $actor, User $target): bool
    {
        if (! $actor->isAdmin()) {
            return false;
        }

        if (! $target->isAdmin()) {
            return true;
        }

        return User::query()->where('level', UserRole::Admin->value)->count() > 1;
    }

    public function delete(User $actor, User $target): bool
    {
        if (! $actor->isAdmin()) {
            return false;
        }

        if ($actor->id === $target->id) {
            return false;
        }

        if ($target->isAdmin() && User::query()->where('level', UserRole::Admin->value)->count() <= 1) {
            return false;
        }

        return true;
    }
}
