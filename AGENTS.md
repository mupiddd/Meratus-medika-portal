# AGENTS.md — Panduan Kerja Agen untuk Portal Akademi Keperawatan Meratus Medika

Dokumen ini menjadi panduan utama bagi agen AI (Antigravity IDE, OpenCode, dan MCP tools) selama perancangan, pengembangan, pengujian, dan deployment proyek **Portal Akademi Keperawatan Meratus Medika** (Project No. 11).

## 1. Konteks Proyek
- **Institusi:** Akademi Keperawatan Meratus Medika
- **Modul Khusus:** Jadwal Pelatihan dan Sertifikasi (`trainings`)
- **Sumber Kebenaran Utama:** `docs/PRD.md`
- **Aset Desain & Logo:** `design/` (Logo utama: `design/logo-meratus-medika.png`)

## 2. Stack Wajib & Konvensi Teknis
- **Framework:** Laravel 13 (PHP 8.3+)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js (tanpa SPA React/Vue)
- **Database Lokal:** MySQL (XAMPP) saat pengembangan awal, kemudian migrasi penuh ke **PostgreSQL (Supabase)**
- **Penyimpanan Media:** Lokal (`public` disk) saat tahap awal, lalu **Supabase Storage** untuk tahap produksi/cloud
- **Deployment:** Vercel

## 3. Prinsip Desain & UI
- **Identitas Visual:** *Minimalist Luxury meets Fresh Gen-Z Healthcare*.
- **Palet Warna:**
  - Deep Obsidian Emerald: `#0A2220`
  - Brushed Champagne Gold: `#C6A467`
  - Fresh Emerald Mint: `#10B981` / `#E6F4F1`
  - Warm Alabaster: `#FAF9F6`
- **Tipografi:** `Cormorant Garamond` (heading/editorial) & `Plus Jakarta Sans` (body/UI).
- **Responsivitas Wajib:** Semua halaman publik dan admin wajib rapi tanpa horizontal scroll pada lebar **360 px** (mobile) dan **1366 px** (desktop).

## 4. Aturan Arsitektur Backend & Keamanan
- **Tabel Utama:** Minimal 4 tabel utama selain `users`: `study_programs`, `facilities`, `articles`, `trainings` (modul khusus), dan `site_settings`.
- **RBAC (2 Role):**
  - `admin`: Akses penuh semua modul admin termasuk `users`, `study_programs`, `facilities`, dan `site_settings`.
  - `editor`: Hanya boleh mengakses dashboard, `articles` (Berita & Pengumuman), dan `trainings` (Jadwal Pelatihan & Sertifikasi). Akses ke `users`, `study_programs`, `facilities`, dan `site_settings` wajib mengembalikan HTTP **403 Forbidden**.
- **Validasi & Integritas Data:**
  - Semua input form wajib divalidasi di server (FormRequest atau `$request->validate()`).
  - Konten publik (`articles`, `study_programs`, `facilities`, `trainings`) wajib memiliki kolom `slug` yang unik dan dihasilkan otomatis.
  - Semua daftar konten wajib menggunakan paginasi server-side.
- **Keamanan Git:**
  - Dilarang keras meng-commit file `.env`, API key, token, atau kredensial database ke GitHub.

## 5. Standar Pengujian (*Testing*)
- Sebelum migrasi cloud maupun deploy, wajib menjalankan `php artisan test` dan memastikan seluruh pengujian lulus.
- Minimal terdapat **5 Feature Test**, wajib mencakup:
  1. Halaman publik utama dan modul khusus `/pelatihan` dapat diakses (`200 OK`) beserta filter/pencarian.
  2. Pengguna belum login dialihkan ke `/login` saat mengakses `/admin`.
  3. Role `editor` **ditolak (`403 Forbidden`)** saat mengakses manajemen pengguna (`/admin/users`).
  4. Role `admin` dapat membuat, mengubah, dan menghapus pengguna serta data master.
  5. Role `editor` / `admin` dapat melakukan CRUD pada modul khusus `trainings` dengan validasi server dan pembuatan `slug` unik.
  6. CRUD Berita & Pengumuman (`articles`) dengan paginasi dan tampilan di halaman publik.

## 6. Alur Dokumentasi Bukti
- Simpan seluruh prompt yang digunakan di folder `docs/`:
  - `docs/PRD.md`
  - `docs/prompt-desain.md`
  - `docs/prompt-frontend.md`
  - `docs/prompt-backend.md`
- Simpan ekspor desain Stitch di folder `design/`.
- Simpan seluruh tangkapan layar bukti pengerjaan di folder `docs/screenshots/`.
