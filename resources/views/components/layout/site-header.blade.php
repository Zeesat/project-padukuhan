@php
    $navItems = [
        [
            'label' => 'Beranda',
            'icon' => 'house',
            'href' => route('welcome'),
            'active' => request()->routeIs('welcome'),
        ],
        [
            'label' => 'Warta',
            'icon' => 'newspaper',
            'href' => Route::has('article.index') ? route('article.index') : url('/article'),
            'active' => request()->routeIs('article.*'),
        ],
        [
            'label' => 'Kegiatan',
            'icon' => 'calendar-days',
            'href' => Route::has('kegiatan.index') ? route('kegiatan.index') : url('/kegiatan'),
            'active' => request()->routeIs('kegiatan.*'),
        ],
        [
            'label' => 'Survey',
            'icon' => 'clipboard-check',
            'href' => Route::has('surveys.index') ? route('surveys.index') : url('/survey'),
            'active' => request()->routeIs('surveys.*'),
        ],
        [
            'label' => 'Laporan',
            'icon' => 'file-text',
            'href' => Route::has('reports.index') ? route('reports.index') : url('/laporan'),
            'active' => request()->routeIs('reports.*'),
        ],
    ];

    $govLinks = config('padukuhan.government_links', []);
    $kontakUrl = Route::has('padukuhan.kontak') ? route('padukuhan.kontak') : url('/kontak');

    $authUser = auth()->user();
    $unreadCount = $authUser ? $authUser->unreadNotifications()->count() : 0;
    $unreadBadge = $unreadCount > 99 ? '99+' : (string) $unreadCount;
    $notificationsUrl = Route::has('notifications.index') ? route('notifications.index') : route('home');
@endphp

<header class="site-header-wrapper">
    {{-- Tier 1: Main Civic Header --}}
    <div class="site-header-tier1">
        <div class="site-header-tier1__inner">
            <a href="{{ route('welcome') }}" class="site-brand">
                <img
                    src="{{ asset('images/mancokuto-emblem.png') }}"
                    alt="Lambang {{ config('padukuhan.name') }}"
                    class="site-brand__emblem"
                    width="38"
                    height="43"
                >
                <span class="site-brand__text">
                    <span class="site-brand__name">{{ config('padukuhan.name') }}</span>
                    <span class="site-brand__sub">@auth Portal Warga Terdaftar @else {{ config('padukuhan.tagline') }} @endauth</span>
                </span>
            </a>

            <div class="site-nav-cluster">
                <nav class="primary-nav" aria-label="Navigasi utama">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            class="primary-nav__link {{ $item['active'] ? 'is-active' : '' }}"
                            @if ($item['active']) aria-current="page" @endif
                        >
                            <x-ui.icon :name="$item['icon']" :size="17" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                @auth
                    <div class="header-auth-controls">
                        <a
                            href="{{ $notificationsUrl }}"
                            class="notif-bell-btn"
                            aria-label="Notifikasi{{ $unreadCount > 0 ? ' (' . $unreadBadge . ' belum dibaca)' : '' }}"
                        >
                            <x-ui.icon name="bell" :size="18" />
                            @if ($unreadCount > 0)
                                <span class="notif-bell-badge" aria-hidden="true">{{ $unreadBadge }}</span>
                            @endif
                        </a>

                        <div class="account-dropdown" data-account-dropdown>
                            <button
                                type="button"
                                class="account-dropdown__trigger"
                                data-account-trigger
                                aria-expanded="false"
                                aria-haspopup="menu"
                            >
                                @if ($authUser->avatar)
                                    <img
                                        src="{{ $authUser->avatar }}"
                                        alt=""
                                        class="account-dropdown__avatar"
                                        referrerpolicy="no-referrer"
                                    >
                                @else
                                    <span class="account-dropdown__avatar" aria-hidden="true">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($authUser->name, 0, 1)) }}
                                    </span>
                                @endif
                                <span class="account-dropdown__name">{{ $authUser->name }}</span>
                                <x-ui.icon name="chevron-down" :size="15" />
                            </button>

                            <div class="account-dropdown__menu" role="menu">
                                <div class="account-dropdown__header">
                                    <div style="font-weight: 600; font-size: 0.86rem; color: var(--color-navy);">{{ $authUser->name }}</div>
                                    <div style="font-size: 0.76rem; color: var(--color-subtle);">{{ $authUser->email }}</div>
                                </div>

                                <a href="{{ route('home') }}" class="account-dropdown__item" role="menuitem">
                                    <x-ui.icon name="layout-dashboard" :size="16" />
                                    <span>Beranda Warga</span>
                                </a>

                                @if (Route::has('profile.edit'))
                                    <a href="{{ route('profile.edit') }}" class="account-dropdown__item" role="menuitem">
                                        <x-ui.icon name="user" :size="16" />
                                        <span>Profil &amp; Keamanan</span>
                                    </a>
                                @endif

                                <a href="{{ $notificationsUrl }}" class="account-dropdown__item" role="menuitem">
                                    <x-ui.icon name="bell" :size="16" />
                                    <span>Notifikasi{{ $unreadCount > 0 ? ' (' . $unreadBadge . ')' : '' }}</span>
                                </a>

                                @if (Route::has('resident.content'))
                                    <a href="{{ route('resident.content') }}" class="account-dropdown__item" role="menuitem">
                                        <x-ui.icon name="newspaper" :size="16" />
                                        <span>Konten Saya</span>
                                    </a>
                                @endif

                                @if ($authUser->isAdmin())
                                    <hr class="divider" style="margin: 4px 0;">
                                    @if (Route::has('admin.overview'))
                                        <a href="{{ route('admin.overview') }}" class="account-dropdown__item" role="menuitem">
                                            <x-ui.icon name="shield" :size="16" />
                                            <span>Panel Pengurus</span>
                                        </a>
                                    @endif
                                    @if (Route::has('users.index'))
                                        <a href="{{ route('users.index') }}" class="account-dropdown__item" role="menuitem">
                                            <x-ui.icon name="users" :size="16" />
                                            <span>Kelola Pengguna</span>
                                        </a>
                                    @endif
                                @endif

                                <hr class="divider" style="margin: 4px 0;">
                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="account-dropdown__item account-dropdown__item--danger" role="menuitem">
                                        <x-ui.icon name="log-out" :size="16" />
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth

                <button
                    type="button"
                    class="mobile-menu-trigger"
                    data-mobile-drawer-open
                    aria-label="Buka menu lainnya"
                    aria-expanded="false"
                >
                    <x-ui.icon name="menu" :size="20" />
                </button>
            </div>
        </div>
    </div>

    {{-- Tier 2: Utility Sub-Bar --}}
    <div class="site-header-tier2">
        <div class="site-header-tier2__inner">
            <div class="utility-links" aria-label="Tautan layanan terkait">
                @foreach ($govLinks as $link)
                    <a
                        href="{{ $link['url'] }}"
                        class="utility-link"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span class="utility-link__full">{{ $link['label'] }}</span>
                        <span class="utility-link__short">{{ $link['short_label'] ?? $link['label'] }}</span>
                        <x-ui.icon name="external-link" :size="11" />
                    </a>
                @endforeach
            </div>

            <a href="{{ $kontakUrl }}" class="utility-link utility-link--contact" style="flex-shrink: 0;">
                <x-ui.icon name="mail" :size="13" />
                <span class="utility-link__full">Kontak &amp; Sekretariat</span>
                <span class="utility-link__short">Kontak</span>
            </a>
        </div>
    </div>
</header>

{{-- Mobile Slide-Over Drawer for Secondary / Profile / Account Links --}}
<div class="mobile-drawer-backdrop" data-mobile-drawer-backdrop></div>
<aside class="mobile-drawer" data-mobile-drawer aria-hidden="true" aria-label="Menu tambahan">
    <div class="mobile-drawer__head">
        <span style="font-family: var(--font-display); font-weight: 700; color: var(--color-navy);">Menu Padukuhan</span>
        <button type="button" class="mobile-menu-trigger" style="display: inline-flex; width: 38px; height: 38px;" data-mobile-drawer-close aria-label="Tutup menu">
            <x-ui.icon name="x" :size="18" />
        </button>
    </div>

    <div class="mobile-drawer__body">
        <span class="mobile-drawer__section">Informasi Padukuhan</span>
        @if (Route::has('padukuhan.profil'))
            <a href="{{ route('padukuhan.profil') }}" class="mobile-drawer__link">Profil Padukuhan</a>
        @endif
        @if (Route::has('padukuhan.struktur'))
            <a href="{{ route('padukuhan.struktur') }}" class="mobile-drawer__link">Struktur Pengurus</a>
        @endif
        @if (Route::has('padukuhan.warga'))
            <a href="{{ route('padukuhan.warga') }}" class="mobile-drawer__link">Data Warga (Agregat)</a>
        @endif
        <a href="{{ $kontakUrl }}" class="mobile-drawer__link">Kontak &amp; Sekretariat</a>

        @auth
            <span class="mobile-drawer__section">Akun Warga</span>
            <a href="{{ route('home') }}" class="mobile-drawer__link">Beranda Warga</a>
            @if (Route::has('profile.edit'))
                <a href="{{ route('profile.edit') }}" class="mobile-drawer__link">Profil &amp; Keamanan</a>
            @endif
            <a href="{{ $notificationsUrl }}" class="mobile-drawer__link">
                Notifikasi @if ($unreadCount > 0) ({{ $unreadBadge }}) @endif
            </a>
            @if (Route::has('resident.content'))
                <a href="{{ route('resident.content') }}" class="mobile-drawer__link">Konten Saya</a>
            @endif
            @if ($authUser->isAdmin() && Route::has('admin.overview'))
                <a href="{{ route('admin.overview') }}" class="mobile-drawer__link">Panel Pengurus</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="margin-top: 8px;">
                @csrf
                <button type="submit" class="btn btn--danger-outline btn--full">Keluar</button>
            </form>
        @else
            <span class="mobile-drawer__section">Layanan Warga</span>
            <a href="{{ route('login') }}" class="mobile-drawer__link">Akses Portal Warga</a>
        @endauth
    </div>
</aside>
