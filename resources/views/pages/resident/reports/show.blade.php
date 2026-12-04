@extends('layouts.resident')

@section('title', 'Laporan ' . $report->reference_number . ' — ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Laporan', 'url' => route('reports.index')],
            ['label' => $report->reference_number],
        ]" />

        <div class="surface-panel" style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
                <div>
                    <p class="eyebrow">NOMOR REFERENSI &middot; {{ $report->reference_number }}</p>
                    <h1 style="margin-top: 6px;">{{ $report->title }}</h1>
                </div>

                @can('withdraw', $report)
                    <form
                        action="{{ route('reports.withdraw', $report) }}"
                        method="POST"
                        data-confirm="Tarik kembali laporan ini? Setelah ditarik, laporan akan ditutup dan tidak diproses lebih lanjut."
                        data-confirm-title="Tarik Kembali Laporan"
                        style="margin: 0;"
                    >
                        @csrf
                        <x-ui.button type="submit" variant="danger-outline" size="sm">Tarik Laporan</x-ui.button>
                    </form>
                @endcan
            </div>

            <div style="margin-top: 10px;">
                <x-ui.status-indicator
                    :tone="$report->status->tone()"
                    :label="$report->status->label()"
                    :description="$report->status->description()"
                    :block="true"
                />
            </div>

            @if ($report->rejection_reason)
                <div style="margin-top: 10px;">
                    <x-ui.status-indicator
                        tone="danger"
                        label="Alasan Penolakan"
                        :description="$report->rejection_reason"
                        :block="true"
                    />
                </div>
            @endif

            <div class="surface-alt" style="margin-top: 16px;">
                <dl class="grid-two" style="margin: 0; gap: 12px;">
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Kategori</dt>
                        <dd style="margin: 3px 0 0; font-weight: 600;">{{ $report->category }}</dd>
                    </div>
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Lokasi / RT</dt>
                        <dd style="margin: 3px 0 0; font-weight: 600;">{{ $report->location }}</dd>
                    </div>
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Dikirim Pada</dt>
                        <dd style="margin: 3px 0 0;">{{ $report->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</dd>
                    </div>
                    <div>
                        <dt class="subtle-text" style="font-size: 0.76rem; font-weight: 600; text-transform: uppercase;">Penanggung Jawab</dt>
                        <dd style="margin: 3px 0 0;">{{ $report->assignee?->name ?? 'Menunggu penugasan pengurus' }}</dd>
                    </div>
                </dl>
            </div>

            <div style="margin-top: 18px; white-space: pre-line; line-height: 1.75;">
                {{ $report->description }}
            </div>

            @if ($report->attachments->isNotEmpty())
                <hr class="divider">
                <h2 style="font-size: 1rem; margin-bottom: 10px;">Lampiran Privat</h2>
                <div class="choice-list">
                    @foreach ($report->attachments as $attachment)
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 14px; border: 1px solid var(--color-border); border-radius: var(--radius-sm);">
                            <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
                                <x-ui.icon name="paperclip" :size="16" />
                                <span style="font-weight: 500; overflow: hidden; text-overflow: ellipsis;">{{ $attachment->original_filename }}</span>
                                <span class="subtle-text" style="font-size: 0.8rem;">({{ $attachment->formattedSize() }})</span>
                            </div>
                            <x-ui.button variant="secondary" size="sm" :href="route('reports.attachments.download', [$report, $attachment])">
                                <x-ui.icon name="download" :size="14" />
                                <span>Unduh</span>
                            </x-ui.button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Chronological Resident-Visible Timeline (NEVER displays internal_note) --}}
        <section class="surface-panel" style="margin-bottom: 20px;">
            <h2 style="font-size: 1.15rem; margin-bottom: 16px;">Riwayat Status &amp; Tindak Lanjut</h2>
            <div class="timeline">
                @foreach ($timeline as $update)
                    <x-laporan.timeline-entry :update="$update" :show-internal="false" />
                @endforeach
            </div>
        </section>

        @can('followUp', $report)
            <section class="surface-panel">
                <h2 style="font-size: 1.15rem; margin-bottom: 6px;">Kirim Informasi Tambahan</h2>
                <p class="muted-text" style="font-size: 0.88rem; margin-bottom: 14px;">
                    Tambahkan klarifikasi atau lampiran terbaru untuk membantu pengurus memproses laporan ini.
                </p>

                <form action="{{ route('reports.followUp', $report) }}" method="POST" enctype="multipart/form-data" class="form-stack">
                    @csrf
                    <x-ui.textarea-field
                        name="message"
                        label="Informasi Tambahan"
                        rows="4"
                        required
                    />

                    <div class="field">
                        <label for="followup-attachments" class="field__label">Lampiran Tambahan (Opsional)</label>
                        <input id="followup-attachments" type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="field__control">
                        @error('attachments.*')
                            <p class="field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <x-ui.button type="submit" variant="primary">Kirim Tindak Lanjut</x-ui.button>
                    </div>
                </form>
            </section>
        @endcan
    </div>
@endsection
