@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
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

    @if ($type === 'password')
        <div class="password-wrap">
            <input
                id="{{ $fieldId }}"
                name="{{ $name }}"
                type="password"
                @if ($required) required @endif
                @if ($hasError) aria-invalid="true" @endif
                @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
                {{ $attributes->merge(['class' => 'field__control']) }}
            >
            <button
                type="button"
                class="password-toggle"
                data-password-target="{{ $fieldId }}"
                aria-controls="{{ $fieldId }}"
                aria-pressed="false"
            >Tampilkan</button>
        </div>
    @else
        <input
            id="{{ $fieldId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($type !== 'file') value="{{ old($name, $value) }}" @endif
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->merge(['class' => 'field__control']) }}
        >
    @endif

    @if ($hint)
        <p id="{{ $fieldId }}-hint" class="field__hint">{{ $hint }}</p>
    @endif

    @if ($hasError)
        <p id="{{ $fieldId }}-error" class="field__error">{{ $errors->getBag($errorBag)->first($name) }}</p>
    @endif
</div>
