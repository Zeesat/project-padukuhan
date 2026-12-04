@extends('layouts.admin')

@section('title', 'Ringkasan Operasional')

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">PANEL PENGURUS</p>
            <h1>Ringkasan Operasional Padukuhan</h1>
            <p class="muted-text">Pantau antrean laporan warga, survei aktif, konten publik, dan kesehatan antrean sistem.</p>
        </div>
        <div class="page-header__actions">
            <x-ui.button variant="primary" :href="route('admin.laporan.index')">Buka Antrean Laporan</x-ui.button>
            <x-ui.button variant="secondary" :href="route('admin.surveys.create')">Buat Survey</x-ui.button>
        </div>
    </div>

    <div class="stat-strip" style="margin-bottom: 24px;">
        <div class="stat-strip__cell">
            <div class="stat-strip__label">Laporan Menunggu Triage</div>
            <div class="stat-strip__value">{{ number_format($metrics['reports_awaiting_triage'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-strip__cell">
            <div class="stat-strip__label">Survey Aktif</div>
            <div class="stat-strip__value">{{ number_format($metrics['active_surveys'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-strip__cell">
            <div class="stat-strip__label">Warta / Kegiatan</div>
            <div class="stat-strip__value">{{ number_format($metrics['total_articles'], 0, ',', '.') }} / {{ number_format($metrics['total_kegiatan'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-strip__cell">
            <div class="stat-strip__label">Antrean / Job Gagal</div>
            <div class="stat-strip__value">{{ number_format($metrics['queued_jobs'], 0, ',', '.') }} / {{ number_format($metrics['failed_jobs'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid-two">
        <section class="surface-panel surface-panel--flush">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 1.08rem;">Laporan Prioritas Triage</h2>
                <a href="{{ route('admin.laporan.index') }}" class="section-link">Lihat semua</a>
            </div>

            @forelse ($pendingReports as $report)
                <div class="editorial-row" style="padding: 14px 20px;">
                    <div class="editorial-row__main">
                        <x-ui.status-indicator :tone="$report->status->tone()" :label="$report->status->label()" :description="$report->reference_number" style="padding: 0;" />
                        <a href="{{ route('admin.laporan.show', $report) }}" style="font-weight: 600; color: var(--color-navy);">{{ $report->title }}</a>
                        <span class="subtle-text" style="font-size: 0.8rem;">{{ $report->category }} &middot; {{ $report->reporter?->name ?? 'Anonim' }}</span>
                    </div>
                </div>
            @empty
                <div style="padding: 20px;" class="muted-text">Tidak ada laporan yang menunggu triage saat ini.</div>
            @endforelse
        </section>

        <section class="surface-panel surface-panel--flush">
            <div style="padding: 18px 20px; border-bottom: 1px solid var(--color-border); display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 1.08rem;">Survey Aktif Berjalan</h2>
                <a href="{{ route('admin.surveys.index') }}" class="section-link">Kelola</a>
            </div>

            @forelse ($activeSurveys as $survey)
                <div class="editorial-row" style="padding: 14px 20px;">
                    <div class="editorial-row__main">
                        <a href="{{ route('admin.surveys.results', $survey) }}" style="font-weight: 600; color: var(--color-navy);">{{ $survey->title }}</a>
                        <span class="subtle-text" style="font-size: 0.8rem;">{{ number_format($survey->responses_count, 0, ',', '.') }} responden &middot; {{ $survey->periodSummary() }}</span>
                    </div>
                </div>
            @empty
                <div style="padding: 20px;" class="muted-text">Tidak ada survei aktif saat ini.</div>
            @endforelse
        </section>
    </div>
@endsection
