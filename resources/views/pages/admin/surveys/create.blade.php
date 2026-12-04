@extends('layouts.admin')

@section('title', 'Buat Survey Baru')

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Kelola Survey', 'url' => route('admin.surveys.index')],
        ['label' => 'Buat Survey Baru'],
    ]" />

    <div class="surface-panel">
        <p class="eyebrow">MANAJEMEN SURVEY</p>
        <h1 style="margin-top: 4px; margin-bottom: 18px;">Buat Survey Baru</h1>

        <form action="{{ route('admin.surveys.store') }}" method="POST" class="form-stack">
            @csrf
            @include('pages.admin.surveys.partials.form')

            <div class="form-actions">
                <x-ui.button type="submit" variant="primary">Simpan Survey</x-ui.button>
                <x-ui.button variant="secondary" :href="route('admin.surveys.index')">Batal</x-ui.button>
            </div>
        </form>
    </div>
@endsection
