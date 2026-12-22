<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Facility;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\Training;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $mediaPrefix = (filled(config('services.supabase.url')) && ! app()->runningUnitTests())
            ? rtrim((string) config('services.supabase.url'), '/') . '/storage/v1/object/public/' . config('services.supabase.storage_bucket', 'portal-media') . '/seed'
            : 'images';

        $heroImg = "{$mediaPrefix}/hero-campus.jpg";
        $labImg = "{$mediaPrefix}/lab-clinical.jpg";

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@meratusmedika.ac.id'],
            [
                'name' => 'Administrator Meratus Medika',
                'password' => Hash::make('AdminMeratus2026!'),
                'role' => 'admin',
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => 'editor@meratusmedika.ac.id'],
            [
                'name' => 'Editor Humas & Pelatihan',
                'password' => Hash::make('EditorMeratus2026!'),
                'role' => 'editor',
            ]
        );

        SiteSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'institution_name' => 'Akademi Keperawatan Meratus Medika',
                'tagline' => 'Excellence in Modern Healthcare & Clinical Mastery',
                'director_name' => 'Ns. dr. H. Rahmadani Pratama, M.Kep.',
                'director_title' => 'Direktur Akademi Keperawatan Meratus Medika',
                'director_message' => 'Selamat datang di portal resmi Akademi Keperawatan Meratus Medika. Di era transformasi layanan kesehatan digital, kami berkomitmen mencetak tenaga kesehatan generasi baru yang tidak hanya tangguh secara klinis, tetapi juga adaptif, beretika mulia, dan bersertifikasi nasional. Melalui kurikulum berbasis simulasi laboratorium mutakhir serta pusat pelatihan dan sertifikasi terpadu, Meratus Medika hadir menjadi ruang bertumbuh terbaik bagi generasi muda kesehatan Indonesia.',
                'director_photo_path' => 'images/director-portrait.jpg',
                'vision' => 'Menjadi institusi pendidikan tinggi kesehatan vokasi dan sarjana terapan yang unggul, modern, berdaya saing global, serta menjadi rujukan pelatihan dan sertifikasi kompetensi kesehatan di kawasan Kalimantan dan Indonesia pada tahun 2030.',
                'mission' => implode("\n", [
                    'Menyelenggarakan pendidikan tinggi kesehatan berbasis bukti klinis dan teknologi simulasi modern pada enam program studi unggulan.',
                    'Mengembangkan pusat pelatihan dan sertifikasi kompetensi terstandar nasional (BTCLS, Gizi Klinik, Keselamatan Anestesi, dan Kesehatan Lingkungan) bagi mahasiswa serta praktisi kesehatan.',
                    'Melaksanakan riset terapan dan pengabdian masyarakat yang berdampak langsung pada peningkatan derajat kesehatan masyarakat sekitar kawasan Meratus.',
                    'Membangun jejaring kemitraan strategis bersama rumah sakit rujukan, fasilitas layanan kesehatan primer, dan lembaga sertifikasi profesi.',
                ]),
                'history' => 'Didirikan dengan semangat memajukan kualitas tenaga kesehatan di Kalimantan Selatan dan Indonesia, Akademi Keperawatan Meratus Medika terus bertransformasi menjadi kampus kesehatan modern berstandar tinggi. Memadukan tradisi pelayanan humanis dengan laboratorium simulasi kelas klinik dan pusat pelatihan tersertifikasi, Meratus Medika dipercaya melahirkan ribuan lulusan siap kerja di rumah sakit nasional maupun internasional.',
                'address' => 'Jl. Kesehatan Meratus Raya No. 88, Banjarmasin, Kalimantan Selatan 70123',
                'phone' => '(0511) 327-8890 / +62 812-5588-9900',
                'email' => 'info@meratusmedika.ac.id',
                'operating_hours' => 'Senin - Jumat, 08.00 - 16.30 WITA',
            ]
        );

        $programsData = [
            [
                'name' => 'D3 Keperawatan',
                'slug' => 'd3-keperawatan',
                'degree' => 'D3',
                'accreditation' => 'Unggul (LAM-PTKes)',
                'short_description' => 'Program vokasi keperawatan yang menekankan penguasaan keterampilan asuhan klinis, kegawatdaruratan dasar, dan komunikasi terapeutik.',
                'description' => 'Program Studi D3 Keperawatan Akademi Keperawatan Meratus Medika dirancang untuk menghasilkan perawat vokasi yang cekatan, empatik, dan mahir dalam tindakan keperawatan dasar hingga penanganan gawat darurat. Mahasiswa dibekali praktik intensif di Laboratorium Keperawatan Dasar serta rotasi klinis di rumah sakit mitra rujukan.',
                'career_prospects' => 'Perawat Pelaksana Rumah Sakit, Perawat Klinik & Puskesmas, Perawat Homecare Modern, Perawat Perusahaan & Kesehatan Kerja.',
                'image_path' => $heroImg,
                'sort_order' => 1,
            ],
            [
                'name' => 'D3 Gizi',
                'slug' => 'd3-gizi',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'short_description' => 'Mencetak tenaga teknis gizi yang terampil dalam penyelenggaraan makanan institusi, formulasi diet klinis, dan edukasi nutrisi masyarakat.',
                'description' => 'Program Studi D3 Gizi memadukan ilmu pangan, biokimia nutrisi, dan praktik langsung di Laboratorium Dietetik modern. Mahasiswa dilatih menyusun menu diet terapeutik berbasis kebutuhan pasien serta melakukan asesmen status gizi masyarakat secara presisi.',
                'career_prospects' => 'Nutrisionis Rumah Sakit, Pengelola Instalasi Gizi & Katering Sehat, Konselor Gizi Puskesmas, Quality Control Industri Pangan.',
                'image_path' => $labImg,
                'sort_order' => 2,
            ],
            [
                'name' => 'D3 Kesehatan Lingkungan',
                'slug' => 'd3-kesehatan-lingkungan',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'short_description' => 'Fokus pada inspeksi sanitasi, pengendalian kualitas udara dan kebisingan, pengelolaan limbah medis, serta kesehatan lingkungan kerja.',
                'description' => 'Program Studi D3 Kesehatan Lingkungan mempersiapkan sanitarian profesional yang mampu menganalisis faktor risiko lingkungan fisik, kimia, dan biologis. Didukung penuh oleh Laboratorium Penyehatan Udara & Kebisingan untuk pengujian lapangan berbasis instrumen digital.',
                'career_prospects' => 'Tenaga Sanitasi Lingkungan RS, Analis Kualitas Lingkungan & K3, Konsultan AMDAL & Higiene Industri, Inspektur Kesehatan Lingkungan.',
                'image_path' => $labImg,
                'sort_order' => 3,
            ],
            [
                'name' => 'D3 Anestesi',
                'slug' => 'd3-anestesi',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'short_description' => 'Pendidikan vokasi khusus penatalaksanaan asuhan kepenataan anestesi pra, intra, dan pasca bedah dengan standar keselamatan ruang operasi.',
                'description' => 'Program Studi D3 Anestesi membekali mahasiswa dengan kompetensi pemantauan hemodinamik, persiapan mesin anestesi, manajemen jalan napas, serta keselamatan pasien di kamar bedah melalui simulasi intensif di Laboratorium Kamar Operasi.',
                'career_prospects' => 'Asisten Penata Anestesi RS, Tim Ruang Operasi & ICU, Spesialis Monitoring Perioperatif, Instruktur Simulasi Bedah.',
                'image_path' => $labImg,
                'sort_order' => 4,
            ],
            [
                'name' => 'D4 Keperawatan',
                'slug' => 'd4-keperawatan',
                'degree' => 'D4',
                'accreditation' => 'Unggul (LAM-PTKes)',
                'short_description' => 'Sarjana Terapan Keperawatan dengan kedalaman manajemen asuhan klinik lanjutan, kepemimpinan unit perawatan, dan kegawatdaruratan.',
                'description' => 'Program Studi Sarjana Terapan (D4) Keperawatan menggabungkan keahlian klinis tingkat lanjut dengan kemampuan manajerial dan riset terapan keperawatan. Lulusan dipersiapkan mengisi posisi strategis sebagai perawat profesional, koordinator ruang rawat, hingga praktisi keperawatan kritis bersertifikasi BTCLS.',
                'career_prospects' => 'Perawat Klinik Senior & ICU, Manajer Layanan Keperawatan, Konsultan Keperawatan Digital, Peneliti Terapan Kesehatan.',
                'image_path' => $heroImg,
                'sort_order' => 5,
            ],
            [
                'name' => 'D4 Gizi',
                'slug' => 'd4-gizi',
                'degree' => 'D4',
                'accreditation' => 'Baik Sekali',
                'short_description' => 'Sarjana Terapan Gizi & Dietetika yang berfokus pada terapi gizi medis kompleks, nutrisi olahraga, dan inovasi pangan fungsional.',
                'description' => 'Program Studi Sarjana Terapan (D4) Gizi mendidik ahli gizi terapan yang mampu menangani kasus dietetik klinis tingkat lanjut, merancang intervensi gizi berbasis data, serta mengembangkan produk pangan sehat modern untuk generasi masa kini.',
                'career_prospects' => 'Dietisien Klinis Rumah Sakit, Sports & Wellness Nutritionist, Manajer Penyelenggaraan Makanan RS, Inovator Produk Nutrisi.',
                'image_path' => $heroImg,
                'sort_order' => 6,
            ],
        ];

        $programs = [];
        foreach ($programsData as $item) {
            $programs[$item['slug']] = StudyProgram::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['is_active' => true]
            );
        }

        $facilitiesData = [
            [
                'name' => 'Laboratorium Keperawatan Dasar',
                'slug' => 'laboratorium-keperawatan-dasar',
                'category' => 'Laboratorium Klinik',
                'location' => 'Gedung Florence Nightingale, Lantai 2',
                'capacity' => 36,
                'description' => 'Dirancang menyerupai ruang rawat inap rumah sakit modern dengan 12 unit tempat tidur elektrik, manekin simulasi interaktif *high-fidelity*, instrumen pemeriksaan tanda vital digital, serta ruang observasi instruktur berkaca satu arah untuk evaluasi OSCE.',
                'image_path' => $heroImg,
            ],
            [
                'name' => 'Laboratorium Dietetik',
                'slug' => 'laboratorium-dietetik',
                'category' => 'Laboratorium Gizi & Pangan',
                'location' => 'Gedung Nutrisi Meratus, Lantai 1',
                'capacity' => 30,
                'description' => 'Fasilitas dapur klinis berstandar *food-grade* stainless steel yang dilengkapi stasiun formulasi diet pasien, timbangan analitik digital, *food model* terstandar, dan ruang simulasi konseling gizi individu maupun keluarga.',
                'image_path' => $labImg,
            ],
            [
                'name' => 'Laboratorium Kamar Operasi',
                'slug' => 'laboratorium-kamar-operasi',
                'category' => 'Laboratorium Bedah & Anestesi',
                'location' => 'Gedung Bedah Terpadu, Lantai 3',
                'capacity' => 24,
                'description' => 'Ruang simulasi bedah dan kepenataan anestesi bertekanan terkontrol dengan lampu operasi LED tanpa bayangan, mesin anestesi modern, monitor pasien multiparameter, peralatan intubasi jalan napas, serta area *scrub station* steril.',
                'image_path' => $labImg,
            ],
            [
                'name' => 'Laboratorium Penyehatan Udara & Kebisingan',
                'slug' => 'laboratorium-penyehatan-udara-kebisingan',
                'category' => 'Laboratorium Kesehatan Lingkungan',
                'location' => 'Gedung Sains Lingkungan, Lantai 2',
                'capacity' => 28,
                'description' => 'Dilengkapi instrumen pengukuran kualitas lingkungan presisi tinggi seperti *High Volume Air Sampler*, *Digital Sound Level Meter*, *Lux Meter*, *Anemometer*, dan detektor gas ambien untuk praktikum serta uji sertifikasi higiene lingkungan.',
                'image_path' => $heroImg,
            ],
        ];

        foreach ($facilitiesData as $item) {
            Facility::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['is_active' => true]
            );
        }

        $trainingsData = [
            [
                'title' => 'Pelatihan & Sertifikasi BTCLS (Basic Trauma & Cardiac Life Support) Batch IV',
                'slug' => 'pelatihan-sertifikasi-btcls-batch-iv',
                'certification_type' => 'Sertifikasi Nasional',
                'study_program_id' => $programs['d3-keperawatan']->id,
                'organizer' => 'LSP Meratus Medika x HIPGABI',
                'instructor' => 'Ns. Hendra Wijaya, M.Kep., Sp.Kep.MB',
                'start_date' => '2027-01-18',
                'end_date' => '2027-01-22',
                'schedule_time' => '08.00 - 16.30 WITA',
                'location' => 'Laboratorium Keperawatan Dasar, Kampus Meratus Medika',
                'mode' => 'offline',
                'quota' => 30,
                'fee' => 1850000,
                'status' => 'open',
                'registration_link' => 'https://meratusmedika.ac.id/daftar/btcls-batch-4',
                'description' => 'Program sertifikasi kegawatdaruratan trauma dan kardiovaskular terakreditasi Kementerian Kesehatan bagi mahasiswa tingkat akhir, lulusan baru, dan perawat praktisi. Mencakup 40% teori interaktif dan 60% simulasi *skill station* intensif.',
                'syllabus' => "Hari 1: Sistem Penanggulangan Gawat Darurat Terpadu (SPGDT) & Triage\nHari 2: Airway, Breathing Management & Bantuan Hidup Dasar (BHD)\nHari 3: Manajemen Trauma Kepala, Toraks, dan Muskuloskeletal\nHari 4: Interpretasi EKG Dasar & Algoritma Henti Jantung\nHari 5: Ujian Praktik OSCE & Evaluasi Sertifikasi",
                'poster_path' => $heroImg,
                'is_featured' => true,
            ],
            [
                'title' => 'Sertifikasi Kompetensi Asuhan Gizi Klinik & Dietetik Modern',
                'slug' => 'sertifikasi-kompetensi-asuhan-gizi-klinik',
                'certification_type' => 'Uji Kompetensi BNSP',
                'study_program_id' => $programs['d4-gizi']->id,
                'organizer' => 'Pusat Sertifikasi Meratus Medika',
                'instructor' => 'Dr. dr. Siti Aisyah Rahman, M.Gizi, RD',
                'start_date' => '2027-01-28',
                'end_date' => '2027-01-30',
                'schedule_time' => '08.30 - 16.00 WITA',
                'location' => 'Laboratorium Dietetik & Zoom Live',
                'mode' => 'hybrid',
                'quota' => 40,
                'fee' => 950000,
                'status' => 'open',
                'registration_link' => 'https://meratusmedika.ac.id/daftar/asuhan-gizi-klinik',
                'description' => 'Pelatihan intensif Proses Asuhan Gizi Terstandar (PAGT/NCP) untuk kasus penyakit metabolik, ginjal, dan perawatan intensif. Peserta mendapatkan sertifikat kompetensi serta akses modul formulasi diet digital.',
                'syllabus' => "Sesi 1: Skrining & Asesmen Status Gizi Klinis\nSesi 2: Diagnosis Gizi Berbasis Terminologi Internasional\nSesi 3: Praktik Formulasi Diet Pasien di Laboratorium Dietetik\nSesi 4: Monitoring, Evaluasi & Uji Kompetensi Kasus",
                'poster_path' => $labImg,
                'is_featured' => true,
            ],
            [
                'title' => 'Workshop & Sertifikasi Keselamatan Pasien Ruang Operasi & Kepenataan Anestesi',
                'slug' => 'workshop-sertifikasi-keselamatan-ruang-operasi-anestesi',
                'certification_type' => 'Pelatihan Kompetensi',
                'study_program_id' => $programs['d3-anestesi']->id,
                'organizer' => 'Unit Pelatihan Perioperatif Meratus Medika',
                'instructor' => 'dr. Bima Sakti Nugroho, Sp.An-TI',
                'start_date' => '2027-02-06',
                'end_date' => '2027-02-08',
                'schedule_time' => '08.00 - 15.30 WITA',
                'location' => 'Laboratorium Kamar Operasi, Gedung Bedah Terpadu',
                'mode' => 'offline',
                'quota' => 24,
                'fee' => 1450000,
                'status' => 'open',
                'registration_link' => 'https://meratusmedika.ac.id/daftar/keselamatan-anestesi',
                'description' => 'Pelatihan praktis *WHO Surgical Safety Checklist*, kalibrasi mesin anestesi, monitoring hemodinamik intraoperatif, serta penanganan krisis jalan napas di kamar operasi modern.',
                'syllabus' => "Modul 1: Protokol Sterilitas & WHO Surgical Safety Checklist\nModul 2: Pengoperasian Mesin Anestesi & Ventilator\nModul 3: Simulasi Manajemen Airway Sulit di Lab Kamar Operasi\nModul 4: Asuhan Pemulihan Pasca Anestesi (PACU)",
                'poster_path' => $labImg,
                'is_featured' => true,
            ],
            [
                'title' => 'Pelatihan Pengukuran Kualitas Udara Ambien & Pengendalian Kebisingan Kerja',
                'slug' => 'pelatihan-pengukuran-kualitas-udara-kebisingan',
                'certification_type' => 'Sertifikasi K3 & Sanitasi',
                'study_program_id' => $programs['d3-kesehatan-lingkungan']->id,
                'organizer' => 'LSP Meratus Medika x HAKLI',
                'instructor' => 'Ir. Muhammad Fajar Sidiq, M.KL',
                'start_date' => '2027-02-14',
                'end_date' => '2027-02-16',
                'schedule_time' => '08.30 - 16.00 WITA',
                'location' => 'Laboratorium Penyehatan Udara & Kebisingan',
                'mode' => 'offline',
                'quota' => 28,
                'fee' => 1100000,
                'status' => 'open',
                'registration_link' => 'https://meratusmedika.ac.id/daftar/udara-kebisingan',
                'description' => 'Membekali peserta dengan keterampilan teknis sampling partikulat udara, pengukuran intensitas kebisingan menggunakan *Sound Level Meter*, serta penyusunan laporan baku mutu lingkungan sesuai standar nasional.',
                'syllabus' => "Hari 1: Regulasi Baku Mutu Udara & Kebisingan Fasilitas Kesehatan\nHari 2: Praktik Pengukuran Instrumen di Laboratorium & Lapangan\nHari 3: Analisis Data, Pelaporan K3 Lingkungan & Evaluasi",
                'poster_path' => $heroImg,
                'is_featured' => false,
            ],
            [
                'title' => 'Pelatihan Perawatan Luka Modern (Certified Wound Care Clinician Basic)',
                'slug' => 'pelatihan-perawatan-luka-modern-cwcc',
                'certification_type' => 'Sertifikasi Nasional',
                'study_program_id' => $programs['d4-keperawatan']->id,
                'organizer' => 'Akper Meratus Medika x InWOCNA',
                'instructor' => 'Ns. Kartika Dewi Lestari, M.Kep., WOC(ET)N',
                'start_date' => '2027-02-22',
                'end_date' => '2027-02-25',
                'schedule_time' => '08.00 - 16.00 WITA',
                'location' => 'Laboratorium Keperawatan Dasar',
                'mode' => 'hybrid',
                'quota' => 35,
                'fee' => 1650000,
                'status' => 'open',
                'registration_link' => 'https://meratusmedika.ac.id/daftar/wound-care',
                'description' => 'Pelatihan komprehensif konsep *moist wound healing*, pemilihan balutan modern (*modern dressing*), serta dokumentasi pengkajian luka kronis dan luka diabetes bagi calon perawat profesional.',
                'syllabus' => "Modul 1: Fisiologi Penyembuhan Luka & Pengkajian TIME\nModul 2: Pemilihan Modern Dressing & Debridement Aman\nModul 3: Praktik Manajemen Luka Diabetes & Tekan\nModul 4: Studi Kasus & Uji Praktik Klinik",
                'poster_path' => $heroImg,
                'is_featured' => false,
            ],
            [
                'title' => 'Webinar & Sertifikasi Digital: Literasi Rekam Medis Elektronik untuk Gen-Z Nakes',
                'slug' => 'webinar-sertifikasi-rekam-medis-elektronik',
                'certification_type' => 'Workshop Klinik',
                'study_program_id' => $programs['d3-keperawatan']->id,
                'organizer' => 'Pusat Inovasi Digital Meratus Medika',
                'instructor' => 'Ns. Arif Budiman, M.Kes., C.HIS',
                'start_date' => '2026-12-28',
                'end_date' => '2026-12-29',
                'schedule_time' => '09.00 - 14.00 WITA',
                'location' => 'Zoom Meeting & LMS Meratus Medika',
                'mode' => 'online',
                'quota' => 150,
                'fee' => 0,
                'status' => 'ongoing',
                'registration_link' => 'https://meratusmedika.ac.id/daftar/rme-digital',
                'description' => 'Pelatihan daring gratis ber-e-sertifikat SKP untuk membekali mahasiswa kesehatan memahami standar integrasi SATUSEHAT, keamanan data pasien, dan dokumentasi asuhan berbasis digital.',
                'syllabus' => "Sesi 1: Arsitektur SATUSEHAT & Standar FHIR Nasional\nSesi 2: Keamanan Privasi Data Pasien & Etika Digital\nSesi 3: Simulasi Dokumentasi Asuhan Keperawatan Elektronik",
                'poster_path' => $labImg,
                'is_featured' => false,
            ],
            [
                'title' => 'Pelatihan Keamanan Pangan & HACCP untuk Instalasi Gizi Rumah Sakit',
                'slug' => 'pelatihan-keamanan-pangan-haccp-gizi',
                'certification_type' => 'Sertifikasi Kompetensi',
                'study_program_id' => $programs['d3-gizi']->id,
                'organizer' => 'Laboratorium Dietetik Meratus Medika',
                'instructor' => 'Rina Kusumawati, S.Gz., M.P.H.',
                'start_date' => '2027-03-05',
                'end_date' => '2027-03-07',
                'schedule_time' => '08.30 - 15.30 WITA',
                'location' => 'Laboratorium Dietetik',
                'mode' => 'offline',
                'quota' => 30,
                'fee' => 750000,
                'status' => 'open',
                'registration_link' => 'https://meratusmedika.ac.id/daftar/haccp-gizi',
                'description' => 'Penerapan 7 prinsip *Hazard Analysis Critical Control Point* (HACCP) pada rantai pengolahan makanan pasien rumah sakit demi menjamin keamanan pangan bebas kontaminasi.',
                'syllabus' => "Hari 1: Prinsip Higiene Sanitasi Jasaboga & GMP\nHari 2: Penyusunan Dokumen HACCP & Identifikasi CCP\nHari 3: Audit Simulasi Dapur Dietetik",
                'poster_path' => $labImg,
                'is_featured' => false,
            ],
            [
                'title' => 'Pelatihan Kegawatdaruratan Dasar BHD & AED Batch III (Alumni & Umum)',
                'slug' => 'pelatihan-bhd-aed-batch-iii',
                'certification_type' => 'Pelatihan Kompetensi',
                'study_program_id' => $programs['d3-keperawatan']->id,
                'organizer' => 'LSP Meratus Medika',
                'instructor' => 'Ns. Dimas Saputra, M.Kep.',
                'start_date' => '2026-11-12',
                'end_date' => '2026-11-13',
                'schedule_time' => '08.00 - 15.00 WITA',
                'location' => 'Laboratorium Keperawatan Dasar',
                'mode' => 'offline',
                'quota' => 30,
                'fee' => 450000,
                'status' => 'completed',
                'registration_link' => null,
                'description' => 'Pelatihan resusitasi jantung paru berkualitas tinggi dan penggunaan *Automated External Defibrillator* (AED) sesuai pedoman AHA terbaru.',
                'syllabus' => "Sesi 1: Pengenalan Henti Jantung & Aktivasi SPGDT\nSesi 2: Praktik High-Quality CPR & Penggunaan AED",
                'poster_path' => $heroImg,
                'is_featured' => false,
            ],
        ];

        foreach ($trainingsData as $item) {
            Training::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['user_id' => $admin->id]
            );
        }

        $articlesData = [
            [
                'title' => 'Akademi Keperawatan Meratus Medika Resmikan Laboratorium Kamar Operasi & Simulasi Klinik Generasi Baru',
                'slug' => 'meratus-medika-resmikan-lab-kamar-operasi-baru',
                'category' => 'berita',
                'excerpt' => 'Fasilitas simulasi bedah dan kepenataan anestesi mutakhir kini resmi beroperasi guna mendukung pembelajaran berbasis OSCE dan sertifikasi nasional.',
                'body' => "Akademi Keperawatan Meratus Medika resmi membuka fasilitas Laboratorium Kamar Operasi generasi terbaru yang dilengkapi mesin anestesi modern, monitor hemodinamik multiparameter, serta sistem perekaman evaluasi klinis.\n\nDirektur Akademi Keperawatan Meratus Medika, Ns. dr. H. Rahmadani Pratama, M.Kep., menegaskan bahwa pembaruan laboratorium ini adalah wujud nyata komitmen kampus dalam menyiapkan mahasiswa D3 Anestesi, D3 Keperawatan, dan D4 Keperawatan menghadapi standar rumah sakit internasional.\n\nSelain untuk praktikum reguler mahasiswa, laboratorium ini juga menjadi lokasi utama penyelenggaraan berbagai agenda Pelatihan dan Sertifikasi Kompetensi bagi tenaga kesehatan di seluruh Kalimantan.",
                'image_path' => $labImg,
                'is_published' => true,
                'published_at' => '2026-12-18 09:30:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => '100% Peserta BTCLS Batch III Meratus Medika Lulus Uji Kompetensi Nasional',
                'slug' => 'peserta-btcls-batch-iii-lulus-seratus-persen',
                'category' => 'berita',
                'excerpt' => 'Sebanyak 30 peserta pelatihan kegawatdaruratan trauma dan jantung dinyatakan kompeten dalam evaluasi OSCE bersama instruktur tersertifikasi.',
                'body' => "Kabar membanggakan datang dari Pusat Pelatihan dan Sertifikasi Akademi Keperawatan Meratus Medika. Seluruh 30 peserta yang mengikuti Pelatihan BTCLS Batch III berhasil meraih predikat kompeten 100%.\n\nPelatihan yang berlangsung selama lima hari di Laboratorium Keperawatan Dasar ini memadukan simulasi kasus gawat darurat nyata, manajemen jalan napas, hingga interpretasi EKG.\n\nPendaftaran untuk BTCLS Batch IV periode Januari 2027 kini telah resmi dibuka melalui halaman Jadwal Pelatihan & Sertifikasi pada portal resmi kampus.",
                'image_path' => $heroImg,
                'is_published' => true,
                'published_at' => '2026-12-15 14:00:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Mahasiswa D4 Gizi Meratus Medika Raih Juara 1 Inovasi Menu Dietetik Nasional',
                'slug' => 'mahasiswa-d4-gizi-juara-inovasi-dietetik',
                'category' => 'berita',
                'excerpt' => 'Tim mahasiswa D4 Gizi berhasil menciptakan formulasi snack fungsional rendah indeks glikemik berbasis bahan pangan lokal Kalimantan.',
                'body' => "Tim delegasi Program Studi D4 Gizi Akademi Keperawatan Meratus Medika sukses menyabet Juara 1 dalam ajang Kompetisi Dietetik Mahasiswa Nasional 2026.\n\nMelalui riset intensif di Laboratorium Dietetik kampus, tim memformulasikan makanan selingan bernutrisi tinggi untuk pasien diabetes melitus tipe 2 dengan cita rasa modern yang disukai lintas generasi.\n\nPrestasi ini semakin memperkuat reputasi Meratus Medika sebagai kampus kesehatan pilihan generasi Z yang aktif berinovasi.",
                'image_path' => $heroImg,
                'is_published' => true,
                'published_at' => '2026-12-10 11:15:00',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Pengumuman Pembukaan Pendaftaran Pelatihan & Sertifikasi Periode Januari–Maret 2027',
                'slug' => 'pengumuman-pendaftaran-pelatihan-sertifikasi-2027',
                'category' => 'pengumuman',
                'excerpt' => 'Diberitahukan kepada seluruh mahasiswa, alumni, dan praktisi kesehatan bahwa pendaftaran jadwal pelatihan kompetensi kuartal I 2027 telah dibuka.',
                'body' => "Pusat Pelatihan dan Sertifikasi Akademi Keperawatan Meratus Medika mengumumkan bahwa pendaftaran program pelatihan dan sertifikasi kompetensi periode Januari hingga Maret 2027 telah resmi dibuka.\n\nProgram yang tersedia meliputi BTCLS Batch IV, Uji Kompetensi Asuhan Gizi Klinik, Workshop Keselamatan Ruang Operasi & Anestesi, Pengukuran Kualitas Udara & Kebisingan, serta Perawatan Luka Modern.\n\nCalon peserta diharapkan memeriksa ketersediaan kuota dan persyaratan pada menu Pelatihan & Sertifikasi sebelum batas waktu penutupan.",
                'image_path' => $labImg,
                'is_published' => true,
                'published_at' => '2026-12-20 08:00:00',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Jadwal Uji Praktik Laboratorium OSCE Semester Ganjil 2026/2027',
                'slug' => 'jadwal-uji-praktik-osce-semester-ganjil',
                'category' => 'pengumuman',
                'excerpt' => 'Seluruh mahasiswa prodi D3 dan D4 wajib melakukan verifikasi kartu ujian laboratorium paling lambat 26 Desember 2026.',
                'body' => "Bagian Akademik Akademi Keperawatan Meratus Medika menginformasikan bahwa pelaksanaan Objective Structured Clinical Examination (OSCE) untuk seluruh program studi akan dimulai pada minggu pertama Januari 2027.\n\nPelaksanaan ujian tersebar di Laboratorium Keperawatan Dasar, Laboratorium Dietetik, Laboratorium Kamar Operasi, dan Laboratorium Penyehatan Udara & Kebisingan.\n\nMahasiswa dimohon memastikan kehadiran lengkap pada sesi pembekalan teknis bersama koordinator laboratorium masing-masing.",
                'image_path' => null,
                'is_published' => true,
                'published_at' => '2026-12-19 10:00:00',
                'user_id' => $editor->id,
            ],
            [
                'title' => 'Beasiswa Prestasi Generasi Kesehatan Meratus Medika Gelombang I Tahun 2027',
                'slug' => 'beasiswa-prestasi-meratus-medika-2027',
                'category' => 'pengumuman',
                'excerpt' => 'Kesempatan potongan biaya pendidikan hingga 50% bagi calon mahasiswa baru berprestasi akademik maupun non-akademik pada enam program studi.',
                'body' => "Akademi Keperawatan Meratus Medika kembali membuka program Beasiswa Prestasi Generasi Kesehatan untuk penerimaan mahasiswa baru tahun akademik 2027/2028.\n\nBeasiswa berlaku untuk seluruh program studi: D3 Keperawatan, D3 Gizi, D3 Kesehatan Lingkungan, D3 Anestesi, D4 Keperawatan, dan D4 Gizi.\n\nInformasi syarat berkas dan jadwal seleksi wawancara dapat diperoleh melalui Bagian Admisi Kampus pada jam layanan operasional.",
                'image_path' => null,
                'is_published' => true,
                'published_at' => '2026-12-16 13:45:00',
                'user_id' => $admin->id,
            ],
        ];

        foreach ($articlesData as $item) {
            Article::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
