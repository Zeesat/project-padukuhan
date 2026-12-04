@props([
    'tone' => 'neutral',
    'label' => '',
    'description' => null,
    'block' => false,
    'role' => null,
])

@php
    $allowedTones = ['success', 'info', 'warning', 'danger', 'neutral'];
    $safeTone = in_array($tone, $allowedTones, true) ? $tone : 'neutral';
    $hasDescription = filled($description);
@endphp

<div {{ $attributes->class([
    'status-indicator',
    'status-indicator--'.$safeTone,
    'status-indicator--block' => $block,
    'status-indicator--has-description' => $hasDescription,
]) }} @if($role) role="{{ $role }}" @endif>
    <span class="status-indicator__dot" aria-hidden="true"></span>
    <span class="status-indicator__content">
        <span class="status-indicator__label">{{ $label }}</span>
        @if ($hasDescription)
            <span class="status-indicator__separator" aria-hidden="true">&middot;</span>
            <span class="status-indicator__description">{{ $description }}</span>
        @endif
    </span>
</div>
