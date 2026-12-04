<?php

declare(strict_types=1);

namespace App\Http\Requests\Laporan;

use App\Data\Laporan\CreateReportData;
use App\Models\CitizenReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class CreateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', CitizenReport::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $allowedCategories = array_keys(config('padukuhan.report_categories', []));
        $maxKb = (int) config('padukuhan.report_attachment.max_kb', 2048);
        $maxFiles = (int) config('padukuhan.report_attachment.max_files', 3);
        $mimes = implode(',', (array) config('padukuhan.report_attachment.allowed_mimes', ['jpg', 'jpeg', 'png', 'pdf']));

        return [
            'category' => ['required', 'string', Rule::in($allowedCategories)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'attachments' => ['nullable', 'array', 'max:'.$maxFiles],
            'attachments.*' => ['file', 'mimes:'.$mimes, 'max:'.$maxKb],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category' => 'Kategori laporan',
            'title' => 'Judul laporan',
            'description' => 'Uraian laporan',
            'location' => 'Lokasi / konteks RT',
            'attachments' => 'Lampiran',
            'attachments.*' => 'Berkas lampiran',
        ];
    }

    public function toData(): CreateReportData
    {
        /** @var array<int, UploadedFile> $files */
        $files = array_values(array_filter(
            (array) $this->file('attachments', []),
            static fn ($file): bool => $file instanceof UploadedFile
        ));

        return new CreateReportData(
            category: trim($this->string('category')->toString()),
            title: trim($this->string('title')->toString()),
            description: trim($this->string('description')->toString()),
            location: trim($this->string('location')->toString()),
            attachments: $files,
        );
    }
}
