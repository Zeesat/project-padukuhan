<?php

declare(strict_types=1);

namespace App\Actions\Editorial;

use App\Data\Editorial\ArticleData;
use App\Models\Article;
use Illuminate\Support\Facades\DB;

final class UpdateArticleAction
{
    public function handle(Article $article, ArticleData $data): Article
    {
        return DB::transaction(function () use ($article, $data): Article {
            $article->update([
                'title' => $data->title,
                'author' => $data->author,
                'content' => $data->content,
                'date_published' => $data->datePublished,
            ]);

            return $article->fresh();
        });
    }
}
