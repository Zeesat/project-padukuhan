<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Http\Requests\ArticleSearchRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(ArticleSearchRequest $request): View
    {
        return $this->listing($request, 'article.index');
    }

    public function search(ArticleSearchRequest $request): View
    {
        return $this->listing($request, 'article.search');
    }

    public function show(string $slug): View
    {
        $article = Article::query()->where('artikel_seo', $slug)->firstOrFail();
        $article->increment('jumlah_dibaca');

        return view('article.show', compact('article'));
    }

    private function listing(ArticleSearchRequest $request, string $view): View
    {
        $filters = $request->validated();
        $search = $filters['search'] ?? '';
        $author = $filters['author'] ?? '';
        $query = Article::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('author', 'like', '%'.$search.'%');
            });
        }

        if ($author !== '' && $author !== 'Semua Penulis') {
            $query->where('author', $author);
        }

        $data_article = $query->orderByDesc('date_published')->orderByDesc('id_article')
            ->paginate(5)->withQueryString();
        $penulis_list = Article::select('author')->distinct()->orderBy('author')->pluck('author');
        $total_buku = Article::count();
        $total_dibaca = Article::sum('jumlah_dibaca');
        $dibaca_tertinggi = Article::max('jumlah_dibaca') ?? 0;
        $dibaca_terendah = Article::min('jumlah_dibaca') ?? 0;

        return view($view, compact(
            'data_article', 'penulis_list', 'total_buku', 'total_dibaca',
            'dibaca_tertinggi', 'dibaca_terendah', 'search', 'author'
        ));
    }

    public function create(): View
    {
        return view('article.create');
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        Article::create($request->validated());

        return to_route('article.index')->with('pesan', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        return view('article.edit', compact('article'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->validated());

        return to_route('article.index')->with('pesan', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return to_route('article.index')->with('pesan', 'Artikel berhasil dihapus.');
    }
}
