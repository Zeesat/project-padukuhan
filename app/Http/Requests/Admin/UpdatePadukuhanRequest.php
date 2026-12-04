<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePadukuhanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nama_padukuhan' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:3000'],
            'sejarah' => ['nullable', 'string', 'max:5000'],
            'alamat_sekretariat' => ['nullable', 'string', 'max:255'],
            'jam_layanan' => ['nullable', 'string', 'max:255'],
            'email_kontak' => ['nullable', 'email', 'max:255'],
            'telepon_kontak' => ['nullable', 'string', 'max:100'],
            'jumlah_rt' => ['required', 'integer', 'min:0', 'max:1000'],
            'jumlah_warga' => ['required', 'integer', 'min:0', 'max:1000000'],
            'struktur_text' => ['nullable', 'string', 'max:5000'],
            'rincian_rt_text' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        $struktur = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $this->input('struktur_text', '')) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            $struktur[] = [
                'jabatan' => $parts[0] ?? 'Pengurus',
                'nama' => $parts[1] ?? 'Belum ditentukan',
                'bidang' => $parts[2] ?? '',
            ];
        }

        $rincianRt = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $this->input('rincian_rt_text', '')) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            $rincianRt[] = [
                'nama_rt' => $parts[0] ?? 'RT',
                'jumlah_kk' => max(0, (int) ($parts[1] ?? 0)),
                'jumlah_warga' => max(0, (int) ($parts[2] ?? 0)),
            ];
        }

        return [
            'nama_padukuhan' => trim($this->string('nama_padukuhan')->toString()),
            'ringkasan' => $this->filled('ringkasan') ? trim($this->string('ringkasan')->toString()) : null,
            'sejarah' => $this->filled('sejarah') ? trim($this->string('sejarah')->toString()) : null,
            'alamat_sekretariat' => $this->filled('alamat_sekretariat') ? trim($this->string('alamat_sekretariat')->toString()) : null,
            'jam_layanan' => $this->filled('jam_layanan') ? trim($this->string('jam_layanan')->toString()) : null,
            'email_kontak' => $this->filled('email_kontak') ? trim($this->string('email_kontak')->toString()) : null,
            'telepon_kontak' => $this->filled('telepon_kontak') ? trim($this->string('telepon_kontak')->toString()) : null,
            'jumlah_rt' => $this->integer('jumlah_rt'),
            'jumlah_warga' => $this->integer('jumlah_warga'),
            'struktur_pengurus' => $struktur,
            'rincian_rt' => $rincianRt,
        ];
    }
}
