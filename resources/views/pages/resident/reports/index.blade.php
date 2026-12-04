@extends(auth()->check() ? 'layouts.resident' : 'layouts.public')

@section('body_class', 'page-workspace')
@section('title', 'Laporan Warga — ' . config('padukuhan.name'))
@section('meta_description', 'Panduan dan layanan penyampaian laporan lingkungan secara privat bagi warga Padukuhan Mancokuto.')

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">LAYANAN PENGADUAN &amp; USULAN</p>
            <h1>Laporan Warga Padukuhan Mancokuto</h1>
            <p class="muted-text">Kanal resmi dan privat untuk melaporkan persoalan lingkungan atau permintaan layanan kepada pengurus Padukuhan.</p>
        </div>

        <div class="page-header__actions">
            @auth
                <x-ui.button variant="primary" :href="route('reports.create')">
                    <x-ui.icon name="plus" :size="16" />
                    <span>Buat Laporan Baru</span>
                </x-ui.button>
            @else
                <x-ui.button variant="primary" :href="route('login')">
                    Masuk untuk Mengirim Laporan
                </x-ui.button>
            @endauth
        </div>
    </div>

    <div style="margin-bottom: 20px;">
        <x-ui.status-indicator
            tone="info"
            label="Laporan Bersifat Privat"
            description="Laporan bukan forum diskusi publik. Hanya Anda dan pengurus Padukuhan yang berwenang dapat melihat isi laporan serta lampiran."
            :block="true"
        />
    </div>

    @auth
        <section style="margin-bottom: 36px;" aria-labelledby="my-reports-heading">
            <div class="section-header">
                <h2 id="my-reports-heading">Daftar Laporan Saya</h2>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <a href="{{ route('reports.index') }}" class="tab-link {{ $status === '' ? 'is-active' : '' }}" style="min-height: 36px; padding: 6px 10px;">Semua</a>
                    @foreach (\App\Enums\ReportStatus::cases() as $case)
                        <a href="{{ route('reports.index', ['status' => $case->value]) }}"
                           class="tab-link {{ $status === $case->value ? 'is-active' : '' }}"
                           style="min-height: 36px; padding: 6px 10px;">
                            {{ $case->label() }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($reports && $reports->isEmpty())
                <x-ui.empty-state
                    icon="file-text"
                    title="Belum ada laporan yang dikirim"
                    description="Apabila ada persoalan lingkungan atau kebutuhan layanan warga, Anda dapat menyampaikan laporan resmi di sini."
                >
                    <x-ui.button variant="primary" :href="route('reports.create')">Buat Laporan Pertama</x-ui.button>
                </x-ui.empty-state>
            @elseif ($reports)
                <div class="editorial-list">
                    @foreach ($reports as $report)
                        <article class="editorial-row">
                            <div class="editorial-row__main">
                                <x-ui.status-indicator
                                    :tone="$report->status->tone()"
                                    :label="$report->status->label()"
                                    :description="$report->reference_number . ' · ' . $report->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') . ' WIB'"
                                />
                                <h3 class="editorial-row__title">
                                    <a href="{{ route('reports.show', $report) }}">{{ $report->title }}</a>
                                </h3>
                                <div class="meta-line">
                                    <span>Kategori: {{ $report->category }}</span>
                                    <span class="meta-sep">&middot;</span>
                                    <span>Lokasi: {{ $report->location }}</span>
                                    @if ($report->attachments_count > 0)
                                        <span class="meta-sep">&middot;</span>
                                        <span>{{ $report->attachments_count }} lampiran</span>
                                    @endif
                                </div>
                            </div>
                            <div class="editorial-row__aside">
                                <x-ui.button variant="secondary" size="sm" :href="route('reports.show', $report)">
                                    Pantau Status
                                </x-ui.button>
                            </div>
                        </article>
                    @endforeach
                </div>

                <x-ui.pagination :paginator="$reports" />
            @endif
        </section>
    @endauth

    <section aria-labelledby="guide-heading">
        <div class="section-header">
            <div>
                <p class="eyebrow">PANDUAN PELAPORAN</p>
                <h2 id="guide-heading">Kategori Laporan &amp; Alur Penanganan</h2>
            </div>
        </div>

        <div class="grid-three" style="margin-bottom: 24px;">
            @foreach ($categories as $name => $desc)
                <div class="surface-panel">
                    <h3 style="font-size: 1rem;">{{ $name }}</h3>
                    <p class="muted-text" style="font-size: 0.87rem; margin-top: 6px;">{{ $desc }}</p>
                </div>
            @endforeach
        </div>

        <div class="surface-panel">
            <h3 style="margin-bottom: 10px;">Apa yang terjadi setelah laporan dikirim?</h3>
            <p class="muted-text" style="font-size: 0.9rem;">
                Setiap laporan yang berhasil terkirim memperoleh nomor referensi unik dan melalui tahapan status terukur:
                <strong>Diterima</strong> &rarr; <strong>Ditinjau</strong> &rarr; <strong>Diproses</strong> (atau <strong>Menunggu Informasi</strong> apabila pengurus memerlukan klarifikasi) &rarr; <strong>Selesai</strong> / <strong>Ditolak</strong> (disertai alasan resmi). Anda akan menerima pemberitahuan di portal maupun email setiap kali status diperbarui.
            </p>
        </div>
    </section>
@endsection
