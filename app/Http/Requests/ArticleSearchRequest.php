<?php

namespace App\Http\Requests;

class ArticleSearchRequest extends ArticleRequest
{
    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'search' => ['bail', 'nullable', 'string', 'max:255'],
            'author' => ['bail', 'nullable', 'string', 'max:255'],
            'page' => ['bail', 'nullable', 'integer', 'min:1'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['search' => 'Kata kunci', 'author' => 'Penulis', 'page' => 'Halaman'];
    }
}
