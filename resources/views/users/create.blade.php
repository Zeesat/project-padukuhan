@extends('layouts.admin')

@section('title', 'Tambah Pengguna Baru')

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Kelola Pengguna', 'url' => route('users.index')],
        ['label' => 'Tambah Pengguna Baru'],
    ]" />

    <div class="surface-panel" style="max-width: 760px;">
        <p class="eyebrow">ADMINISTRASI AKUN</p>
        <h1 style="margin-top: 4px; margin-bottom: 18px;">Tambah Pengguna Baru</h1>

        <form action="{{ route('users.store') }}" method="POST" class="form-stack">
            @csrf
            @include('users.partials.form')

            <div class="form-actions">
                <x-ui.button type="submit" variant="primary">Simpan Pengguna</x-ui.button>
                <x-ui.button variant="secondary" :href="route('users.index')">Batal</x-ui.button>
            </div>
        </form>
    </div>
@endsection
