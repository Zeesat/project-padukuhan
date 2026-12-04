@extends('layouts.resident')

@section('title', 'Konten Saya — ' . config('padukuhan.name'))

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">KONTRIBUSI WARGA</p>
            <h1>Konten Saya</h1>
            <p class="muted-text">Kelola warta artikel dan agenda kegiatan yang Anda terbitkan.</p>
        </div>
        <div class="page-header__actions">
            <x-ui.button variant="primary" :href="route('article.create')">Tambah Artikel</x-ui.button>
            <x-ui.button variant="secondary" :href="route('kegiatan.create')">Tambah Kegiatan</x-ui.button>
        </div>
    </div>

    <section style="margin-bottom: 32px;">
        <div class="section-header">
            <h2>Warta yang Saya Tulis</h2>
        </div>

        @if ($articles->isEmpty())
            <x-ui.empty-state icon="newspaper" title="Anda belum menerbitkan warta" description="Mulai berbagi kabar lingkungan untuk warga Padukuhan." />
        @else
            <div class="editorial-list">
                @foreach ($articles as $article)
                    <div class="editorial-row">
                        <div class="editorial-row__main">
                            <div class="meta-line">
                                <span>{{ $article->date_published->format('d/m/Y') }}</span>
                                <span class="meta-sep">&middot;</span>
                                <span>{{ number_format($article->jumlah_dibaca, 0, ',', '.') }} kali dibaca</span>
                            </div>
                            <h3 class="editorial-row__title">
                                <a href="{{ route('article.show', $article->artikel_seo) }}">{{ $article->title }}</a>
                            </h3>
                        </div>
                        <div class="editorial-row__aside">
                            <x-ui.button variant="secondary" size="sm" :href="route('article.edit', $article)">Ubah</x-ui.button>
                        </div>
                    </div>
                @endforeach
            </div>
            <x-ui.pagination :paginator="$articles" />
        @endif
    </section>

    <section>
        <div class="section-header">
            <h2>Kegiatan yang Saya Buat</h2>
        </div>

        @if ($kegiatans->isEmpty())
            <x-ui.empty-state icon="calendar-days" title="Anda belum menambahkan agenda kegiatan" description="Publikasikan jadwal kegiatan warga RT/RW atau karang taruna di sini." />
        @else
            <div class="editorial-list">
                @foreach ($kegiatans as $kegiatan)
                    <x-ui.kegiatan-row :kegiatan="$kegiatan" :show-actions="true" />
                @endforeach
            </div>
            <x-ui.pagination :paginator="$kegiatans" />
        @endif
    </section>
@endsection
