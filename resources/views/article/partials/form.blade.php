@include('article.partials.errors')
<p class="hint">Semua kolom wajib diisi.</p>
@foreach (['title' => 'Judul artikel', 'author' => 'Nama penulis'] as $field => $label)
    <div class="field">
        <label for="{{ $field }}">{{ $label }}</label>
        <input id="{{ $field }}" name="{{ $field }}" type="text" maxlength="255" required
            value="{{ old($field, isset($article) ? $article->$field : '') }}"
            @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
        @error($field)<p class="field-error" id="{{ $field }}-error">{{ $message }}</p>@enderror
    </div>
@endforeach
<div class="field">
    <label for="date_published">Tanggal terbit</label>
    <input id="date_published" name="date_published" type="date" required
        value="{{ old('date_published', isset($article) ? $article->date_published->format('Y-m-d') : now()->format('Y-m-d')) }}"
        @error('date_published') aria-invalid="true" aria-describedby="date-error" @enderror>
    @error('date_published')<p class="field-error" id="date-error">{{ $message }}</p>@enderror
</div>
<div class="field">
    <label for="content">Isi artikel</label>
    <textarea id="content" name="content" rows="6" maxlength="10000" required
        @error('content') aria-invalid="true" aria-describedby="content-error" @enderror>{{ old('content', isset($article) ? $article->content : '') }}</textarea>
    @error('content')<p class="field-error" id="content-error">{{ $message }}</p>@enderror
</div>
<div class="form-actions">
    <button class="btn-submit" type="submit">{{ isset($article) ? 'Simpan Perubahan' : 'Simpan Artikel' }}</button>
    <a href="{{ route('article.index') }}" class="btn-reset">Kembali</a>
</div>
