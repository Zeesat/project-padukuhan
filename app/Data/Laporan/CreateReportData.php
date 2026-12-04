<?php

declare(strict_types=1);

namespace App\Data\Laporan;

use Illuminate\Http\UploadedFile;

final readonly class CreateReportData
{
    /**
     * @param  array<int, UploadedFile>  $attachments
     */
    public function __construct(
        public string $category,
        public string $title,
        public string $description,
        public string $location,
        public array $attachments = [],
    ) {}
}
