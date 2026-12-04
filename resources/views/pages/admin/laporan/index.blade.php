@extends('layouts.admin')

@section('title', 'Antrean Laporan Warga')

@section('content')
    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">TRIAGE OPERASIONAL</p>
            <h1>Antrean Laporan Warga</h1>
            <p class="muted-text">Tinjau laporan masuk, tetapkan prioritas dan penanggung jawab, serta sampaikan tanggapan resmi kepada warga.</p>
        </div>
    </div>

    <div class="filter-bar">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="filter-bar__form">
            <div class="field filter-bar__field">
                <label for="q-search" class="field__label">Cari Referensi / Judul</label>
                <input id="q-search" type="text" name="search" value="{{ $filters['search'] }}" placeholder="LPR-... atau judul laporan" class="field__control">
            </div>

            <div class="field" style="min-width: 170px;">
                <label for="q-status" class="field__label">Status</label>
                <select id="q-status" name="status" class="field__control">
                    <option value="">Semua Status</option>
                    @foreach (\App\Enums\ReportStatus::cases() as $case)
                        <option value="{{ $case->value }}" @selected($filters['status'] === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field" style="min-width: 170px;">
                <label for="q-category" class="field__label">Kategori</label>
                <select id="q-category" name="category" class="field__control">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($filters['category'] === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field" style="min-width: 140px;">
                <label for="q-priority" class="field__label">Prioritas</label>
                <select id="q-priority" name="priority" class="field__control">
                    <option value="">Semua</option>
                    @foreach (\App\Enums\ReportPriority::cases() as $prio)
                        <option value="{{ $prio->value }}" @selected($filters['priority'] === $prio->value)>{{ $prio->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-bar__actions">
                <x-ui.button type="submit" variant="primary">Saring</x-ui.button>
                @if (array_filter($filters) !== [])
                    <x-ui.button variant="secondary" :href="route('admin.laporan.index')">Reset</x-ui.button>
                @endif
            </div>
        </form>
    </div>

    <div class="table-wrap">
        <table class="civic-table">
            <thead>
                <tr>
                    <th scope="col">Referensi &amp; Judul</th>
                    <th scope="col">Pelapor</th>
                    <th scope="col">Status</th>
                    <th scope="col">Prioritas</th>
                    <th scope="col">Tanggal (WIB)</th>
                    <th scope="col" style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td>
                            <div style="font-size: 0.76rem; font-weight: 700; color: var(--color-primary);">{{ $report->reference_number }}</div>
                            <div style="font-weight: 600; color: var(--color-navy);">{{ $report->title }}</div>
                            <div class="subtle-text" style="font-size: 0.78rem;">{{ $report->category }} &middot; {{ $report->location }}</div>
                        </td>
                        <td>{{ $report->reporter?->name ?? 'Akun dihapus' }}</td>
                        <td>
                            <x-ui.status-indicator
                                :tone="$report->status->tone()"
                                :label="$report->status->label()"
                                style="padding: 0;"
                            />
                        </td>
                        <td>
                            <x-ui.status-indicator
                                :tone="$report->priority->tone()"
                                :label="$report->priority->label()"
                                style="padding: 0;"
                            />
                        </td>
                        <td class="subtle-text">{{ $report->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }}</td>
                        <td style="text-align: right;">
                            <x-ui.button variant="primary" size="sm" :href="route('admin.laporan.show', $report)">
                                Tangani
                            </x-ui.button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 32px;" class="muted-text">
                            Tidak ada laporan warga pada antrean ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-ui.pagination :paginator="$reports" />
@endsection
