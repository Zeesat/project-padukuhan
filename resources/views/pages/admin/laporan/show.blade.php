@extends('layouts.admin')

@section('title', 'Triage Laporan ' . $report->reference_number)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Antrean Laporan', 'url' => route('admin.laporan.index')],
        ['label' => $report->reference_number],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">TRIAGE LAPORAN &middot; {{ $report->reference_number }}</p>
            <h1>{{ $report->title }}</h1>
            <x-ui.status-indicator
                :tone="$report->status->tone()"
                :label="$report->status->label()"
                :description="'Diperbarui ' . $report->updated_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') . ' WIB'"
            />
        </div>
    </div>

    <div class="split-content">
        <div class="form-stack">
            <section class="surface-panel">
                <h2 style="font-size: 1.12rem; margin-bottom: 12px;">Rincian Laporan</h2>
                <dl class="grid-two" style="margin: 0 0 16px; gap: 12px;">
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Pelapor</dt>
                        <dd style="margin: 3px 0 0; font-weight: 600;">
                            {{ $report->reporter?->name ?? 'Akun telah dihapus' }}
                            @if ($report->reporter)
                                <span class="subtle-text" style="font-weight: 400;">({{ $report->reporter->email }})</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Kategori &amp; Lokasi</dt>
                        <dd style="margin: 3px 0 0;">{{ $report->category }} &middot; {{ $report->location }}</dd>
                    </div>
                </dl>

                <div style="white-space: pre-line; line-height: 1.75;">{{ $report->description }}</div>

                @if ($report->attachments->isNotEmpty())
                    <hr class="divider">
                    <h3 style="font-size: 0.96rem; margin-bottom: 10px;">Lampiran Bukti (Penyimpanan Privat)</h3>
                    <div class="choice-list">
                        @foreach ($report->attachments as $attachment)
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 12px; border: 1px solid var(--color-border); border-radius: var(--radius-sm);">
                                <span>{{ $attachment->original_filename }} <span class="subtle-text">({{ $attachment->formattedSize() }})</span></span>
                                <x-ui.button variant="secondary" size="sm" :href="route('reports.attachments.download', [$report, $attachment])">
                                    Unduh
                                </x-ui.button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="surface-panel">
                <h2 style="font-size: 1.12rem; margin-bottom: 16px;">Jejak Audit &amp; Riwayat Lengkap (Termasuk Catatan Internal)</h2>
                <div class="timeline">
                    @foreach ($report->updates as $update)
                        <x-laporan.timeline-entry :update="$update" :show-internal="true" />
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="form-stack">
            {{-- Separated Flow 1: Official Status Update & Resident-Visible Reply --}}
            <section class="surface-panel">
                <p class="eyebrow">TINDAK LANJUT RESMI</p>
                <h2 style="font-size: 1.1rem; margin-top: 4px; margin-bottom: 10px;">Perbarui Status &amp; Tanggapan Warga</h2>
                <x-ui.status-indicator
                    tone="info"
                    label="Terlihat oleh Pelapor"
                    description="Perubahan status dan tanggapan resmi akan dikirimkan sebagai notifikasi kepada pelapor."
                    :block="true"
                />

                <form action="{{ route('admin.laporan.update', $report) }}" method="POST" class="form-stack" style="margin-top: 12px;">
                    @csrf
                    @method('PATCH')

                    <x-ui.select-field name="status" label="Status Laporan" required data-report-status-select>
                        @foreach (\App\Enums\ReportStatus::cases() as $case)
                            <option value="{{ $case->value }}" @selected(old('status', $report->status->value) === $case->value)>
                                {{ $case->label() }}
                            </option>
                        @endforeach
                    </x-ui.select-field>

                    <div data-rejection-reason-wrap @if (old('status', $report->status->value) !== 'ditolak') hidden @endif>
                        <x-ui.textarea-field
                            name="rejection_reason"
                            label="Alasan Penolakan (Wajib jika Ditolak)"
                            :value="$report->rejection_reason ?? ''"
                            rows="3"
                        />
                    </div>

                    <x-ui.select-field name="priority" label="Prioritas" required>
                        @foreach (\App\Enums\ReportPriority::cases() as $prio)
                            <option value="{{ $prio->value }}" @selected(old('priority', $report->priority->value) === $prio->value)>
                                {{ $prio->label() }}
                            </option>
                        @endforeach
                    </x-ui.select-field>

                    <x-ui.select-field name="assigned_to" label="Penanggung Jawab">
                        <option value="">-- Belum Ditugaskan --</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}" @selected((string) old('assigned_to', $report->assigned_to) === (string) $admin->id)>
                                {{ $admin->name }}
                            </option>
                        @endforeach
                    </x-ui.select-field>

                    <x-ui.textarea-field
                        name="resident_message"
                        label="Tanggapan Resmi untuk Warga (Opsional)"
                        rows="4"
                        hint="Isi tanggapan ini akan dibaca oleh warga pelapor."
                    />

                    <x-ui.button type="submit" variant="primary" :full="true">Simpan Status &amp; Kirim Tanggapan</x-ui.button>
                </form>
            </section>

            {{-- Separated Flow 2: Admin-Only Internal Note --}}
            <section class="surface-panel">
                <p class="eyebrow">KHUSUS PENGURUS</p>
                <h2 style="font-size: 1.1rem; margin-top: 4px; margin-bottom: 10px;">Catatan Internal Pengurus</h2>
                <x-ui.status-indicator
                    tone="warning"
                    label="Privat Internal"
                    description="Catatan ini tidak pernah dikirim dan tidak terlihat oleh warga pelapor."
                    :block="true"
                />

                <form action="{{ route('admin.laporan.internalNote', $report) }}" method="POST" class="form-stack" style="margin-top: 12px;">
                    @csrf
                    <x-ui.textarea-field
                        name="internal_note"
                        label="Catatan Internal"
                        rows="3"
                        required
                    />
                    <x-ui.button type="submit" variant="secondary" :full="true">Simpan Catatan Internal</x-ui.button>
                </form>
            </section>
        </aside>
    </div>
@endsection
