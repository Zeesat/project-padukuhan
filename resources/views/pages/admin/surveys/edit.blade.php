@extends('layouts.admin')

@section('title', 'Edit Survey — ' . $survey->title)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Kelola Survey', 'url' => route('admin.surveys.index')],
        ['label' => $survey->title],
    ]" />

    <div class="page-header">
        <div class="page-header__lead">
            <p class="eyebrow">SUNTING SURVEY</p>
            <h1>{{ $survey->title }}</h1>
        </div>
        <div class="page-header__actions">
            <x-ui.button variant="secondary" :href="route('admin.surveys.preview', $survey)">Pratinjau</x-ui.button>
            <x-ui.button variant="secondary" :href="route('admin.surveys.results', $survey)">Hasil Agregat</x-ui.button>
        </div>
    </div>

    <div class="surface-panel">
        <form action="{{ route('admin.surveys.update', $survey) }}" method="POST" class="form-stack">
            @csrf
            @method('PUT')
            @include('pages.admin.surveys.partials.form', [
                'survey' => $survey,
                'structureLocked' => $structureLocked,
                'responseCount' => $responseCount,
            ])

            <div class="form-actions">
                <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('admin.surveys.index')">Kembali</x-ui.button>
            </div>
        </form>
    </div>
@endsection
