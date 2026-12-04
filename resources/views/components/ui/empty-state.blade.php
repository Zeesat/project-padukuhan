@props([
    'icon' => 'inbox',
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'empty-state', 'role' => 'status']) }}>
    <span class="empty-state__icon">
        <x-ui.icon :name="$icon" :size="20" />
    </span>
    <h3 class="empty-state__title">{{ $title }}</h3>
    @if ($description)
        <p class="empty-state__desc">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="form-actions" style="justify-content: center;">
            {{ $slot }}
        </div>
    @endif
</div>
