<?php

declare(strict_types=1);

namespace App\Data\Editorial;

final readonly class KegiatanFilterData
{
    public function __construct(
        public string $search = '',
        public string $category = '',
        public string $tab = 'all',
    ) {}
}
