@extends('layouts.public')

@section('title', 'Struktur Pengurus — ' . $padukuhan->nama_padukuhan)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('welcome')],
        ['label' => 'Profil Padukuhan', 'url' => route('padukuhan.profil')],
        ['label' => 'Struktur Pengurus'],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">TATA KELOLA LINGKUNGAN</p>
            <h1>Struktur Pengurus {{ $padukuhan->nama_padukuhan }}</h1>
            <p class="muted-text">Susunan pengurus resmi dan koordinator wilayah yang melayani warga {{ $padukuhan->nama_padukuhan }}.</p>
        </div>
    </div>

    @php
        $roster = is_array($padukuhan->struktur_pengurus) ? array_values($padukuhan->struktur_pengurus) : [];
        $dukuh = $roster[0] ?? null;
        $coreOfficers = array_slice($roster, 1, 3);
        $rtRoster = array_slice($roster, 4);
    @endphp

    @if (count($roster) === 0)
        <x-ui.empty-state
            icon="users"
            title="Daftar pengurus belum tersedia"
            description="Informasi susunan pengurus Padukuhan Mancokuto akan segera ditampilkan pada halaman ini."
        >
            <x-ui.button variant="secondary" :href="route('padukuhan.kontak')">Hubungi Sekretariat</x-ui.button>
        </x-ui.empty-state>
    @else
        @if ($dukuh)
            <section class="dukuh-banner" aria-label="Kepala Padukuhan">
                <img
                    src="{{ asset('images/mancokuto-emblem.png') }}"
                    alt="Lambang {{ $padukuhan->nama_padukuhan }}"
                    class="dukuh-banner__emblem"
                    width="44"
                    height="55"
                >
                <div>
                    <div class="dukuh-banner__role">{{ $dukuh['jabatan'] ?? 'Dukuh' }}</div>
                    <h2>{{ $dukuh['nama'] ?? 'Belum ditentukan' }}</h2>
                    @if (! empty($dukuh['bidang']))
                        <p class="dukuh-banner__desc">{{ $dukuh['bidang'] }}</p>
                    @endif
                </div>
            </section>
        @endif

        @if (count($coreOfficers) > 0)
            <div class="grid-three" style="margin-bottom: 32px;">
                @foreach ($coreOfficers as $officer)
                    <div class="surface-panel" style="padding: 20px;">
                        <p class="eyebrow">{{ $officer['jabatan'] ?? 'Pengurus' }}</p>
                        <h3 style="margin-top: 6px;">{{ $officer['nama'] ?? 'Belum ditentukan' }}</h3>
                        @if (! empty($officer['bidang']))
                            <p class="muted-text" style="margin-top: 6px; font-size: 0.86rem;">{{ $officer['bidang'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if (count($rtRoster) > 0)
            <h2 style="font-size: 1.35rem; margin-bottom: 14px;">Ketua Rukun Tetangga (RT) &amp; Lembaga Kemasyarakatan</h2>
            <div class="editorial-list">
                @foreach ($rtRoster as $member)
                    <div class="editorial-row" style="padding: 16px 0;">
                        <div class="editorial-row__main">
                            <div style="font-weight: 700; color: var(--color-navy);">{{ $member['jabatan'] ?? 'Pengurus' }}</div>
                            @if (! empty($member['bidang']))
                                <div class="muted-text" style="font-size: 0.84rem;">{{ $member['bidang'] }}</div>
                            @endif
                        </div>
                        <div style="font-weight: 600; color: var(--color-ink);">{{ $member['nama'] ?? 'Belum ditentukan' }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
@endsection
