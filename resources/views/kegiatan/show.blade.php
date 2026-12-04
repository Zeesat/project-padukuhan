@extends('layouts.public')

@section('title', $kegiatan->nama_kegiatan . ' — ' . config('padukuhan.name'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($kegiatan->deskripsi), 155))
@section('canonical_url', route('kegiatan.show', $kegiatan->slug ?? $kegiatan->id))

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('welcome')],
        ['label' => 'Kegiatan', 'url' => route('kegiatan.index')],
        ['label' => $kegiatan->nama_kegiatan],
    ]" />

    <div class="split-content" style="gap: 40px;">
        <article style="display: flex; flex-direction: column; gap: 20px;">
            <div>
                <x-ui.status-indicator
                    :tone="$kegiatan->isUpcoming() ? 'info' : 'neutral'"
                    :label="$kegiatan->isUpcoming() ? 'Akan Datang' : 'Sudah Terlaksana'"
                    :description="$kegiatan->jenis_kegiatan"
                />
                <h1 style="margin-top: 8px; font-size: clamp(1.75rem, 2.6vw, 2.125rem);">{{ $kegiatan->nama_kegiatan }}</h1>
            </div>

            <figure style="margin: 0;">
                <img
                    src="{{ $kegiatan->foto ? asset('storage/' . $kegiatan->foto) : asset('images/kegiatan-detail.png') }}"
                    alt="Dokumentasi {{ $kegiatan->nama_kegiatan }}"
                    style="width: 100%; height: 340px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--color-border);"
                >
            </figure>

            <div style="white-space: pre-line; line-height: 1.8; font-size: 0.96rem; color: var(--color-ink);">
                {{ $kegiatan->deskripsi }}
            </div>

            <div class="form-actions" style="padding-top: 12px; justify-content: space-between;">
                <x-ui.button variant="secondary" :href="route('kegiatan.index')">
                    <x-ui.icon name="arrow-left" :size="16" />
                    <span>Kembali ke Daftar Kegiatan</span>
                </x-ui.button>

                <div style="display: flex; gap: 10px;">
                    @can('update', $kegiatan)
                        <x-ui.button variant="secondary" :href="route('kegiatan.edit', $kegiatan)">Ubah</x-ui.button>
                    @endcan
                    @can('delete', $kegiatan)
                        <form
                            action="{{ route('kegiatan.destroy', $kegiatan) }}"
                            method="POST"
                            data-confirm="Apakah Anda yakin ingin menghapus kegiatan ini?"
                            data-confirm-title="Hapus Kegiatan"
                            style="margin: 0;"
                        >
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="danger-outline">Hapus</x-ui.button>
                        </form>
                    @endcan
                </div>
            </div>
        </article>

        <aside class="surface-alt" style="padding: 24px; display: flex; flex-direction: column; gap: 16px;">
            <h2 style="font-size: 1.125rem;">Informasi Pelaksanaan</h2>

            <dl style="margin: 0; display: flex; flex-direction: column; gap: 14px;">
                <div style="padding-bottom: 14px; border-bottom: 1px solid var(--color-border);">
                    <dt class="subtle-text" style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase;">Tanggal &amp; Waktu</dt>
                    <dd style="margin: 4px 0 0; font-weight: 600; color: var(--color-ink);">
                        {{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d/m/Y') . ' WIB' : 'Jadwal menyusul' }}
                    </dd>
                </div>
                <div style="padding-bottom: 14px; border-bottom: 1px solid var(--color-border);">
                    <dt class="subtle-text" style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase;">Lokasi</dt>
                    <dd style="margin: 4px 0 0; font-weight: 600; color: var(--color-ink);">{{ $kegiatan->lokasi }}</dd>
                </div>
                <div style="padding-bottom: 14px; border-bottom: 1px solid var(--color-border);">
                    <dt class="subtle-text" style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase;">Penyelenggara</dt>
                    <dd style="margin: 4px 0 0; font-weight: 600; color: var(--color-ink);">{{ $kegiatan->penyelenggara }}</dd>
                </div>
                <div style="padding-bottom: 14px; border-bottom: 1px solid var(--color-border);">
                    <dt class="subtle-text" style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase;">Kategori</dt>
                    <dd style="margin: 4px 0 0; font-weight: 600; color: var(--color-ink);">{{ $kegiatan->jenis_kegiatan }}</dd>
                </div>
                <div style="padding-bottom: 14px; border-bottom: 1px solid var(--color-border);">
                    <dt class="subtle-text" style="font-size: 0.74rem; font-weight: 600; text-transform: uppercase;">Anggaran Disetujui (Terbuka)</dt>
                    <dd style="margin: 4px 0 0; font-weight: 600; color: var(--color-ink);">
                        @if ($kegiatan->is_budget_public && $kegiatan->anggaran !== null)
                            Rp {{ number_format($kegiatan->anggaran, 0, ',', '.') }}
                        @else
                            Tidak dipublikasikan / Swadaya
                        @endif
                    </dd>
                </div>
            </dl>

            <p class="subtle-text" style="font-size: 0.75rem; line-height: 1.5;">
                Anggaran ditampilkan hanya apabila telah disetujui pengurus untuk keterbukaan informasi publik Padukuhan.
            </p>
        </aside>
    </div>
@endsection
