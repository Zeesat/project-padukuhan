@php
    $bottomItems = [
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
@endphp

<nav class="mobile-bottom-nav" aria-label="Navigasi seluler">
    @foreach ($bottomItems as $item)
        <a
            href="{{ $item['href'] }}"
            class="mobile-bottom-nav__item {{ $item['active'] ? 'is-active' : '' }}"
            @if ($item['active']) aria-current="page" @endif
        >
            <x-ui.icon :name="$item['icon']" :size="18" />
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
