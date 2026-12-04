@props([
    'name',
    'label',
    'hint' => null,
    'required' => false,
    'id' => null,
    'errorBag' => 'default',
])

@php
    $fieldId = $id ?? $name;
    $hasError = $errors->getBag($errorBag)->has($name);
    $describedBy = collect([
        $hint ? $fieldId.'-hint' : null,
        $hasError ? $fieldId.'-error' : null,
    ])->filter()->implode(' ');
@endphp

<div class="field">
    <label for="{{ $fieldId }}" class="field__label">
        {{ $label }}
        @if ($required)
            <span class="field__required" aria-hidden="true">*</span>
        @endif
    </label>

    <select
        id="{{ $fieldId }}"
        name="{{ $name }}"
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" @endif
        @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->merge(['class' => 'field__control']) }}
    >
        {{ $slot }}
    </select>

    @if ($hint)
        <p id="{{ $fieldId }}-hint" class="field__hint">{{ $hint }}</p>
    @endif

    @if ($hasError)
        <p id="{{ $fieldId }}-error" class="field__error">{{ $errors->getBag($errorBag)->first($name) }}</p>
    @endif
</div>
