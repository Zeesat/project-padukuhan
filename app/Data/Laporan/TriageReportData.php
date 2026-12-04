<?php

declare(strict_types=1);

namespace App\Data\Laporan;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;

final readonly class TriageReportData
{
    public function __construct(
        public ReportStatus $status,
        public ReportPriority $priority,
        public ?int $assignedTo,
        public ?string $residentMessage,
        public ?string $internalNote,
        public ?string $rejectionReason,
    ) {}
}
