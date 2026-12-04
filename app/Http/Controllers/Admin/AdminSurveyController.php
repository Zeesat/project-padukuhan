<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Survey\DeleteSurveyAction;
use App\Actions\Survey\ExportSurveyResultsAction;
use App\Actions\Survey\PublishSurveyAction;
use App\Actions\Survey\SaveSurveyAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveSurveyRequest;
use App\Http\Requests\Admin\UpdateSurveyStatusRequest;
use App\Models\Survey;
use App\Queries\Survey\SurveyAggregateResultQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminSurveyController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage', Survey::class);

        $status = trim((string) $request->query('status', ''));
        $surveys = Survey::query()
            ->withCount(['questions', 'responses'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.surveys.index', compact('surveys', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('manage', Survey::class);

        return view('pages.admin.surveys.create');
    }

    public function store(SaveSurveyRequest $request, SaveSurveyAction $action): RedirectResponse
    {
        $survey = $action->create($request->toData(), $request->user());

        return to_route('admin.surveys.edit', $survey)
            ->with('success', 'Survei baru berhasil dibuat.');
    }

    public function edit(Survey $survey): View
    {
        Gate::authorize('manage', Survey::class);
        $survey->load(['questions.options', 'auditLogs.actor']);

        return view('pages.admin.surveys.edit', [
            'survey' => $survey,
            'structureLocked' => $survey->hasResponses(),
            'responseCount' => $survey->responses()->count(),
        ]);
    }

    public function update(SaveSurveyRequest $request, Survey $survey, SaveSurveyAction $action): RedirectResponse
    {
        $action->update($survey, $request->toData(), $request->user());

        return to_route('admin.surveys.edit', $survey)
            ->with('success', 'Pengaturan survei berhasil diperbarui.');
    }

    public function updateStatus(
        UpdateSurveyStatusRequest $request,
        Survey $survey,
        PublishSurveyAction $action,
    ): RedirectResponse {
        $action->handle($survey, $request->status(), $request->user());

        return to_route('admin.surveys.index')
            ->with('success', 'Status survei berhasil diperbarui.');
    }

    public function preview(Survey $survey): View
    {
        Gate::authorize('manage', Survey::class);
        $survey->load(['questions.options']);

        return view('pages.admin.surveys.preview', compact('survey'));
    }

    public function results(Survey $survey, SurveyAggregateResultQuery $aggregateQuery): View
    {
        Gate::authorize('viewResults', $survey);
        $survey->load(['auditLogs.actor']);

        return view('pages.admin.surveys.results', [
            'survey' => $survey,
            'summary' => $aggregateQuery->execute($survey),
        ]);
    }

    public function export(Request $request, Survey $survey, ExportSurveyResultsAction $action): Response
    {
        Gate::authorize('export', $survey);
        $csv = $action->handle($survey, $request->user());
        $filename = 'hasil-agregat-'.$survey->slug.'.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function destroy(Survey $survey, DeleteSurveyAction $action): RedirectResponse
    {
        Gate::authorize('manage', Survey::class);
        $result = $action->handle($survey);

        return to_route('admin.surveys.index')
            ->with($result['deleted'] ? 'success' : 'error', $result['message']);
    }
}
