@extends('layouts.resident')

@section('title', 'Profil & Keamanan — ' . config('padukuhan.name'))

@section('content')
    <div class="reading-container">
        <div class="page-header">
            <div class="page-header__lead">
                <p class="eyebrow">PENGATURAN AKUN</p>
                <h1>Profil &amp; Keamanan Akun</h1>
                <p class="muted-text">Kelola informasi pribadi, status Google SSO, dan kata sandi lokal akun Anda.</p>
            </div>
        </div>

        <div class="form-stack">
            <section class="surface-panel">
                <h2 style="font-size: 1.15rem; margin-bottom: 10px;">Status Autentikasi</h2>
                <div style="display: flex; flex-wrap: wrap; gap: 18px;">
                    <x-ui.status-indicator
                        :tone="$user->hasVerifiedEmail() ? 'success' : 'warning'"
                        :label="$user->hasVerifiedEmail() ? 'Email Terverifikasi' : 'Belum Verifikasi Email'"
                    />
                    <x-ui.status-indicator
                        :tone="$user->google_id ? 'info' : 'neutral'"
                        :label="$user->google_id ? 'Terhubung dengan Google SSO' : 'Belum Terhubung Google SSO'"
                    />
                    <x-ui.status-indicator
                        :tone="$user->hasLocalPassword() ? 'success' : 'warning'"
                        :label="$user->hasLocalPassword() ? 'Kata Sandi Lokal Aktif' : 'Belum Memiliki Kata Sandi Lokal'"
                    />
                </div>
            </section>

            <section class="surface-panel">
                <h2 style="font-size: 1.15rem; margin-bottom: 14px;">Informasi Profil</h2>
                <form action="{{ route('profile.update') }}" method="POST" class="form-stack">
                    @csrf
                    @method('PUT')

                    <x-ui.input-field name="name" label="Nama Lengkap" :value="$user->name" maxlength="255" required />
                    <x-ui.input-field name="email" label="Alamat Email" type="email" :value="$user->email" maxlength="255" required />

                    <div class="form-actions">
                        <x-ui.button type="submit" variant="primary">Simpan Profil</x-ui.button>
                    </div>
                </form>
            </section>

            <section class="surface-panel">
                <h2 style="font-size: 1.15rem; margin-bottom: 6px;">
                    {{ $user->hasLocalPassword() ? 'Ubah Kata Sandi' : 'Atur Kata Sandi Pertama' }}
                </h2>
                <p class="muted-text" style="font-size: 0.88rem; margin-bottom: 14px;">
                    {{ $user->hasLocalPassword()
                        ? 'Masukkan kata sandi saat ini diikuti kata sandi baru Anda.'
                        : 'Akun Anda dibuat melalui Google SSO. Anda dapat mengatur kata sandi lokal pertama tanpa kata sandi lama.' }}
                </p>

                <form action="{{ route('profile.password.update') }}" method="POST" class="form-stack">
                    @csrf
                    @method('PUT')

                    @if ($user->hasLocalPassword())
                        <x-ui.input-field
                            name="current_password"
                            label="Kata Sandi Saat Ini"
                            type="password"
                            autocomplete="current-password"
                            required
                        />
                    @endif

                    <x-ui.input-field
                        name="password"
                        label="Kata Sandi Baru"
                        type="password"
                        minlength="8"
                        autocomplete="new-password"
                        hint="Gunakan minimal 8 karakter."
                        required
                    />

                    <x-ui.input-field
                        name="password_confirmation"
                        label="Konfirmasi Kata Sandi Baru"
                        type="password"
                        autocomplete="new-password"
                        required
                    />

                    <div class="form-actions">
                        <x-ui.button type="submit" variant="primary">
                            {{ $user->hasLocalPassword() ? 'Perbarui Kata Sandi' : 'Simpan Kata Sandi Pertama' }}
                        </x-ui.button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection
