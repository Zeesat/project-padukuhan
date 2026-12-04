@props([
    'update',
    'showInternal' => false,
])

<div class="timeline-item">
    <span class="timeline-item__marker" aria-hidden="true"></span>
    <div class="timeline-item__card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
            <x-ui.status-indicator
                :tone="$update->to_status->tone()"
                :label="$update->to_status->label()"
                :description="$update->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') . ' WIB'"
            />
            <span class="subtle-text" style="font-size: 0.78rem;">
                Oleh: {{ $update->actor?->name ?? 'Sistem' }}
            </span>
        </div>

        @if ($update->resident_message)
            <p style="font-size: 0.92rem; color: var(--color-ink); white-space: pre-line;">{{ $update->resident_message }}</p>
        @elseif ($update->from_status !== $update->to_status)
            <p class="muted-text" style="font-size: 0.86rem;">
                Status berubah dari {{ $update->from_status?->label() ?? 'Awal' }} menjadi {{ $update->to_status->label() }}.
            </p>
        @endif

        @if ($showInternal && $update->internal_note)
            <div class="timeline-item__card timeline-item__internal" style="margin-top: 6px;">
                <x-ui.status-indicator tone="warning" label="Catatan Internal Pengurus (Tidak terlihat oleh warga)" style="padding: 0;" />
                <p style="font-size: 0.87rem; color: var(--color-ink); white-space: pre-line;">{{ $update->internal_note }}</p>
            </div>
        @endif
    </div>
</div>
