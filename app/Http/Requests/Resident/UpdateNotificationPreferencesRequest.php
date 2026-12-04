<?php

declare(strict_types=1);

namespace App\Http\Requests\Resident;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationPreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'notify_login_email' => ['nullable', 'boolean'],
            'notify_report_email' => ['nullable', 'boolean'],
            'notify_survey_email' => ['nullable', 'boolean'],
            'notify_community_email' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, bool>
     */
    public function preferences(): array
    {
        return [
            'notify_login_email' => $this->boolean('notify_login_email'),
            'notify_report_email' => $this->boolean('notify_report_email'),
            'notify_survey_email' => $this->boolean('notify_survey_email'),
            'notify_community_email' => $this->boolean('notify_community_email'),
        ];
    }
}
