@extends('layouts.auth')

@section('title', 'Konfirmasi Kata Sandi')
@section('heading', 'Konfirmasi akses akun Anda.')
@section('description', 'Masukkan kembali kata sandi sebelum melanjutkan tindakan pada akun.')

@section('content')
    <h2 id="form-title">Konfirmasi kata sandi</h2>
    <form method="POST" action="{{ route('password.confirm.store') }}">
        @csrf
        <div class="field">
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required autofocus>
        </div>
        <button type="submit" class="btn-submit auth-submit">Konfirmasi</button>
    </form>
    <p class="auth-footer"><a href="{{ route('home') }}">Kembali ke beranda akun</a></p>
@endsection
