<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Laporan\AddReportInternalNoteAction;
use App\Actions\Laporan\UpdateReportTriageAction;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddReportInternalNoteRequest;
use App\Http\Requests\Admin\UpdateReportTriageRequest;
use App\Models\CitizenReport;
use App\Models\User;
use App\Queries\Laporan\AdminReportQueueQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminLaporanController extends Controller
{
    public function index(Request $request, AdminReportQueueQuery $query): View
    {
        Gate::authorize('manageAny', CitizenReport::class);

        $filters = [
            'status' => (string) $request->query('status', ''),
            'category' => (string) $request->query('category', ''),
            'priority' => (string) $request->query('priority', ''),
            'search' => (string) $request->query('search', ''),
            'date_from' => (string) $request->query('date_from', ''),
            'date_to' => (string) $request->query('date_to', ''),
        ];

        return view('pages.admin.laporan.index', [
            'reports' => $query->execute($filters),
            'filters' => $filters,
            'categories' => array_keys(config('padukuhan.report_categories', [])),
        ]);
    }

    public function show(CitizenReport $report): View
    {
        Gate::authorize('triage', $report);

        $report->load(['reporter', 'assignee', 'attachments', 'updates.actor']);
        $admins = User::query()->where('level', UserRole::Admin->value)->orderBy('name')->get(['id', 'name']);

        return view('pages.admin.laporan.show', compact('report', 'admins'));
    }

    public function update(
        UpdateReportTriageRequest $request,
        CitizenReport $report,
        UpdateReportTriageAction $action,
    ): RedirectResponse {
        $action->handle($report, $request->user(), $request->toData());

        return redirect()
            ->route('admin.laporan.show', $report)
            ->with('success', 'Status dan tindak lanjut laporan berhasil diperbarui.');
    }

    public function storeInternalNote(
        AddReportInternalNoteRequest $request,
        CitizenReport $report,
        AddReportInternalNoteAction $action,
    ): RedirectResponse {
        $action->handle($report, $request->user(), $request->note());

        return redirect()
            ->route('admin.laporan.show', $report)
            ->with('status', 'Catatan internal pengurus berhasil disimpan (tidak terlihat oleh warga).');
    }
}
