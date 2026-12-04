<?php

declare(strict_types=1);

return [
    'name' => env('PADUKUHAN_NAME', 'Padukuhan Mancokuto'),
    'tagline' => env('PADUKUHAN_TAGLINE', 'Informasi & Layanan Warga'),

    /*
    |--------------------------------------------------------------------------
    | Official External Government Utility Links (Option B Header Tier 2)
    |--------------------------------------------------------------------------
    */
    'government_links' => [
        [
            'label' => 'Kalurahan',
            'short_label' => 'Kalurahan',
            'url' => env('PADUKUHAN_URL_KALURAHAN', 'https://alauddin.dev'),
        ],
        [
            'label' => 'Kapanewon',
            'short_label' => 'Kapanewon',
            'url' => env('PADUKUHAN_URL_KAPANEWON', 'https://alauddin.dev'),
        ],
        [
            'label' => 'Kabupaten',
            'short_label' => 'Kabupaten',
            'url' => env('PADUKUHAN_URL_KABUPATEN', 'https://alauddin.dev'),
        ],
        [
            'label' => 'Layanan Publik',
            'short_label' => 'Layanan',
            'url' => env('PADUKUHAN_URL_LAYANAN_PUBLIK', 'https://alauddin.dev'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Secretariat & Public Contact Information (Admin-Configurable)
    |--------------------------------------------------------------------------
    */
    'secretariat' => [
        'address' => env('PADUKUHAN_ADDRESS', 'Jl. Mancokuto Raya No. 14, Balai Padukuhan Mancokuto, Sleman, D.I. Yogyakarta'),
        'service_hours' => env('PADUKUHAN_SERVICE_HOURS', 'Senin – Jumat, 08.00 – 14.00 WIB'),
        'email' => env('PADUKUHAN_EMAIL', 'sekretariat@mancokuto.id'),
        'phone' => env('PADUKUHAN_PHONE', '(0274) 868-412'),
    ],

    'kegiatan_categories' => [
        'Gotong Royong',
        'Sosial & Kemasyarakatan',
        'Keagamaan',
        'Kesehatan & Posyandu',
        'Kepemudaan & Olahraga',
        'Musyawarah Warga',
    ],

    'report_categories' => [
        'Infrastruktur & Jalan' => 'Kerusakan jalan, saluran air, penerangan, atau fasilitas umum lingkungan.',
        'Kebersihan & Lingkungan' => 'Pengelolaan sampah, drainase tersumbat, pohon tumbang, atau sanitasi warga.',
        'Keamanan & Ketertiban' => 'Pelaporan gangguan ketertiban, pos ronda, atau kebutuhan koordinasi keamanan.',
        'Layanan Administrasi Warga' => 'Permintaan informasi surat pengantar, pendataan keluarga, atau layanan sekretariat.',
        'Sosial & Kesehatan' => 'Usulan bantuan sosial, kegiatan posyandu, atau kebutuhan darurat warga.',
        'Lainnya' => 'Aspirasi atau laporan lain terkait kepentingan warga Padukuhan Mancokuto.',
    ],

    'report_attachment' => [
        'disk' => env('REPORT_ATTACHMENT_DISK', 'local'),
        'max_kb' => 2048,
        'max_files' => 3,
        'allowed_mimes' => ['jpg', 'jpeg', 'png', 'pdf'],
    ],

    'article_view_ttl_hours' => 2,

    'cron_queue_worker' => (bool) env('PADUKUHAN_CRON_QUEUE_WORKER', false),
];
