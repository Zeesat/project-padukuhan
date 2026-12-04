@extends('emails.layouts.base')

@section('title', 'Notifikasi Keamanan Masuk — ' . config('padukuhan.name'))
@section('eyebrow', 'Keamanan Akun')

@section('content')
    <h2 style="margin: 0 0 12px 0; font-size: 18px; color: #1E3A5F;">Halo {{ $user->name }},</h2>
    <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #334155;">
        Anda baru saja login di <strong>{{ config('padukuhan.name') }}</strong>. Pemberitahuan ini dikirim secara otomatis untuk membantu Anda memantau keamanan akun.
    </p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="margin: 18px 0; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; font-size: 14px; color: #334155;">
        <tr>
            <td style="width: 140px; font-weight: 700; color: #475569;">Email Akun</td>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <td style="font-weight: 700; color: #475569;">Hak Akses</td>
            <td>{{ $user->isAdmin() ? 'Administrator' : 'Warga' }}</td>
        </tr>
        <tr>
            <td style="font-weight: 700; color: #475569;">Metode Masuk</td>
            <td>{{ $authMethod }}</td>
        </tr>
        <tr>
            <td style="font-weight: 700; color: #475569;">Waktu Masuk</td>
            <td>{{ $loginTime }}</td>
        </tr>
        <tr>
            <td style="font-weight: 700; color: #475569;">Alamat IP</td>
            <td>{{ $ipAddress }}</td>
        </tr>
        <tr>
            <td style="font-weight: 700; color: #475569; vertical-align: top;">Perangkat</td>
            <td style="word-break: break-word;">{{ $userAgent }}</td>
        </tr>
    </table>

    <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #475569;">
        Jika aktivitas ini bukan dilakukan oleh Anda, segera ubah kata sandi Anda melalui halaman Profil &amp; Keamanan atau hubungi pengurus Padukuhan.
    </p>
@endsection
