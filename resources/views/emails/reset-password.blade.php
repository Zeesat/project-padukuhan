@extends('emails.layouts.base')

@section('title', 'Atur Ulang Kata Sandi — ' . config('padukuhan.name'))
@section('eyebrow', 'Pemulihan Akun')

@section('content')
    <h2 style="margin: 0 0 12px 0; font-size: 18px; color: #1E3A5F;">Halo {{ $user->name }},</h2>
    <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #334155;">
        Kami menerima permintaan untuk mengatur ulang kata sandi akun <strong>{{ $user->email }}</strong> pada portal {{ config('padukuhan.name') }}.
    </p>
    <p style="margin: 22px 0;">
        <a href="{{ $resetUrl }}" style="display: inline-block; background-color: #2563EB; color: #FFFFFF; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 22px; border-radius: 6px;">
            Atur Ulang Kata Sandi
        </a>
    </p>
    <p style="margin: 0 0 12px 0; font-size: 14px; line-height: 1.6; color: #475569;">
        Tautan pengaturan ulang kata sandi ini berlaku selama <strong>{{ $expireMinutes }} menit</strong>.
    </p>
    <p style="margin: 0; font-size: 13px; color: #64748B;">
        Jika Anda tidak meminta pengaturan ulang kata sandi, tidak ada tindakan yang perlu dilakukan.
    </p>
@endsection
