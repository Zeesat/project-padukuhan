<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\CitizenReport;
use Illuminate\Foundation\Http\FormRequest;

class AddReportInternalNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CitizenReport|null $report */
        $report = $this->route('report');

        return $report !== null && ($this->user()?->can('triage', $report) ?? false);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'internal_note' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'internal_note' => 'catatan internal pengurus',
        ];
    }

    public function note(): string
    {
        return trim($this->string('internal_note')->toString());
    }
}
