@extends('layouts.article')

@section('title', 'Daftar Kegiatan Padukuhan')

@section('content')
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="h2 mb-1">Daftar Kegiatan Padukuhan</h1>
            <p class="text-muted mb-0">Kelola dan publikasikan seluruh agenda serta kegiatan warga lingkungan kita.</p>
        </div>
        <a href="{{ route('kegiatan.create') }}" class="btn btn-success">
            + Tambah Kegiatan
        </a>
    </div>

    @if($kegiatans->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <p class="text-muted fs-5 mb-3">Belum ada data kegiatan Padukuhan.</p>
                <a href="{{ route('kegiatan.create') }}" class="btn btn-primary">
                    Buat Kegiatan Pertama
                </a>
            </div>
        </div>
    @else
        <!-- Tampilan Bootstrap Cards (Sesuai Latihan Modul) -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
            @foreach($kegiatans as $kegiatan)
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden">
                        @if($kegiatan->foto)
                            <img src="{{ asset('storage/' . $kegiatan->foto) }}"
                                 alt="{{ $kegiatan->nama_kegiatan }}"
                                 class="card-img-top"
                                 style="height: 190px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center text-muted"
                                 style="height: 190px;">
                                <span>Tidak ada foto</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary">{{ $kegiatan->jenis_kegiatan }}</span>
                            </div>

                            <h5 class="card-title mb-2">
                                <a href="{{ route('kegiatan.show', $kegiatan) }}" class="text-decoration-none text-dark">
                                    {{ $kegiatan->nama_kegiatan }}
                                </a>
                            </h5>

                            <p class="card-text text-muted small mb-3 flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($kegiatan->deskripsi, 100) }}
                            </p>

                            <ul class="list-unstyled small text-muted mb-3 border-top pt-2">
                                <li><strong>Lokasi:</strong> {{ $kegiatan->lokasi }}</li>
                                <li><strong>Penyelenggara:</strong> {{ $kegiatan->penyelenggara }}</li>
                                <li><strong>Tanggal:</strong> {{ $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('d/m/Y') : '-' }}</li>
                                @if($kegiatan->anggaran)
                                    <li><strong>Anggaran:</strong> Rp {{ number_format($kegiatan->anggaran, 0, ',', '.') }}</li>
                                @endif
                            </ul>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <a href="{{ route('kegiatan.show', $kegiatan) }}" class="btn btn-outline-primary btn-sm">
                                    Detail
                                </a>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('kegiatan.edit', $kegiatan) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('kegiatan.destroy', $kegiatan) }}" method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
