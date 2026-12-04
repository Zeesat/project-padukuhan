<?php

declare(strict_types=1);

namespace App\Actions\Laporan;

use App\Models\CitizenReport;
use App\Models\ReportAttachment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

final class StoreReportAttachmentAction
{
    public function handle(CitizenReport $report, UploadedFile $file, User $uploader): ReportAttachment
    {
        $disk = (string) config('padukuhan.report_attachment.disk', 'local');
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'bin');
        $generatedName = Str::uuid()->toString().'.'.$extension;
        $directory = 'report-attachments/'.$report->id;
        $storedPath = $file->storeAs($directory, $generatedName, $disk);

        return $report->attachments()->create([
            'storage_disk' => $disk,
            'storage_path' => $storedPath,
            'original_filename' => Str::limit($file->getClientOriginalName(), 200, ''),
            'mime_type' => (string) ($file->getMimeType() ?: 'application/octet-stream'),
            'size_bytes' => (int) $file->getSize(),
            'uploaded_by' => $uploader->id,
        ]);
    }
}
