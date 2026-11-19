@extends('layouts.article')

@section('title', $article->title . ' - Website Padukuhan')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->content), 155))
@section('meta_keywords', 'padukuhan, artikel warga, ' . \Illuminate\Support\Str::lower($article->title) . ', ' . \Illuminate\Support\Str::lower($article->author))
@section('canonical_url', route('article.show', $article->artikel_seo))

@section('content')
    <div class="mb-3">
        <a href="{{ route('article.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar Artikel</a>
    </div>

    <article class="article-card">
        <p class="eyebrow mb-2">WARTA PADUKUHAN</p>
        <h1 class="h2 mb-3">{{ $article->title }}</h1>

        <div class="article-meta mb-3">
            <strong>Penulis:</strong> {{ $article->author }} &bull;
            <strong>Tanggal Terbit:</strong> {{ $article->date_published->format('d/m/Y') }}
            <span class="article-views">{{ number_format($article->jumlah_dibaca, 0, ',', '.') }} kali dibaca</span>
        </div>

        <p class="small text-muted mb-4">
            Tautan SEO: <code>{{ route('article.show', $article->artikel_seo) }}</code>
        </p>

        <div class="article-content" style="white-space: pre-line; line-height: 1.8;">
            {{ $article->content }}
        </div>

        @auth
            <div class="article-actions mt-4">
                <a href="{{ route('article.edit', $article) }}" class="btn-edit">Ubah Artikel</a>
                <form action="{{ route('article.destroy', $article->id_article) }}" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus artikel ini? Tindakan ini tidak dapat dibatalkan.')" type="submit" class="btn-delete">Hapus</button>
                </form>
            </div>
        @endauth
    </article>
@endsection
