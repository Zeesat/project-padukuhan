@extends('layouts.public')

@section('title', 'Edit Kegiatan: ' . $kegiatan->nama_kegiatan)

@section('content')
    <div class="reading-container">
        <x-ui.breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('welcome')],
            ['label' => 'Kegiatan', 'url' => route('kegiatan.index')],
            ['label' => 'Edit Kegiatan'],
        ]" />

        <div class="surface-panel">
            <p class="eyebrow">SUNTING KEGIATAN</p>
            <h1 style="margin-top: 4px; margin-bottom: 18px;">Edit Kegiatan: {{ $kegiatan->nama_kegiatan }}</h1>

            <form action="{{ route('kegiatan.update', $kegiatan) }}" method="POST" enctype="multipart/form-data" class="form-stack">
                @csrf
                @method('PUT')
                @include('kegiatan.partials.form', ['kegiatan' => $kegiatan])

                <div class="form-actions">
                    <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                    <x-ui.button variant="secondary" :href="route('kegiatan.index')">Batal</x-ui.button>
                </div>
            </form>
        </div>
    </div>
@endsection
