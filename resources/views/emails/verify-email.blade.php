@extends('emails.layouts.base')

@section('title', 'Verifikasi Alamat Email — ' . config('padukuhan.name'))
@section('eyebrow', 'Verifikasi Akun')

@section('content')
    <h2 style="margin: 0 0 12px 0; font-size: 18px; color: #1E3A5F;">Halo {{ $user->name }},</h2>
    <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #334155;">
        Terima kasih telah mendaftar di <strong>{{ config('padukuhan.name') }}</strong>. Silakan tekan tombol di bawah ini untuk memverifikasi alamat email Anda agar dapat berpartisipasi dalam survei dan menyampaikan laporan warga.
    </p>
    <p style="margin: 22px 0;">
        <a href="{{ $verificationUrl }}" style="display: inline-block; background-color: #2563EB; color: #FFFFFF; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 22px; border-radius: 6px;">
            Verifikasi Email Sekarang
        </a>
    </p>
    <p style="margin: 0 0 12px 0; font-size: 13px; line-height: 1.6; color: #64748B;">
        Jika tombol di atas tidak berfungsi, salin dan tempel tautan berikut ke peramban Anda:<br>
        <span style="word-break: break-all; color: #2563EB;">{{ $verificationUrl }}</span>
    </p>
    <p style="margin: 0; font-size: 13px; color: #64748B;">
        Apabila Anda tidak pernah membuat akun ini, silakan abaikan email ini.
    </p>
@endsection
