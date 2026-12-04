<?php

declare(strict_types=1);

namespace App\Http\Requests\Survey;

use App\Data\Survey\SubmitSurveyResponseData;
use App\Enums\SurveyQuestionType;
use App\Models\Survey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitSurveyResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $slug = (string) $this->route('slug');
        $survey = Survey::query()->where('slug', $slug)->first();

        return $survey !== null
            && $this->user() !== null
            && $this->user()->can('respond', $survey);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $slug = (string) $this->route('slug');
        $survey = Survey::query()->with('questions.options')->where('slug', $slug)->firstOrFail();

        $rules = [
            'answers' => ['required', 'array'],
        ];

        foreach ($survey->questions as $question) {
            $key = 'answers.'.$question->id;
            $presence = $question->is_required ? 'required' : 'nullable';
            $optionIds = $question->options->pluck('id')->all();

            match ($question->type) {
                SurveyQuestionType::SingleChoice => $rules[$key] = [
                    $presence,
                    'integer',
                    Rule::in($optionIds),
                ],
                SurveyQuestionType::MultipleChoice => [
                    $rules[$key] = [$presence, 'array', ...($question->is_required ? ['min:1'] : [])],
                    $rules[$key.'.*'] = ['integer', Rule::in($optionIds)],
                ],
                SurveyQuestionType::ShortText => $rules[$key] = [
                    $presence,
                    'string',
                    'max:500',
                ],
                SurveyQuestionType::LongText => $rules[$key] = [
                    $presence,
                    'string',
                    'max:5000',
                ],
                SurveyQuestionType::RatingScale => $rules[$key] = [
                    $presence,
                    'integer',
                    'between:'.$question->ratingMin().','.$question->ratingMax(),
                ],
            };
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $slug = (string) $this->route('slug');
        $survey = Survey::query()->with('questions')->where('slug', $slug)->first();
        $attrs = ['answers' => 'Jawaban survei'];

        if ($survey !== null) {
            foreach ($survey->questions as $index => $question) {
                $attrs['answers.'.$question->id] = 'Pertanyaan #'.($index + 1);
            }
        }

        return $attrs;
    }

    public function toData(): SubmitSurveyResponseData
    {
        /** @var array<int|string, mixed> $raw */
        $raw = $this->validated('answers', []);
        $normalized = [];
        foreach ($raw as $questionId => $value) {
            $normalized[(int) $questionId] = $value;
        }

        return new SubmitSurveyResponseData(answers: $normalized);
    }
}
