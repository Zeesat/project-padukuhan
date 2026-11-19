@extends('layouts.article')

@section('title', 'Daftar Artikel Padukuhan')

@section('content')

        <div class="header-section">
            <h1>Daftar Artikel Padukuhan</h1>
            @auth
                <a href="{{ route('article.create') }}" class="btn-create">+ Tambah Artikel</a>
            @else
                <a href="{{ route('login') }}" class="btn-edit">Masuk untuk mengelola</a>
            @endauth
        </div>

        @include('article.partials.errors')
        @yield('search-summary')
        <div class="toolbar-card">
            <form action="{{ route('article.search') }}" method="GET" class="filter-form">
                <div class="filter-field">
                    <label for="search">Cari artikel</label>
                    <input id="search" type="text" name="search" maxlength="255"
                        placeholder="Judul atau nama penulis..." value="{{ $search }}">
                </div>
                <div class="filter-field author-field">
                    <label for="author">Penulis</label>
                    <select id="author" name="author">
                        <option value="Semua Penulis" @selected($author === '' || $author === 'Semua Penulis')>Semua Penulis</option>
                        @foreach ($penulis_list as $penulis)
                            <option value="{{ $penulis }}" @selected($author === $penulis)>{{ $penulis }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-submit">Cari</button>
                @if ($search !== '' || ($author !== '' && $author !== 'Semua Penulis'))
                    <a href="{{ route('article.index') }}" class="btn-reset">Reset</a>
                @endif
            </form>
        </div>

        @if ($data_article->isNotEmpty())
            <p class="result-summary">Menampilkan {{ $data_article->firstItem() }}–{{ $data_article->lastItem() }}
                dari {{ number_format($data_article->total(), 0, ',', '.') }} artikel.</p>
        @endif
        @if ($data_article->isEmpty())
            <div class="empty-alert" role="status">
                @if ($data_article->total() > 0)
                    Halaman ini tidak memiliki artikel. Pilih halaman sebelumnya.
                @elseif ($search !== '' || ($author !== '' && $author !== 'Semua Penulis'))
                    <strong>Data tidak ditemukan!</strong> Tidak ada artikel yang sesuai
                    @if ($search !== '') dengan kata kunci "{{ $search }}" @endif
                    @if ($author !== '' && $author !== 'Semua Penulis') dari penulis {{ $author }} @endif.
                    <p>Coba kata kunci lain atau <a href="{{ route('article.index') }}">tampilkan semua artikel</a>.</p>
                @else
                    Belum ada artikel Padukuhan. Gunakan tombol Tambah Artikel untuk memulai.
                @endif
            </div>
        @else
            @foreach ($data_article as $article)
                <div class="article-card">
                    <h2 class="article-title">
                        <a href="{{ route('article.show', $article->artikel_seo) }}" class="text-decoration-none text-dark">{{ $article->title }}</a>
                    </h2>
                    <div class="article-meta">
                        <strong>Penulis:</strong> {{ $article->author }} &bull; 
                        <strong>Tanggal Terbit:</strong> {{ $article->date_published->format('d/m/Y') }}
                        <span class="article-views">{{ number_format($article->jumlah_dibaca, 0, ',', '.') }} kali dibaca</span>
                    </div>
                    <p class="article-content">
                        {{ $article->content }}
                    </p>
                    <div class="article-actions">
                        <a href="{{ route('article.show', $article->artikel_seo) }}" class="btn-edit">Baca selengkapnya</a>
                        @auth
                            <a href="{{ route('article.edit', $article) }}" class="btn-edit">Ubah</a>
                            <form action="{{ route('article.destroy', $article->id_article) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus artikel ini? Tindakan ini tidak dapat dibatalkan.')" type="submit" class="btn-delete">Hapus</button>
                            </form>
                        @endauth
                    </div>
                </div>
            @endforeach
        @endif

        {{ $data_article->links('article.partials.pagination') }}
        <!-- Statistik tetap mencakup seluruh artikel, termasuk saat filter aktif. -->
        <div class="stats-box">
            <h2>Statistik Pembaca Artikel</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-label">Total Artikel</div>
                    <div class="stat-value">{{ number_format($total_buku, 0, ',', '.') }}</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Total Pembaca</div>
                    <div class="stat-value">{{ number_format($total_dibaca, 0, ',', '.') }} kali</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Pembaca Tertinggi</div>
                    <div class="stat-value">{{ number_format($dibaca_tertinggi, 0, ',', '.') }} kali</div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Pembaca Terendah</div>
                    <div class="stat-value">{{ number_format($dibaca_terendah, 0, ',', '.') }} kali</div>
                </div>
            </div>
        </div>
@endsection
