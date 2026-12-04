<?php

declare(strict_types=1);

namespace App\Data\Editorial;

final readonly class ArticleFilterData
{
    public function __construct(
        public string $search = '',
        public string $author = '',
    ) {}
}
