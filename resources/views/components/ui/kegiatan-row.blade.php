@props([
    'kegiatan',
    'showActions' => false,
    'showFallbackThumb' => false,
])

@php
    $monthNames = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $dateDay = $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d') : '—';
    $dateMonth = $kegiatan->tanggal_kegiatan ? ($monthNames[(int) $kegiatan->tanggal_kegiatan->format('n')] ?? $kegiatan->tanggal_kegiatan->format('M')) : 'WIB';
    $isUpcoming = $kegiatan->isUpcoming();
    $thumbUrl = $kegiatan->foto
        ? asset('storage/' . $kegiatan->foto)
        : ($showFallbackThumb ? asset('images/kegiatan-thumb.png') : null);
@endphp

<article class="editorial-row">
    <div class="kegiatan-date-box {{ $isUpcoming ? '' : 'kegiatan-date-box--past' }}" aria-hidden="true">
        <span class="kegiatan-date-box__day">{{ $dateDay }}</span>
        <span class="kegiatan-date-box__month">{{ $dateMonth }}</span>
    </div>

    @if ($thumbUrl)
        <img
            src="{{ $thumbUrl }}"
            alt="{{ $kegiatan->nama_kegiatan }}"
            class="editorial-row__thumb"
            loading="lazy"
        >
    @endif

    <div class="editorial-row__main">
        <div class="meta-line">
            <x-ui.status-indicator
                :tone="$isUpcoming ? 'info' : 'neutral'"
                :label="$kegiatan->jenis_kegiatan"
                :description="$kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d/m/Y') : 'Jadwal menyusul'"
            />
        </div>

        <h3 class="editorial-row__title">
            <a href="{{ route('kegiatan.show', $kegiatan->slug ?? $kegiatan->id) }}">
                {{ $kegiatan->nama_kegiatan }}
            </a>
        </h3>

        <div class="meta-line">
            <span>{{ $kegiatan->lokasi }}</span>
            <span class="meta-sep">&middot;</span>
            <span>{{ $kegiatan->penyelenggara }}</span>
            @if ($kegiatan->is_budget_public && $kegiatan->anggaran !== null)
                <span class="meta-sep">&middot;</span>
                <span>Anggaran: Rp {{ number_format($kegiatan->anggaran, 0, ',', '.') }}</span>
            @endif
        </div>
    </div>

    <div class="editorial-row__aside">
        <x-ui.button variant="secondary" size="sm" :href="route('kegiatan.show', $kegiatan->slug ?? $kegiatan->id)">
            Detail
        </x-ui.button>

        @if ($showActions)
            @can('update', $kegiatan)
                <x-ui.button variant="tertiary" size="sm" :href="route('kegiatan.edit', $kegiatan)">
                    Ubah
                </x-ui.button>
            @endcan
            @can('delete', $kegiatan)
                <form
                    action="{{ route('kegiatan.destroy', $kegiatan) }}"
                    method="POST"
                    data-confirm="Apakah Anda yakin ingin menghapus kegiatan ini? Tindakan ini tidak dapat dibatalkan."
                    data-confirm-title="Hapus Kegiatan"
                    style="margin: 0;"
                >
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="danger-outline" size="sm">Hapus</x-ui.button>
                </form>
            @endcan
        @endif
    </div>
</article>
