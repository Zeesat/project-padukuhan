@extends('layouts.admin')

@section('title', 'Kelola Survey')

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">MANAJEMEN PARTISIPASI</p>
            <h1>Kelola Survey Padukuhan</h1>
            <p class="muted-text">Susun pertanyaan survei, atur jadwal dan visibilitas hasil agregat, serta pantau partisipasi warga.</p>
        </div>
        <div class="page-header__actions">
            <x-ui.button variant="primary" :href="route('admin.surveys.create')">
                <x-ui.icon name="plus" :size="16" />
                <span>Buat Survey Baru</span>
            </x-ui.button>
        </div>
    </div>

    <div class="tab-bar" aria-label="Filter status survei">
        <a href="{{ route('admin.surveys.index') }}" class="tab-link {{ $status === '' ? 'is-active' : '' }}">Semua</a>
        @foreach (\App\Enums\SurveyStatus::cases() as $case)
            <a href="{{ route('admin.surveys.index', ['status' => $case->value]) }}"
               class="tab-link {{ $status === $case->value ? 'is-active' : '' }}">
                {{ $case->label() }}
            </a>
        @endforeach
    </div>

    <div class="table-wrap">
        <table class="civic-table">
            <thead>
                <tr>
                    <th scope="col">Judul Survey</th>
                    <th scope="col">Status</th>
                    <th scope="col">Pertanyaan</th>
                    <th scope="col">Responden</th>
                    <th scope="col">Publikasi Hasil</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($surveys as $survey)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: var(--color-navy);">{{ $survey->title }}</div>
                            <div class="subtle-text" style="font-size: 0.78rem;">{{ $survey->periodSummary() }}</div>
                        </td>
                        <td>
                            <x-ui.status-indicator
                                :tone="$survey->effectiveStatus()->tone()"
                                :label="$survey->effectiveStatus()->label()"
                                style="padding: 0;"
                            />
                        </td>
                        <td>{{ $survey->questions_count }}</td>
                        <td>{{ number_format($survey->responses_count, 0, ',', '.') }}</td>
                        <td class="subtle-text">{{ $survey->result_visibility->label() }}</td>
                        <td style="text-align: right;">
                            <div class="civic-table__actions">
                                @if ($survey->status === \App\Enums\SurveyStatus::Draft || $survey->status === \App\Enums\SurveyStatus::Scheduled)
                                    <form action="{{ route('admin.surveys.status', $survey) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="active">
                                        <x-ui.button type="submit" variant="primary" size="sm">Aktifkan</x-ui.button>
                                    </form>
                                @elseif ($survey->status === \App\Enums\SurveyStatus::Active)
                                    <form action="{{ route('admin.surveys.status', $survey) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="closed">
                                        <x-ui.button type="submit" variant="secondary" size="sm">Tutup</x-ui.button>
                                    </form>
                                @endif
                                <x-ui.button variant="secondary" size="sm" :href="route('admin.surveys.preview', $survey)">Pratinjau</x-ui.button>
                                <x-ui.button variant="secondary" size="sm" :href="route('admin.surveys.results', $survey)">Hasil</x-ui.button>
                                <x-ui.button variant="secondary" size="sm" :href="route('admin.surveys.edit', $survey)">Ubah</x-ui.button>
                                @if ($survey->responses_count === 0 && in_array($survey->status, [\App\Enums\SurveyStatus::Draft, \App\Enums\SurveyStatus::Archived], true))
                                    <form
                                        action="{{ route('admin.surveys.destroy', $survey) }}"
                                        method="POST"
                                        data-confirm="Hapus survei ini secara permanen?"
                                        data-confirm-title="Hapus Survey"
                                        style="margin: 0;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" variant="danger-outline" size="sm">Hapus</x-ui.button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 32px;" class="muted-text">
                            Belum ada survei yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-ui.pagination :paginator="$surveys" />
@endsection
