<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Padukuhan</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/article.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <script src="{{ asset('js/auth.js') }}" defer></script>
</head>
<body>
    @include('layouts.navigation')
    <main class="auth-shell">
        <aside class="auth-intro">
            <p class="eyebrow">WEBSITE PADUKUHAN</p>
            <h1>@yield('heading')</h1>
            <p>@yield('description')</p>
            <div class="intro-note">
                <span class="intro-rule"></span>
                <p>Kabar warga, kegiatan bersama, dan informasi lingkungan dalam satu tempat.</p>
                <a href="{{ route('article.index') }}">Baca artikel Padukuhan &rarr;</a>
            </div>
        </aside>
        <section class="auth-card" aria-labelledby="form-title">
            @if (session('status'))
                <div class="notice notice-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="notice notice-error" role="alert">
                    <strong>Periksa kembali isian Anda.</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </section>
    </main>
</body>
</html>
