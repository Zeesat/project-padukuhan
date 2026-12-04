@extends('layouts.admin')

@section('title', 'Edit Pengguna — ' . $user->name)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Kelola Pengguna', 'url' => route('users.index')],
        ['label' => $user->name, 'url' => route('users.show', $user)],
        ['label' => 'Edit'],
    ]" />

    <div class="surface-panel" style="max-width: 760px;">
        <p class="eyebrow">ADMINISTRASI AKUN</p>
        <h1 style="margin-top: 4px; margin-bottom: 18px;">Edit Pengguna</h1>

        <form action="{{ route('users.update', $user) }}" method="POST" class="form-stack">
            @csrf
            @method('PUT')
            @include('users.partials.form', ['user' => $user])

            <div class="form-actions">
                <x-ui.button type="submit" variant="primary">Simpan Perubahan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('users.index')">Batal</x-ui.button>
            </div>
        </form>
    </div>
@endsection
