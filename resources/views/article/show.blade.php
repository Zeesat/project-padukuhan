@extends('layouts.public')

@section('title', $article->title . ' — ' . config('padukuhan.name'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->content), 155))
@section('meta_keywords', 'padukuhan, artikel warga, ' . \Illuminate\Support\Str::lower($article->title) . ', ' . \Illuminate\Support\Str::lower($article->author))
@section('canonical_url', route('article.show', $article->artikel_seo))
@section('og_type', 'article')

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Warta', 'url' => route('article.index')],
            ['label' => $article->title],
        ]" />

        <article>
            <header style="padding-bottom: 20px; border-bottom: 1px solid var(--color-border);">
                <p class="eyebrow">WARTA PADUKUHAN MANCOKUTO</p>
                <h1 style="margin-top: 10px; font-size: clamp(1.75rem, 2.8vw, 2.25rem);">{{ $article->title }}</h1>

                <div class="meta-line" style="margin-top: 14px;">
                    <span style="display: inline-flex; align-items: center; gap: 6px;">
                        <x-ui.icon name="user" :size="15" />
                        <span>Penulis: <strong>{{ $article->author }}</strong></span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 6px;">
                        <x-ui.icon name="calendar-days" :size="15" />
                        <span>Tanggal Terbit: {{ $article->date_published->format('d/m/Y') }}</span>
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 6px;">
                        <x-ui.icon name="eye" :size="15" />
                        <span>{{ number_format($article->jumlah_dibaca, 0, ',', '.') }} kali dibaca</span>
                    </span>
                </div>
            </header>

            <div style="margin-top: 24px; white-space: pre-line; line-height: 1.85; font-size: 1rem; color: var(--color-ink);">
                {{ $article->content }}
            </div>

            <div class="form-actions" style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--color-border); justify-content: space-between;">
                <x-ui.button variant="secondary" :href="route('article.index')">
                    <x-ui.icon name="arrow-left" :size="16" />
                    <span>Kembali ke Daftar Warta</span>
                </x-ui.button>

                <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                    @can('update', $article)
                        <x-ui.button variant="secondary" :href="route('article.edit', $article)">
                            Ubah Artikel
                        </x-ui.button>
                    @endcan
                    @can('delete', $article)
                        <form
                            action="{{ route('article.destroy', $article->id_article) }}"
                            method="POST"
                            data-confirm="Hapus artikel ini? Tindakan ini tidak dapat dibatalkan."
                            data-confirm-title="Hapus Artikel"
                            style="margin: 0;"
                        >
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="danger-outline">Hapus</x-ui.button>
                        </form>
                    @endcan
                    <span class="subtle-text" style="font-size: 0.78rem;">
                        Tautan tetap: /artikel/{{ $article->artikel_seo }}
                    </span>
                </div>
            </div>
        </article>
    </div>
@endsection
