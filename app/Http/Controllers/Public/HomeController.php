<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Kegiatan;
use App\Models\Padukuhan;
use App\Models\Survey;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestArticles = Schema::hasTable('articles')
            ? Article::query()
                ->orderByDesc('date_published')
                ->orderByDesc('id_article')
                ->limit(4)
                ->get()
            : collect();

        $today = now('Asia/Jakarta')->toDateString();
        $upcomingKegiatan = Schema::hasTable('kegiatan')
            ? Kegiatan::query()
                ->where(function ($query) use ($today): void {
                    $query->whereNull('tanggal_kegiatan')
                        ->orWhereDate('tanggal_kegiatan', '>=', $today);
                })
                ->orderBy('tanggal_kegiatan')
                ->orderByDesc('id')
                ->limit(4)
                ->get()
            : collect();

        $padukuhan = Padukuhan::current();
        $activeSurveysCount = Schema::hasTable('surveys')
            ? Survey::query()->activeNow()->count()
            : 0;

        return view('welcome', compact('latestArticles', 'upcomingKegiatan', 'padukuhan', 'activeSurveysCount'));
    }
}
