<?php

declare(strict_types=1);

namespace App\Actions\Editorial;

use App\Data\Editorial\ArticleData;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class CreateArticleAction
{
    public function handle(ArticleData $data, User $actor): Article
    {
        return DB::transaction(function () use ($data, $actor): Article {
            return Article::query()->create([
                'user_id' => $actor->id,
                'title' => $data->title,
                'author' => $data->author,
                'content' => $data->content,
                'date_published' => $data->datePublished,
            ]);
        });
    }
}
