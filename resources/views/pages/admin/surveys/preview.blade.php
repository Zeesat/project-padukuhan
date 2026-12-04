@extends('layouts.admin')

@section('title', 'Pratinjau Survey — ' . $survey->title)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Kelola Survey', 'url' => route('admin.surveys.index')],
        ['label' => $survey->title, 'url' => route('admin.surveys.edit', $survey)],
        ['label' => 'Pratinjau'],
    ]" />

    <div class="surface-panel" style="margin-bottom: 18px;">
        <x-ui.status-indicator
            tone="info"
            label="Mode Pratinjau Pengurus"
            description="Tampilan ini menunjukkan bentuk formulir yang akan dilihat warga. Pengiriman dinonaktifkan pada mode pratinjau."
            :block="true"
        />
        <h1 style="margin-top: 10px;">{{ $survey->title }}</h1>
        @if ($survey->purpose)
            <p class="muted-text" style="margin-top: 6px;">{{ $survey->purpose }}</p>
        @endif
    </div>

    <div class="form-stack">
        @foreach ($survey->questions as $idx => $question)
            <x-survey.question-field :question="$question" :index="$idx + 1" :disabled="true" />
        @endforeach
    </div>

    <div class="form-actions" style="margin-top: 20px;">
        <x-ui.button variant="secondary" :href="route('admin.surveys.edit', $survey)">Kembali ke Editor</x-ui.button>
    </div>
@endsection
