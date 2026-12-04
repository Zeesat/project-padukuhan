<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminEditorialController extends Controller
{
    public function articles(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $articles = Article::query()
            ->with('owner')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('author', 'like', '%'.$search.'%');
            })
            ->orderByDesc('date_published')
            ->orderByDesc('id_article')
            ->paginate(12)
            ->withQueryString();

        return view('pages.admin.editorial.warta', compact('articles', 'search'));
    }

    public function kegiatan(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $kegiatans = Kegiatan::query()
            ->with('owner')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where('nama_kegiatan', 'like', '%'.$search.'%')
                    ->orWhere('lokasi', 'like', '%'.$search.'%');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pages.admin.editorial.kegiatan', compact('kegiatans', 'search'));
    }
}
