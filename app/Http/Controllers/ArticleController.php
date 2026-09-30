<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::query();

        // SOAL 5: Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // SOAL 3: Filter berdasarkan penulis
        if ($request->filled('author') && $request->author !== 'Semua Penulis') {
            $query->where('author', $request->author);
        }

        // SOAL 2: Tampilkan 5 data terbaru
        $data_article = $query->orderBy('date_published', 'desc')->take(5)->get();

        // Daftar penulis unik untuk pilihan dropdown filter
        $penulis_list = Article::select('author')->distinct()->pluck('author');

        // SOAL 4: Statistik data
        $total_buku = Article::count();
        $total_dibaca = Article::sum('jumlah_dibaca');
        $dibaca_tertinggi = Article::max('jumlah_dibaca') ?? 0;
        $dibaca_terendah = Article::min('jumlah_dibaca') ?? 0;

        return view('article.index', compact(
            'data_article',
            'penulis_list',
            'total_buku',
            'total_dibaca',
            'dibaca_tertinggi',
            'dibaca_terendah'
        ));
    }

    public function create(Request $request)
    {
        return view('article.create');
    }

    public function store(Request $request)
    {
        $article = new Article();
        $article->title = $request->title;
        $article->author = $request->author;
        $article->content = $request->content;
        $article->date_published = $request->date_published ?? now();
        $article->save();

        return redirect('/article');
    }
}
