<?php

declare(strict_types=1);

namespace App\Http\Requests\Resident;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordRequest extends FormRequest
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
        $rules = [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        if ($this->user()?->hasLocalPassword()) {
            $rules['current_password'] = ['required', 'string', 'current_password:web'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'current_password' => 'Kata sandi saat ini',
            'password' => 'Kata sandi baru',
        ];
    }
}
