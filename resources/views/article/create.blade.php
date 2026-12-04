@extends('layouts.public')

@section('title', 'Tambah Artikel — ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Warta', 'url' => route('article.index')],
            ['label' => 'Tambah Artikel'],
        ]" />

        <div class="surface-panel">
            <p class="eyebrow">PUBLIKASI WARTA</p>
            <h1 style="margin-top: 4px; margin-bottom: 18px;">Tambah Artikel Baru</h1>

            <form action="{{ route('article.store') }}" method="POST" class="form-stack">
                @csrf
                @include('article.partials.form')

                <div class="form-actions">
                    <x-ui.button type="submit" variant="primary">Simpan &amp; Terbitkan</x-ui.button>
                    <x-ui.button variant="secondary" :href="route('article.index')">Batal</x-ui.button>
                </div>
            </form>
        </div>
    </div>
@endsection
