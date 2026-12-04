<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Pengurus') — {{ config('padukuhan.name') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#admin-main" class="skip-link">Lewati ke konten utama</a>

    {{-- Mobile / Tablet Top Navy Bar --}}
    <div class="admin-mobile-bar">
        <div style="display: flex; align-items: center; gap: 10px;">
            <img src="{{ asset('images/mancokuto-emblem.png') }}" alt="" width="26" height="33" style="object-fit: contain;">
            <span style="font-family: var(--font-display); font-weight: 700; font-size: 0.95rem;">Panel Pengurus</span>
        </div>
        <button
            type="button"
            class="mobile-menu-trigger"
            style="display: inline-flex; width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: #FFFFFF;"
            data-admin-drawer-open
            aria-label="Buka navigasi pengurus"
            aria-expanded="false"
        >
            <x-ui.icon name="menu" :size="18" />
        </button>
    </div>

    <div class="admin-drawer-backdrop" data-admin-drawer-backdrop></div>

    <div class="admin-shell">
        <aside class="admin-sidebar" data-admin-sidebar aria-label="Navigasi administrator">
            <div class="admin-sidebar__brand">
                <img
                    src="{{ asset('images/mancokuto-emblem.png') }}"
                    alt="Lambang {{ config('padukuhan.name') }}"
                    class="admin-sidebar__emblem"
                    width="34"
                    height="43"
                >
                <div>
                    <div style="font-family: var(--font-display); font-weight: 700; font-size: 0.98rem; line-height: 1.2;">Panel Pengurus</div>
                    <div style="font-size: 0.72rem; color: #CBD5E1;">{{ config('padukuhan.name') }}</div>
                </div>
            </div>

            <nav class="admin-sidebar__nav">
                <span class="admin-sidebar__section">Operasional</span>
                @if (Route::has('admin.overview'))
                    <a href="{{ route('admin.overview') }}" class="admin-nav-link {{ request()->routeIs('admin.overview') ? 'is-active' : '' }}">
                        <x-ui.icon name="layout-dashboard" :size="17" />
                        <span>Ringkasan Operasional</span>
                    </a>
                @endif
                @if (Route::has('admin.laporan.index'))
                    <a href="{{ route('admin.laporan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.laporan.*') ? 'is-active' : '' }}">
                        <x-ui.icon name="file-text" :size="17" />
                        <span>Antrean Laporan</span>
                    </a>
                @endif
                @if (Route::has('admin.surveys.index'))
                    <a href="{{ route('admin.surveys.index') }}" class="admin-nav-link {{ request()->routeIs('admin.surveys.*') ? 'is-active' : '' }}">
                        <x-ui.icon name="clipboard-check" :size="17" />
                        <span>Kelola Survey</span>
                    </a>
                @endif

                <span class="admin-sidebar__section">Informasi &amp; Konten</span>
                @if (Route::has('admin.warta.index'))
                    <a href="{{ route('admin.warta.index') }}" class="admin-nav-link {{ request()->routeIs('admin.warta.*') ? 'is-active' : '' }}">
                        <x-ui.icon name="newspaper" :size="17" />
                        <span>Kelola Warta</span>
                    </a>
                @endif
                @if (Route::has('admin.kegiatan.index'))
                    <a href="{{ route('admin.kegiatan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.kegiatan.*') ? 'is-active' : '' }}">
                        <x-ui.icon name="calendar-days" :size="17" />
                        <span>Kelola Kegiatan</span>
                    </a>
                @endif

                <span class="admin-sidebar__section">Administrasi</span>
                @if (Route::has('users.index'))
                    <a href="{{ route('users.index') }}" class="admin-nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}">
                        <x-ui.icon name="users" :size="17" />
                        <span>Kelola Pengguna</span>
                    </a>
                @endif
                @if (Route::has('admin.padukuhan.edit'))
                    <a href="{{ route('admin.padukuhan.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.padukuhan.*') || request()->routeIs('admin.broadcasts.*') ? 'is-active' : '' }}">
                        <x-ui.icon name="settings" :size="17" />
                        <span>Padukuhan &amp; Siaran</span>
                    </a>
                @endif
            </nav>

            <div class="admin-sidebar__footer">
                <a href="{{ route('welcome') }}" class="admin-nav-link" style="padding: 8px 10px;">
                    <x-ui.icon name="arrow-left" :size="16" />
                    <span>Kembali ke Portal Publik</span>
                </a>
                <a href="{{ route('home') }}" class="admin-nav-link" style="padding: 8px 10px;">
                    <x-ui.icon name="user" :size="16" />
                    <span>Beranda Warga</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="account-dropdown__item account-dropdown__item--danger">
                        <x-ui.icon name="log-out" :size="16" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main id="admin-main" class="admin-content">
            <x-ui.flash-notice />

            <div class="admin-content__inner">
                @yield('content')
            </div>
        </main>
    </div>

    <x-ui.confirm-dialog />
</body>
</html>
