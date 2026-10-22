<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Artikel Padukuhan')</title>
    <link rel="stylesheet" href="{{ asset('css/article.css') }}">
</head>
<body>
    <main class="container">
        @if (session('pesan'))
            <div class="notice notice-success" role="status">{{ session('pesan') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
