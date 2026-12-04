<?php

declare(strict_types=1);

namespace App\Queries\Editorial;

use App\Data\Editorial\ArticleFilterData;
use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final class PublicArticleIndexQuery
{
    /**
     * @return array{
     *     data_article: LengthAwarePaginator,
     *     penulis_list: Collection<int, string>,
     *     total_buku: int,
     *     total_dibaca: int,
     *     dibaca_tertinggi: int,
     *     dibaca_terendah: int,
     *     search: string,
     *     author: string
     * }
     */
    public function execute(ArticleFilterData $filter, int $perPage = 5): array
    {
        $query = Article::query()->with('owner');

        if ($filter->search !== '') {
            $search = $filter->search;
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('title', 'like', '%'.$search.'%')
                    ->orWhere('author', 'like', '%'.$search.'%');
            });
        }

        if ($filter->author !== '' && $filter->author !== 'Semua Penulis') {
            $query->where('author', $filter->author);
        }

        $articles = $query
            ->orderByDesc('date_published')
            ->orderByDesc('id_article')
            ->paginate($perPage)
            ->withQueryString();

        $authors = Article::query()
            ->select('author')
            ->distinct()
            ->orderBy('author')
            ->pluck('author');

        $stats = Article::query()
            ->selectRaw('COUNT(*) as total_count, COALESCE(SUM(jumlah_dibaca), 0) as total_views, COALESCE(MAX(jumlah_dibaca), 0) as max_views, COALESCE(MIN(jumlah_dibaca), 0) as min_views')
            ->first();

        return [
            'data_article' => $articles,
            'penulis_list' => $authors,
            'total_buku' => (int) ($stats->total_count ?? 0),
            'total_dibaca' => (int) ($stats->total_views ?? 0),
            'dibaca_tertinggi' => (int) ($stats->max_views ?? 0),
            'dibaca_terendah' => (int) ($stats->min_views ?? 0),
            'search' => $filter->search,
            'author' => $filter->author,
        ];
    }
}
