@extends('layouts.admin')

@section('title', 'Detail Pengguna — ' . $user->name)

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Kelola Pengguna', 'url' => route('users.index')],
        ['label' => $user->name],
    ]" />

    <div class="surface-panel" style="max-width: 760px;">
        <p class="eyebrow">RINCIAN AKUN</p>
        <h1 style="margin-top: 4px;">{{ $user->name }}</h1>
        <p class="muted-text" style="margin-top: 4px;">{{ $user->email }}</p>

        <div style="margin-top: 14px; display: flex; flex-wrap: wrap; gap: 16px;">
            <x-ui.status-indicator
                :tone="$user->isAdmin() ? 'info' : 'neutral'"
                :label="$user->isAdmin() ? 'Administrator' : 'Warga'"
            />
            <x-ui.status-indicator
                :tone="$user->email_verified_at ? 'success' : 'warning'"
                :label="$user->email_verified_at ? 'Email Terverifikasi' : 'Belum Verifikasi Email'"
            />
            @if ($user->google_id)
                <x-ui.status-indicator tone="info" label="Terhubung Google SSO" />
            @endif
        </div>

        <hr class="divider">

        <dl class="grid-two" style="margin: 0; gap: 16px;">
            <div>
                <dt class="subtle-text" style="font-size: 0.78rem; font-weight: 600; text-transform: uppercase;">Terdaftar Pada</dt>
                <dd style="margin: 4px 0 0;">
                    {{ $user->created_at ? $user->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') . ' WIB' : '-' }}
                </dd>
            </div>
            <div>
                <dt class="subtle-text" style="font-size: 0.78rem; font-weight: 600; text-transform: uppercase;">Metode Sandi Lokal</dt>
                <dd style="margin: 4px 0 0;">
                    {{ $user->getRawOriginal('password') ? 'Aktif' : 'Belum diatur (Khusus Google SSO)' }}
                </dd>
            </div>
        </dl>

        <div class="form-actions" style="margin-top: 24px;">
            <x-ui.button variant="primary" :href="route('users.edit', $user)">Edit Pengguna</x-ui.button>
            <x-ui.button variant="secondary" :href="route('users.index')">Kembali</x-ui.button>
        </div>
    </div>
@endsection
