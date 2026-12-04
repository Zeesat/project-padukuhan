@php
    $categories = config('padukuhan.kegiatan_categories', []);
    $selectedCategory = old('jenis_kegiatan', $kegiatan->jenis_kegiatan ?? '');
    if ($selectedCategory !== '' && ! in_array($selectedCategory, $categories, true)) {
        $categories[] = $selectedCategory;
    }
@endphp

<div class="form-stack">
    <x-ui.input-field
        name="nama_kegiatan"
        label="Nama Kegiatan"
        :value="$kegiatan->nama_kegiatan ?? ''"
        maxlength="255"
        required
    />

    <div class="form-grid-2">
        <x-ui.select-field name="jenis_kegiatan" label="Jenis Kegiatan" required>
            <option value="">-- Pilih Jenis Kegiatan --</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
            @endforeach
        </x-ui.select-field>

        <x-ui.input-field
            name="tanggal_kegiatan"
            label="Tanggal Pelaksanaan"
            type="date"
            :value="isset($kegiatan) && $kegiatan->tanggal_kegiatan ? $kegiatan->tanggal_kegiatan->format('Y-m-d') : ''"
        />
    </div>

    <div class="form-grid-2">
        <x-ui.input-field
            name="lokasi"
            label="Lokasi Kegiatan"
            :value="$kegiatan->lokasi ?? ''"
            maxlength="255"
            required
        />

        <x-ui.input-field
            name="penyelenggara"
            label="Penyelenggara"
            :value="$kegiatan->penyelenggara ?? ''"
            maxlength="255"
            required
        />
    </div>

    <div class="form-grid-2">
        <x-ui.input-field
            name="anggaran"
            label="Estimasi Anggaran (Rp)"
            type="number"
            min="0"
            :value="$kegiatan->anggaran ?? ''"
            hint="Masukkan angka tanpa titik/koma, kosongkan jika swadaya."
        />

        <div class="field" style="justify-content: flex-end;">
            <input type="hidden" name="is_budget_public" value="0">
            <label class="checkbox-inline" for="is_budget_public" style="min-height: 44px;">
                <input
                    id="is_budget_public"
                    type="checkbox"
                    name="is_budget_public"
                    value="1"
                    @checked(old('is_budget_public', $kegiatan->is_budget_public ?? true))
                >
                <span>Tampilkan estimasi anggaran secara publik</span>
            </label>
        </div>
    </div>

    <x-ui.textarea-field
        name="deskripsi"
        label="Deskripsi Kegiatan"
        :value="$kegiatan->deskripsi ?? ''"
        rows="6"
        required
    />

    <x-ui.input-field
        name="foto"
        label="Foto / Poster Kegiatan (Opsional)"
        type="file"
        accept=".jpg,.jpeg,.png"
        hint="Format JPG atau PNG, maksimal ukuran berkas 2 MB."
    />

    @if (isset($kegiatan) && $kegiatan->foto)
        <div>
            <p class="field__hint" style="margin-bottom: 6px;">Foto tersimpan saat ini:</p>
            <img
                src="{{ asset('storage/' . $kegiatan->foto) }}"
                alt="{{ $kegiatan->nama_kegiatan }}"
                style="max-width: 240px; border-radius: var(--radius-sm); border: 1px solid var(--color-border);"
            >
        </div>
    @endif
</div>
