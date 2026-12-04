@extends('layouts.auth')

@section('title', 'Verifikasi Email')
@section('heading', 'Verifikasi Alamat Email Anda')
@section('description', 'Sebelum berpartisipasi pada survei atau mengirim laporan warga, silakan verifikasi email Anda.')

@section('content')
    <div style="margin-bottom: 16px;">
        <x-ui.status-indicator
            tone="warning"
            label="Menunggu Verifikasi"
            description="Kami telah mengirim tautan verifikasi ke alamat email yang Anda daftarkan."
            :block="true"
        />
    </div>

    @if (session('status') === 'verification-link-sent')
        <div style="margin-bottom: 16px;">
            <x-ui.status-indicator
                tone="success"
                label="Tautan Baru Terkirim"
                description="Tautan verifikasi baru telah dikirim ke alamat email Anda."
                :block="true"
                role="status"
            />
        </div>
    @endif

    <div class="form-stack">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-ui.button type="submit" variant="primary" :full="true">Kirim Ulang Email Verifikasi</x-ui.button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-ui.button type="submit" variant="secondary" :full="true">Keluar</x-ui.button>
        </form>
    </div>
@endsection
