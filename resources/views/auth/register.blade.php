@extends('layouts.auth')

@section('title', 'Daftar')
@section('heading', 'Mulai berkontribusi untuk warga.')
@section('description', 'Buat akun untuk berbagi kabar dan mengelola informasi melalui artikel Padukuhan.')

@section('content')
    <p class="eyebrow">AKUN PADUKUHAN</p>
    <h2 id="form-title">Buat akun baru</h2>
    <p class="hint">Lengkapi data berikut untuk mendaftar.</p>
    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="name">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" autocomplete="name" required autofocus
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')<p id="name-error" class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="username" required
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<p id="email-error" class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <div class="password-field">
                <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required aria-describedby="password-hint @error('password') password-error @enderror"
                    @error('password') aria-invalid="true" @enderror>
                <button type="button" class="password-toggle" data-password-target="password" aria-controls="password" aria-pressed="false">Tampilkan</button>
            </div>
            <p id="password-hint" class="hint password-hint">Gunakan minimal 8 karakter.</p>
            @error('password')<p id="password-error" class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Konfirmasi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn-submit auth-submit">Daftar sekarang</button>
    </form>
    <p class="auth-footer">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
@endsection
