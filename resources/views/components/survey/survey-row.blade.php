@props([
    'survey',
    'hasResponded' => false,
])

<article class="editorial-row">
    <div class="editorial-row__main">
        <x-ui.status-indicator
            :tone="$survey->effectiveStatus()->tone()"
            :label="$survey->effectiveStatus()->label()"
            :description="$survey->periodSummary()"
        />

        <h3 class="editorial-row__title">
            <a href="{{ route('surveys.show', $survey->slug) }}">{{ $survey->title }}</a>
        </h3>

        <p class="editorial-row__excerpt">{{ \Illuminate\Support\Str::limit($survey->purpose ?: $survey->description, 160) }}</p>

        <div class="meta-line">
            <span>Penyelenggara: {{ $survey->organizer }}</span>
            <span class="meta-sep">&middot;</span>
            <span>{{ $survey->questions_count ?? $survey->questions()->count() }} pertanyaan</span>
            @if ($hasResponded)
                <span class="meta-sep">&middot;</span>
                <x-ui.status-indicator tone="success" label="Anda sudah berpartisipasi" style="padding: 0;" />
            @endif
        </div>
    </div>

    <div class="editorial-row__aside">
        @if ($survey->isAcceptingResponses() && (! $hasResponded || $survey->allow_multiple_responses))
            <x-ui.button variant="primary" size="sm" :href="route('surveys.show', $survey->slug)">
                Isi Survey
            </x-ui.button>
        @else
            <x-ui.button variant="secondary" size="sm" :href="route('surveys.show', $survey->slug)">
                Lihat Rincian
            </x-ui.button>
        @endif

        @if ($survey->canShowPublicResults())
            <x-ui.button variant="tertiary" size="sm" :href="route('surveys.results', $survey->slug)">
                Lihat Hasil Agregat
            </x-ui.button>
        @endif
    </div>
</article>
