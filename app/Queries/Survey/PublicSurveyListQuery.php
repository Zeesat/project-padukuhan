<?php

declare(strict_types=1);

namespace App\Queries\Survey;

use App\Enums\SurveyStatus;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class PublicSurveyListQuery
{
    /**
     * @return array{
     *     surveys: LengthAwarePaginator,
     *     tab: string,
     *     responded_ids: array<int, int>
     * }
     */
    public function execute(string $tab = 'aktif', ?User $viewer = null, int $perPage = 10): array
    {
        $now = now();
        $normalizedTab = in_array($tab, ['aktif', 'akan_datang', 'ditutup'], true) ? $tab : 'aktif';

        $query = Survey::query()->withCount('questions');

        if ($normalizedTab === 'aktif') {
            $query->where('status', SurveyStatus::Active->value)
                ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
                ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now))
                ->orderBy('ends_at');
        } elseif ($normalizedTab === 'akan_datang') {
            $query->where(function ($q) use ($now): void {
                $q->where('status', SurveyStatus::Scheduled->value)
                    ->orWhere(function ($sub) use ($now): void {
                        $sub->where('status', SurveyStatus::Active->value)
                            ->whereNotNull('starts_at')
                            ->where('starts_at', '>', $now);
                    });
            })->orderBy('starts_at');
        } else {
            $query->where(function ($q) use ($now): void {
                $q->where('status', SurveyStatus::Closed->value)
                    ->orWhere(function ($sub) use ($now): void {
                        $sub->where('status', SurveyStatus::Active->value)
                            ->whereNotNull('ends_at')
                            ->where('ends_at', '<', $now);
                    });
            })->orderByDesc('ends_at');
        }

        $surveys = $query->paginate($perPage)->withQueryString();

        $respondedIds = [];
        if ($viewer !== null && $surveys->isNotEmpty()) {
            $respondedIds = SurveyResponse::query()
                ->where('user_id', $viewer->id)
                ->whereIn('survey_id', $surveys->getCollection()->pluck('id'))
                ->pluck('survey_id')
                ->map(static fn ($id): int => (int) $id)
                ->all();
        }

        return [
            'surveys' => $surveys,
            'tab' => $normalizedTab,
            'responded_ids' => $respondedIds,
        ];
    }
}
