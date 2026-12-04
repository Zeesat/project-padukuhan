<?php

declare(strict_types=1);

namespace App\Data\Editorial;

final readonly class ArticleData
{
    public function __construct(
        public string $title,
        public string $author,
        public string $content,
        public string $datePublished,
    ) {}
}
