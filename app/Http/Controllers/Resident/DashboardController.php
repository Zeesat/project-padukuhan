<?php

declare(strict_types=1);

namespace App\Http\Controllers\Resident;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CitizenReport;
use App\Models\Kegiatan;
use App\Models\Survey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeSurveyCount = Survey::query()->activeNow()->count();
        $reportsAwaitingInfoCount = CitizenReport::query()
            ->where('user_id', $user->id)
            ->where('status', ReportStatus::MenungguInformasi->value)
            ->count();
        $unreadCount = $user->unreadNotifications()->count();

        $recentReports = CitizenReport::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit(4)
            ->get();

        $notifikasi = $user->notifications()->latest()->limit(6)->get();

        $recentResponses = $user->surveyResponses()
            ->with('survey')
            ->latest('submitted_at')
            ->limit(4)
            ->get();

        return view('home', compact(
            'user',
            'activeSurveyCount',
            'reportsAwaitingInfoCount',
            'unreadCount',
            'recentReports',
            'notifikasi',
            'recentResponses',
        ));
    }

    public function content(Request $request): View
    {
        $user = $request->user();

        $articles = Article::query()
            ->where('user_id', $user->id)
            ->orderByDesc('date_published')
            ->orderByDesc('id_article')
            ->paginate(10, ['*'], 'articles_page');

        $kegiatans = Kegiatan::query()
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10, ['*'], 'kegiatan_page');

        return view('pages.resident.content', compact('articles', 'kegiatans'));
    }

    public function bacaSemua(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
