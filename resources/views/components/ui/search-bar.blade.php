@props([
    'action',
    'search' => '',
    'placeholder' => 'Cari kata kunci...',
    'resetUrl' => null,
])

<div class="filter-bar">
    <form action="{{ $action }}" method="GET" class="filter-bar__form">
        <div class="field filter-bar__field">
            <label for="search-query" class="field__label">Pencarian</label>
            <input
                id="search-query"
                type="text"
                name="search"
                maxlength="255"
                value="{{ $search }}"
                placeholder="{{ $placeholder }}"
                class="field__control"
            >
        </div>

        {{ $slot }}

        <div class="filter-bar__actions">
            <button type="submit" class="btn btn--primary">
                <x-ui.icon name="search" :size="16" />
                <span>Cari</span>
            </button>
            @if ($resetUrl)
                <a href="{{ $resetUrl }}" class="btn btn--secondary">Reset</a>
            @endif
        </div>
    </form>
</div>
