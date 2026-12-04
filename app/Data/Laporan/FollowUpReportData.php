<?php

declare(strict_types=1);

namespace App\Data\Laporan;

use Illuminate\Http\UploadedFile;

final readonly class FollowUpReportData
{
    /**
     * @param  array<int, UploadedFile>  $attachments
     */
    public function __construct(
        public string $message,
        public array $attachments = [],
    ) {}
}
