@extends('layouts.article')

@section('title', 'Detail Pengguna - ' . $user->name)

@section('content')
<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h1 class="h3 fw-bold mb-1">Rincian Data Pengguna</h1>
            <p class="text-muted mb-0">Informasi profil dan hak akses akun Padukuhan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">Edit Pengguna</a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.5rem; font-weight: bold;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
                            <p class="text-muted mb-0">{{ $user->email }}</p>
                        </div>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">ID Pengguna</dt>
                        <dd class="col-sm-8 fw-semibold">#{{ $user->id }}</dd>

                        <dt class="col-sm-4 text-muted">Nama Lengkap</dt>
                        <dd class="col-sm-8">{{ $user->name }}</dd>

                        <dt class="col-sm-4 text-muted">Email</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>

                        <dt class="col-sm-4 text-muted">Hak Akses (Level)</dt>
                        <dd class="col-sm-8">
                            @if ($user->level === 'admin')
                                <span class="badge bg-danger text-uppercase px-2 py-1">Administrator</span>
                                <small class="text-muted d-block mt-1">Dapat mengakses seluruh modul termasuk manajemen akun pengguna.</small>
                            @else
                                <span class="badge bg-secondary text-uppercase px-2 py-1">Warga / Pengguna Biasa</span>
                                <small class="text-muted d-block mt-1">Dapat melihat dan mengelola artikel serta kegiatan yang diizinkan.</small>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Tanggal Pendaftaran</dt>
                        <dd class="col-sm-8">{{ $user->created_at ? $user->created_at->format('d F Y, H:i:s') : '-' }}</dd>

                        <dt class="col-sm-4 text-muted">Pembaruan Terakhir</dt>
                        <dd class="col-sm-8">{{ $user->updated_at ? $user->updated_at->format('d F Y, H:i:s') : '-' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
