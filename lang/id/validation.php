<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah terdaftar.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'date' => ':attribute harus berupa tanggal yang valid.',
    'date_format' => ':attribute harus berupa tanggal yang valid dengan format :format.',
    'image' => ':attribute harus berupa berkas gambar.',
    'mimes' => ':attribute harus berupa berkas berformat: :values.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'file' => 'Ukuran :attribute maksimal :max kilobita.',
    ],
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.'],
    'attributes' => [
        'name' => 'Nama lengkap',
        'email' => 'Email',
        'password' => 'Kata sandi',
        'level' => 'Hak akses (level)',
        'nama_kegiatan' => 'Nama kegiatan',
        'deskripsi' => 'Deskripsi kegiatan',
        'lokasi' => 'Lokasi kegiatan',
        'penyelenggara' => 'Penyelenggara',
        'jenis_kegiatan' => 'Jenis kegiatan',
        'anggaran' => 'Estimasi anggaran',
        'tanggal_kegiatan' => 'Tanggal pelaksanaan',
        'foto' => 'Foto kegiatan',
    ],
    'custom' => [
        'password' => ['confirmed' => 'Konfirmasi kata sandi tidak cocok.'],
    ],
];
