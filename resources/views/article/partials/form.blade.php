<div class="form-stack">
    <x-ui.input-field
        name="title"
        label="Judul Artikel"
        :value="$article->title ?? ''"
        maxlength="255"
        required
    />

    <div class="form-grid-2">
        <x-ui.input-field
            name="author"
            label="Nama Penulis"
            :value="$article->author ?? auth()->user()?->name"
            maxlength="255"
            required
        />

        <x-ui.input-field
            name="date_published"
            label="Tanggal Terbit"
            type="date"
            :value="isset($article) && $article->date_published ? $article->date_published->format('Y-m-d') : now('Asia/Jakarta')->format('Y-m-d')"
            required
        />
    </div>

    <x-ui.textarea-field
        name="content"
        label="Isi Artikel"
        :value="$article->content ?? ''"
        rows="9"
        hint="Tuliskan informasi dengan bahasa Indonesia yang jelas dan mudah dipahami warga."
        required
    />
</div>
