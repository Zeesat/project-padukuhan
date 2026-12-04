@extends('layouts.admin')

@section('title', 'Pengaturan Padukuhan & Siaran Pengumuman')

@section('content')
    @php
        $strukturLines = collect($padukuhan->struktur_pengurus ?? [])
            ->map(fn ($item): string => implode(' | ', array_filter([$item['jabatan'] ?? '', $item['nama'] ?? '', $item['bidang'] ?? ''], fn ($v) => $v !== '')))
            ->implode("\n");

        $rtLines = collect($padukuhan->rincian_rt ?? [])
            ->map(fn ($item): string => ($item['nama_rt'] ?? 'RT') . ' | ' . ($item['jumlah_kk'] ?? 0) . ' | ' . ($item['jumlah_warga'] ?? 0))
            ->implode("\n");
    @endphp

    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">ADMINISTRASI WILAYAH</p>
            <h1>Pengaturan Padukuhan &amp; Siaran Warga</h1>
            <p class="muted-text">Perbarui profil resmi, data kependudukan agregat, dan kirim pengumuman massal melalui antrean latar belakang.</p>
        </div>
    </div>

    <div class="split-content">
        <section class="surface-panel">
            <h2 style="font-size: 1.15rem; margin-bottom: 14px;">Profil &amp; Data Agregat Padukuhan</h2>

            <form action="{{ route('admin.padukuhan.update') }}" method="POST" class="form-stack">
                @csrf
                @method('PUT')

                <x-ui.input-field name="nama_padukuhan" label="Nama Padukuhan" :value="$padukuhan->nama_padukuhan" required />
                <x-ui.textarea-field name="ringkasan" label="Ringkasan Profil" :value="$padukuhan->ringkasan" rows="3" />
                <x-ui.textarea-field name="sejarah" label="Sejarah Singkat (Opsional)" :value="$padukuhan->sejarah" rows="3" />

                <div class="form-grid-2">
                    <x-ui.input-field name="jumlah_rt" label="Jumlah RT" type="number" min="0" :value="$padukuhan->jumlah_rt" required />
                    <x-ui.input-field name="jumlah_warga" label="Jumlah Warga (Agregat)" type="number" min="0" :value="$padukuhan->jumlah_warga" required />
                </div>

                <div class="form-grid-2">
                    <x-ui.input-field name="alamat_sekretariat" label="Alamat Balai / Sekretariat" :value="$padukuhan->alamat_sekretariat" />
                    <x-ui.input-field name="jam_layanan" label="Jam Layanan Sekretariat" :value="$padukuhan->jam_layanan" />
                </div>

                <div class="form-grid-2">
                    <x-ui.input-field name="email_kontak" label="Email Resmi" type="email" :value="$padukuhan->email_kontak" />
                    <x-ui.input-field name="telepon_kontak" label="Telepon / Kontak Resmi" :value="$padukuhan->telepon_kontak" />
                </div>

                <x-ui.textarea-field
                    name="struktur_text"
                    label="Struktur Pengurus (format: Jabatan | Nama | Bidang, satu per baris)"
                    :value="$strukturLines"
                    rows="4"
                    hint="Contoh: Dukuh | Nama Dukuh | Pimpinan Padukuhan"
                />

                <x-ui.textarea-field
                    name="rincian_rt_text"
                    label="Rekapitulasi Agregat per RT (format: Nama RT | Jumlah KK | Jumlah Warga)"
                    :value="$rtLines"
                    rows="4"
                    hint="Contoh: RT 01 | 42 | 135 (hanya angka agregat, jangan masukkan data pribadi warga)."
                />

                <div class="form-actions">
                    <x-ui.button type="submit" variant="primary">Simpan Data Padukuhan</x-ui.button>
                </div>
            </form>
        </section>

        <aside class="surface-panel">
            <p class="eyebrow">SIARAN TERANTRE</p>
            <h2 style="font-size: 1.15rem; margin-top: 4px; margin-bottom: 8px;">Kirim Pengumuman Warga</h2>
            <x-ui.status-indicator
                tone="info"
                label="Pengiriman Terantre (Broadcasts)"
                description="Pengumuman diproses bertahap dalam antrean latar belakang sesuai preferensi email masing-masing warga."
                :block="true"
            />

            <form action="{{ route('admin.broadcasts.store') }}" method="POST" class="form-stack" style="margin-top: 12px;">
                @csrf

                <x-ui.input-field name="title" label="Judul Pengumuman" maxlength="180" required />
                <x-ui.textarea-field name="message" label="Isi Pengumuman" rows="5" required />
                <x-ui.input-field
                    name="action_url"
                    label="Tautan Internal Tujuan (Opsional)"
                    value="/home"
                    hint="Harus berupa jalur internal, misalnya /article atau /kegiatan."
                />

                <x-ui.button type="submit" variant="primary" :full="true">Kirim Siaran Pengumuman</x-ui.button>
            </form>
        </aside>
    </div>
@endsection
