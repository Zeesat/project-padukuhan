<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi') — {{ config('padukuhan.name') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <a href="#main-content" class="skip-link">Lewati ke formulir</a>

    <header class="auth-topbar">
        <div class="auth-topbar__inner">
            <a href="{{ route('welcome') }}" class="utility-link" style="font-size: 0.875rem; font-weight: 600;">
                <x-ui.icon name="arrow-left" :size="15" />
                <span>Kembali ke Portal {{ config('padukuhan.name') }}</span>
            </a>
            <span class="subtle-text" style="font-size: 0.8rem;">Layanan Akun Warga</span>
        </div>
    </header>

    <x-ui.flash-notice />

    <main id="main-content" class="auth-main">
        <section class="auth-card" aria-labelledby="auth-heading">
            <div class="auth-card__brand">
                <img
                    src="{{ asset('images/mancokuto-emblem.png') }}"
                    alt="Lambang {{ config('padukuhan.name') }}"
                    class="auth-card__emblem"
                    width="48"
                    height="60"
                >
                <div>
                    <p class="eyebrow">{{ config('padukuhan.name') }}</p>
                    <h1 id="auth-heading" style="font-size: 1.45rem; margin-top: 4px;">@yield('heading')</h1>
                    @hasSection('description')
                        <p class="muted-text" style="font-size: 0.88rem; margin-top: 4px;">@yield('description')</p>
                    @endif
                </div>
            </div>

            @if ($errors->any())
                <div style="margin-bottom: 16px;">
                    <x-ui.status-indicator
                        tone="danger"
                        label="Periksa kembali isian Anda"
                        :description="$errors->first()"
                        :block="true"
                        role="alert"
                    />
                </div>
            @endif

            @yield('content')
        </section>
    </main>
</body>
</html>
