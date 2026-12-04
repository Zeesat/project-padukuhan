<?php

declare(strict_types=1);

namespace App\Enums;

enum ReportStatus: string
{
    case Diterima = 'diterima';
    case Ditinjau = 'ditinjau';
    case Diproses = 'diproses';
    case MenungguInformasi = 'menunggu_informasi';
    case Selesai = 'selesai';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Diterima => 'Diterima',
            self::Ditinjau => 'Ditinjau',
            self::Diproses => 'Diproses',
            self::MenungguInformasi => 'Menunggu Informasi',
            self::Selesai => 'Selesai',
            self::Ditolak => 'Ditolak',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Diterima, self::Ditinjau, self::Diproses => 'info',
            self::MenungguInformasi => 'warning',
            self::Selesai => 'success',
            self::Ditolak => 'danger',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Diterima => 'Laporan telah diterima dan masuk antrean peninjauan pengurus.',
            self::Ditinjau => 'Pengurus sedang memverifikasi rincian dan lokasi laporan.',
            self::Diproses => 'Tindak lanjut lapangan atau koordinasi sedang dilaksanakan.',
            self::MenungguInformasi => 'Pengurus memerlukan informasi tambahan dari pelapor.',
            self::Selesai => 'Penanganan laporan telah selesai dilaksanakan.',
            self::Ditolak => 'Laporan tidak dapat ditindaklanjuti sesuai alasan yang dicantumkan.',
        };
    }

    public function requiresReason(): bool
    {
        return $this === self::Ditolak;
    }

    public function allowsFollowUp(): bool
    {
        return in_array($this, [
            self::Diterima,
            self::Ditinjau,
            self::Diproses,
            self::MenungguInformasi,
        ], true);
    }

    public function allowsWithdrawal(): bool
    {
        return in_array($this, [
            self::Diterima,
            self::Ditinjau,
            self::MenungguInformasi,
        ], true);
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Selesai, self::Ditolak], true);
    }
}
