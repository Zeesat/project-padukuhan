@extends('layouts.auth')

@section('title', 'Masuk')
@section('heading', 'Selamat datang kembali.')
@section('description', 'Masuk ke akun Anda untuk menulis dan mengelola artikel Padukuhan.')

@section('content')
    <p class="eyebrow">AKUN PADUKUHAN</p>
    <h2 id="form-title">Masuk ke akun</h2>
    <p class="hint">Gunakan email dan kata sandi yang telah terdaftar.</p>
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username"
                maxlength="255" required autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<p id="email-error" class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <div class="password-field">
                <input id="password" type="password" name="password" autocomplete="current-password" required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button type="button" class="password-toggle" data-password-target="password" aria-controls="password" aria-pressed="false">Tampilkan</button>
            </div>
            @error('password')<p id="password-error" class="field-error">{{ $message }}</p>@enderror
        </div>
        @if (config('fortify.remember'))
            <label class="remember-field" for="remember">
                <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))> Ingat saya di perangkat ini
            </label>
        @endif
        <button type="submit" class="btn-submit auth-submit">Masuk</button>
    </form>
    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::registration()))
        <p class="auth-footer">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
    @endif
@endsection
