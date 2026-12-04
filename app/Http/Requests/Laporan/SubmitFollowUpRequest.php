<?php

declare(strict_types=1);

namespace App\Http\Requests\Laporan;

use App\Data\Laporan\FollowUpReportData;
use App\Models\CitizenReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class SubmitFollowUpRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CitizenReport|null $report */
        $report = $this->route('report');

        return $report !== null && ($this->user()?->can('followUp', $report) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $maxKb = (int) config('padukuhan.report_attachment.max_kb', 2048);
        $mimes = implode(',', (array) config('padukuhan.report_attachment.allowed_mimes', ['jpg', 'jpeg', 'png', 'pdf']));

        return [
            'message' => ['required', 'string', 'max:2000'],
            'attachments' => ['nullable', 'array', 'max:2'],
            'attachments.*' => ['file', 'mimes:'.$mimes, 'max:'.$maxKb],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'message' => 'Informasi tambahan',
            'attachments' => 'Lampiran tambahan',
            'attachments.*' => 'Berkas lampiran',
        ];
    }

    public function toData(): FollowUpReportData
    {
        /** @var array<int, UploadedFile> $files */
        $files = array_values(array_filter(
            (array) $this->file('attachments', []),
            static fn ($file): bool => $file instanceof UploadedFile
        ));

        return new FollowUpReportData(
            message: trim($this->string('message')->toString()),
            attachments: $files,
        );
    }
}
