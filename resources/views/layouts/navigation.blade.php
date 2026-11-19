<header class="site-header">
    <a href="{{ route('welcome') }}" class="site-brand">Padukuhan<span>Informasi dan kabar warga</span></a>
    <nav class="site-nav" aria-label="Navigasi utama">
        <a href="{{ route('article.index') }}" @if (request()->routeIs('article.*')) aria-current="page" @endif>Artikel</a>
        @auth
            <a href="{{ route('kegiatan.index') }}" @if (request()->routeIs('kegiatan.*')) aria-current="page" @endif>Kegiatan</a>
            @if (Auth::user()->level === 'admin')
                <a href="{{ route('users.index') }}" @if (request()->routeIs('users.*')) aria-current="page" @endif>Kelola Pengguna</a>
            @endif
            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda akun</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-edit">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn-edit">Masuk</a>
        @endauth
    </nav>
</header>
