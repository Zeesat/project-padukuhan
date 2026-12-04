<?php

declare(strict_types=1);

namespace App\Http\Requests\Editorial;

use App\Data\Editorial\ArticleData;
use Illuminate\Foundation\Http\FormRequest;

class SaveArticleRequest extends FormRequest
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
            'title' => ['bail', 'required', 'string', 'max:255'],
            'author' => ['bail', 'required', 'string', 'max:255'],
            'content' => ['bail', 'required', 'string', 'max:10000'],
            'date_published' => ['bail', 'required', 'date_format:Y-m-d'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => __('validation.required', [], 'id'),
            'string' => __('validation.string', [], 'id'),
            'max' => __('validation.max.string', [], 'id'),
            'date_format' => __('validation.date_format', [], 'id'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'Judul artikel',
            'author' => 'Nama penulis',
            'content' => 'Isi artikel',
            'date_published' => 'Tanggal terbit',
        ];
    }

    public function toData(): ArticleData
    {
        return new ArticleData(
            title: trim($this->string('title')->toString()),
            author: trim($this->string('author')->toString()),
            content: trim($this->string('content')->toString()),
            datePublished: $this->string('date_published')->toString(),
        );
    }
}
