<?php

declare(strict_types=1);

namespace App\Actions\Editorial;

use App\Models\Article;
use Illuminate\Support\Facades\DB;

final class DeleteArticleAction
{
    public function handle(Article $article): void
    {
        DB::transaction(function () use ($article): void {
            $article->delete();
        });
    }
}
