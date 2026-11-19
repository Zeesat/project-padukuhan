<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Website resmi informasi warga, artikel kabar lingkungan, dan agenda kegiatan Padukuhan.')">
    <meta name="keywords" content="@yield('meta_keywords', 'website padukuhan, informasi warga, artikel padukuhan, kegiatan padukuhan')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <title>@yield('title', 'Artikel Padukuhan')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/article.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    @include('layouts.navigation')
    <main class="container">
        @if (session('pesan'))
            <div class="notice notice-success" role="status">{{ session('pesan') }}</div>
        @endif
        @if (session('success'))
            <div class="notice notice-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger my-3" role="alert">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
