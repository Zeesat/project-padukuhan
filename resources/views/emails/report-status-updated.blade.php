@extends('emails.layouts.base')

@section('title', 'Pembaruan Laporan ' . $report->reference_number)
@section('eyebrow', 'Tindak Lanjut Laporan Warga')

@section('content')
    <h2 style="margin: 0 0 12px 0; font-size: 18px; color: #1E3A5F;">Halo {{ $user->name }},</h2>
    <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.6; color: #334155;">
        Terdapat pembaruan pada laporan warga Anda dengan nomor referensi <strong>{{ $report->reference_number }}</strong>.
    </p>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="margin: 16px 0; background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 6px; font-size: 14px; color: #334155;">
        <tr>
            <td style="width: 140px; font-weight: 700; color: #475569;">Nomor Referensi</td>
            <td>{{ $report->reference_number }}</td>
        </tr>
        <tr>
            <td style="font-weight: 700; color: #475569;">Judul Laporan</td>
            <td>{{ $report->title }}</td>
        </tr>
        <tr>
            <td style="font-weight: 700; color: #475569;">Status Terkini</td>
            <td><strong>{{ $update->to_status->label() }}</strong></td>
        </tr>
        <tr>
            <td style="font-weight: 700; color: #475569;">Waktu Pembaruan</td>
            <td>{{ $update->created_at->timezone('Asia/Jakarta')->format('d/m/Y · H:i') }} WIB</td>
        </tr>
    </table>

    @if ($update->resident_message)
        <div style="margin: 16px 0; padding: 14px 16px; background-color: #EFF6FF; border-left: 3px solid #2563EB; border-radius: 4px; font-size: 14px; color: #1E293B;">
            <strong style="display: block; margin-bottom: 4px;">Tanggapan Resmi Pengurus:</strong>
            <span>{{ $update->resident_message }}</span>
        </div>
    @endif

    @if ($report->rejection_reason)
        <div style="margin: 16px 0; padding: 14px 16px; background-color: #FEF2F2; border-left: 3px solid #EF4444; border-radius: 4px; font-size: 14px; color: #1E293B;">
            <strong style="display: block; margin-bottom: 4px;">Alasan Penolakan:</strong>
            <span>{{ $report->rejection_reason }}</span>
        </div>
    @endif

    <p style="margin: 22px 0;">
        <a href="{{ route('reports.show', $report) }}" style="display: inline-block; background-color: #2563EB; color: #FFFFFF; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 22px; border-radius: 6px;">
            Pantau Rincian Laporan
        </a>
    </p>
@endsection
