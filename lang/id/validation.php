<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah terdaftar.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'date_format' => ':attribute harus berupa tanggal yang valid dengan format :format.',
    'max' => ['string' => ':attribute maksimal :max karakter.'],
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.'],
    'attributes' => [
        'name' => 'Nama lengkap',
        'email' => 'Email',
        'password' => 'Kata sandi',
    ],
    'custom' => [
        'password' => ['confirmed' => 'Konfirmasi kata sandi tidak cocok.'],
    ],
];
