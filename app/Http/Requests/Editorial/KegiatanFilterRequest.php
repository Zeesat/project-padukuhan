<?php

declare(strict_types=1);

namespace App\Http\Requests\Editorial;

use App\Data\Editorial\KegiatanFilterData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KegiatanFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'tab' => ['nullable', 'string', Rule::in(['all', 'upcoming', 'past'])],
        ];
    }

    public function toData(): KegiatanFilterData
    {
        return new KegiatanFilterData(
            search: trim((string) ($this->validated('search') ?? '')),
            category: trim((string) ($this->validated('category') ?? '')),
            tab: (string) ($this->validated('tab') ?? 'all'),
        );
    }
}
