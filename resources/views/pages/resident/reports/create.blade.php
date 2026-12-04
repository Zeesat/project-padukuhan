@extends('layouts.resident')

@section('title', 'Buat Laporan Baru — ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Laporan', 'url' => route('reports.index')],
            ['label' => 'Buat Laporan Baru'],
        ]" />

        <div class="surface-panel">
            <p class="eyebrow">FORMULIR LAPORAN WARGA</p>
            <h1 style="margin-top: 4px;">Sampaikan Laporan Lingkungan</h1>
            <p class="muted-text" style="margin-top: 6px; margin-bottom: 16px;">
                Lengkapi informasi dengan jelas agar pengurus dapat segera meninjau dan menindaklanjuti laporan Anda.
            </p>

            <div style="margin-bottom: 20px;">
                <x-ui.status-indicator
                    tone="info"
                    label="Keamanan &amp; Privasi Lampiran"
                    description="Berkas bukti (JPG, PNG, atau PDF maks. 2 MB per berkas, hingga 3 berkas) disimpan pada penyimpanan privat yang hanya dapat diunduh oleh Anda dan pengurus berwenang."
                    :block="true"
                />
            </div>

            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="form-stack">
                @csrf

                <div class="form-grid-2">
                    <x-ui.select-field name="category" label="Kategori Laporan" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach (array_keys($categories) as $category)
                            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </x-ui.select-field>

                    <x-ui.input-field
                        name="location"
                        label="Lokasi / Konteks RT"
                        placeholder="Contoh: Gang Melati RT 02 / dekat pos ronda"
                        maxlength="255"
                        required
                    />
                </div>

                <x-ui.input-field
                    name="title"
                    label="Judul Singkat Laporan"
                    placeholder="Contoh: Lampu penerangan jalan RT 03 padam sejak dua hari lalu"
                    maxlength="255"
                    required
                />

                <x-ui.textarea-field
                    name="description"
                    label="Uraian Lengkap"
                    rows="6"
                    placeholder="Jelaskan kronologi, kondisi lapangan, atau usulan tindak lanjut yang diharapkan..."
                    required
                />

                <div class="field">
                    <label for="attachments" class="field__label">Lampiran Pendukung (Opsional)</label>
                    <input
                        id="attachments"
                        type="file"
                        name="attachments[]"
                        multiple
                        accept=".jpg,.jpeg,.png,.pdf"
                        class="field__control"
                    >
                    <p class="field__hint">Maksimal 3 berkas (JPG, JPEG, PNG, atau PDF), masing-masing maksimal 2 MB.</p>
                    @error('attachments')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                    @error('attachments.*')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <x-ui.button type="submit" variant="primary">Kirim Laporan</x-ui.button>
                    <x-ui.button variant="secondary" :href="route('reports.index')">Batal</x-ui.button>
                </div>
            </form>
        </div>
    </div>
@endsection
