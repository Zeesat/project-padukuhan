<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\SurveyQuestionType;
use App\Enums\SurveyResultVisibility;
use App\Enums\SurveyStatus;
use App\Models\Article;
use App\Models\CitizenReport;
use App\Models\Kegiatan;
use App\Models\Padukuhan;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@padukuhan.id'],
            [
                'name' => 'Administrator Padukuhan',
                'password' => bcrypt('password123'),
                'level' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $siti = User::updateOrCreate(
            ['email' => 'warga@padukuhan.id'],
            [
                'name' => 'Siti Rahayu (RT 02)',
                'password' => bcrypt('password123'),
                'level' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@padukuhan.id'],
            [
                'name' => 'Budi Santoso',
                'password' => bcrypt('password123'),
                'level' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $bagas = User::updateOrCreate(
            ['email' => 'bagas@gmail.com'],
            [
                'name' => 'Bagas Pratama',
                'password' => bcrypt('password123'),
                'level' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Ensure all existing users have verified emails for smooth local usage
        User::query()->whereNull('email_verified_at')->update(['email_verified_at' => now()]);

        $this->seedPadukuhanProfile();
        $this->seedArticles($admin, $budi, $siti);
        $this->seedKegiatan($admin, $budi);
        $this->seedSurveys($admin, $budi, $bagas, $siti);
        $this->seedReports($admin, $siti, $budi, $bagas);
    }

    private function seedPadukuhanProfile(): void
    {
        $payload = [
            'nama_padukuhan' => 'Padukuhan Mancokuto',
            'ringkasan' => 'Padukuhan Mancokuto merupakan wilayah pemukiman warga yang menjunjung tinggi gotong royong, keterbukaan informasi, serta pelayanan masyarakat yang tertib. Portal ini menjadi saluran resmi penyampaian warta lingkungan, agenda kegiatan bersama, survei partisipatif, dan pelaporan warga.',
            'sejarah' => 'Tumbuh dari tradisi paguyuban warga yang saling menjaga kerukunan lintas RT, Padukuhan Mancokuto terus berbenah dalam tata kelola lingkungan—mulai dari pengelolaan bank sampah terpilah, layanan posyandu terpadu, hingga transformasi informasi warga berbasis portal digital agar seluruh pengumuman dapat diakses secara transparan.',
            'alamat_sekretariat' => config('padukuhan.secretariat.address'),
            'jam_layanan' => config('padukuhan.secretariat.service_hours'),
            'email_kontak' => config('padukuhan.secretariat.email'),
            'telepon_kontak' => config('padukuhan.secretariat.phone'),
            'jumlah_rt' => 6,
            'jumlah_warga' => 1284,
            'struktur_pengurus' => [
                ['jabatan' => 'Dukuh Mancokuto', 'nama' => 'H. Slamet Widodo', 'bidang' => 'Pimpinan Wilayah & Koordinasi Pemerintahan'],
                ['jabatan' => 'Sekretaris Padukuhan', 'nama' => 'Rina Kusuma Wardhani', 'bidang' => 'Administrasi Warga & Arsip Sekretariat'],
                ['jabatan' => 'Bendahara Padukuhan', 'nama' => 'Agus Setiawan', 'bidang' => 'Pengelolaan Kas Sosial & Transparansi Anggaran'],
                ['jabatan' => 'Ketua RW 01', 'nama' => 'Drs. Bambang Sutrisno', 'bidang' => 'Koordinasi Wilayah RT 01 – RT 03'],
                ['jabatan' => 'Ketua RW 02', 'nama' => 'Hendra Wijaya', 'bidang' => 'Koordinasi Wilayah RT 04 – RT 06'],
                ['jabatan' => 'Ketua PKK & Posyandu', 'nama' => 'Sri Wahyuni', 'bidang' => 'Kesehatan Keluarga, Balita & Lansia'],
                ['jabatan' => 'Ketua Karang Taruna', 'nama' => 'Dimas Pratama', 'bidang' => 'Kepemudaan, Olahraga & Kegiatan Sosial'],
            ],
            'rincian_rt' => [
                ['nama_rt' => 'RT 01 / RW 01', 'jumlah_kk' => 64, 'jumlah_warga' => 212],
                ['nama_rt' => 'RT 02 / RW 01', 'jumlah_kk' => 68, 'jumlah_warga' => 228],
                ['nama_rt' => 'RT 03 / RW 01', 'jumlah_kk' => 59, 'jumlah_warga' => 196],
                ['nama_rt' => 'RT 04 / RW 02', 'jumlah_kk' => 71, 'jumlah_warga' => 234],
                ['nama_rt' => 'RT 05 / RW 02', 'jumlah_kk' => 62, 'jumlah_warga' => 206],
                ['nama_rt' => 'RT 06 / RW 02', 'jumlah_kk' => 63, 'jumlah_warga' => 208],
            ],
        ];

        $existing = Padukuhan::query()->orderBy('id_padukuhan')->first();
        if ($existing !== null) {
            $existing->update($payload);
        } else {
            Padukuhan::query()->create($payload);
        }
    }

    private function seedArticles(User $admin, User $budi, User $siti): void
    {
        $items = [
            [
                'artikel_seo' => 'kerja-bakti-pembersihan-saluran-drainase-mancokuto',
                'user_id' => $admin->id,
                'title' => 'Kerja Bakti Pembersihan Saluran Drainase Menjelang Musim Hujan',
                'author' => 'Pengurus Padukuhan Mancokuto',
                'date_published' => now('Asia/Jakarta')->subDays(2)->format('Y-m-d'),
                'jumlah_dibaca' => 184,
                'content' => "Warga dari RT 01 hingga RT 06 melaksanakan kerja bakti serentak membersihkan saluran drainase utama sepanjang Jalan Mancokuto Raya.\n\nKegiatan difokuskan pada pengangkatan endapan lumpur, pemangkasan dahan pohon yang berpotensi mengganggu jaringan kabel, serta pemeriksaan gorong-gorong di titik rawan genangan.\n\nPengurus menyampaikan terima kasih atas partisipasi aktif seluruh warga dan Karang Taruna yang turut menyiapkan konsumsi serta peralatan kerja bersama.",
            ],
            [
                'artikel_seo' => 'jadwal-posyandu-balita-dan-lansia-melati-bulan-ini',
                'user_id' => $siti->id,
                'title' => 'Jadwal Posyandu Balita dan Lansia Melati Bulan Ini',
                'author' => 'Sri Wahyuni (Kader PKK)',
                'date_published' => now('Asia/Jakarta')->subDays(5)->format('Y-m-d'),
                'jumlah_dibaca' => 142,
                'content' => "Pelayanan Posyandu Balita dan Lansia Melati Padukuhan Mancokuto dilaksanakan di Balai Padukuhan mulai pukul 08.30 hingga 11.30 WIB.\n\nLayanan mencakup penimbangan berat badan balita, pengukuran tinggi badan, pemberian makanan tambahan (PMT) bergizi, serta pemeriksaan tekanan darah dan konsultasi kesehatan rutin bagi warga lanjut usia.\n\nWarga dimohon membawa buku KIA atau kartu kontrol kesehatan untuk memudahkan pencatatan kader.",
            ],
            [
                'artikel_seo' => 'hasil-musyawarah-penataan-penerangan-jalan-lingkungan',
                'user_id' => $admin->id,
                'title' => 'Hasil Musyawarah Warga Tentang Penataan Penerangan Jalan Lingkungan',
                'author' => 'H. Slamet Widodo',
                'date_published' => now('Asia/Jakarta')->subDays(9)->format('Y-m-d'),
                'jumlah_dibaca' => 231,
                'content' => "Musyawarah warga yang dihadiri ketua RT 01–RT 06 menyepakati penambahan 12 titik lampu penerangan jalan umum (PJU) hemat energi LED di beberapa gang permukiman.\n\nTahap pertama pemasangan akan diprioritaskan pada jalur menuju masjid, pertigaan pos ronda RT 03, dan akses jalan barat RT 05.\n\nRincian penggunaan anggaran swadaya dan dukungan kas padukuhan akan dipublikasikan secara terbuka melalui menu Agenda Kegiatan.",
            ],
            [
                'artikel_seo' => 'program-bank-sampah-terpilah-mancokuto-bersih',
                'user_id' => $budi->id,
                'title' => 'Optimalisasi Bank Sampah Terpilah Mancokuto Setiap Pekan Kedua',
                'author' => 'Budi Santoso',
                'date_published' => now('Asia/Jakarta')->subDays(14)->format('Y-m-d'),
                'jumlah_dibaca' => 119,
                'content' => "Bank Sampah Mancokuto kembali membuka penimbangan rutin sampah anorganik terpilah seperti kertas kardus, botol plastik bersih, dan logam rumah tangga.\n\nHingga bulan ini tercatat 148 rumah tangga aktif menabung di bank sampah dengan hasil tabungan yang dapat dicairkan menjelang tahun ajaran baru atau hari raya.\n\nWarga yang ingin mendaftar sebagai nasabah baru dapat menghubungi pengurus RT setempat atau mendatangi pos bank sampah saat jadwal penimbangan.",
            ],
            [
                'artikel_seo' => 'pembaruan-jadwal-ronda-dan-keamanan-lingkungan',
                'user_id' => $admin->id,
                'title' => 'Pembaruan Jadwal Ronda Malam dan Koordinasi Pos Keamanan RW 01–RW 02',
                'author' => 'Drs. Bambang Sutrisno',
                'date_published' => now('Asia/Jakarta')->subDays(20)->format('Y-m-d'),
                'jumlah_dibaca' => 97,
                'content' => "Dalam rangka menjaga ketertiban dan kenyamanan lingkungan, pengurus RW 01 dan RW 02 memperbarui jadwal giliran ronda malam untuk seluruh warga.\n\nSetiap pos ronda kini dilengkapi daftar nomor kontak darurat pengurus, puskesmas terdekat, serta buku catatan patroli lingkungan.\n\nApabila warga menemukan penerangan mati atau hal yang perlu segera ditindaklanjuti, silakan melaporkannya melalui layanan Laporan Warga pada portal ini.",
            ],
            [
                'artikel_seo' => 'pelatihan-administrasi-digital-pengurus-rt-mancokuto',
                'user_id' => $admin->id,
                'title' => 'Pelatihan Administrasi Digital bagi Pengurus RT dan Karang Taruna',
                'author' => 'Rina Kusuma Wardhani',
                'date_published' => now('Asia/Jakarta')->subDays(26)->format('Y-m-d'),
                'jumlah_dibaca' => 84,
                'content' => "Sekretariat Padukuhan Mancokuto menyelenggarakan pendampingan pengelolaan arsip surat pengantar, pencatatan agenda kegiatan, serta penanganan laporan warga berbasis portal digital.\n\nMelalui sistem terpusat ini, pengurus RT dapat mempercepat koordinasi tindak lanjut laporan lingkungan sekaligus memastikan setiap pengumuman resmi mudah diakses warga dari perangkat seluler maupun komputer.",
            ],
            [
                'artikel_seo' => 'gerakan-penghijauan-taman-balai-dan-pekarangan-warga',
                'user_id' => $siti->id,
                'title' => 'Gerakan Penghijauan Pekarangan dan Penataan Taman Balai Padukuhan',
                'author' => 'Sri Wahyuni (Kader PKK)',
                'date_published' => now('Asia/Jakarta')->subDays(33)->format('Y-m-d'),
                'jumlah_dibaca' => 112,
                'content' => "Kelompok Wanita Tani bersama kader PKK Padukuhan Mancokuto membagikan 150 bibit tanaman obat keluarga (TOGA) dan sayuran produktif kepada warga di seluruh RT.\n\nProgram penghijauan ini bertujuan memperindah lingkungan permukiman sekaligus mendorong ketahanan pangan keluarga secara mandiri.",
            ],
        ];

        foreach ($items as $item) {
            Article::updateOrCreate(
                ['artikel_seo' => $item['artikel_seo']],
                $item
            );
        }
    }

    private function seedKegiatan(User $admin, User $budi): void
    {
        $items = [
            [
                'slug' => 'kerja-bakti-bersih-lingkungan-rt-01-06',
                'user_id' => $admin->id,
                'nama_kegiatan' => 'Kerja Bakti Bersih Lingkungan & Saluran Air',
                'deskripsi' => 'Kegiatan gotong royong rutin warga seluruh RT untuk membersihkan saluran air, merapikan taman balai, dan mengecat marka gang permukiman.',
                'lokasi' => 'Balai Padukuhan & Jalur Utama RT 01–RT 06',
                'penyelenggara' => 'Pengurus Padukuhan & RW 01–RW 02',
                'jenis_kegiatan' => 'Gotong Royong',
                'anggaran' => 1250000,
                'is_budget_public' => true,
                'tanggal_kegiatan' => now('Asia/Jakarta')->addDays(5)->format('Y-m-d'),
            ],
            [
                'slug' => 'posyandu-balita-dan-pemeriksaan-lansia-melati',
                'user_id' => $admin->id,
                'nama_kegiatan' => 'Posyandu Balita & Pemeriksaan Kesehatan Lansia',
                'deskripsi' => 'Penimbangan balita, pemberian vitamin dan PMT bergizi, serta pengecekan tensi dan konsultasi kesehatan berkala bagi lansia.',
                'lokasi' => 'Pendopo Balai Padukuhan Mancokuto',
                'penyelenggara' => 'PKK & Kader Posyandu Melati',
                'jenis_kegiatan' => 'Kesehatan & Posyandu',
                'anggaran' => 850000,
                'is_budget_public' => true,
                'tanggal_kegiatan' => now('Asia/Jakarta')->addDays(11)->format('Y-m-d'),
            ],
            [
                'slug' => 'musyawarah-rencana-program-kerja-2027',
                'user_id' => $admin->id,
                'nama_kegiatan' => 'Musyawarah Warga Rencana Program Kerja 2027',
                'deskripsi' => 'Forum musyawarah terbuka membahas hasil survei warga, prioritas perbaikan infrastruktur jalan lingkungan, serta kalender kegiatan tahunan.',
                'lokasi' => 'Balai Padukuhan Mancokuto',
                'penyelenggara' => 'Dukuh & Pengurus RT/RW',
                'jenis_kegiatan' => 'Musyawarah Warga',
                'anggaran' => 600000,
                'is_budget_public' => true,
                'tanggal_kegiatan' => now('Asia/Jakarta')->addDays(18)->format('Y-m-d'),
            ],
            [
                'slug' => 'pelatihan-pengelolaan-kompos-karang-taruna',
                'user_id' => $budi->id,
                'nama_kegiatan' => 'Pelatihan Pengolahan Sampah Organik & Kompos Rumah Tangga',
                'deskripsi' => 'Praktik pembuatan komposter ember tumpuk bersama Karang Taruna dan pegiat Bank Sampah untuk mengurangi sampah organik harian.',
                'lokasi' => 'Halaman Pos Bank Sampah RT 04',
                'penyelenggara' => 'Karang Taruna Mancokuto',
                'jenis_kegiatan' => 'Kepemudaan & Olahraga',
                'anggaran' => 950000,
                'is_budget_public' => true,
                'tanggal_kegiatan' => now('Asia/Jakarta')->addDays(24)->format('Y-m-d'),
            ],
            [
                'slug' => 'pengajian-malam-jumat-dan-santunan-sosial',
                'user_id' => $admin->id,
                'nama_kegiatan' => 'Pengajian Rutin & Penyaluran Santunan Sosial Warga',
                'deskripsi' => 'Pengajian bulanan lintas RT dilanjutkan dengan penyaluran paket sembako hasil kas sosial warga kepada keluarga yang membutuhkan.',
                'lokasi' => 'Masjid Al-Ikhlas Mancokuto',
                'penyelenggara' => 'Takmir Masjid & Seksi Sosial Padukuhan',
                'jenis_kegiatan' => 'Keagamaan',
                'anggaran' => 2400000,
                'is_budget_public' => true,
                'tanggal_kegiatan' => now('Asia/Jakarta')->subDays(12)->format('Y-m-d'),
            ],
        ];

        foreach ($items as $item) {
            Kegiatan::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }

    private function seedSurveys(User $admin, User $budi, User $bagas, User $siti): void
    {
        // 1. Active Survey with all 5 question types + 2 responses (leaving $siti & $admin able to test submitting)
        $active = Survey::updateOrCreate(
            ['slug' => 'prioritas-program-kerja-padukuhan-2027'],
            [
                'title' => 'Survei Prioritas Program Kerja Padukuhan Mancokuto 2027',
                'purpose' => 'Menghimpun aspirasi warga sebagai dasar penetapan prioritas pembangunan dan kegiatan sosial tahun 2027.',
                'description' => 'Mohon luangkan waktu 3 menit untuk mengisi survei ini. Setiap akun warga terverifikasi dapat mengirimkan satu tanggapan, dan hanya ringkasan agregat yang ditampilkan secara publik.',
                'organizer' => 'Pengurus Padukuhan Mancokuto',
                'status' => SurveyStatus::Active,
                'eligibility_rule' => 'verified_resident',
                'allow_multiple_responses' => false,
                'result_visibility' => SurveyResultVisibility::AggregatePublic,
                'starts_at' => now('Asia/Jakarta')->subDays(3),
                'ends_at' => now('Asia/Jakarta')->addDays(21),
                'created_by' => $admin->id,
                'published_at' => now('Asia/Jakarta')->subDays(3),
            ]
        );

        if ($active->questions()->count() === 0) {
            $q1 = $active->questions()->create([
                'question_text' => 'Program infrastruktur mana yang paling mendesak untuk diprioritaskan tahun depan?',
                'type' => SurveyQuestionType::SingleChoice,
                'is_required' => true,
                'display_order' => 1,
                'config' => ['section' => 'Prioritas Lingkungan'],
            ]);
            $q1Opts = $q1->options()->createMany([
                ['option_text' => 'Penambahan penerangan jalan umum (PJU) gang permukiman', 'display_order' => 1],
                ['option_text' => 'Perbaikan saluran drainase dan gorong-gorong', 'display_order' => 2],
                ['option_text' => 'Peremajaan fasilitas Balai Padukuhan & Posyandu', 'display_order' => 3],
                ['option_text' => 'Pengembangan titik Bank Sampah dan penghijauan', 'display_order' => 4],
            ]);

            $q2 = $active->questions()->create([
                'question_text' => 'Hari dan waktu apa yang paling sesuai untuk pelaksanaan kerja bakti warga?',
                'type' => SurveyQuestionType::MultipleChoice,
                'is_required' => true,
                'display_order' => 2,
                'config' => ['section' => 'Partisipasi Kegiatan'],
            ]);
            $q2Opts = $q2->options()->createMany([
                ['option_text' => 'Sabtu pagi (07.00 – 09.30 WIB)', 'display_order' => 1],
                ['option_text' => 'Minggu pagi (07.00 – 09.30 WIB)', 'display_order' => 2],
                ['option_text' => 'Minggu sore (15.30 – 17.30 WIB)', 'display_order' => 3],
            ]);

            $q3 = $active->questions()->create([
                'question_text' => 'Bagaimana penilaian Anda terhadap keterbukaan informasi dan layanan pengurus saat ini?',
                'type' => SurveyQuestionType::RatingScale,
                'is_required' => true,
                'display_order' => 3,
                'config' => ['min' => 1, 'max' => 5, 'section' => 'Evaluasi Layanan'],
            ]);

            $q4 = $active->questions()->create([
                'question_text' => 'Wilayah RT tempat tinggal Anda (opsional)',
                'type' => SurveyQuestionType::ShortText,
                'is_required' => false,
                'display_order' => 4,
                'config' => ['section' => 'Evaluasi Layanan'],
            ]);

            $q5 = $active->questions()->create([
                'question_text' => 'Sampaikan usulan tambahan untuk kemajuan Padukuhan Mancokuto',
                'type' => SurveyQuestionType::LongText,
                'is_required' => false,
                'display_order' => 5,
                'config' => ['section' => 'Evaluasi Layanan'],
            ]);

            // Seed 2 realistic responses (Budi & Bagas) so aggregate charts are immediately meaningful
            foreach ([[$budi, 0, [1], 5, 'RT 01'], [$bagas, 1, [0, 1], 4, 'RT 03']] as [$respondent, $optIdx, $multiIdxs, $rating, $rtLabel]) {
                $resp = SurveyResponse::firstOrCreate(
                    ['single_response_key' => $active->id.':'.$respondent->id],
                    [
                        'survey_id' => $active->id,
                        'user_id' => $respondent->id,
                        'submitted_at' => now('Asia/Jakarta')->subDay(),
                        'version_metadata' => ['question_count' => 5],
                    ]
                );
                if ($resp->answers()->count() === 0) {
                    $resp->answers()->createMany([
                        ['survey_question_id' => $q1->id, 'answer_payload' => ['option_id' => $q1Opts[$optIdx]->id]],
                        ['survey_question_id' => $q2->id, 'answer_payload' => ['option_ids' => array_map(fn ($i) => $q2Opts[$i]->id, $multiIdxs)]],
                        ['survey_question_id' => $q3->id, 'answer_payload' => ['rating' => $rating]],
                        ['survey_question_id' => $q4->id, 'answer_payload' => ['text' => $rtLabel]],
                        ['survey_question_id' => $q5->id, 'answer_payload' => ['text' => 'Mohon jadwal kerja bakti diumumkan minimal H-3 melalui portal.']],
                    ]);
                }
            }
        }

        // 2. Scheduled (Upcoming) Survey
        $upcoming = Survey::updateOrCreate(
            ['slug' => 'usulan-kegiatan-peringatan-hari-kemerdekaan'],
            [
                'title' => 'Penjaringan Usulan Kegiatan Peringatan Hari Kemerdekaan',
                'purpose' => 'Menjaring ide lomba edukatif, pentas seni warga, dan malam tirakatan bersama Karang Taruna.',
                'description' => 'Survei akan segera dibuka pada pekan depan bagi seluruh warga terverifikasi Padukuhan Mancokuto.',
                'organizer' => 'Karang Taruna Mancokuto',
                'status' => SurveyStatus::Scheduled,
                'eligibility_rule' => 'verified_resident',
                'allow_multiple_responses' => false,
                'result_visibility' => SurveyResultVisibility::AggregatePublic,
                'starts_at' => now('Asia/Jakarta')->addDays(7),
                'ends_at' => now('Asia/Jakarta')->addDays(25),
                'created_by' => $admin->id,
                'published_at' => null,
            ]
        );

        if ($upcoming->questions()->count() === 0) {
            $uq = $upcoming->questions()->create([
                'question_text' => 'Jenis kegiatan utama yang paling Anda harapkan pada peringatan tahun ini?',
                'type' => SurveyQuestionType::SingleChoice,
                'is_required' => true,
                'display_order' => 1,
            ]);
            $uq->options()->createMany([
                ['option_text' => 'Jalan sehat dan bazar UMKM warga', 'display_order' => 1],
                ['option_text' => 'Pentas seni budaya lintas RT', 'display_order' => 2],
                ['option_text' => 'Lomba anak-anak dan kerja bakti hias kampung', 'display_order' => 3],
            ]);
        }

        // 3. Closed Survey with public aggregate results
        $closed = Survey::updateOrCreate(
            ['slug' => 'evaluasi-layanan-bank-sampah-semester-lalu'],
            [
                'title' => 'Evaluasi Layanan Kebersihan & Bank Sampah Semester Lalu',
                'purpose' => 'Mengukur kepuasan warga terhadap jadwal penimbangan Bank Sampah serta kebersihan titik kumpul lingkungan.',
                'description' => 'Periode pengisian telah ditutup. Ringkasan hasil agregat dipublikasikan untuk transparansi bersama.',
                'organizer' => 'Pengelola Bank Sampah Mancokuto',
                'status' => SurveyStatus::Closed,
                'eligibility_rule' => 'verified_resident',
                'allow_multiple_responses' => false,
                'result_visibility' => SurveyResultVisibility::AggregatePublic,
                'starts_at' => now('Asia/Jakarta')->subDays(45),
                'ends_at' => now('Asia/Jakarta')->subDays(10),
                'created_by' => $admin->id,
                'published_at' => now('Asia/Jakarta')->subDays(45),
            ]
        );

        if ($closed->questions()->count() === 0) {
            $cq1 = $closed->questions()->create([
                'question_text' => 'Apakah jadwal penimbangan Bank Sampah setiap pekan kedua sudah sesuai?',
                'type' => SurveyQuestionType::SingleChoice,
                'is_required' => true,
                'display_order' => 1,
            ]);
            $cOpts = $cq1->options()->createMany([
                ['option_text' => 'Sudah sesuai dan memudahkan warga', 'display_order' => 1],
                ['option_text' => 'Perlu ditambah menjadi dua kali sebulan', 'display_order' => 2],
                ['option_text' => 'Belum sempat berpartisipasi', 'display_order' => 3],
            ]);

            $cq2 = $closed->questions()->create([
                'question_text' => 'Tingkat kepuasan terhadap kebersihan lingkungan Padukuhan',
                'type' => SurveyQuestionType::RatingScale,
                'is_required' => true,
                'display_order' => 2,
                'config' => ['min' => 1, 'max' => 5],
            ]);

            foreach ([[$siti, 0, 5], [$budi, 0, 4], [$bagas, 1, 4]] as [$respUser, $optIdx, $rating]) {
                $resp = SurveyResponse::firstOrCreate(
                    ['single_response_key' => $closed->id.':'.$respUser->id],
                    [
                        'survey_id' => $closed->id,
                        'user_id' => $respUser->id,
                        'submitted_at' => now('Asia/Jakarta')->subDays(15),
                        'version_metadata' => ['question_count' => 2],
                    ]
                );
                if ($resp->answers()->count() === 0) {
                    $resp->answers()->createMany([
                        ['survey_question_id' => $cq1->id, 'answer_payload' => ['option_id' => $cOpts[$optIdx]->id]],
                        ['survey_question_id' => $cq2->id, 'answer_payload' => ['rating' => $rating]],
                    ]);
                }
            }
        }
    }

    private function seedReports(User $admin, User $siti, User $budi, User $bagas): void
    {
        if (CitizenReport::query()->exists()) {
            return;
        }

        // Report 1: Menunggu Informasi (owned by Siti)
        $r1 = CitizenReport::query()->create([
            'reference_number' => 'LPR-2026-A4F9C21B',
            'user_id' => $siti->id,
            'category' => 'Infrastruktur & Jalan',
            'title' => 'Lampu penerangan jalan di pertigaan Gang Melati RT 02 padam',
            'description' => 'Sejak tiga malam terakhir lampu PJU di sudut timur Gang Melati padam total sehingga area tikungan gelap saat warga melintas malam hari.',
            'location' => 'Pertigaan Gang Melati, RT 02 / RW 01',
            'status' => ReportStatus::MenungguInformasi,
            'priority' => ReportPriority::Tinggi,
            'assigned_to' => $admin->id,
        ]);

        $r1->updates()->createMany([
            [
                'actor_id' => $siti->id,
                'from_status' => null,
                'to_status' => ReportStatus::Diterima,
                'resident_message' => 'Laporan berhasil dikirim dan menunggu peninjauan pengurus Padukuhan.',
                'internal_note' => null,
            ],
            [
                'actor_id' => $admin->id,
                'from_status' => ReportStatus::Diterima,
                'to_status' => ReportStatus::MenungguInformasi,
                'resident_message' => 'Terima kasih atas laporannya. Mohon konfirmasi apakah tiang lampu yang dimaksud berada di sebelah utara rumah Pak Harto atau di dekat pos ronda?',
                'internal_note' => 'Sudah koordinasi awal dengan teknisi swadaya RW 01 untuk pengecekan MCB.',
            ],
        ]);

        // Report 2: Diproses (owned by Budi)
        $r2 = CitizenReport::query()->create([
            'reference_number' => 'LPR-2026-B82E7D04',
            'user_id' => $budi->id,
            'category' => 'Kebersihan & Lingkungan',
            'title' => 'Saluran air sisi barat RT 03 tersumbat ranting dan pasir',
            'description' => 'Saat hujan deras air meluap sedikit ke bahu jalan karena tumpukan ranting dan endapan pasir di mulut gorong-gorong.',
            'location' => 'Jalan Mawar Barat, RT 03 / RW 01',
            'status' => ReportStatus::Diproses,
            'priority' => ReportPriority::Sedang,
            'assigned_to' => $admin->id,
        ]);

        $r2->updates()->createMany([
            [
                'actor_id' => $budi->id,
                'from_status' => null,
                'to_status' => ReportStatus::Diterima,
                'resident_message' => 'Laporan berhasil dikirim dan menunggu peninjauan pengurus Padukuhan.',
                'internal_note' => null,
            ],
            [
                'actor_id' => $admin->id,
                'from_status' => ReportStatus::Diterima,
                'to_status' => ReportStatus::Diproses,
                'resident_message' => 'Lokasi telah disurvei bersama Ketua RT 03 dan masuk agenda pembersihan tim kerja bakti akhir pekan ini.',
                'internal_note' => 'Siapkan 2 karung pasir dan linggis dari gudang balai.',
            ],
        ]);

        // Report 3: Selesai (owned by Bagas)
        $r3 = CitizenReport::query()->create([
            'reference_number' => 'LPR-2026-C71D3E92',
            'user_id' => $bagas->id,
            'category' => 'Layanan Administrasi Warga',
            'title' => 'Permintaan informasi jadwal layanan surat pengantar kependudukan',
            'description' => 'Mohon informasi jadwal pelayanan penandatanganan surat pengantar RT/Dukuh pada hari kerja.',
            'location' => 'Sekretariat Balai Padukuhan Mancokuto',
            'status' => ReportStatus::Selesai,
            'priority' => ReportPriority::Rendah,
            'assigned_to' => $admin->id,
        ]);

        $r3->updates()->createMany([
            [
                'actor_id' => $bagas->id,
                'from_status' => null,
                'to_status' => ReportStatus::Diterima,
                'resident_message' => 'Laporan berhasil dikirim dan menunggu peninjauan pengurus Padukuhan.',
                'internal_note' => null,
            ],
            [
                'actor_id' => $admin->id,
                'from_status' => ReportStatus::Diterima,
                'to_status' => ReportStatus::Selesai,
                'resident_message' => 'Layanan surat pengantar buka Senin–Jumat pukul 08.00–14.00 WIB di Balai Padukuhan Mancokuto dengan membawa KTP/KK asli.',
                'internal_note' => null,
            ],
        ]);
    }
}
