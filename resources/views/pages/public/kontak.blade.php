@extends('layouts.public')

@section('title', 'Kontak & Sekretariat — ' . $padukuhan->nama_padukuhan)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('welcome')],
        ['label' => 'Kontak & Sekretariat'],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">SEKRETARIAT PADUKUHAN</p>
            <h1>Kontak &amp; Layanan Sekretariat</h1>
            <p class="muted-text">Informasi alamat balai, jam pelayanan warga, serta kanal pelaporan resmi.</p>
        </div>
    </div>

    <div class="grid-two">
        <div class="surface-panel" style="display: flex; flex-direction: column; gap: 16px;">
            <h2>Informasi Sekretariat</h2>
            <div>
                <div class="subtle-text" style="font-size: 0.78rem; font-weight: 600; text-transform: uppercase;">Alamat Balai Padukuhan</div>
                <p style="margin-top: 4px;">{{ $padukuhan->alamat_sekretariat ?: config('padukuhan.secretariat.address') }}</p>
            </div>
            <div>
                <div class="subtle-text" style="font-size: 0.78rem; font-weight: 600; text-transform: uppercase;">Jam Layanan</div>
                <p style="margin-top: 4px;">{{ $padukuhan->jam_layanan ?: config('padukuhan.secretariat.service_hours') }}</p>
            </div>
            <div>
                <div class="subtle-text" style="font-size: 0.78rem; font-weight: 600; text-transform: uppercase;">Email Resmi</div>
                <p style="margin-top: 4px;">{{ $padukuhan->email_kontak ?: config('padukuhan.secretariat.email') }}</p>
            </div>
            <div>
                <div class="subtle-text" style="font-size: 0.78rem; font-weight: 600; text-transform: uppercase;">Telepon / Kontak</div>
                <p style="margin-top: 4px;">{{ $padukuhan->telepon_kontak ?: config('padukuhan.secretariat.phone') }}</p>
            </div>
        </div>

        <div class="surface-panel" style="display: flex; flex-direction: column; gap: 14px;">
            <h2>Butuh Menyampaikan Laporan Lingkungan?</h2>
            <p class="muted-text">
                Gunakan modul Laporan Warga agar aduan atau permintaan layanan Anda memperoleh nomor referensi unik dan riwayat tindak lanjut yang jelas.
            </p>
            <x-ui.status-indicator
                tone="success"
                label="Tercatat & Privat"
                description="Hanya Anda dan pengurus berwenang yang dapat melihat isi laporan serta lampiran."
                :block="true"
            />
            <div class="form-actions">
                <x-ui.button variant="primary" :href="Route::has('reports.index') ? route('reports.index') : url('/laporan')">
                    Buka Layanan Laporan
                </x-ui.button>
            </div>
        </div>
    </div>
@endsection
