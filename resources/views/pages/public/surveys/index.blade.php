@extends('layouts.public')

@section('title', 'Survey Warga — ' . config('padukuhan.name'))
@section('meta_description', 'Daftar survei partisipatif aktif, akan datang, dan hasil agregat Padukuhan Mancokuto.')

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('welcome')],
        ['label' => 'Survey'],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <h1>Survey Partisipasi Warga</h1>
            <p class="muted-text">Daftar survei resmi Padukuhan Mancokuto untuk menghimpun aspirasi warga. Jawaban individu dijaga kerahasiaannya; hanya ringkasan agregat yang dipublikasikan apabila diaktifkan.</p>
        </div>

        @auth
            @if (auth()->user()->isAdmin())
                <div class="page-header__actions">
                    <x-ui.button variant="primary" :href="route('admin.surveys.index')">Kelola Survey</x-ui.button>
                </div>
            @endif
        @endauth
    </div>

    @guest
        <div style="margin-bottom: 18px;">
            <x-ui.status-indicator
                tone="info"
                label="Partisipasi Warga Terdaftar"
                description="Masuk menggunakan akun warga terverifikasi untuk mengisi survei aktif. Ringkasan hasil publik dapat dibaca secara terbuka."
                :block="true"
            />
        </div>
    @endguest

    <div class="segmented-bar">
        <div class="segmented-tabs" role="tablist" aria-label="Status survei">
            <a href="{{ route('surveys.index', ['tab' => 'aktif']) }}"
               class="segmented-tab {{ $tab === 'aktif' ? 'is-active' : '' }}">
                Tersedia &amp; Aktif
            </a>
            <a href="{{ route('surveys.index', ['tab' => 'akan_datang']) }}"
               class="segmented-tab {{ $tab === 'akan_datang' ? 'is-active' : '' }}">
                Akan Datang
            </a>
            <a href="{{ route('surveys.index', ['tab' => 'ditutup']) }}"
               class="segmented-tab {{ $tab === 'ditutup' ? 'is-active' : '' }}">
                Ditutup &amp; Hasil
            </a>
        </div>

        <span class="subtle-text" style="font-size: 0.78rem;">Privasi: Hasil publik hanya berupa ringkasan agregat</span>
    </div>

    @if ($surveys->isEmpty())
        <x-ui.empty-state
            icon="clipboard-check"
            title="Belum ada survei pada kategori ini"
            description="Survei partisipatif dari pengurus Padukuhan akan muncul di sini sesuai jadwal pelaksanaannya."
        />
    @else
        <div class="editorial-list">
            @foreach ($surveys as $survey)
                <x-survey.survey-row
                    :survey="$survey"
                    :has-responded="in_array($survey->id, $responded_ids, true)"
                />
            @endforeach
        </div>

        <x-ui.pagination :paginator="$surveys" />
    @endif
@endsection
