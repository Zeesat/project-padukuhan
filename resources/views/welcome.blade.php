@extends('layouts.article')

@section('title', 'Website Padukuhan')

@section('content')
    <section class="welcome-intro">
        <p class="eyebrow">KABAR DARI LINGKUNGAN KITA</p>
        <h1>Informasi Padukuhan,
            dekat dengan warga.</h1>
        <p class="hint">Temukan kabar kegiatan, pengumuman, dan informasi lingkungan melalui artikel Padukuhan.</p>
        <div class="form-actions">
            <a href="{{ route('article.index') }}" class="btn-submit text-decoration-none d-inline-flex align-items-center">Baca artikel</a>
            @auth
                <a href="{{ route('home') }}" class="btn-edit">Beranda akun</a>
            @else
                <a href="{{ route('login') }}" class="btn-edit">Masuk ke akun</a>
            @endauth
        </div>
    </section>
@endsection
