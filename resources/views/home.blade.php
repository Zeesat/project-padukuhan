@extends('layouts.resident')

@section('title', 'Beranda Warga — ' . config('padukuhan.name'))

@section('content')
    @php
        $akun = $user ?? auth()->user();
        $daftarNotifikasi = $notifikasi ?? collect();
    @endphp

    @if (! $akun->hasVerifiedEmail())
        <div class="surface-panel" style="margin-bottom: 20px;">
            <x-ui.status-indicator
                tone="warning"
                label="Email Belum Terverifikasi"
                description="Verifikasi alamat email Anda untuk berpartisipasi dalam survei dan mengirim laporan warga."
                :block="true"
            />
            <div style="margin-top: 8px;">
                <x-ui.button variant="secondary" size="sm" :href="route('verification.notice')">Buka Halaman Verifikasi</x-ui.button>
            </div>
        </div>
    @endif

    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">BERANDA WARGA</p>
            <h1>Selamat datang, {{ $akun->name }}.</h1>
            <div style="display: flex; flex-wrap: wrap; gap: 14px; margin-top: 4px;">
                <x-ui.status-indicator
                    :tone="$akun->isAdmin() ? 'info' : 'neutral'"
                    :label="$akun->isAdmin() ? 'Administrator' : 'Warga'"
                    :description="$akun->email"
                />
                @if ($akun->google_id)
                    <x-ui.status-indicator tone="success" label="Terhubung Google SSO" />
                @endif
            </div>
        </div>

        <div class="page-header__actions">
            <x-ui.button variant="primary" :href="route('reports.create')">Kirim Laporan</x-ui.button>
            <x-ui.button variant="secondary" :href="route('article.index')">Kelola artikel</x-ui.button>
            @if ($akun->isAdmin())
                <x-ui.button variant="secondary" :href="route('admin.overview')">Panel Pengurus</x-ui.button>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <x-ui.button type="submit" variant="danger-outline">Keluar</x-ui.button>
            </form>
        </div>
    </div>

    <div class="grid-three" style="margin-bottom: 28px;">
        <div class="surface-panel">
            <div class="stat-strip__label">Survey Aktif</div>
            <div class="stat-strip__value">{{ number_format($activeSurveyCount ?? 0, 0, ',', '.') }}</div>
            <p class="subtle-text" style="font-size: 0.84rem; margin-top: 4px;">Terbuka untuk partisipasi warga saat ini.</p>
            <div style="margin-top: 10px;">
                <a href="{{ route('surveys.index') }}" class="section-link">Buka Survey &rarr;</a>
            </div>
        </div>

        <div class="surface-panel">
            <div class="stat-strip__label">Laporan Perlu Klarifikasi</div>
            <div class="stat-strip__value">{{ number_format($reportsAwaitingInfoCount ?? 0, 0, ',', '.') }}</div>
            <p class="subtle-text" style="font-size: 0.84rem; margin-top: 4px;">Laporan Anda berstatus Menunggu Informasi.</p>
            <div style="margin-top: 10px;">
                <a href="{{ route('reports.index') }}" class="section-link">Pantau Laporan &rarr;</a>
            </div>
        </div>

        <div class="surface-panel">
            <div class="stat-strip__label">Notifikasi Belum Dibaca</div>
            <div class="stat-strip__value">{{ number_format($unreadCount ?? 0, 0, ',', '.') }}</div>
            <p class="subtle-text" style="font-size: 0.84rem; margin-top: 4px;">Pembaruan akun, laporan, dan pengumuman warga.</p>
            <div style="margin-top: 10px;">
                <a href="{{ route('notifications.index') }}" class="section-link">Pusat Notifikasi &rarr;</a>
            </div>
        </div>
    </div>

    <div class="grid-two">
        <section class="surface-panel surface-panel--flush">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 1.08rem;">Laporan Terbaru Saya</h2>
                <a href="{{ route('reports.index') }}" class="section-link">Semua</a>
            </div>
            @forelse ($recentReports ?? [] as $report)
                <div class="editorial-row" style="padding: 14px 20px;">
                    <div class="editorial-row__main">
                        <x-ui.status-indicator :tone="$report->status->tone()" :label="$report->status->label()" :description="$report->reference_number" style="padding: 0;" />
                        <a href="{{ route('reports.show', $report) }}" style="font-weight: 600; color: var(--color-navy);">{{ $report->title }}</a>
                    </div>
                </div>
            @empty
                <div style="padding: 20px;" class="muted-text">Belum ada laporan yang Anda kirimkan.</div>
            @endforelse
        </section>

        <section id="notifikasi-panel" class="surface-panel surface-panel--flush">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
                <h2 style="font-size: 1.08rem;">Notifikasi Terbaru</h2>
                @if ($akun->unreadNotifications->count() > 0)
                    <form action="{{ route('notifikasi.baca') }}" method="POST" style="margin: 0;">
                        @csrf
                        <x-ui.button type="submit" variant="secondary" size="sm">Tandai semua dibaca</x-ui.button>
                    </form>
                @endif
            </div>
            @forelse ($daftarNotifikasi as $item)
                <x-ui.notification-item :notification="$item" />
            @empty
                <div style="padding: 20px;" class="muted-text">Belum ada notifikasi.</div>
            @endforelse
        </section>
    </div>
@endsection
