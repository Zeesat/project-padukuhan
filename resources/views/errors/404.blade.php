@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan (404) — ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <div class="surface-panel" style="padding: 36px 28px;">
            <p class="eyebrow">GALAT 404</p>
            <h1 style="margin-top: 6px;">Halaman Tidak Ditemukan</h1>
            <div style="margin-top: 12px;">
                <x-ui.status-indicator
                    tone="warning"
                    label="Tautan Tidak Tersedia"
                    description="Halaman atau arsip yang Anda cari mungkin telah dipindahkan atau dihapus."
                    :block="true"
                />
            </div>
            <div class="form-actions" style="margin-top: 20px;">
                <x-ui.button variant="primary" :href="route('welcome')">Kembali ke Beranda</x-ui.button>
                <x-ui.button variant="secondary" :href="route('article.index')">Lihat Warta Padukuhan</x-ui.button>
            </div>
        </div>
    </div>
@endsection
