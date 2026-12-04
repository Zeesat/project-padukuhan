@extends('layouts.admin')

@section('title', 'Kelola Kegiatan')

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">MODERASI AGENDA</p>
            <h1>Kelola Agenda Kegiatan</h1>
            <p class="muted-text">Kelola jadwal kegiatan, dokumentasi, dan keterbukaan anggaran.</p>
        </div>
        <div class="page-header__actions">
            <x-ui.button variant="primary" :href="route('kegiatan.create')">Tambah Kegiatan</x-ui.button>
        </div>
    </div>

    <x-ui.search-bar
        :action="route('admin.kegiatan.index')"
        :search="$search"
        placeholder="Cari nama kegiatan atau lokasi..."
        :reset-url="$search !== '' ? route('admin.kegiatan.index') : null"
    />

    <div class="table-wrap">
        <table class="civic-table">
            <thead>
                <tr>
                    <th scope="col">Kegiatan</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Anggaran</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatans as $kegiatan)
                    <tr>
                        <td>
                            <a href="{{ route('kegiatan.show', $kegiatan->slug ?? $kegiatan->id) }}" style="font-weight: 600; color: var(--color-navy);">{{ $kegiatan->nama_kegiatan }}</a>
                            <div class="subtle-text" style="font-size: 0.78rem;">{{ $kegiatan->lokasi }} &middot; {{ $kegiatan->penyelenggara }}</div>
                        </td>
                        <td>{{ $kegiatan->jenis_kegiatan }}</td>
                        <td class="subtle-text">{{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d/m/Y') : '-' }}</td>
                        <td>{{ $kegiatan->anggaran !== null ? 'Rp ' . number_format($kegiatan->anggaran, 0, ',', '.') : '-' }}</td>
                        <td style="text-align: right;">
                            <div class="civic-table__actions">
                                <x-ui.button variant="secondary" size="sm" :href="route('kegiatan.edit', $kegiatan)">Edit</x-ui.button>
                                <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST" data-confirm="Hapus kegiatan ini?" data-confirm-title="Hapus Kegiatan" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="danger-outline" size="sm">Hapus</x-ui.button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align: center; padding: 28px;" class="muted-text">Belum ada agenda kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-ui.pagination :paginator="$kegiatans" />
@endsection
