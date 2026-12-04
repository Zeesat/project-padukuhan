@extends('layouts.auth')

@section('title', 'Buat Kata Sandi Baru')
@section('heading', 'Kata Sandi Baru')
@section('description', 'Tetapkan kata sandi baru yang kuat untuk akun Anda.')

@section('content')
    <form action="{{ route('password.update') }}" method="POST" class="form-stack">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-ui.input-field
            name="email"
            label="Email"
            type="email"
            :value="$request->email"
            autocomplete="username"
            required
        />

        <x-ui.input-field
            name="password"
            label="Kata sandi baru"
            type="password"
            minlength="8"
            autocomplete="new-password"
            hint="Gunakan minimal 8 karakter."
            required
            autofocus
        />

        <x-ui.input-field
            name="password_confirmation"
            label="Konfirmasi kata sandi baru"
            type="password"
            autocomplete="new-password"
            required
        />

        <x-ui.button type="submit" variant="primary" :full="true">Simpan Kata Sandi Baru</x-ui.button>
    </form>
@endsection
