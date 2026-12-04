<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('padukuhan.name'))</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    @hasSection('meta_description')
        <meta name="description" content="@yield('meta_description')">
    @else
        <meta name="description" content="Portal informasi resmi dan layanan warga {{ config('padukuhan.name') }}.">
    @endif
    @hasSection('meta_keywords')
        <meta name="keywords" content="@yield('meta_keywords')">
    @endif
    @hasSection('canonical_url')
        <link rel="canonical" href="@yield('canonical_url')">
    @endif
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', config('padukuhan.name'))">
    @hasSection('meta_description')
        <meta property="og:description" content="@yield('meta_description')">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('body_class', 'page-paper')">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <x-layout.site-header />

    <x-ui.flash-notice />

    @yield('subnav')

    @yield('hero')

    <main id="main-content" class="site-main @hasSection('hero') site-main--flush-top @endif">
        <div class="civic-container">
            @yield('content')
        </div>
    </main>

    <x-layout.site-footer />

    <x-layout.mobile-bottom-nav />

    <x-ui.confirm-dialog />
</body>
</html>
