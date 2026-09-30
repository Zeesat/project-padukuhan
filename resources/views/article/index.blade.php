<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel Padukuhan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 24px 16px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            color: #1e293b;
            margin-bottom: 20px;
        }
        .toolbar-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }
        .filter-form input[type="text"] {
            flex: 2;
            min-width: 200px;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        .filter-form select {
            flex: 1;
            min-width: 160px;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
            background-color: #fff;
        }
        .btn-submit {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 0.95rem;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-submit:hover {
            background-color: #1d4ed8;
        }
        .btn-reset {
            background-color: #64748b;
            color: #ffffff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 0.95rem;
            display: inline-block;
        }
        .btn-reset:hover {
            background-color: #475569;
        }
        .article-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .article-title {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 1.25rem;
            color: #0f172a;
        }
        .article-meta {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 12px;
        }
        .article-views {
            display: inline-block;
            background-color: #eff6ff;
            color: #1d4ed8;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            margin-left: 8px;
        }
        .article-content {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #334155;
            margin: 0;
        }
        .empty-alert {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            text-align: center;
        }
        .stats-box {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-top: 28px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .stats-box h2 {
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 1.15rem;
            color: #1e293b;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 8px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 16px;
        }
        .stat-item {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px;
            border-radius: 6px;
        }
        .stat-label {
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .stat-value {
            font-size: 1.25rem;
            font-weight: bold;
            color: #0f172a;
        }
    </style>
</head>
<body>
    <a href="{{ route('article.create') }}" class="btn btn-primary float-end">Tambah Artikel</a>

    <div class="container">
        <h1>Daftar Artikel Padukuhan</h1>

        <!-- Form Pencarian (SOAL 5) dan Filter Penulis (SOAL 3) -->
        <div class="toolbar-card">
            <form action="{{ url('/article') }}" method="GET" class="filter-form">
                <!-- SOAL 5: Input search dengan persistensi keyword -->
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Cari berdasarkan judul artikel..." 
                    value="{{ request('search') }}"
                >

                <!-- SOAL 3: Dropdown pilihan penulis -->
                <select name="author">
                    <option value="Semua Penulis" {{ request('author') == 'Semua Penulis' || !request('author') ? 'selected' : '' }}>
                        Semua Penulis
                    </option>
                    @foreach ($penulis_list as $penulis)
                        <option value="{{ $penulis }}" {{ request('author') == $penulis ? 'selected' : '' }}>
                            {{ $penulis }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-submit">Cari</button>
                @if (request('search') || (request('author') && request('author') !== 'Semua Penulis'))
                    <a href="{{ url('/article') }}" class="btn-reset">Reset</a>
                @endif
            </form>
        </div>

        <!-- Daftar 5 Data Terbaru (SOAL 2) -->
        @if ($data_article->isEmpty())
            <!-- SOAL 5: Pesan jika data tidak ditemukan -->
            <div class="empty-alert">
                <strong>Data tidak ditemukan!</strong> Tidak ada artikel yang sesuai dengan pencarian
                @if(request('search')) "<em>{{ request('search') }}</em>" @endif
                @if(request('author') && request('author') !== 'Semua Penulis') dari penulis <strong>{{ request('author') }}</strong> @endif.
            </div>
        @else
            @foreach ($data_article as $article)
                <div class="article-card">
                    <h2 class="article-title">{{ $article->title }}</h2>
                    <div class="article-meta">
                        <strong>Penulis:</strong> {{ $article->author }} &bull; 
                        <strong>Tanggal Terbit:</strong> {{ $article->date_published }}
                        <span class="article-views">{{ number_format($article->jumlah_dibaca, 0, ',', '.') }} kali dibaca</span>
                    </div>
                    <p class="article-content">
                        {{ $article->content }}
                    </p>
                </div>
            @endforeach
        @endif

        <!-- Kotak Statistik Pembaca Artikel (SOAL 4) -->
        <div class="stats-box">
            <h2>Statistik Pembaca Artikel</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-label">Total Artikel</div>
                    <div class="stat-value">{{ $total_buku }}</div>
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

    </div>
</body>
</html>
