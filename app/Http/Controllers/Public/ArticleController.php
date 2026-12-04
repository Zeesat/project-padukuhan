<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Actions\Editorial\CreateArticleAction;
use App\Actions\Editorial\DeleteArticleAction;
use App\Actions\Editorial\RecordArticleViewAction;
use App\Actions\Editorial\UpdateArticleAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Editorial\ArticleSearchRequest;
use App\Http\Requests\Editorial\SaveArticleRequest;
use App\Models\Article;
use App\Queries\Editorial\PublicArticleIndexQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(ArticleSearchRequest $request, PublicArticleIndexQuery $query): View
    {
        return view('article.index', $query->execute($request->toData()));
    }

    public function search(ArticleSearchRequest $request, PublicArticleIndexQuery $query): View
    {
        return view('article.search', $query->execute($request->toData()));
    }

    public function show(string $slug, Request $request, RecordArticleViewAction $recordView): View
    {
        $article = Article::query()->where('artikel_seo', $slug)->firstOrFail();
        $recordView->handle($article, $request);

        return view('article.show', ['article' => $article->fresh()]);
    }

    public function create(): View
    {
        Gate::authorize('create', Article::class);

        return view('article.create');
    }

    public function store(SaveArticleRequest $request, CreateArticleAction $action): RedirectResponse
    {
        Gate::authorize('create', Article::class);
        $action->handle($request->toData(), $request->user());

        return to_route('article.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);

        return view('article.edit', compact('article'));
    }

    public function update(SaveArticleRequest $request, Article $article, UpdateArticleAction $action): RedirectResponse
    {
        Gate::authorize('update', $article);
        $action->handle($article, $request->toData());

        return to_route('article.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article, DeleteArticleAction $action): RedirectResponse
    {
        Gate::authorize('delete', $article);
        $action->handle($article);

        return to_route('article.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
