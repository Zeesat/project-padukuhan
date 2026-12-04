@props([
    'question',
    'index',
    'disabled' => false,
])

@php
    $fieldName = 'answers[' . $question->id . ']';
    $errorKey = 'answers.' . $question->id;
    $oldVal = old($errorKey);
@endphp

<fieldset style="border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 18px 20px; margin: 0; background: var(--color-paper);">
    <legend style="font-weight: 700; color: var(--color-navy); font-size: 0.96rem; padding: 0 6px;">
        {{ $index }}. {{ $question->question_text }}
        @if ($question->is_required)
            <span class="field__required" aria-hidden="true">*</span>
        @else
            <span class="subtle-text" style="font-weight: 400; font-size: 0.8rem;">(Opsional)</span>
        @endif
    </legend>

    <div style="margin-top: 10px;">
        @switch($question->type)
            @case(\App\Enums\SurveyQuestionType::SingleChoice)
                <div class="choice-list" role="radiogroup">
                    @foreach ($question->options as $option)
                        <label class="choice-option">
                            <input
                                type="radio"
                                name="{{ $fieldName }}"
                                value="{{ $option->id }}"
                                @checked((string) $oldVal === (string) $option->id)
                                @if ($question->is_required) required @endif
                                @disabled($disabled)
                            >
                            <span>{{ $option->option_text }}</span>
                        </label>
                    @endforeach
                </div>
                @break

            @case(\App\Enums\SurveyQuestionType::MultipleChoice)
                @php $selectedList = is_array($oldVal) ? array_map('strval', $oldVal) : []; @endphp
                <div class="choice-list">
                    @foreach ($question->options as $option)
                        <label class="choice-option">
                            <input
                                type="checkbox"
                                name="{{ $fieldName }}[]"
                                value="{{ $option->id }}"
                                @checked(in_array((string) $option->id, $selectedList, true))
                                @disabled($disabled)
                            >
                            <span>{{ $option->option_text }}</span>
                        </label>
                    @endforeach
                </div>
                @break

            @case(\App\Enums\SurveyQuestionType::ShortText)
                <input
                    type="text"
                    name="{{ $fieldName }}"
                    value="{{ is_string($oldVal) ? $oldVal : '' }}"
                    maxlength="500"
                    class="field__control"
                    placeholder="Tuliskan jawaban singkat Anda..."
                    @if ($question->is_required) required @endif
                    @disabled($disabled)
                >
                @break

            @case(\App\Enums\SurveyQuestionType::LongText)
                <textarea
                    name="{{ $fieldName }}"
                    rows="4"
                    maxlength="5000"
                    class="field__control"
                    placeholder="Tuliskan tanggapan atau masukan Anda..."
                    @if ($question->is_required) required @endif
                    @disabled($disabled)
                >{{ is_string($oldVal) ? $oldVal : '' }}</textarea>
                @break

            @case(\App\Enums\SurveyQuestionType::RatingScale)
                @php
                    $min = $question->ratingMin();
                    $max = $question->ratingMax();
                @endphp
                <div class="rating-scale" role="radiogroup" aria-label="Skala {{ $min }} sampai {{ $max }}">
                    @for ($score = $min; $score <= $max; $score++)
                        <div class="rating-scale__item">
                            <input
                                id="q-{{ $question->id }}-rate-{{ $score }}"
                                type="radio"
                                name="{{ $fieldName }}"
                                value="{{ $score }}"
                                @checked((string) $oldVal === (string) $score)
                                @if ($question->is_required) required @endif
                                @disabled($disabled)
                            >
                            <label class="rating-scale__label" for="q-{{ $question->id }}-rate-{{ $score }}">
                                {{ $score }}
                            </label>
                        </div>
                    @endfor
                </div>
                <p class="field__hint" style="margin-top: 8px;">Skala {{ $min }} (Sangat Kurang) sampai {{ $max }} (Sangat Baik).</p>
                @break
        @endswitch

        @error($errorKey)
            <p class="field__error" style="margin-top: 8px;">{{ $message }}</p>
        @enderror
    </div>
</fieldset>
