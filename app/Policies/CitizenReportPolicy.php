<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CitizenReport;
use App\Models\User;

class CitizenReportPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(User $user, CitizenReport $report): bool
    {
        return $user->isAdmin()
            || ($report->user_id !== null && $report->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail();
    }

    public function followUp(User $user, CitizenReport $report): bool
    {
        return $report->user_id !== null
            && $report->user_id === $user->id
            && $report->status->allowsFollowUp();
    }

    public function withdraw(User $user, CitizenReport $report): bool
    {
        return $report->user_id !== null
            && $report->user_id === $user->id
            && $report->status->allowsWithdrawal();
    }

    public function downloadAttachment(User $user, CitizenReport $report): bool
    {
        return $this->view($user, $report);
    }

    public function triage(User $user, CitizenReport $report): bool
    {
        return $user->isAdmin();
    }

    public function manageAny(User $user): bool
    {
        return $user->isAdmin();
    }
}
