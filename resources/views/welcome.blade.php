@extends('layouts.public')

@section('title', config('padukuhan.name') . ' — ' . config('padukuhan.tagline'))
@section('meta_description', 'Portal informasi resmi, warta warga, agenda kegiatan, survei partisipatif, dan layanan pelaporan Padukuhan Mancokuto.')

@section('hero')
    <section class="beranda-hero" aria-label="Pengantar Padukuhan Mancokuto">
        <div class="beranda-hero__media" aria-hidden="true">
            <img
                src="{{ asset('images/hero-village.png') }}"
                alt=""
                class="beranda-hero__img"
            >
            <div class="beranda-hero__fade"></div>
        </div>

        <div class="civic-container beranda-hero__inner">
            <div class="beranda-hero__copy">
                <div class="beranda-hero__eyebrow-row">
                    <span class="beranda-hero__gold-bar" aria-hidden="true"></span>
                    <span class="eyebrow">PORTAL RESMI PADUKUHAN MANCOKUTO</span>
                </div>

                <h1 class="beranda-hero__title">Ruang Informasi &amp; Layanan Warga Mancokuto</h1>

                <p class="beranda-hero__subtitle">
                    {{ $padukuhan->ringkasan ?: 'Warta terbaru, agenda kegiatan lingkungan, survei partisipasi warga, serta pengaduan resmi dalam satu portal terpadu.' }}
                </p>

                <div class="beranda-hero__actions">
                    <x-ui.button variant="primary" :href="route('article.index')">
                        <span>Baca artikel</span>
                        <x-ui.icon name="arrow-right" :size="16" />
                    </x-ui.button>
                    <x-ui.button variant="secondary" :href="route('kegiatan.index')">
                        Lihat Kegiatan
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('content')
    @php
        $featuredArticle = $latestArticles->first();
        $secondaryArticles = $latestArticles->slice(1, 2);
    @endphp

    {{-- Latest Warta (padukuhan.pen y94L4C) --}}
    <section class="section-block" aria-labelledby="warta-heading">
        <div class="section-header">
            <h2 id="warta-heading">Warta Terbaru</h2>
            <a href="{{ route('article.index') }}" class="section-link">
                <span>Lihat Semua Warta</span>
                <x-ui.icon name="arrow-right" :size="16" />
            </a>
        </div>

        @if (! $featuredArticle)
            <x-ui.empty-state
                icon="newspaper"
                title="Belum ada warta diterbitkan"
                description="Kabar dan pengumuman resmi Padukuhan akan tampil di sini segera setelah dipublikasikan."
            />
        @else
            <article class="featured-warta">
                <a href="{{ route('article.show', $featuredArticle->artikel_seo) }}">
                    <img
                        src="{{ asset('images/warta-featured.png') }}"
                        alt="{{ $featuredArticle->title }}"
                        class="featured-warta__media"
                    >
                </a>

                <div class="featured-warta__body">
                    <div class="featured-warta__meta">
                        {{ $featuredArticle->date_published->format('d/m/Y') }} &middot; {{ $featuredArticle->author }} &middot; {{ number_format($featuredArticle->jumlah_dibaca, 0, ',', '.') }} kali dibaca
                    </div>
                    <h3 class="featured-warta__title">
                        <a href="{{ route('article.show', $featuredArticle->artikel_seo) }}">{{ $featuredArticle->title }}</a>
                    </h3>
                    <p class="featured-warta__excerpt">
                        {{ \Illuminate\Support\Str::limit($featuredArticle->content, 190) }}
                    </p>
                    <div style="padding-top: 4px;">
                        <a href="{{ route('article.show', $featuredArticle->artikel_seo) }}" class="section-link">
                            <span>Baca Selengkapnya</span>
                            <x-ui.icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                </div>
            </article>

            @if ($secondaryArticles->isNotEmpty())
                <div class="secondary-warta-grid">
                    @foreach ($secondaryArticles as $article)
                        <article class="secondary-warta-item">
                            <div class="featured-warta__meta">
                                {{ $article->date_published->format('d/m/Y') }} &middot; {{ $article->author }}
                            </div>
                            <h3 class="secondary-warta-item__title">
                                <a href="{{ route('article.show', $article->artikel_seo) }}">{{ $article->title }}</a>
                            </h3>
                            <p class="secondary-warta-item__excerpt">
                                {{ \Illuminate\Support\Str::limit($article->content, 130) }}
                            </p>
                        </article>
                    @endforeach
                </div>
            @endif
        @endif
    </section>

    <hr class="section-rule">

    {{-- Upcoming Kegiatan (padukuhan.pen wkCET) --}}
    <section class="section-block" aria-labelledby="kegiatan-heading">
        <div class="section-header">
            <h2 id="kegiatan-heading">Agenda Kegiatan Mendatang</h2>
            <a href="{{ route('kegiatan.index') }}" class="section-link">
                <span>Lihat Semua Kegiatan</span>
                <x-ui.icon name="arrow-right" :size="16" />
            </a>
        </div>

        @if ($upcomingKegiatan->isEmpty())
            <x-ui.empty-state
                icon="calendar-days"
                title="Belum ada jadwal kegiatan mendatang"
                description="Agenda gotong royong, posyandu, maupun musyawarah warga akan ditampilkan di bagian ini."
            />
        @else
            <div class="editorial-list">
                @foreach ($upcomingKegiatan as $kegiatan)
                    <x-ui.kegiatan-row :kegiatan="$kegiatan" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Survey & Laporan Entry Strip (padukuhan.pen hw6qi) --}}
    <section class="entry-strip" aria-label="Layanan partisipasi dan laporan warga">
        <div class="entry-strip__col">
            <div class="entry-strip__kicker">
                <x-ui.icon name="clipboard-check" :size="20" />
                <span>PARTISIPASI WARGA</span>
            </div>
            <h2 class="entry-strip__title">Survey Padukuhan Aktif</h2>
            <p class="entry-strip__desc">
                @if ($activeSurveysCount > 0)
                    Sampaikan aspirasi melalui survei resmi Padukuhan. Saat ini tersedia {{ $activeSurveysCount }} survei aktif untuk partisipasi warga terverifikasi.
                @else
                    Sampaikan aspirasi melalui survei resmi Padukuhan. Pantau jadwal pelaksanaan serta ringkasan hasil agregat survei warga di sini.
                @endif
            </p>
            <div class="entry-strip__actions">
                <x-ui.button variant="secondary" :href="Route::has('surveys.index') ? route('surveys.index') : url('/survey')">
                    Buka Survey Warga
                </x-ui.button>
            </div>
        </div>

        <div class="entry-strip__divider" aria-hidden="true"></div>

        <div class="entry-strip__col">
            <div class="entry-strip__kicker">
                <x-ui.icon name="file-text" :size="20" />
                <span>LAYANAN PENGADUAN RESMI</span>
            </div>
            <h2 class="entry-strip__title">Sampaikan &amp; Lacak Laporan Lingkungan</h2>
            <p class="entry-strip__desc">
                Laporkan kerusakan fasilitas, gangguan penerangan, atau kendala lingkungan secara privat. Setiap laporan tercatat dengan nomor referensi resmi.
            </p>
            <div class="entry-strip__actions">
                <x-ui.button variant="primary" :href="Route::has('reports.create') ? route('reports.create') : url('/laporan/create')">
                    Buat Laporan
                </x-ui.button>
                <x-ui.button variant="secondary" :href="Route::has('reports.index') ? route('reports.index') : url('/laporan')">
                    Lacak Laporan
                </x-ui.button>
            </div>
        </div>
    </section>

    {{-- Compact Padukuhan Profile Section (padukuhan.pen KGNNS) --}}
    <section class="profile-compact" aria-labelledby="profil-heading">
        <div class="profile-compact__left">
            <img
                src="{{ asset('images/mancokuto-emblem.png') }}"
                alt="Lambang {{ $padukuhan->nama_padukuhan }}"
                class="profile-compact__emblem"
                width="52"
                height="59"
            >
            <div>
                <h2 id="profil-heading" class="profile-compact__title">Tentang {{ $padukuhan->nama_padukuhan }}</h2>
                <p class="profile-compact__body">
                    Mengenal wilayah administratif, susunan pengurus, serta ringkasan data agregat warga {{ $padukuhan->nama_padukuhan }}.
                </p>
            </div>
        </div>

        <nav class="profile-compact__links" aria-label="Tautan profil padukuhan">
            <a href="{{ route('padukuhan.profil') }}" class="section-link">Profil Padukuhan &rarr;</a>
            <a href="{{ route('padukuhan.struktur') }}" class="section-link">Struktur Pengurus &rarr;</a>
            <a href="{{ route('padukuhan.warga') }}" class="section-link">Data Warga &rarr;</a>
        </nav>
    </section>
@endsection
