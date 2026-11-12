<div class="mb-3">
    <label for="nama_kegiatan" class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
    <input type="text" name="nama_kegiatan" id="nama_kegiatan"
           class="form-control @error('nama_kegiatan') is-invalid @enderror"
           value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan ?? '') }}"
           placeholder="Contoh: Kerja Bakti Bersih Selokan RT 02" required>
    @error('nama_kegiatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="jenis_kegiatan" class="form-label">Jenis Kegiatan <span class="text-danger">*</span></label>
        @php
            $selectedJenis = old('jenis_kegiatan', $kegiatan->jenis_kegiatan ?? '');
            $opsiJenis = [
                'Gotong Royong',
                'Sosial & Kemasyarakatan',
                'Keagamaan',
                'Kesehatan & Posyandu',
                'Kepemudaan & Olahraga',
                'Musyawarah Warga'
            ];
        @endphp
        <select name="jenis_kegiatan" id="jenis_kegiatan"
                class="form-select @error('jenis_kegiatan') is-invalid @enderror" required>
            <option value="">-- Pilih Jenis Kegiatan --</option>
            @foreach ($opsiJenis as $opsi)
                <option value="{{ $opsi }}" {{ $selectedJenis === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
            @endforeach
        </select>
        @error('jenis_kegiatan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="lokasi" class="form-label">Lokasi Kegiatan <span class="text-danger">*</span></label>
        <input type="text" name="lokasi" id="lokasi"
               class="form-control @error('lokasi') is-invalid @enderror"
               value="{{ old('lokasi', $kegiatan->lokasi ?? '') }}"
               placeholder="Contoh: Balai Pertemuan RT 02" required>
        @error('lokasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="penyelenggara" class="form-label">Penyelenggara / Penanggung Jawab <span class="text-danger">*</span></label>
        <input type="text" name="penyelenggara" id="penyelenggara"
               class="form-control @error('penyelenggara') is-invalid @enderror"
               value="{{ old('penyelenggara', $kegiatan->penyelenggara ?? '') }}"
               placeholder="Contoh: Karang Taruna / Pengurus RT" required>
        @error('penyelenggara')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tanggal_kegiatan" class="form-label">Tanggal Pelaksanaan</label>
        <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan"
               class="form-control @error('tanggal_kegiatan') is-invalid @enderror"
               value="{{ old('tanggal_kegiatan', isset($kegiatan) && $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('Y-m-d') : '') }}">
        @error('tanggal_kegiatan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="anggaran" class="form-label">Estimasi Anggaran (Rp)</label>
        <input type="number" name="anggaran" id="anggaran" min="0" step="1000"
               class="form-control @error('anggaran') is-invalid @enderror"
               value="{{ old('anggaran', $kegiatan->anggaran ?? '') }}"
               placeholder="Contoh: 500000">
        @error('anggaran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="foto" class="form-label">Foto / Poster / Banner Kegiatan</label>
        @if(isset($kegiatan) && $kegiatan->foto)
            <div class="mb-2">
                <span class="d-block small text-muted mb-1">Foto saat ini:</span>
                <img src="{{ asset('storage/' . $kegiatan->foto) }}" alt="{{ $kegiatan->nama_kegiatan }}"
                     class="img-thumbnail" style="max-height: 120px; object-fit: cover;">
            </div>
        @endif
        <input type="file" name="foto" id="foto"
               class="form-control @error('foto') is-invalid @enderror"
               accept="image/jpeg,image/png,image/jpg">
        <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG (Maksimal 2MB).</small>
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi Rincian Kegiatan <span class="text-danger">*</span></label>
    <textarea name="deskripsi" id="deskripsi" rows="5"
              class="form-control @error('deskripsi') is-invalid @enderror"
              placeholder="Tuliskan tujuan, susunan acara, atau perlengkapan yang perlu dibawa warga..." required>{{ old('deskripsi', $kegiatan->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        {{ isset($kegiatan) ? 'Simpan Perubahan' : 'Simpan Kegiatan' }}
    </button>
    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Batal / Kembali</a>
</div>
