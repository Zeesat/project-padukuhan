@extends('layouts.public')

@section('title', 'Ubah Artikel — ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Warta', 'url' => route('article.index')],
            ['label' => 'Ubah Artikel'],
        ]" />

        <div class="surface-panel">
            <p class="eyebrow">SUNTING WARTA</p>
            <h1 style="margin-top: 4px; margin-bottom: 18px;">Ubah Artikel</h1>

            <form action="{{ route('article.update', $article) }}" method="POST" class="form-stack">
                @csrf
                @method('PUT')
                @include('article.partials.form', ['article' => $article])

                <div class="form-actions">
                    <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                    <x-ui.button variant="secondary" :href="route('article.index')">Batal</x-ui.button>
                </div>
            </form>
        </div>
    </div>
@endsection
