<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Data\Survey\SaveSurveyData;
use App\Data\Survey\SurveyQuestionData;
use App\Enums\SurveyQuestionType;
use App\Enums\SurveyResultVisibility;
use App\Enums\SurveyStatus;
use App\Models\Survey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveSurveyRequest extends FormRequest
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
        /** @var Survey|null $survey */
        $survey = $this->route('survey');
        $structureLocked = $survey !== null && $survey->hasResponses();

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'purpose' => ['nullable', 'string', 'max:2000'],
            'organizer' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::enum(SurveyStatus::class)],
            'eligibility_rule' => ['required', Rule::in(['verified_resident', 'all_authenticated', 'admin_only'])],
            'allow_multiple_responses' => ['nullable', 'boolean'],
            'result_visibility' => ['required', Rule::enum(SurveyResultVisibility::class)],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ];

        if (! $structureLocked) {
            $rules['questions'] = ['required', 'array', 'min:1'];
            $rules['questions.*.question_text'] = ['required', 'string', 'max:1000'];
            $rules['questions.*.type'] = ['required', Rule::enum(SurveyQuestionType::class)];
            $rules['questions.*.is_required'] = ['nullable', 'boolean'];
            $rules['questions.*.options_text'] = ['nullable', 'string', 'max:3000'];
            $rules['questions.*.options'] = ['nullable', 'array'];
            $rules['questions.*.options.*'] = ['nullable', 'string', 'max:255'];
            $rules['questions.*.rating_min'] = ['nullable', 'integer', 'between:1,5'];
            $rules['questions.*.rating_max'] = ['nullable', 'integer', 'between:2,10'];
            $rules['questions.*.section'] = ['nullable', 'string', 'max:120'];
        } else {
            $rules['questions'] = ['nullable', 'array'];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Survey|null $survey */
            $survey = $this->route('survey');
            if ($survey !== null && $survey->hasResponses()) {
                return;
            }

            $questions = $this->input('questions', []);
            if (! is_array($questions)) {
                return;
            }

            foreach ($questions as $index => $q) {
                if (! is_array($q)) {
                    continue;
                }
                $type = SurveyQuestionType::tryFrom((string) ($q['type'] ?? ''));
                if ($type !== null && $type->requiresOptions()) {
                    $parsed = $this->parseOptions($q);
                    if (count($parsed) < 2) {
                        $validator->errors()->add(
                            "questions.{$index}.options_text",
                            'Pertanyaan pilihan tunggal/ganda minimal memerlukan 2 pilihan jawaban.'
                        );
                    }
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'Judul survei',
            'description' => 'Deskripsi survei',
            'purpose' => 'Tujuan survei',
            'organizer' => 'Penyelenggara',
            'status' => 'Status survei',
            'eligibility_rule' => 'Kriteria responden',
            'result_visibility' => 'Publikasi hasil',
            'starts_at' => 'Waktu mulai',
            'ends_at' => 'Waktu selesai',
            'questions' => 'Daftar pertanyaan',
        ];
    }

    public function toData(): SaveSurveyData
    {
        $questionsInput = $this->input('questions');
        $questionDtos = null;

        if (is_array($questionsInput)) {
            $questionDtos = [];
            $order = 1;
            foreach ($questionsInput as $q) {
                if (! is_array($q) || blank($q['question_text'] ?? null)) {
                    continue;
                }
                $type = SurveyQuestionType::from((string) $q['type']);
                $config = [];

                if ($type === SurveyQuestionType::RatingScale) {
                    $min = max(1, (int) ($q['rating_min'] ?? 1));
                    $max = max($min + 1, (int) ($q['rating_max'] ?? 5));
                    $config['min'] = $min;
                    $config['max'] = $max;
                }

                if (! blank($q['section'] ?? null)) {
                    $config['section'] = trim((string) $q['section']);
                }

                $questionDtos[] = new SurveyQuestionData(
                    questionText: trim((string) $q['question_text']),
                    type: $type,
                    isRequired: filter_var($q['is_required'] ?? true, FILTER_VALIDATE_BOOL),
                    displayOrder: $order++,
                    options: $type->requiresOptions() ? $this->parseOptions($q) : [],
                    config: $config,
                );
            }
        }

        return new SaveSurveyData(
            title: trim($this->string('title')->toString()),
            description: $this->filled('description') ? trim($this->string('description')->toString()) : null,
            purpose: $this->filled('purpose') ? trim($this->string('purpose')->toString()) : null,
            organizer: trim($this->string('organizer')->toString()),
            status: SurveyStatus::from($this->string('status')->toString()),
            eligibilityRule: $this->string('eligibility_rule')->toString(),
            allowMultipleResponses: $this->boolean('allow_multiple_responses'),
            resultVisibility: SurveyResultVisibility::from($this->string('result_visibility')->toString()),
            startsAt: $this->filled('starts_at') ? $this->string('starts_at')->toString() : null,
            endsAt: $this->filled('ends_at') ? $this->string('ends_at')->toString() : null,
            questions: $questionDtos,
        );
    }

    /**
     * @param  array<string, mixed>  $question
     * @return array<int, string>
     */
    private function parseOptions(array $question): array
    {
        if (isset($question['options']) && is_array($question['options'])) {
            return array_values(array_filter(
                array_map(static fn ($item): string => trim((string) $item), $question['options']),
                static fn (string $item): bool => $item !== ''
            ));
        }

        $rawText = (string) ($question['options_text'] ?? '');
        $lines = preg_split('/\r\n|\r|\n/', $rawText) ?: [];

        return array_values(array_filter(
            array_map(static fn (string $line): string => trim($line), $lines),
            static fn (string $line): bool => $line !== ''
        ));
    }
}
