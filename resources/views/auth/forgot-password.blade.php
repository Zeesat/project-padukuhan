@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')
@section('heading', 'Atur Ulang Kata Sandi')
@section('description', 'Masukkan alamat email terdaftar Anda untuk menerima tautan pemulihan kata sandi.')

@section('content')
    <form action="{{ route('password.email') }}" method="POST" class="form-stack">
        @csrf

        <x-ui.input-field
            name="email"
            label="Email Terdaftar"
            type="email"
            autocomplete="username"
            maxlength="255"
            required
            autofocus
        />

        <x-ui.button type="submit" variant="primary" :full="true">Kirim Tautan Atur Ulang</x-ui.button>
    </form>

    <p class="auth-footer">
        Ingat kata sandi Anda? <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </p>
@endsection
