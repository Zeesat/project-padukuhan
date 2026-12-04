@extends('layouts.public')

@section('body_class', 'page-workspace')
@section('title', $survey->title . ' — Survey ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Survey', 'url' => route('surveys.index')],
            ['label' => $survey->title],
        ]" />

        <div class="surface-panel" style="margin-bottom: 20px;">
            <x-ui.status-indicator
                :tone="$survey->effectiveStatus()->tone()"
                :label="$survey->effectiveStatus()->label()"
                :description="$survey->periodSummary()"
            />

            <h1 style="margin-top: 8px;">{{ $survey->title }}</h1>

            @if ($survey->purpose)
                <p style="margin-top: 10px; font-weight: 500; color: var(--color-slate-label);">{{ $survey->purpose }}</p>
            @endif

            @if ($survey->description)
                <p class="muted-text" style="margin-top: 8px; white-space: pre-line;">{{ $survey->description }}</p>
            @endif

            <div class="surface-alt" style="margin-top: 18px;">
                <dl class="grid-two" style="margin: 0; gap: 12px;">
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Penyelenggara</dt>
                        <dd style="margin: 3px 0 0; font-weight: 600;">{{ $survey->organizer }}</dd>
                    </div>
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Kriteria Responden</dt>
                        <dd style="margin: 3px 0 0; font-weight: 600;">{{ $survey->eligibilityLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Batas Pengisian</dt>
                        <dd style="margin: 3px 0 0;">
                            {{ $survey->allow_multiple_responses ? 'Diperbolehkan mengisi lebih dari satu kali (dikonfigurasi pengurus)' : 'Satu tanggapan per akun warga' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Publikasi Hasil</dt>
                        <dd style="margin: 3px 0 0;">{{ $survey->result_visibility->label() }}</dd>
                    </div>
                </dl>
            </div>

            @if ($survey->canShowPublicResults() || auth()->user()?->isAdmin())
                <div style="margin-top: 14px;">
                    <x-ui.button variant="secondary" size="sm" :href="route('surveys.results', $survey->slug)">
                        Lihat Hasil Agregat Survey
                    </x-ui.button>
                </div>
            @endif
        </div>

        {{-- Contextual Participation State Notices --}}
        @if (! $survey->isAcceptingResponses())
            <div class="surface-panel" style="margin-bottom: 20px;">
                <x-ui.status-indicator
                    :tone="$survey->effectiveStatus()->tone()"
                    :label="'Survei Berstatus ' . $survey->effectiveStatus()->label()"
                    description="Formulir survei bersifat hanya-baca dan tidak sedang menerima tanggapan baru."
                    :block="true"
                />
            </div>
        @elseif ($hasResponded && ! $survey->allow_multiple_responses)
            <div class="surface-panel" style="margin-bottom: 20px;">
                <x-ui.status-indicator
                    tone="success"
                    label="Tanggapan Anda Sudah Tercatat"
                    description="Terima kasih atas partisipasi Anda. Survei ini hanya menerima satu tanggapan per warga."
                    :block="true"
                />
            </div>
        @elseif (auth()->guest())
            <div class="surface-panel" style="margin-bottom: 20px;">
                <x-ui.status-indicator
                    tone="info"
                    label="Masuk untuk Mengisi Survey"
                    description="Silakan masuk menggunakan akun warga Anda agar partisipasi dapat dicatat secara valid."
                    :block="true"
                />
                <div class="form-actions" style="margin-top: 12px;">
                    <x-ui.button variant="primary" :href="route('login')">Masuk ke Akun Warga</x-ui.button>
                </div>
            </div>
        @elseif (! auth()->user()->hasVerifiedEmail() && $survey->eligibility_rule === 'verified_resident')
            <div class="surface-panel" style="margin-bottom: 20px;">
                <x-ui.status-indicator
                    tone="warning"
                    label="Verifikasi Email Diperlukan"
                    description="Verifikasi alamat email Anda terlebih dahulu sebelum mengisi survei ini."
                    :block="true"
                />
                <div class="form-actions" style="margin-top: 12px;">
                    <x-ui.button variant="primary" :href="route('verification.notice')">Buka Halaman Verifikasi</x-ui.button>
                </div>
            </div>
        @elseif (! $canRespond)
            <div class="surface-panel" style="margin-bottom: 20px;">
                <x-ui.status-indicator
                    tone="warning"
                    label="Tidak Memenuhi Kriteria Responden"
                    description="Akun Anda saat ini tidak termasuk dalam kelompok responden untuk survei ini."
                    :block="true"
                />
            </div>
        @endif

        @if ($errors->any())
            <div style="margin-bottom: 16px;">
                <x-ui.status-indicator
                    tone="danger"
                    label="Periksa kembali jawaban Anda"
                    :description="$errors->first()"
                    :block="true"
                    role="alert"
                />
            </div>
        @endif

        <form action="{{ route('surveys.respond', $survey->slug) }}" method="POST" class="form-stack">
            @csrf

            @php $currentSection = null; @endphp
            @foreach ($survey->questions as $idx => $question)
                @php $section = $question->config['section'] ?? null; @endphp
                @if ($section && $section !== $currentSection)
                    @php $currentSection = $section; @endphp
                    <div style="padding-top: 8px;">
                        <p class="eyebrow">BAGIAN</p>
                        <h2 style="font-size: 1.15rem;">{{ $section }}</h2>
                    </div>
                @endif

                <x-survey.question-field
                    :question="$question"
                    :index="$idx + 1"
                    :disabled="! $canRespond"
                />
            @endforeach

            @if ($canRespond)
                <div class="form-actions">
                    <x-ui.button type="submit" variant="primary">Kirim Tanggapan Survey</x-ui.button>
                    <x-ui.button variant="secondary" :href="route('surveys.index')">Kembali</x-ui.button>
                </div>
            @else
                <div class="form-actions">
                    <x-ui.button variant="secondary" :href="route('surveys.index')">Kembali ke Daftar Survey</x-ui.button>
                </div>
            @endif
        </form>
    </div>
@endsection
