# Product Requirements Document (PRD)
## Portal Resmi & Sistem Manajemen Konten — Akademi Keperawatan Meratus Medika

| Informasi | Detail |
| :--- | :--- |
| **Nomor Project** | 11 (Akademi Keperawatan) |
| **Institusi** | Akademi Keperawatan Meratus Medika |
| **Modul Khusus** | Jadwal Pelatihan dan Sertifikasi (`trainings`) |
| **Pengembang** | Muhammad Ridho Mufid (NIM: C030325143) |
| **Mata Kuliah** | Praktik WEB — Teknik Informatika Semester III |
| **Dosen Pengampu** | Arifin Noor Asyikin |
| **Stack Teknologi** | Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) -> PostgreSQL (Supabase), Supabase Storage, Vercel |

---

## 1. Latar Belakang & Tujuan Produk

**Akademi Keperawatan Meratus Medika** membutuhkan portal web institusi resmi yang modern, informatif, serta mudah dikelola untuk menjangkau calon mahasiswa (Generasi Z), mahasiswa aktif, tenaga kesehatan, dan masyarakat umum.

Tujuan utama sistem ini adalah:
1. Menyajikan informasi profil institusi secara elegan, *fresh*, dan responsif di perangkat desktop (`1366 px`) maupun mobile (`360 px`).
2. Menyediakan pusat informasi **Jadwal Pelatihan dan Sertifikasi** (seperti BTCLS, PPGD, Sertifikasi Asuhan Gizi Klinik, Pelatihan Keselamatan Kamar Operasi, dan Uji Kompetensi Sanitasi) sebagai modul unggulan yang dapat difilter dan dicari dengan cepat oleh publik.
3. Menyediakan panel admin berbasis peran (*Role-Based Access Control*) untuk `admin` dan `editor` dengan validasi server-side yang ketat dan penyimpanan media terpusat di Supabase Storage.

---

## 2. Identitas Merek & Arahan Visual

- **Nama Institusi:** Akademi Keperawatan Meratus Medika
- **Tagline:** *Excellence in Modern Healthcare & Clinical Mastery*
- **Logo:** Monogram arsitektural "MM" (siluet huruf M dan puncak Pegunungan Meratus dengan palang medis emas) — `design/logo-meratus-medika.png`.
- **Gaya Desain:** *Minimalist Luxury meets Fresh Gen-Z Healthcare* — kesan pertama yang modis, minimalis, berkelas, dan mewah, namun tetap *fresh*, dinamis, dan mudah dijelajahi oleh Generasi Z.
- **Palet Warna:**
  - **Deep Obsidian Emerald (`#0A2220`):** Warna utama header, tombol primer, footer, dan tipografi judul.
  - **Brushed Champagne Gold (`#C6A467`):** Aksen kemewahan untuk garis pembatas tipis, badge sertifikasi, ikon sorotan, dan indikator aktif.
  - **Fresh Emerald Mint (`#10B981` / `#E6F4F1`):** Aksen segar Gen-Z untuk status ketersediaan kuota pelatihan (*Pendaftaran Dibuka*), kategori, dan elemen interaktif ringan.
  - **Warm Alabaster (`#FAF9F6`) & Pure White (`#FFFFFF`):** Latar belakang bersih dengan ruang bernapas (*whitespace*) yang lega.
- **Tipografi:**
  - **Heading / Editorial Display:** `Cormorant Garamond` (selaras dengan logo serif *MERATUS MEDIKA*).
  - **UI & Body Text:** `Plus Jakarta Sans` (modern, geometris, sangat terbaca pada layar mobile 360 px).

---

## 3. Program Studi & Fasilitas Resmi

### 3.1 Program Studi (6 Prodi)
1. **D3 Keperawatan** — Pendidikan vokasi keperawatan klinik dan komunitas.
2. **D3 Gizi** — Pendidikan vokasi tata laksana dietetik dan gizi masyarakat.
3. **D3 Kesehatan Lingkungan** — Pendidikan vokasi sanitasi, pengawasan kualitas udara, air, dan lingkungan sehat.
4. **D3 Anestesi** — Pendidikan vokasi kepenataan anestesi dan pendampingan tindakan perioperatif.
5. **D4 Keperawatan** — Sarjana Terapan Keperawatan dengan fokus manajemen asuhan klinik lanjutan dan gawat darurat.
6. **D4 Gizi** — Sarjana Terapan Gizi dan Dietetika dengan keahlian terapi gizi medis modern.

### 3.2 Fasilitas Utama (4 Laboratorium)
1. **Laboratorium Keperawatan Dasar** — Ruang simulasi bangsal rawat inap, manekin klinis modern, dan instrumen asuhan keperawatan fundamental.
2. **Laboratorium Dietetik** — Dapur klinis formulasi diet pasien, analisis status gizi, dan konseling nutrisi.
3. **Laboratorium Kamar Operasi** — Simulasi ruang bedah steril, mesin anestesi, monitor hemodinamik, dan instrumen perioperatif.
4. **Laboratorium Penyehatan Udara & Kebisingan** — Peralatan sampling kualitas udara ambien, *sound level meter*, *lux meter*, dan uji kualitas lingkungan.

---

## 4. Fitur Publik (Frontend)

Seluruh halaman publik dapat diakses tanpa login, mendukung navigasi responsif (desktop `1366 px` dan mobile `360 px` dengan menu drawer Alpine.js), serta memiliki URL berbasis `slug` unik.

1. **Beranda (`/`)**
   - **Navbar:** Logo Meratus Medika, tautan navigasi (Beranda, Profil, Program Studi, Fasilitas, Pelatihan & Sertifikasi, Berita & Pengumuman), serta tombol aksi cepat (Jadwal Pelatihan / Login Admin).
   - **Hero Section:** Visual berkelas dengan tajuk utama, subjudul, dua CTA (*Jelajahi Pelatihan & Sertifikasi* dan *Lihat Program Studi*), serta kartu statistik singkat (6 Program Studi, 4 Laboratorium Terpadu, 100% Terakreditasi, Jadwal Sertifikasi Aktif).
   - **Sambutan Direktur:** Foto/ilustrasi representatif, kutipan sambutan Direktur Akademi Keperawatan Meratus Medika, nama & jabatan.
   - **Sorotan Jadwal Pelatihan & Sertifikasi (Modul Khusus):** 3 kartu pelatihan unggulan mendatang dengan badge jenis sertifikasi, tanggal, mode (`Offline`/`Online`/`Hybrid`), status kuota, dan biaya.
   - **Ringkasan Visi & Misi:** Tata letak editorial 2 kolom yang kontras dan rapi.
   - **Sorotan Program Studi:** Grid 6 Program Studi dengan badge jenjang (`D3`/`D4`) dan tautan ke detail.
   - **Sorotan Fasilitas Laboratorium:** Grid 4 Laboratorium dengan foto, kapasitas, dan deskripsi singkat.
   - **Berita & Pengumuman Terbaru:** Tab interaktif (Alpine.js) atau dua blok terstruktur untuk Berita Kampus dan Pengumuman Akademik.
   - **Footer:** Logo, alamat kampus, kontak, tautan cepat, jam operasional, dan hak cipta.
2. **Profil & Visi-Misi (`/profil`)**
   - Sejarah singkat, Sambutan Direktur lengkap, Visi, Misi, dan nilai-nilai inti institusi.
3. **Program Studi (`/program-studi` & `/program-studi/{slug}`)**
   - Daftar seluruh 6 program studi dengan filter jenjang (`Semua`, `D3`, `D4`).
   - Halaman detail program studi mencakup deskripsi lengkap, akreditasi, prospek karier, serta daftar pelatihan/sertifikasi terkait prodi tersebut.
4. **Fasilitas (`/fasilitas` & `/fasilitas/{slug}`)**
   - Galeri 4 laboratorium beserta detail lokasi, kapasitas, kategori, dan deskripsi fasilitas.
5. **Jadwal Pelatihan & Sertifikasi — Modul Khusus (`/pelatihan` & `/pelatihan/{slug}`)**
   - Pencarian berdasarkan judul/penyelenggara/instruktur.
   - Filter berdasarkan **Status** (`open`, `ongoing`, `closed`, `completed`), **Mode** (`offline`, `online`, `hybrid`), **Program Studi terkait**, dan **Jenis Sertifikasi**.
   - Paginasi server-side.
   - Halaman detail pelatihan (`/pelatihan/{slug}`) menampilkan poster, jadwal tanggal & jam, lokasi, instruktur, penyelenggara, kuota, biaya (atau label *Gratis*), deskripsi lengkap, silabus/materi pelatihan, serta tautan/tombol informasi pendaftaran.
6. **Berita & Pengumuman (`/berita`, `/pengumuman`, dan `/artikel/{slug}`)**
   - Halaman daftar dengan filter kategori (`berita` / `pengumuman`), pencarian kata kunci, dan paginasi server-side.
   - Halaman detail artikel dengan gambar sampul, tanggal terbit, penulis, isi artikel, dan artikel terkait.

---

## 5. Fitur Admin & Hak Akses (Backend)

Panel admin diakses melalui `/login` (autentikasi sesi Laravel) dan berada di bawah prefix `/admin`.

### 5.1 Matriks Hak Akses (RBAC)

| Modul / Fitur | `admin` | `editor` | Keterangan |
| :--- | :---: | :---: | :--- |
| Login & Logout | Ya | Ya | Autentikasi berbasis session Laravel |
| Dashboard Ringkasan (`/admin`) | Ya | Ya | Statistik konten, jadwal pelatihan aktif, aktivitas terbaru |
| CRUD Berita & Pengumuman (`/admin/articles`) | Ya | Ya | Kelola berita & pengumuman + upload gambar sampul |
| CRUD Jadwal Pelatihan & Sertifikasi (`/admin/trainings`) | Ya | Ya | Modul khusus: jadwal, kuota, status, silabus, upload poster |
| CRUD Program Studi (`/admin/study-programs`) | Ya | **Ditolak (403)** | Hanya admin |
| CRUD Fasilitas (`/admin/facilities`) | Ya | **Ditolak (403)** | Hanya admin |
| Pengaturan Profil, Sambutan & Visi-Misi (`/admin/settings`) | Ya | **Ditolak (403)** | Hanya admin |
| Manajemen Pengguna (`/admin/users`) | Ya | **Ditolak (403)** | Hanya admin; dibuktikan melalui Feature Test 403 |

### 5.2 Ketentuan Fungsional CRUD Admin
- **Validasi Server-Side:** Menggunakan Laravel Form Request / `$request->validate()` dengan pesan error yang jelas di UI.
- **Slug Unik Otomatis:** Dibentuk otomatis dari judul/nama dan dijamin unik (menambahkan akhiran numerik bila judul sama).
- **Paginasi & Pencarian:** Setiap daftar tabel di admin mendukung pencarian dan paginasi (`paginate(10)`).
- **Unggah Gambar:** Mendukung upload gambar (`jpg`, `jpeg`, `png`, `webp`, maks 2 MB). Pada tahap lokal disimpan di disk `public`, dan pada tahap Tugas 11 dimigrasikan ke **Supabase Storage** (bucket publik via S3-compatible/Storage API) tanpa mengubah alur kerja pengguna.

---

## 6. Perancangan Basis Data

Memenuhi syarat minimal 4 tabel utama selain `users` (total **5 tabel utama** + `users`):

1. **`users`**
   - `id`, `name`, `email` (unique), `email_verified_at`, `password`, `role` (`admin` | `editor`, default `editor`), `remember_token`, `timestamps`.
2. **`study_programs`**
   - `id`, `name`, `slug` (unique), `degree` (`D3` | `D4`), `accreditation`, `short_description`, `description`, `career_prospects`, `image_path` (nullable), `sort_order`, `is_active`, `timestamps`.
3. **`facilities`**
   - `id`, `name`, `slug` (unique), `category`, `location`, `capacity`, `description`, `image_path` (nullable), `is_active`, `timestamps`.
4. **`articles`** (Berita & Pengumuman)
   - `id`, `title`, `slug` (unique), `category` (`berita` | `pengumuman`), `excerpt`, `body`, `image_path` (nullable), `is_published`, `published_at` (nullable), `user_id` (FK -> `users.id`), `timestamps`.
5. **`trainings`** *(Tabel Modul Khusus — Jadwal Pelatihan dan Sertifikasi)*
   - `id`, `title`, `slug` (unique), `certification_type`, `study_program_id` (nullable FK -> `study_programs.id`), `organizer`, `instructor`, `start_date`, `end_date`, `schedule_time`, `location`, `mode` (`offline` | `online` | `hybrid`), `quota`, `fee` (unsignedBigInteger), `status` (`open` | `ongoing` | `closed` | `completed`), `registration_link` (nullable), `description`, `syllabus` (nullable), `poster_path` (nullable), `is_featured` (boolean), `user_id` (FK -> `users.id`), `timestamps`.
6. **`site_settings`**
   - `id`, `institution_name`, `tagline`, `director_name`, `director_title`, `director_message`, `director_photo_path` (nullable), `vision`, `mission`, `history`, `address`, `phone`, `email`, `operating_hours`, `timestamps`.

---

## 7. Kebutuhan Non-Fungsional & Keamanan

- **Responsivitas:** Layout teruji rapi tanpa *horizontal overflow* pada lebar layar `360 px` (mobile) dan `1366 px` (desktop).
- **Keamanan:** Proteksi CSRF aktif pada semua form, hashing password Bcrypt/Argon2, middleware otorisasi peran (`RoleMiddleware`), sanitasi output Blade (`{{ }}`), dan kredensial sensitif (`.env`, API key, password database) dilarang keras masuk ke repositori Git.
- **Database Cloud:** PostgreSQL di Supabase dengan **Data API dinonaktifkan** (sesuai ketentuan Tugas 10), koneksi langsung via PostgreSQL connection string / pooler, dan penyimpanan gambar di Supabase Storage.

---

## 8. Kriteria Selesai (*Definition of Done*)

Proyek dinyatakan selesai apabila seluruh poin berikut terpenuhi dan terverifikasi:
1. Dokumen `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, `docs/prompt-frontend.md`, dan `docs/prompt-backend.md` tersimpan lengkap di repositori.
2. Desain antarmuka selesai dibuat di Google Stitch dengan minimal 2 kali revisi dan diekspor ke folder `design/` via MCP Stitch.
3. Aplikasi dibangun dengan **Laravel 13**, Blade, Tailwind CSS, dan Alpine.js serta dikelola dalam repositori Git.
4. Seluruh fitur publik (hero, sambutan, visi-misi, 6 prodi, 4 fasilitas, berita, pengumuman, footer, dan modul khusus Jadwal Pelatihan & Sertifikasi) tampil rapi pada lebar `360 px` dan `1366 px`.
5. Autentikasi login, hak akses `admin` dan `editor`, serta seluruh CRUD admin (termasuk validasi server, paginasi, dan slug unik) berjalan normal.
6. Minimal **5 feature test** (termasuk uji `editor` ditolak `403` saat mengakses manajemen pengguna) lulus 100% saat menjalankan `php artisan test`.
7. Database berhasil dijalankan di MySQL lokal, lalu dimigrasikan ke **PostgreSQL Supabase** (`php artisan migrate --seed` sukses, Data API nonaktif), dan upload gambar tersimpan di **Supabase Storage**.
8. Aplikasi berhasil di-deploy ke **Vercel** dan seluruh halaman publik maupun admin dapat diakses dan diuji langsung melalui internet.
