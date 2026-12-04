@extends('layouts.public')

@section('title', 'Akses Ditolak (403) — ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <div class="surface-panel" style="padding: 36px 28px;">
            <p class="eyebrow">GALAT 403</p>
            <h1 style="margin-top: 6px;">Akses Tidak Diizinkan</h1>
            <div style="margin-top: 12px;">
                <x-ui.status-indicator
                    tone="danger"
                    label="Izin Akses Ditolak"
                    description="Anda tidak memiliki kewenangan untuk mengakses halaman atau sumber daya ini."
                    :block="true"
                />
            </div>
            <p class="muted-text" style="margin-top: 12px;">
                Apabila Anda merasa seharusnya memiliki akses, pastikan Anda masuk menggunakan akun yang tepat atau hubungi pengurus Padukuhan.
            </p>
            <div class="form-actions" style="margin-top: 20px;">
                <x-ui.button variant="primary" :href="route('welcome')">Kembali ke Beranda</x-ui.button>
                @auth
                    <x-ui.button variant="secondary" :href="route('home')">Beranda Warga</x-ui.button>
                @endauth
            </div>
        </div>
    </div>
@endsection
