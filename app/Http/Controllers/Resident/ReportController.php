<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resident;

use App\Actions\Laporan\CreateCitizenReportAction;
use App\Actions\Laporan\SubmitResidentFollowUpAction;
use App\Actions\Laporan\WithdrawCitizenReportAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Laporan\CreateReportRequest;
use App\Http\Requests\Laporan\SubmitFollowUpRequest;
use App\Models\CitizenReport;
use App\Queries\Laporan\ResidentReportListQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request, ResidentReportListQuery $query): View
    {
        $user = $request->user();
        $status = trim((string) $request->query('status', ''));

        return view('pages.resident.reports.index', [
            'categories' => config('padukuhan.report_categories', []),
            'reports' => $user !== null ? $query->execute($user, $status) : null,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', CitizenReport::class);

        return view('pages.resident.reports.create', [
            'categories' => config('padukuhan.report_categories', []),
        ]);
    }

    public function store(CreateReportRequest $request, CreateCitizenReportAction $action): RedirectResponse
    {
        $report = $action->handle($request->toData(), $request->user());

        return to_route('reports.show', $report)
            ->with('success', 'Laporan berhasil dikirim dengan nomor referensi '.$report->reference_number.'.');
    }

    public function show(CitizenReport $report): View
    {
        Gate::authorize('view', $report);

        $report->load(['attachments', 'assignee', 'residentVisibleUpdates.actor']);

        return view('pages.resident.reports.show', [
            'report' => $report,
            'timeline' => $report->residentVisibleUpdates,
        ]);
    }

    public function followUp(
        SubmitFollowUpRequest $request,
        CitizenReport $report,
        SubmitResidentFollowUpAction $action,
    ): RedirectResponse {
        $action->handle($report, $request->user(), $request->toData());

        return to_route('reports.show', $report)
            ->with('success', 'Informasi tambahan berhasil dikirimkan ke pengurus Padukuhan.');
    }

    public function withdraw(
        Request $request,
        CitizenReport $report,
        WithdrawCitizenReportAction $action,
    ): RedirectResponse {
        Gate::authorize('withdraw', $report);
        $action->handle($report, $request->user());

        return to_route('reports.show', $report)
            ->with('status', 'Laporan Anda telah ditarik kembali.');
    }
}
