# Prompt Frontend — Halaman Publik Portal Akademi Keperawatan Meratus Medika
## Tugas 8 (Turunan dari `docs/PRD.md` dan Desain `design/`)

```text
Bangun seluruh tampilan halaman publik Portal Resmi "Akademi Keperawatan Meratus Medika" menggunakan Laravel 13 Blade Templates, Tailwind CSS, dan Alpine.js dengan mengacu pada `docs/PRD.md`, `AGENTS.md`, serta hasil ekspor desain Google Stitch di folder `design/`.

Ketentuan Desain & Responsivitas:
1. Terapkan sistem desain "Minimalist Luxury meets Fresh Gen-Z Healthcare":
   - Warna: Deep Obsidian Emerald (#0A2220), Brushed Champagne Gold (#C6A467), Fresh Emerald Mint (#10B981 / #E6F4F1), Warm Alabaster (#FAF9F6), dan Pure White (#FFFFFF).
   - Tipografi: Google Fonts `Cormorant Garamond` untuk judul editorial dan `Plus Jakarta Sans` untuk UI/isi teks.
   - Logo resmi: gunakan `public/images/logo-meratus-medika.png` (Logo v2 monogram arsitektural MM).
2. Pastikan seluruh halaman tampil rapi, proporsional, dan bebas horizontal overflow pada lebar layar 360 px (mobile) dan 1366 px (desktop).
3. Gunakan Alpine.js untuk komponen interaktif ringan:
   - Mobile navigation drawer (hamburger menu responsif pada layar 360 px).
   - Tab/filter cepat pada Berita & Pengumuman serta kategori Pelatihan di beranda.
   - Sticky navbar dengan transisi halus dan dropdown/modal informasi pendaftaran pelatihan.

Daftar Halaman & Komponen Blade:
1. Layout Utama (`resources/views/layouts/public.blade.php`):
   - Sticky top navbar (logo, tautan Beranda, Profil, Program Studi, Fasilitas, Pelatihan & Sertifikasi, Berita & Pengumuman, tombol Login Portal Admin).
   - Mobile drawer responsif (Alpine.js).
   - Footer Deep Obsidian Emerald dengan alamat, kontak, tautan cepat, jam layanan, dan hak cipta.
2. Beranda (`resources/views/public/home.blade.php`):
   - Hero section berkelas dengan CTA ganda ("Jelajahi Pelatihan & Sertifikasi" & "Lihat Program Studi") serta bilah statistik glassmorphism (6 Program Studi, 4 Laboratorium Terpadu, Jadwal Sertifikasi Aktif).
   - Sambutan Direktur Akademi Keperawatan Meratus Medika.
   - Modul Khusus Unggulan: Sorotan Jadwal Pelatihan & Sertifikasi mendatang lengkap dengan status kuota, tanggal, mode (Offline/Online/Hybrid), biaya/Gratis, dan tautan detail.
   - Blok Visi & Misi bernuansa Deep Obsidian Emerald + aksen Champagne Gold.
   - Grid 6 Program Studi: D3 Keperawatan, D3 Gizi, D3 Kesehatan Lingkungan, D3 Anestesi, D4 Keperawatan, D4 Gizi.
   - Grid 4 Fasilitas Laboratorium: Laboratorium Keperawatan Dasar, Laboratorium Dietetik, Laboratorium Kamar Operasi, Laboratorium Penyehatan Udara & Kebisingan.
   - Berita & Pengumuman Terbaru dengan tab filter Alpine.js.
3. Halaman Profil & Visi-Misi (`resources/views/public/profile.blade.php`).
4. Halaman Daftar & Detail Program Studi (`resources/views/public/programs/index.blade.php` & `show.blade.php`) dengan filter jenjang D3/D4 serta daftar pelatihan terkait prodi.
5. Halaman Daftar & Detail Fasilitas (`resources/views/public/facilities/index.blade.php` & `show.blade.php`).
6. Halaman Modul Khusus — Katalog & Detail Jadwal Pelatihan & Sertifikasi (`resources/views/public/trainings/index.blade.php` & `show.blade.php`):
   - Form pencarian kata kunci, filter Program Studi, Mode (Offline/Online/Hybrid), dan Status (Dibuka/Berlangsung/Ditutup/Selesai).
   - Kartu jadwal dengan badge sertifikasi, indikator sisa kuota, jadwal tanggal & jam, lokasi, biaya, dan paginasi server-side.
   - Halaman detail menampilkan poster, silabus, penyelenggara, instruktur, jadwal lengkap, dan informasi pendaftaran.
7. Halaman Daftar & Detail Berita/Pengumuman (`resources/views/public/articles/index.blade.php` & `show.blade.php`) dengan pencarian, filter kategori, dan paginasi server-side.
```
