@props([
    'rows' => 3,
])

<div class="editorial-list" aria-busy="true" aria-label="Memuat data">
    @for ($i = 0; $i < $rows; $i++)
        <div class="editorial-row">
            <div class="editorial-row__main" style="gap: 10px;">
                <div class="skeleton-line" style="width: 30%;"></div>
                <div class="skeleton-line" style="width: 72%; height: 18px;"></div>
                <div class="skeleton-line" style="width: 90%;"></div>
            </div>
        </div>
    @endfor
</div>
