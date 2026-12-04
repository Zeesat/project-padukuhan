@extends('layouts.public')

@section('title', 'Hasil Agregat: ' . $survey->title)

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Survey', 'url' => route('surveys.index')],
            ['label' => $survey->title, 'url' => route('surveys.show', $survey->slug)],
            ['label' => 'Hasil Agregat'],
        ]" />

        <div class="surface-panel" style="margin-bottom: 20px;">
            <p class="eyebrow">RINGKASAN AGREGAT SURVEY</p>
            <h1 style="margin-top: 4px;">{{ $survey->title }}</h1>
            <x-ui.status-indicator
                :tone="$survey->effectiveStatus()->tone()"
                :label="$survey->effectiveStatus()->label()"
                :description="'Kebijakan publikasi: ' . $survey->result_visibility->label()"
            />
        </div>

        @if (! $canViewResults || $summary === null)
            <x-ui.empty-state
                icon="lock"
                title="Hasil survei tidak dipublikasikan secara terbuka"
                description="Sesuai konfigurasi survei, ringkasan hasil hanya tersedia secara internal bagi pengurus Padukuhan atau belum dibuka untuk publik."
            >
                <x-ui.button variant="secondary" :href="route('surveys.show', $survey->slug)">Kembali ke Rincian Survey</x-ui.button>
            </x-ui.empty-state>
        @else
            <div class="surface-panel" style="margin-bottom: 20px;">
                <div class="stat-strip__label">Total Partisipasi Tercatat (Agregat)</div>
                <div class="stat-strip__value" style="font-size: 1.9rem;">
                    {{ number_format($summary['total_responses'], 0, ',', '.') }} Responden
                </div>
                <p class="subtle-text" style="font-size: 0.82rem; margin-top: 4px;">
                    Data ditampilkan secara agregat tanpa menyertakan identitas maupun jawaban teks individu responden.
                </p>
            </div>

            <div class="form-stack">
                @foreach ($summary['questions'] as $index => $question)
                    <section class="surface-panel">
                        <p class="eyebrow">PERTANYAAN {{ $index + 1 }} &middot; {{ $question['type']->label() }}</p>
                        <h2 style="font-size: 1.12rem; margin-top: 4px; margin-bottom: 14px;">{{ $question['question_text'] }}</h2>

                        @if ($question['average_rating'] !== null)
                            <p style="margin-bottom: 12px; font-weight: 600; color: var(--color-navy);">
                                Rata-rata penilaian: {{ number_format((float) $question['average_rating'], 2, ',', '.') }}
                                <span class="subtle-text" style="font-weight: 400;">({{ number_format($question['answered_count'], 0, ',', '.') }} tanggapan)</span>
                            </p>
                        @endif

                        @if (count($question['bars']) > 0)
                            <div class="result-bars">
                                @foreach ($question['bars'] as $bar)
                                    <div>
                                        <div class="result-bar__head">
                                            <span style="font-weight: 500;">{{ $bar['label'] }}</span>
                                            <span class="subtle-text">
                                                {{ number_format($bar['count'], 0, ',', '.') }} suara ({{ number_format((float) $bar['percentage'], 1, ',', '.') }}%)
                                            </span>
                                        </div>
                                        <div class="result-bar__track" role="progressbar" aria-valuenow="{{ $bar['percentage'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $bar['label'] }}">
                                            <div class="result-bar__fill" style="width: {{ min(100, max(0, (float) $bar['percentage'])) }}%;"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <x-ui.status-indicator
                                tone="info"
                                :label="number_format($question['answered_count'], 0, ',', '.') . ' tanggapan teks diterima'"
                                description="Isi uraian individu dijaga kerahasiaannya dan hanya ditinjau secara agregat."
                                :block="true"
                            />
                        @endif
                    </section>
                @endforeach
            </div>
        @endif
    </div>
@endsection
