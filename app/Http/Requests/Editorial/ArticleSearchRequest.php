<?php

declare(strict_types=1);

namespace App\Http\Requests\Editorial;

use App\Data\Editorial\ArticleFilterData;
use Illuminate\Foundation\Http\FormRequest;

class ArticleSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'search' => ['bail', 'nullable', 'string', 'max:255'],
            'author' => ['bail', 'nullable', 'string', 'max:255'],
            'page' => ['bail', 'nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'search' => 'Kata kunci',
            'author' => 'Penulis',
            'page' => 'Halaman',
        ];
    }

    public function toData(): ArticleFilterData
    {
        return new ArticleFilterData(
            search: trim((string) ($this->validated('search') ?? '')),
            author: trim((string) ($this->validated('author') ?? '')),
        );
    }
}
