@php
    $footerPadukuhan = \App\Models\Padukuhan::current();
@endphp

<footer class="site-footer">
    <div class="civic-container site-footer__inner">
        <div class="site-footer__columns">
            <div>
                <div class="site-footer__brand">
                    <img
                        src="{{ asset('images/mancokuto-emblem.png') }}"
                        alt="Lambang {{ config('padukuhan.name') }}"
                        class="site-footer__emblem"
                        width="46"
                        height="52"
                    >
                    <div>
                        <div class="site-footer__title">{{ $footerPadukuhan->nama_padukuhan ?: config('padukuhan.name') }}</div>
                        <div class="site-footer__tagline">Portal Resmi Informasi &amp; Layanan Warga</div>
                    </div>
                </div>
                <p class="site-footer__desc">
                    Pusat informasi warta, agenda kegiatan, partisipasi survei, dan pengaduan lingkungan warga Padukuhan Mancokuto.
                </p>
            </div>

            <div>
                <h2 class="site-footer__heading">Layanan Utama</h2>
                <ul class="site-footer__list">
                    <li><a href="{{ route('welcome') }}">Beranda</a></li>
                    <li><a href="{{ route('article.index') }}">Warta Padukuhan</a></li>
                    <li><a href="{{ route('kegiatan.index') }}">Agenda Kegiatan</a></li>
                    <li><a href="{{ route('surveys.index') }}">Survey Warga</a></li>
                    <li><a href="{{ route('reports.index') }}">Laporan Lingkungan</a></li>
                </ul>
            </div>

            <div>
                <h2 class="site-footer__heading">Tentang Padukuhan</h2>
                <ul class="site-footer__list">
                    <li><a href="{{ route('padukuhan.profil') }}">Profil Padukuhan</a></li>
                    <li><a href="{{ route('padukuhan.struktur') }}">Struktur Pengurus</a></li>
                    <li><a href="{{ route('padukuhan.warga') }}">Data Warga (Agregat)</a></li>
                    @auth
                        <li><a href="{{ route('home') }}">Beranda Warga</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Masuk Akun Warga</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h2 class="site-footer__heading">Sekretariat Padukuhan</h2>
                <ul class="site-footer__list">
                    <li>{{ $footerPadukuhan->alamat_sekretariat ?: config('padukuhan.secretariat.address') }}</li>
                    <li>{{ $footerPadukuhan->jam_layanan ?: config('padukuhan.secretariat.service_hours') }}</li>
                    <li>Email: {{ $footerPadukuhan->email_kontak ?: config('padukuhan.secretariat.email') }}</li>
                    <li>Telepon: {{ $footerPadukuhan->telepon_kontak ?: config('padukuhan.secretariat.phone') }}</li>
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <div class="site-footer__bottom-inner">
                <span>&copy; {{ now('Asia/Jakarta')->year }} {{ $footerPadukuhan->nama_padukuhan ?: config('padukuhan.name') }}. Seluruh hak cipta dilindungi.</span>
                <span>Waktu ditampilkan dalam WIB (Asia/Jakarta) &middot; Privasi Data Warga Dijaga</span>
            </div>
        </div>
    </div>
</footer>
