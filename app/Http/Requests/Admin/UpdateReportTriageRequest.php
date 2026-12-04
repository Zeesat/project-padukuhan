<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Laporan\TriageReportData;
use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Models\CitizenReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportTriageRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CitizenReport|null $report */
        $report = $this->route('report');

        return $report !== null && ($this->user()?->can('triage', $report) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ReportStatus::class)],
            'priority' => ['required', Rule::enum(ReportPriority::class)],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'resident_message' => ['nullable', 'string', 'max:2000'],
            'internal_note' => ['nullable', 'string', 'max:2000'],
            'rejection_reason' => [
                Rule::requiredIf(fn (): bool => $this->input('status') === ReportStatus::Ditolak->value),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'status' => 'status laporan',
            'priority' => 'prioritas',
            'assigned_to' => 'penanggung jawab',
            'resident_message' => 'tanggapan resmi untuk warga',
            'internal_note' => 'catatan internal pengurus',
            'rejection_reason' => 'alasan penolakan',
        ];
    }

    public function toData(): TriageReportData
    {
        return new TriageReportData(
            status: ReportStatus::from($this->string('status')->toString()),
            priority: ReportPriority::from($this->string('priority')->toString()),
            assignedTo: $this->filled('assigned_to') ? $this->integer('assigned_to') : null,
            residentMessage: $this->filled('resident_message') ? trim($this->string('resident_message')->toString()) : null,
            internalNote: $this->filled('internal_note') ? trim($this->string('internal_note')->toString()) : null,
            rejectionReason: $this->filled('rejection_reason') ? trim($this->string('rejection_reason')->toString()) : null,
        );
    }
}
