<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\SurveyStatus;
use App\Models\Survey;
use App\Models\User;

class SurveyPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Survey $survey): bool
    {
        if ($user?->isAdmin()) {
            return true;
        }

        return $survey->effectiveStatus()->isPubliclyDiscoverable();
    }

    public function respond(User $user, Survey $survey): bool
    {
        if (! $survey->isAcceptingResponses()) {
            return false;
        }

        if (! $survey->isUserEligible($user)) {
            return false;
        }

        if (! $survey->allow_multiple_responses && $survey->hasUserResponded($user)) {
            return false;
        }

        return true;
    }

    public function viewResults(?User $user, Survey $survey): bool
    {
        if ($user?->isAdmin()) {
            return true;
        }

        return $survey->canShowPublicResults();
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }

    public function updateStructure(User $user, Survey $survey): bool
    {
        return $user->isAdmin() && ! $survey->hasResponses();
    }

    public function delete(User $user, Survey $survey): bool
    {
        return $user->isAdmin()
            && ! $survey->hasResponses()
            && in_array($survey->status, [SurveyStatus::Draft, SurveyStatus::Archived], true);
    }

    public function export(User $user, Survey $survey): bool
    {
        return $user->isAdmin();
    }
}
