@extends('layouts.public')

@section('body_class', 'page-workspace')

@section('subnav')
    @php
        $residentTabs = [
            ['label' => 'Beranda Warga', 'route' => 'home', 'active' => request()->routeIs('home')],
            ['label' => 'Laporan Saya', 'route' => 'reports.index', 'active' => request()->routeIs('reports.*')],
            ['label' => 'Survey', 'route' => 'surveys.index', 'active' => request()->routeIs('surveys.*')],
            ['label' => 'Konten Saya', 'route' => 'resident.content', 'active' => request()->routeIs('resident.content')],
            ['label' => 'Notifikasi', 'route' => 'notifications.index', 'active' => request()->routeIs('notifications.*')],
            ['label' => 'Profil & Keamanan', 'route' => 'profile.edit', 'active' => request()->routeIs('profile.*')],
        ];
    @endphp
    <nav class="resident-subnav" aria-label="Navigasi portal warga">
        <div class="civic-container resident-subnav__inner">
            @foreach ($residentTabs as $tab)
                @if (Route::has($tab['route']))
                    <a
                        href="{{ route($tab['route']) }}"
                        class="resident-subnav__link {{ $tab['active'] ? 'is-active' : '' }}"
                        @if ($tab['active']) aria-current="page" @endif
                    >
                        {{ $tab['label'] }}
                    </a>
                @endif
            @endforeach
        </div>
    </nav>
@endsection
