@extends('layouts.resident')

@section('title', 'Pusat Notifikasi — ' . config('padukuhan.name'))

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">PEMBERITAHUAN AKUN</p>
            <h1>Pusat Notifikasi</h1>
            <p class="muted-text">Pantau pembaruan keamanan akun, tindak lanjut laporan warga, dan pengumuman resmi Padukuhan.</p>
        </div>

        @if ($unreadCount > 0)
            <div class="page-header__actions">
                <form action="{{ route('notifications.readAll') }}" method="POST" style="margin: 0;">
                    @csrf
                    <x-ui.button type="submit" variant="secondary">Tandai Semua Dibaca ({{ $unreadCount }})</x-ui.button>
                </form>
            </div>
        @endif
    </div>

    <div class="split-content">
        <div>
            <div class="tab-bar" role="tablist" aria-label="Filter notifikasi">
                <a href="{{ route('notifications.index', ['filter' => 'all']) }}" class="tab-link {{ $filter === 'all' ? 'is-active' : '' }}">Semua</a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="tab-link {{ $filter === 'unread' ? 'is-active' : '' }}">Belum Dibaca ({{ $unreadCount }})</a>
                <a href="{{ route('notifications.index', ['filter' => 'read']) }}" class="tab-link {{ $filter === 'read' ? 'is-active' : '' }}">Sudah Dibaca</a>
            </div>

            @if ($notifications->isEmpty())
                <x-ui.empty-state
                    icon="bell"
                    title="Tidak ada notifikasi pada kategori ini"
                    description="Semua pemberitahuan resmi terkait akun dan layanan warga akan tercatat di sini."
                />
            @else
                <div class="surface-panel surface-panel--flush">
                    @foreach ($notifications as $notification)
                        <x-ui.notification-item :notification="$notification" />
                    @endforeach
                </div>

                <x-ui.pagination :paginator="$notifications" />
            @endif
        </div>

        <aside class="surface-panel">
            <p class="eyebrow">PREFERENSI EMAIL</p>
            <h2 style="font-size: 1.1rem; margin-top: 4px; margin-bottom: 10px;">Pengaturan Email Notifikasi</h2>
            <p class="muted-text" style="font-size: 0.86rem; margin-bottom: 16px;">
                Notifikasi di dalam portal tetap tercatat. Pilih kategori pemberitahuan yang ingin Anda terima melalui email.
            </p>

            <form action="{{ route('notifications.preferences.update') }}" method="POST" class="form-stack">
                @csrf
                @method('PUT')

                <label class="choice-option">
                    <input type="hidden" name="notify_login_email" value="0">
                    <input type="checkbox" name="notify_login_email" value="1" @checked($user->notify_login_email)>
                    <span>
                        <strong style="display: block; font-size: 0.88rem;">Peringatan Keamanan Login</strong>
                        <span class="subtle-text" style="font-size: 0.8rem;">Email setiap kali akun Anda masuk dari perangkat.</span>
                    </span>
                </label>

                <label class="choice-option">
                    <input type="hidden" name="notify_report_email" value="0">
                    <input type="checkbox" name="notify_report_email" value="1" @checked($user->notify_report_email)>
                    <span>
                        <strong style="display: block; font-size: 0.88rem;">Pembaruan Status Laporan</strong>
                        <span class="subtle-text" style="font-size: 0.8rem;">Email saat pengurus menanggapi atau memperbarui status laporan Anda.</span>
                    </span>
                </label>

                <label class="choice-option">
                    <input type="hidden" name="notify_survey_email" value="0">
                    <input type="checkbox" name="notify_survey_email" value="1" @checked($user->notify_survey_email)>
                    <span>
                        <strong style="display: block; font-size: 0.88rem;">Undangan Survey Warga</strong>
                        <span class="subtle-text" style="font-size: 0.8rem;">Email saat survei partisipatif baru dibuka.</span>
                    </span>
                </label>

                <label class="choice-option">
                    <input type="hidden" name="notify_community_email" value="0">
                    <input type="checkbox" name="notify_community_email" value="1" @checked($user->notify_community_email)>
                    <span>
                        <strong style="display: block; font-size: 0.88rem;">Siaran Pengumuman &amp; Kegiatan</strong>
                        <span class="subtle-text" style="font-size: 0.8rem;">Email untuk pengumuman warga dan agenda kegiatan baru.</span>
                    </span>
                </label>

                <x-ui.button type="submit" variant="primary" :full="true">Simpan Preferensi</x-ui.button>
            </form>
        </aside>
    </div>
@endsection
