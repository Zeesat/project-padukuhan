<?php

declare(strict_types=1);

namespace App\Http\Requests\Editorial;

use App\Data\Editorial\KegiatanData;
use Illuminate\Foundation\Http\FormRequest;

class SaveKegiatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:10000'],
            'lokasi' => ['required', 'string', 'max:255'],
            'penyelenggara' => ['required', 'string', 'max:255'],
            'jenis_kegiatan' => ['required', 'string', 'max:255'],
            'anggaran' => ['nullable', 'integer', 'min:0'],
            'is_budget_public' => ['nullable', 'boolean'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_kegiatan' => 'Nama kegiatan',
            'deskripsi' => 'Deskripsi kegiatan',
            'lokasi' => 'Lokasi kegiatan',
            'penyelenggara' => 'Penyelenggara',
            'jenis_kegiatan' => 'Jenis kegiatan',
            'anggaran' => 'Estimasi anggaran',
            'is_budget_public' => 'Publikasi anggaran',
            'tanggal_kegiatan' => 'Tanggal pelaksanaan',
            'foto' => 'Foto kegiatan',
        ];
    }

    public function toData(): KegiatanData
    {
        return new KegiatanData(
            namaKegiatan: trim($this->string('nama_kegiatan')->toString()),
            deskripsi: trim($this->string('deskripsi')->toString()),
            lokasi: trim($this->string('lokasi')->toString()),
            penyelenggara: trim($this->string('penyelenggara')->toString()),
            jenisKegiatan: trim($this->string('jenis_kegiatan')->toString()),
            anggaran: $this->filled('anggaran') ? $this->integer('anggaran') : null,
            isBudgetPublic: $this->has('is_budget_public') ? $this->boolean('is_budget_public') : true,
            tanggalKegiatan: $this->filled('tanggal_kegiatan') ? $this->string('tanggal_kegiatan')->toString() : null,
            foto: $this->file('foto'),
        );
    }
}
