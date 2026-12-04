@extends('layouts.auth')

@section('title', 'Konfirmasi Kata Sandi')
@section('heading', 'Konfirmasi kata sandi')
@section('description', 'Area ini dilindungi. Masukkan kata sandi Anda sebelum melanjutkan tindakan sensitif.')

@section('content')
    <form action="{{ route('password.confirm.store') }}" method="POST" class="form-stack">
        @csrf

        <x-ui.input-field
            name="password"
            label="Kata sandi"
            type="password"
            autocomplete="current-password"
            required
            autofocus
        />

        <x-ui.button type="submit" variant="primary" :full="true">Konfirmasi</x-ui.button>
    </form>
@endsection
