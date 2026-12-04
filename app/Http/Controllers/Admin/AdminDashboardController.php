<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CitizenReport;
use App\Models\Kegiatan;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $pendingReports = CitizenReport::query()
            ->with('reporter')
            ->whereIn('status', [ReportStatus::Diterima->value, ReportStatus::Ditinjau->value, ReportStatus::MenungguInformasi->value])
            ->latest()
            ->limit(6)
            ->get();

        $metrics = [
            'reports_awaiting_triage' => CitizenReport::query()->whereIn('status', [ReportStatus::Diterima->value, ReportStatus::Ditinjau->value, ReportStatus::MenungguInformasi->value])->count(),
            'active_surveys' => Survey::query()->activeNow()->count(),
            'total_articles' => Article::query()->count(),
            'total_kegiatan' => Kegiatan::query()->count(),
            'total_users' => User::query()->count(),
            'queued_jobs' => Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0,
            'failed_jobs' => Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0,
        ];

        $activeSurveys = Survey::query()
            ->withCount('responses')
            ->activeNow()
            ->latest()
            ->limit(5)
            ->get();

        return view('pages.admin.overview', compact('pendingReports', 'metrics', 'activeSurveys'));
    }
}
