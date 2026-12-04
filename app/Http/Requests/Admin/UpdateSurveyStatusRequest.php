<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\SurveyStatus;
use App\Models\Survey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSurveyStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage', Survey::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(SurveyStatus::class)],
        ];
    }

    public function status(): SurveyStatus
    {
        return SurveyStatus::from($this->string('status')->toString());
    }
}
