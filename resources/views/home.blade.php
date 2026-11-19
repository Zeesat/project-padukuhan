@extends('layouts.article')

@section('title', 'Beranda Akun Padukuhan')

@section('content')
    <div class="notice notice-success" role="status">Anda telah masuk ke akun Padukuhan.</div>
    <section class="account-heading">
        <p class="eyebrow">BERANDA AKUN</p>
        <h1>Selamat datang, {{ auth()->user()->name }}.</h1>
        <p class="mb-2">
            Hak Akses:
            @if (auth()->user()->level === 'admin')
                <span class="badge bg-danger text-uppercase px-2 py-1">Administrator</span>
            @else
                <span class="badge bg-secondary text-uppercase px-2 py-1">Warga / Pengguna</span>
            @endif
        </p>
        <p class="hint">Kelola artikel dan agenda untuk menyampaikan kabar dan informasi kepada warga Padukuhan.</p>
    </section>
    <div class="row g-4">
        <section class="col-md-7">
            <div class="article-card h-100">
                <h2 class="article-title">Artikel Padukuhan</h2>
                <p class="hint">Baca daftar artikel, cari informasi, atau perbarui kabar yang sudah diterbitkan.</p>
                <a href="{{ route('article.index') }}" class="btn-submit text-decoration-none d-inline-flex align-items-center">Kelola artikel</a>
            </div>
        </section>
        <section class="col-md-5">
            <div class="article-card h-100">
                <h2 class="article-title">Tulis kabar baru</h2>
                <p class="hint">Bagikan informasi kegiatan dan pengumuman untuk warga.</p>
                <a href="{{ route('article.create') }}" class="btn-edit">Tambah artikel</a>
            </div>
        </section>
    </div>
@endsection
