<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'title' => ['bail', 'required', 'string', 'max:255'],
            'author' => ['bail', 'required', 'string', 'max:255'],
            'content' => ['bail', 'required', 'string', 'max:10000'],
            'date_published' => ['bail', 'required', 'date_format:Y-m-d'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => __('validation.required', [], 'id'),
            'string' => __('validation.string', [], 'id'),
            'integer' => __('validation.integer', [], 'id'),
            'min' => __('validation.min.numeric', [], 'id'),
            'max' => __('validation.max.string', [], 'id'),
            'date_format' => __('validation.date_format', [], 'id'),
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'title' => 'Judul artikel',
            'author' => 'Nama penulis',
            'content' => 'Isi artikel',
            'date_published' => 'Tanggal terbit',
        ];
    }
}
