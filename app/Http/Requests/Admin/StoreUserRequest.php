<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Identity\SaveUserData;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', User::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email') && is_string($this->input('email'))) {
            $this->merge([
                'email' => Str::lower(trim($this->input('email'))),
            ]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'level' => ['required', Rule::enum(UserRole::class)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'Nama lengkap',
            'email' => 'Email',
            'level' => 'Hak akses (level)',
            'password' => 'Kata sandi',
        ];
    }

    public function toData(): SaveUserData
    {
        return new SaveUserData(
            name: trim($this->string('name')->toString()),
            email: Str::lower(trim($this->string('email')->toString())),
            role: UserRole::from($this->string('level')->toString()),
            password: $this->filled('password') ? $this->string('password')->toString() : null,
        );
    }
}
