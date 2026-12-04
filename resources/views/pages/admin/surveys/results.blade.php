@extends('layouts.admin')

@section('title', 'Hasil Agregat Survey — ' . $survey->title)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Kelola Survey', 'url' => route('admin.surveys.index')],
        ['label' => $survey->title, 'url' => route('admin.surveys.edit', $survey)],
        ['label' => 'Hasil Agregat'],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">HASIL AGREGAT PENGURUS</p>
            <h1>{{ $survey->title }}</h1>
            <x-ui.status-indicator
                :tone="$survey->effectiveStatus()->tone()"
                :label="$survey->effectiveStatus()->label()"
                :description="number_format($summary['total_responses'], 0, ',', '.') . ' responden tercatat · ' . $survey->result_visibility->label()"
            />
        </div>
        <div class="page-header__actions">
            <x-ui.button variant="primary" :href="route('admin.surveys.export', $survey)">
                <x-ui.icon name="download" :size="16" />
                <span>Ekspor CSV Agregat</span>
            </x-ui.button>
            <x-ui.button variant="secondary" :href="route('admin.surveys.edit', $survey)">Edit Pengaturan</x-ui.button>
        </div>
    </div>

    <div class="form-stack">
        @foreach ($summary['questions'] as $index => $question)
            <section class="surface-panel">
                <p class="eyebrow">PERTANYAAN {{ $index + 1 }} &middot; {{ $question['type']->label() }}</p>
                <h2 style="font-size: 1.1rem; margin-top: 4px; margin-bottom: 14px;">{{ $question['question_text'] }}</h2>

                @if ($question['average_rating'] !== null)
                    <p style="margin-bottom: 10px; font-weight: 600;">
                        Rata-rata: {{ number_format((float) $question['average_rating'], 2, ',', '.') }}
                    </p>
                @endif

                @if (count($question['bars']) > 0)
                    <div class="result-bars">
                        @foreach ($question['bars'] as $bar)
                            <div>
                                <div class="result-bar__head">
                                    <span>{{ $bar['label'] }}</span>
                                    <span class="subtle-text">
                                        {{ number_format($bar['count'], 0, ',', '.') }} suara ({{ number_format((float) $bar['percentage'], 1, ',', '.') }}%)
                                    </span>
                                </div>
                                <div class="result-bar__track">
                                    <div class="result-bar__fill" style="width: {{ min(100, max(0, (float) $bar['percentage'])) }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="muted-text">{{ number_format($question['answered_count'], 0, ',', '.') }} tanggapan teks tercatat.</p>
                @endif
            </section>
        @endforeach
    </div>

    <section class="section-block">
        <div class="section-header">
            <h2 style="font-size: 1.1rem;">Rekam Audit Tindakan Pengurus</h2>
        </div>

        <div class="table-wrap">
            <table class="civic-table">
                <thead>
                    <tr>
                        <th scope="col">Waktu (WIB)</th>
                        <th scope="col">Pengurus</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($survey->auditLogs as $log)
                        <tr>
                            <td>{{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</td>
                            <td>{{ $log->actor?->name ?? 'Sistem' }}</td>
                            <td><code>{{ $log->action }}</code></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="muted-text">Belum ada catatan audit.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
