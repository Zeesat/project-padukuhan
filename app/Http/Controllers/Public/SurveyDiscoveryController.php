<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Queries\Survey\PublicSurveyListQuery;
use App\Queries\Survey\SurveyAggregateResultQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SurveyDiscoveryController extends Controller
{
    public function index(Request $request, PublicSurveyListQuery $query): View
    {
        $tab = (string) $request->query('tab', 'aktif');

        return view('pages.public.surveys.index', $query->execute($tab, $request->user()));
    }

    public function show(string $slug, Request $request): View
    {
        $survey = Survey::query()->with(['questions.options'])->where('slug', $slug)->firstOrFail();
        Gate::authorize('view', $survey);

        $user = $request->user();
        $hasResponded = $survey->hasUserResponded($user);

        return view('pages.public.surveys.show', [
            'survey' => $survey,
            'hasResponded' => $hasResponded,
            'canRespond' => $user !== null && $user->can('respond', $survey),
        ]);
    }

    public function results(string $slug, Request $request, SurveyAggregateResultQuery $aggregateQuery): View
    {
        $survey = Survey::query()->with(['questions.options'])->where('slug', $slug)->firstOrFail();
        Gate::authorize('view', $survey);

        $canViewResults = $survey->canShowPublicResults() || ($request->user()?->isAdmin() ?? false);
        $summary = $canViewResults ? $aggregateQuery->execute($survey) : null;

        return view('pages.public.surveys.results', [
            'survey' => $survey,
            'canViewResults' => $canViewResults,
            'summary' => $summary,
        ]);
    }
}
