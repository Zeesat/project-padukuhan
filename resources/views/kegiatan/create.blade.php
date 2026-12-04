@extends('layouts.public')

@section('title', 'Tambah Kegiatan Baru — ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Kegiatan', 'url' => route('kegiatan.index')],
            ['label' => 'Tambah Kegiatan Baru'],
        ]" />

        <div class="surface-panel">
            <p class="eyebrow">AGENDA WARGA</p>
            <h1 style="margin-top: 4px; margin-bottom: 18px;">Tambah Kegiatan Baru</h1>

            <form action="{{ route('kegiatan.store') }}" method="POST" enctype="multipart/form-data" class="form-stack">
                @csrf
                @include('kegiatan.partials.form')

                <div class="form-actions">
                    <x-ui.button type="submit" variant="primary">Simpan Kegiatan</x-ui.button>
                    <x-ui.button variant="secondary" :href="route('kegiatan.index')">Batal</x-ui.button>
                </div>
            </form>
        </div>
    </div>
@endsection
