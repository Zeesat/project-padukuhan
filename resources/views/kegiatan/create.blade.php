@extends('layouts.article')

@section('title', 'Tambah Kegiatan Padukuhan')

@section('content')
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Tambah Kegiatan Baru</h1>
            <p class="text-muted mb-0">Isi formulir berikut untuk mempublikasikan agenda kegiatan Padukuhan.</p>
        </div>
        <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('kegiatan.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @include('kegiatan.partials.form')
            </form>
        </div>
    </div>
</div>
@endsection
