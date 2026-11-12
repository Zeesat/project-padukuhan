@extends('layouts.article')

@section('title', $kegiatan->nama_kegiatan . ' - Kegiatan Padukuhan')

@section('content')
<div class="container py-3">
    <div class="mb-3">
        <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Daftar Kegiatan
        </a>
    </div>

    <div class="card shadow-sm border-0 overflow-hidden">
        @if($kegiatan->foto)
            <img src="{{ asset('storage/' . $kegiatan->foto) }}" alt="{{ $kegiatan->nama_kegiatan }}"
                 class="card-img-top" style="max-height: 420px; object-fit: cover; width: 100%;">
        @endif
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <span class="badge bg-primary fs-6 mb-2">{{ $kegiatan->jenis_kegiatan }}</span>
                    <h1 class="h2 mb-1">{{ $kegiatan->nama_kegiatan }}</h1>
                    <p class="text-muted mb-0">Diselenggarakan oleh: <strong>{{ $kegiatan->penyelenggara }}</strong></p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('kegiatan.edit', $kegiatan) }}" class="btn btn-warning">Edit Kegiatan</a>
                    <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>

            <div class="row g-3 my-3 p-3 bg-light rounded border">
                <div class="col-sm-4">
                    <span class="text-muted d-block small">Lokasi:</span>
                    <strong>{{ $kegiatan->lokasi }}</strong>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted d-block small">Tanggal Pelaksanaan:</span>
                    <strong>{{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d M Y') : 'Menyesuaikan / Rutin' }}</strong>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted d-block small">Estimasi Anggaran:</span>
                    <strong>{{ $kegiatan->anggaran ? 'Rp ' . number_format($kegiatan->anggaran, 0, ',', '.') : 'Tidak ada anggaran khusus' }}</strong>
                </div>
            </div>

            <div class="mt-4">
                <h2 class="h5 mb-2">Deskripsi Kegiatan</h2>
                <div class="text-secondary lh-lg" style="white-space: pre-line;">
                    {{ $kegiatan->deskripsi }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
