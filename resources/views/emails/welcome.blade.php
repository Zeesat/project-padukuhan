@extends('emails.layouts.base')

@section('title', 'Selamat Datang — ' . config('padukuhan.name'))
@section('eyebrow', 'Selamat Datang')

@section('content')
    <h2 style="margin: 0 0 12px 0; font-size: 18px; color: #1E3A5F;">Halo {{ $user->name }},</h2>
    <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #334155;">
        Selamat datang di portal resmi <strong>{{ config('padukuhan.name') }}</strong>. Akun Anda ({{ $user->email }}) telah berhasil terdaftar melalui <strong>{{ $provider }}</strong>.
    </p>
    <p style="margin: 0 0 16px 0; font-size: 14px; line-height: 1.6; color: #475569;">
        Melalui portal warga, Anda dapat memantau warta dan agenda kegiatan lingkungan, berpartisipasi pada survei resmi, serta menyampaikan laporan warga secara privat.
    </p>
    <p style="margin: 22px 0;">
        <a href="{{ route('home') }}" style="display: inline-block; background-color: #2563EB; color: #FFFFFF; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 22px; border-radius: 6px;">
            Buka Beranda Warga
        </a>
    </p>
@endsection
