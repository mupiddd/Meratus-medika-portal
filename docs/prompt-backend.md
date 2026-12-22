# Prompt Backend — Arsitektur Database, Autentikasi, RBAC, CRUD Admin & Testing
## Tugas 9 (Turunan dari `docs/PRD.md` dan `AGENTS.md`)

```text
Bangun sistem backend lengkap untuk Portal Resmi "Akademi Keperawatan Meratus Medika" (Project No. 11) menggunakan Laravel 13, Eloquent ORM, Blade, Tailwind CSS, dan Alpine.js sesuai `docs/PRD.md`.

1. Basis Data & Migration (5 Tabel Utama + `users`, kompatibel MySQL & PostgreSQL):
   - Tambahkan kolom `role` (default `'editor'`, nilai: `'admin'` | `'editor'`) pada tabel `users`.
   - Buat migration dan Model Eloquent untuk:
     a. `study_programs` (name, slug unique, degree D3/D4, accreditation, short_description, description, career_prospects, image_path, sort_order, is_active).
     b. `facilities` (name, slug unique, category, location, capacity, description, image_path, is_active).
     c. `articles` (title, slug unique, category berita/pengumuman, excerpt, body, image_path, is_published, published_at, user_id FK).
     d. `trainings` [MODUL KHUSUS] (title, slug unique, certification_type, study_program_id nullable FK, organizer, instructor, start_date, end_date, schedule_time, location, mode offline/online/hybrid, quota, fee, status open/ongoing/closed/completed, registration_link, description, syllabus, poster_path, is_featured, user_id FK).
     e. `site_settings` (institution_name, tagline, director_name, director_title, director_message, director_photo_path, vision, mission, history, address, phone, email, operating_hours).
   - Buat Seeder lengkap (`DatabaseSeeder`) berisi akun uji `admin` & `editor`, 6 Program Studi resmi, 4 Fasilitas Laboratorium resmi, 8 Jadwal Pelatihan & Sertifikasi realistis, 6 Berita & Pengumuman, serta profil institusi Akademi Keperawatan Meratus Medika.

2. Autentikasi & Hak Akses (RBAC):
   - Bangun sistem login/logout berbasis Laravel session (`/login`, `/logout`) dengan tampilan selaras desain Meratus Medika.
   - Buat middleware `EnsureUserHasRole` (`role:admin`, `role:admin,editor`) dan daftarkan alias `'role'` di `bootstrap/app.php`.
   - Aturan akses:
     - `admin` & `editor`: `/admin` (Dashboard), `/admin/articles` (Berita & Pengumuman), `/admin/trainings` (Jadwal Pelatihan & Sertifikasi).
     - Hanya `admin` (`editor` wajib menerima HTTP 403 Forbidden): `/admin/study-programs`, `/admin/facilities`, `/admin/settings`, dan `/admin/users` (Manajemen Pengguna).

3. CRUD Admin, Validasi Server, Slug Unik, Paginasi & Upload Media:
   - Seluruh form CRUD memiliki validasi server ketat, pesan error inline, flash notification sukses, paginasi server-side, dan pencarian.
   - Buat helper `MediaStorage` / layanan penyimpanan gambar yang mendukung disk lokal (`public`) saat pengembangan MySQL lokal dan langsung berpindah ke **Supabase Storage** (via HTTP Storage API / public bucket) ketika variabel `SUPABASE_URL` & `SUPABASE_SERVICE_ROLE_KEY` dikonfigurasi (Tugas 11).
   - Pastikan pembuatan `slug` unik otomatis pada `articles`, `study_programs`, `facilities`, dan `trainings`.

4. Pengujian Otomatis (`php artisan test`):
   - Buat minimal 6 Feature Test di `tests/Feature/`:
     1. Akses halaman publik (Beranda, Profil, Program Studi, Fasilitas, Pelatihan + filter/search, Berita & Pengumuman) mengembalikan 200 OK.
     2. Proteksi autentikasi: tamu yang mengakses `/admin` dan `/admin/trainings` dialihkan ke `/login`.
     3. Pembuktian RBAC 403: pengguna ber-role `editor` DITOLAK dengan status HTTP 403 Forbidden saat mengakses `/admin/users`, `/admin/study-programs`, `/admin/facilities`, dan `/admin/settings`.
     4. CRUD Manajemen Pengguna oleh `admin` (create, update, delete, validasi server).
     5. CRUD Modul Khusus `trainings` (Jadwal Pelatihan & Sertifikasi) oleh `editor` & `admin`, termasuk validasi server dan jaminan slug unik bila judul duplikat.
     6. CRUD Berita & Pengumuman (`articles`) beserta kemunculannya di halaman publik dan paginasi.
```
