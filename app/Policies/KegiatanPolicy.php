<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Kegiatan;
use App\Models\User;

class KegiatanPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Kegiatan $kegiatan): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Kegiatan $kegiatan): bool
    {
        return $user->isAdmin()
            || ($kegiatan->user_id !== null && $kegiatan->user_id === $user->id);
    }

    public function delete(User $user, Kegiatan $kegiatan): bool
    {
        return $this->update($user, $kegiatan);
    }
}
