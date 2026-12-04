@extends('layouts.auth')

@section('title', 'Masuk')
@section('heading', 'Masuk ke Portal Warga')
@section('description', 'Gunakan akun Google atau email yang terdaftar untuk mengakses layanan warga.')

@section('content')
    <a href="{{ route('google.redirect') }}" class="btn btn--google">
        <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        <span>Masuk dengan Google</span>
    </a>

    <div class="auth-divider"><span>atau masuk dengan email</span></div>

    <form action="{{ route('login.store') }}" method="POST" class="form-stack">
        @csrf

        <x-ui.input-field
            name="email"
            label="Email"
            type="email"
            autocomplete="username"
            maxlength="255"
            required
            autofocus
        />

        <div>
            <x-ui.input-field
                name="password"
                label="Kata sandi"
                type="password"
                autocomplete="current-password"
                required
            />
            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::resetPasswords()))
                <div style="margin-top: 6px; text-align: right;">
                    <a href="{{ route('password.request') }}" style="font-size: 0.84rem; font-weight: 500;">Lupa kata sandi?</a>
                </div>
            @endif
        </div>

        @if (config('fortify.remember'))
            <label class="checkbox-inline" for="remember">
                <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                <span>Ingat saya di perangkat ini</span>
            </label>
        @endif

        <x-ui.button type="submit" variant="primary" :full="true">Masuk</x-ui.button>
    </form>

    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::registration()))
        <p class="auth-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>
    @endif
@endsection
