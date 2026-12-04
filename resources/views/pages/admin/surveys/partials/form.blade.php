@php
    $isLocked = $structureLocked ?? false;
    $existingQuestions = old('questions');
    if (! is_array($existingQuestions)) {
        if (isset($survey) && $survey->questions->isNotEmpty()) {
            $existingQuestions = $survey->questions->map(fn ($q): array => [
                'question_text' => $q->question_text,
                'type' => $q->type->value,
                'is_required' => $q->is_required ? '1' : '0',
                'options_text' => $q->options->pluck('option_text')->implode("\n"),
                'rating_min' => $q->config['min'] ?? 1,
                'rating_max' => $q->config['max'] ?? 5,
                'section' => $q->config['section'] ?? '',
            ])->all();
        } else {
            $existingQuestions = [[
                'question_text' => '',
                'type' => 'single_choice',
                'is_required' => '1',
                'options_text' => "Sangat Setuju\nSetuju\nKurang Setuju",
                'rating_min' => 1,
                'rating_max' => 5,
                'section' => '',
            ]];
        }
    }
@endphp

<div class="form-stack">
    <x-ui.input-field
        name="title"
        label="Judul Survey"
        :value="$survey->title ?? ''"
        maxlength="255"
        required
    />

    <x-ui.textarea-field
        name="purpose"
        label="Tujuan Survey"
        :value="$survey->purpose ?? ''"
        rows="2"
        hint="Ringkasan singkat mengapa masukan warga diperlukan."
    />

    <x-ui.textarea-field
        name="description"
        label="Penjelasan &amp; Petunjuk Pengisian"
        :value="$survey->description ?? ''"
        rows="3"
    />

    <div class="form-grid-2">
        <x-ui.input-field
            name="organizer"
            label="Penyelenggara"
            :value="$survey->organizer ?? 'Pengurus Padukuhan Mancokuto'"
            required
        />

        <x-ui.select-field name="status" label="Status Siklus Survey" required>
            @foreach (\App\Enums\SurveyStatus::cases() as $case)
                <option value="{{ $case->value }}" @selected(old('status', isset($survey) ? $survey->status->value : 'draft') === $case->value)>
                    {{ $case->label() }}
                </option>
            @endforeach
        </x-ui.select-field>
    </div>

    <div class="form-grid-2">
        <x-ui.select-field name="eligibility_rule" label="Kriteria Responden" required>
            <option value="verified_resident" @selected(old('eligibility_rule', $survey->eligibility_rule ?? 'verified_resident') === 'verified_resident')>
                Warga Terdaftar &amp; Terverifikasi Email
            </option>
            <option value="all_authenticated" @selected(old('eligibility_rule', $survey->eligibility_rule ?? '') === 'all_authenticated')>
                Seluruh Akun Warga Terdaftar
            </option>
            <option value="admin_only" @selected(old('eligibility_rule', $survey->eligibility_rule ?? '') === 'admin_only')>
                Khusus Pengurus / Administrator
            </option>
        </x-ui.select-field>

        <x-ui.select-field name="result_visibility" label="Kebijakan Publikasi Hasil" required>
            @foreach (\App\Enums\SurveyResultVisibility::cases() as $vis)
                <option value="{{ $vis->value }}" @selected(old('result_visibility', isset($survey) ? $survey->result_visibility->value : 'aggregate_public') === $vis->value)>
                    {{ $vis->label() }}
                </option>
            @endforeach
        </x-ui.select-field>
    </div>

    <div class="form-grid-2">
        <x-ui.input-field
            name="starts_at"
            label="Waktu Mulai (WIB)"
            type="datetime-local"
            :value="isset($survey) && $survey->starts_at ? $survey->starts_at->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') : ''"
        />

        <x-ui.input-field
            name="ends_at"
            label="Waktu Selesai (WIB)"
            type="datetime-local"
            :value="isset($survey) && $survey->ends_at ? $survey->ends_at->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') : ''"
        />
    </div>

    <div>
        <input type="hidden" name="allow_multiple_responses" value="0">
        <label class="checkbox-inline" for="allow_multiple_responses">
            <input
                id="allow_multiple_responses"
                type="checkbox"
                name="allow_multiple_responses"
                value="1"
                @checked(old('allow_multiple_responses', $survey->allow_multiple_responses ?? false))
                @disabled($isLocked)
            >
            <span>Izinkan satu akun mengisi lebih dari satu tanggapan (bawaan: 1 tanggapan per warga)</span>
        </label>
    </div>

    <hr class="divider">

    @if ($isLocked)
        <x-ui.status-indicator
            tone="warning"
            label="Struktur Pertanyaan Terkunci"
            :description="'Survei ini sudah memiliki ' . number_format($responseCount ?? 0, 0, ',', '.') . ' tanggapan. Anda tetap dapat memperbarui metadata, jadwal selesai, status, atau visibilitas hasil.'"
            :block="true"
        />

        <div class="editorial-list">
            @foreach ($survey->questions as $idx => $q)
                <div class="editorial-row">
                    <div class="editorial-row__main">
                        <p class="eyebrow">PERTANYAAN {{ $idx + 1 }} &middot; {{ $q->type->label() }}</p>
                        <div style="font-weight: 600;">{{ $q->question_text }}</div>
                        @if ($q->options->isNotEmpty())
                            <div class="subtle-text" style="font-size: 0.84rem;">
                                Pilihan: {{ $q->options->pluck('option_text')->implode(' · ') }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div data-survey-builder>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                <div>
                    <h2 style="font-size: 1.15rem;">Daftar Pertanyaan</h2>
                    <p class="subtle-text" style="font-size: 0.84rem;">Mendukung 5 tipe kontrol: pilihan tunggal, pilihan ganda, teks singkat, uraian panjang, dan skala penilaian.</p>
                </div>
                <button type="button" class="btn btn--secondary btn--sm" data-add-question>
                    <x-ui.icon name="plus" :size="15" />
                    <span>Tambah Pertanyaan</span>
                </button>
            </div>

            @error('questions')
                <p class="field__error" style="margin-bottom: 10px;">{{ $message }}</p>
            @enderror

            <div class="form-stack" data-questions-list data-next-index="{{ count($existingQuestions) }}">
                @foreach ($existingQuestions as $index => $q)
                    <div class="surface-alt form-stack" data-question-card>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="eyebrow">PERTANYAAN</span>
                            <button type="button" class="btn btn--danger-outline btn--sm" data-remove-question>Hapus Pertanyaan</button>
                        </div>

                        <div class="form-grid-2">
                            <div class="field">
                                <label class="field__label">Teks Pertanyaan <span class="field__required">*</span></label>
                                <input
                                    type="text"
                                    name="questions[{{ $index }}][question_text]"
                                    value="{{ $q['question_text'] ?? '' }}"
                                    class="field__control"
                                    required
                                >
                                @error("questions.{$index}.question_text")
                                    <p class="field__error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="field__label">Tipe Pertanyaan</label>
                                <select name="questions[{{ $index }}][type]" class="field__control" data-question-type>
                                    @foreach (\App\Enums\SurveyQuestionType::cases() as $qType)
                                        <option value="{{ $qType->value }}" @selected(($q['type'] ?? 'single_choice') === $qType->value)>
                                            {{ $qType->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="field">
                                <label class="field__label">Nama Bagian (Opsional)</label>
                                <input
                                    type="text"
                                    name="questions[{{ $index }}][section]"
                                    value="{{ $q['section'] ?? '' }}"
                                    class="field__control"
                                    placeholder="Contoh: Layanan Lingkungan"
                                >
                            </div>
                            <div class="field" style="justify-content: flex-end;">
                                <input type="hidden" name="questions[{{ $index }}][is_required]" value="0">
                                <label class="checkbox-inline" style="min-height: 44px;">
                                    <input
                                        type="checkbox"
                                        name="questions[{{ $index }}][is_required]"
                                        value="1"
                                        @checked((string) ($q['is_required'] ?? '1') === '1')
                                    >
                                    <span>Pertanyaan wajib diisi</span>
                                </label>
                            </div>
                        </div>

                        <div class="field" data-options-group>
                            <label class="field__label">Pilihan Jawaban (satu pilihan per baris)</label>
                            <textarea
                                name="questions[{{ $index }}][options_text]"
                                rows="3"
                                class="field__control"
                                placeholder="Pilihan A&#10;Pilihan B&#10;Pilihan C"
                            >{{ $q['options_text'] ?? '' }}</textarea>
                            @error("questions.{$index}.options_text")
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-grid-2" data-rating-group hidden>
                            <div class="field">
                                <label class="field__label">Skala Minimum</label>
                                <input type="number" min="1" max="5" name="questions[{{ $index }}][rating_min]" value="{{ $q['rating_min'] ?? 1 }}" class="field__control">
                            </div>
                            <div class="field">
                                <label class="field__label">Skala Maksimum</label>
                                <input type="number" min="2" max="10" name="questions[{{ $index }}][rating_max]" value="{{ $q['rating_max'] ?? 5 }}" class="field__control">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <template data-question-template>
                <div class="surface-alt form-stack" data-question-card>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="eyebrow">PERTANYAAN BARU</span>
                        <button type="button" class="btn btn--danger-outline btn--sm" data-remove-question>Hapus Pertanyaan</button>
                    </div>
                    <div class="form-grid-2">
                        <div class="field">
                            <label class="field__label">Teks Pertanyaan <span class="field__required">*</span></label>
                            <input type="text" name="questions[__INDEX__][question_text]" class="field__control" required>
                        </div>
                        <div class="field">
                            <label class="field__label">Tipe Pertanyaan</label>
                            <select name="questions[__INDEX__][type]" class="field__control" data-question-type>
                                @foreach (\App\Enums\SurveyQuestionType::cases() as $qType)
                                    <option value="{{ $qType->value }}">{{ $qType->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="field">
                            <label class="field__label">Nama Bagian (Opsional)</label>
                            <input type="text" name="questions[__INDEX__][section]" class="field__control">
                        </div>
                        <div class="field" style="justify-content: flex-end;">
                            <input type="hidden" name="questions[__INDEX__][is_required]" value="0">
                            <label class="checkbox-inline" style="min-height: 44px;">
                                <input type="checkbox" name="questions[__INDEX__][is_required]" value="1" checked>
                                <span>Pertanyaan wajib diisi</span>
                            </label>
                        </div>
                    </div>
                    <div class="field" data-options-group>
                        <label class="field__label">Pilihan Jawaban (satu pilihan per baris)</label>
                        <textarea name="questions[__INDEX__][options_text]" rows="3" class="field__control" placeholder="Pilihan A&#10;Pilihan B"></textarea>
                    </div>
                    <div class="form-grid-2" data-rating-group hidden>
                        <div class="field">
                            <label class="field__label">Skala Minimum</label>
                            <input type="number" min="1" max="5" name="questions[__INDEX__][rating_min]" value="1" class="field__control">
                        </div>
                        <div class="field">
                            <label class="field__label">Skala Maksimum</label>
                            <input type="number" min="2" max="10" name="questions[__INDEX__][rating_max]" value="5" class="field__control">
                        </div>
                    </div>
                </div>
            </template>
        </div>
    @endif
</div>
