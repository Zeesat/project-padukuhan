<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 24px 16px;
        }
        .container {
            max-width: 760px;
            margin: 0 auto;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .article-card {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 16px;
        }
        .article-title {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 1.25rem;
            color: #222;
        }
        .article-meta {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 12px;
        }
        .article-content {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #444;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Daftar Artikel</h1>

        @foreach ($data_article as $article)
            <div class="article-card">
                <h2 class="article-title">{{ $article->title }}</h2>
                <div class="article-meta">
                    <strong>Penulis:</strong> {{ $article->author }} &bull; 
                    <strong>Tanggal Terbit:</strong> {{ $article->date_published }}
                </div>
                <p class="article-content">
                    {{ $article->content }}
                </p>
            </div>
        @endforeach
    </div>
</body>
</html>
