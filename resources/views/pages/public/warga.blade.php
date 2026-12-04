@extends('layouts.public')

@section('title', 'Data Warga (Agregat) — ' . $padukuhan->nama_padukuhan)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('welcome')],
        ['label' => 'Profil Padukuhan', 'url' => route('padukuhan.profil')],
        ['label' => 'Data Warga (Agregat)'],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">STATISTIK AGREGAT</p>
            <h1>Data Warga {{ $padukuhan->nama_padukuhan }}</h1>
            <p class="muted-text">Menampilkan angka ringkasan agregat wilayah saja. Data pribadi warga tidak pernah dipublikasikan secara terbuka.</p>
        </div>
    </div>

    <div style="margin-bottom: 20px;">
        <x-ui.status-indicator
            tone="info"
            label="Perlindungan Privasi Data"
            description="Halaman ini hanya memuat jumlah agregat RT dan kependudukan sesuai kebijakan privasi Padukuhan."
            :block="true"
        />
    </div>

    <div class="grid-two" style="margin-bottom: 24px;">
        <div class="surface-panel">
            <div class="stat-strip__label">Total Rukun Tetangga (RT)</div>
            <div class="stat-strip__value" style="font-size: 2rem;">
                {{ number_format($padukuhan->jumlah_rt, 0, ',', '.') }} RT
            </div>
        </div>
        <div class="surface-panel">
            <div class="stat-strip__label">Total Warga Tercatat (Agregat)</div>
            <div class="stat-strip__value" style="font-size: 2rem;">
                {{ number_format($padukuhan->jumlah_warga, 0, ',', '.') }} Jiwa
            </div>
        </div>
    </div>

    @php
        $rtList = is_array($padukuhan->rincian_rt) ? $padukuhan->rincian_rt : [];
    @endphp

    @if (count($rtList) > 0)
        <div class="table-wrap">
            <table class="civic-table">
                <thead>
                    <tr>
                        <th scope="col">Wilayah RT</th>
                        <th scope="col">Jumlah Kepala Keluarga (KK)</th>
                        <th scope="col">Jumlah Warga (Jiwa)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rtList as $rt)
                        <tr>
                            <td style="font-weight: 600;">{{ $rt['nama_rt'] ?? '-' }}</td>
                            <td>{{ isset($rt['jumlah_kk']) ? number_format((int) $rt['jumlah_kk'], 0, ',', '.') : '-' }}</td>
                            <td>{{ isset($rt['jumlah_warga']) ? number_format((int) $rt['jumlah_warga'], 0, ',', '.') : '-' }}</td>
                        </tr>
                    @endforeach
                    <tr style="background: var(--color-primary-tint); font-weight: 700;">
                        <td style="color: var(--color-navy);">Total {{ $padukuhan->nama_padukuhan }}</td>
                        <td style="color: var(--color-navy);">{{ number_format(collect($rtList)->sum(fn ($rt) => (int) ($rt['jumlah_kk'] ?? 0)), 0, ',', '.') }} KK</td>
                        <td style="color: var(--color-navy);">{{ number_format($padukuhan->jumlah_warga, 0, ',', '.') }} Jiwa</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <x-ui.empty-state
            icon="users"
            title="Rekapitulasi per RT belum tersedia"
            description="Data agregat jumlah KK dan warga per RT akan ditampilkan di sini segera setelah dipublikasikan."
        />
    @endif
@endsection
