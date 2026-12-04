@extends('layouts.public')

@section('title', 'Warta Padukuhan — ' . config('padukuhan.name'))
@section('meta_description', 'Daftar warta, berita lingkungan, dan pengumuman resmi Padukuhan Mancokuto.')

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('welcome')],
        ['label' => 'Warta'],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <h1>Warta Padukuhan Mancokuto</h1>
            <p class="muted-text">Pengumuman resmi, liputan kegiatan, dan informasi lingkungan dari pengurus serta kontributor warga.</p>
        </div>

        @auth
            <div class="page-header__actions">
                <x-ui.button variant="primary" :href="route('article.create')">
                    <x-ui.icon name="plus" :size="16" />
                    <span>Tambah Artikel</span>
                </x-ui.button>
            </div>
        @endauth
    </div>

    @if ($errors->any())
        <div style="margin-bottom: 16px;">
            <x-ui.status-indicator
                tone="danger"
                label="Parameter pencarian tidak valid"
                :description="$errors->first()"
                :block="true"
                role="alert"
            />
        </div>
    @endif

    @yield('search-summary')

    <x-ui.search-bar
        :action="route('article.search')"
        :search="$search"
        placeholder="Judul artikel atau nama penulis..."
        :reset-url="($search !== '' || ($author !== '' && $author !== 'Semua Penulis')) ? route('article.index') : null"
    >
        <div class="field" style="min-width: 240px;">
            <label for="author-filter" class="field__label">Penulis</label>
            <select id="author-filter" name="author" class="field__control">
                <option value="Semua Penulis" @selected($author === '' || $author === 'Semua Penulis')>Semua Penulis</option>
                @foreach ($penulis_list as $penulis)
                    <option value="{{ $penulis }}" @selected($author === $penulis)>{{ $penulis }}</option>
                @endforeach
            </select>
        </div>
    </x-ui.search-bar>

    @if ($data_article->isEmpty())
        @if ($data_article->total() > 0)
            <x-ui.empty-state
                icon="newspaper"
                title="Halaman ini tidak memiliki artikel."
                description="Nomor halaman yang Anda buka melebihi jumlah halaman yang tersedia."
            >
                <x-ui.button variant="secondary" :href="route('article.index')">Kembali ke Halaman Pertama</x-ui.button>
            </x-ui.empty-state>
        @elseif ($search !== '' || ($author !== '' && $author !== 'Semua Penulis'))
            <x-ui.empty-state
                icon="search"
                title="Data tidak ditemukan!"
                description="Tidak ada artikel yang sesuai dengan kriteria pencarian Anda."
            >
                <a href="{{ route('article.index') }}" class="btn btn--secondary">tampilkan semua artikel</a>
            </x-ui.empty-state>
        @else
            <x-ui.empty-state
                icon="newspaper"
                title="Belum ada artikel Padukuhan."
                description="Artikel dan pengumuman warga yang diterbitkan akan tampil di sini."
            >
                @auth
                    <x-ui.button variant="primary" :href="route('article.create')">Tambah Artikel Pertama</x-ui.button>
                @endauth
            </x-ui.empty-state>
        @endif
    @else
        <div class="editorial-list">
            @foreach ($data_article as $article)
                <article class="editorial-row">
                    @if ($loop->first && $data_article->currentPage() === 1 && $search === '')
                        <a href="{{ route('article.show', $article->artikel_seo) }}" style="flex-shrink: 0;">
                            <img
                                src="{{ asset('images/warta-thumb.png') }}"
                                alt="{{ $article->title }}"
                                class="editorial-row__thumb editorial-row__thumb--warta"
                            >
                        </a>
                    @endif

                    <div class="editorial-row__main">
                        <div class="meta-line">
                            <span>{{ $article->date_published->format('d/m/Y') }}</span>
                            <span class="meta-sep">&middot;</span>
                            <span>{{ $article->author }}</span>
                            <span class="meta-sep">&middot;</span>
                            <span>{{ number_format($article->jumlah_dibaca, 0, ',', '.') }} kali dibaca</span>
                        </div>

                        <h2 class="editorial-row__title">
                            <a href="{{ route('article.show', $article->artikel_seo) }}">{{ $article->title }}</a>
                        </h2>

                        <p class="editorial-row__excerpt">
                            {{ \Illuminate\Support\Str::limit($article->content, 195) }}
                        </p>

                        <div style="padding-top: 4px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                            <a href="{{ route('article.show', $article->artikel_seo) }}" class="section-link">
                                <span>Baca selengkapnya</span>
                                <x-ui.icon name="arrow-right" :size="15" />
                            </a>

                            @can('update', $article)
                                <x-ui.button variant="tertiary" size="sm" :href="route('article.edit', $article)">
                                    Ubah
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
                                    <x-ui.button type="submit" variant="danger-outline" size="sm">Hapus</x-ui.button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <x-ui.pagination :paginator="$data_article" />
    @endif

    <section class="readership-strip" aria-label="Ringkasan Pembacaan Warta">
        <span class="readership-strip__caption">Ringkasan Pembacaan Warta:</span>
        <span class="readership-strip__item">Total Artikel: <strong>{{ number_format($total_buku, 0, ',', '.') }}</strong></span>
        <span class="readership-strip__item">Total Pembaca: <strong>{{ number_format($total_dibaca, 0, ',', '.') }} kali</strong></span>
        <span class="readership-strip__item">Pembaca Tertinggi: <strong>{{ number_format($dibaca_tertinggi, 0, ',', '.') }}</strong></span>
        <span class="readership-strip__item">Pembaca Terendah: <strong>{{ number_format($dibaca_terendah, 0, ',', '.') }}</strong></span>
    </section>
@endsection
