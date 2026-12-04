@extends('layouts.public')

@section('title', 'Profil Padukuhan — ' . $padukuhan->nama_padukuhan)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('welcome')],
        ['label' => 'Profil Padukuhan'],
    ]" />

    <section class="profil-banner">
        <img
            src="{{ asset('images/mancokuto-emblem.png') }}"
            alt="Lambang {{ $padukuhan->nama_padukuhan }}"
            class="profil-banner__emblem"
            width="96"
            height="120"
        >
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <p class="eyebrow">INFORMASI WILAYAH</p>
            <h1>Profil {{ $padukuhan->nama_padukuhan }}</h1>
            <p class="muted-text" style="max-width: 720px;">
                {{ $padukuhan->ringkasan ?: 'Padukuhan Mancokuto menghimpun informasi lingkungan, agenda kegiatan warga, survei partisipatif, dan layanan pelaporan dalam satu portal resmi.' }}
            </p>
        </div>
    </section>

    <div class="grid-three" style="margin-bottom: 32px;">
        <div class="surface-panel" style="padding: 22px;">
            <div class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Jumlah Rukun Tetangga</div>
            <div style="margin-top: 6px; font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; color: var(--color-navy);">
                {{ number_format($padukuhan->jumlah_rt, 0, ',', '.') }} RT
            </div>
        </div>
        <div class="surface-panel" style="padding: 22px;">
            <div class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Jumlah Warga (Agregat)</div>
            <div style="margin-top: 6px; font-family: var(--font-display); font-size: 1.6rem; font-weight: 700; color: var(--color-navy);">
                {{ number_format($padukuhan->jumlah_warga, 0, ',', '.') }} Jiwa
            </div>
        </div>
        <div class="surface-panel" style="padding: 22px;">
            <div class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Jam Layanan Sekretariat</div>
            <div style="margin-top: 6px; font-size: 0.95rem; font-weight: 600; color: var(--color-navy);">
                {{ $padukuhan->jam_layanan ?: config('padukuhan.secretariat.service_hours') }}
            </div>
        </div>
    </div>

    <div class="split-content" style="gap: 36px;">
        <div style="display: flex; flex-direction: column; gap: 22px;">
            <div>
                <h2>Gambaran Umum</h2>
                <p style="margin-top: 10px; white-space: pre-line; color: var(--color-ink);">
                    {{ $padukuhan->ringkasan ?: 'Padukuhan Mancokuto menghimpun informasi lingkungan, agenda kegiatan warga, survei partisipatif, dan layanan pelaporan dalam satu portal resmi.' }}
                </p>
            </div>

            <hr class="divider" style="margin: 4px 0;">

            <div>
                <h2>Sejarah &amp; Nilai Kebersamaan</h2>
                <p class="muted-text" style="margin-top: 10px; white-space: pre-line;">
                    {{ $padukuhan->sejarah ?: 'Padukuhan Mancokuto tumbuh dari tradisi gotong royong dan musyawarah warga lintas RT untuk mewujudkan lingkungan yang rukun, tertib, dan transparan.' }}
                </p>
            </div>
        </div>

        <aside class="surface-alt" style="padding: 24px; display: flex; flex-direction: column; gap: 14px;">
            <h2 style="font-size: 1.125rem;">Informasi Terkait</h2>
            <a href="{{ route('padukuhan.struktur') }}" class="section-link">Struktur Pengurus Padukuhan &rarr;</a>
            <a href="{{ route('padukuhan.warga') }}" class="section-link">Data Agregat Warga &rarr;</a>
            <a href="{{ route('padukuhan.kontak') }}" class="section-link">Kontak &amp; Sekretariat &rarr;</a>
        </aside>
    </div>
@endsection
