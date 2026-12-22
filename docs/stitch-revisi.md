# Daftar Revisi Desain Google Stitch (Tugas 4 & Tugas 6)
## Proyek: Portal Akademi Keperawatan Meratus Medika (`projects/16219719180346692881`)

### Ringkasan Ekspor MCP Stitch ke `design/`
- **Design System ID:** `assets/1df2ce1ca6b54e3b833949b441fd0a7f`
- **Palet Warna:** `#0A2220` (Deep Obsidian Emerald), `#C6A467` (Brushed Champagne Gold), `#10B981` (Fresh Mint), `#FAF9F6` (Warm Alabaster)
- **Tipografi:** `Cormorant Garamond` (Display/Heading) & `Plus Jakarta Sans` (Body/UI)

### Daftar Layar & Iterasi Revisi

| No | Layar | Screen ID | Berkas Ekspor di `design/` | Catatan |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Beranda Desktop (v1) | `36e1ceb8333c41e0b96ff563003b3140` | `stitch-01-landing-v1.png`, `stitch-01-landing-v1.html` | Desain awal dari Prompt 1 |
| 2 | **Beranda Desktop (Revisi 1)** | `35fd60ed4444405a9fb5d514da7372c7` | `stitch-01-landing-rev1.png`, `stitch-01-landing-rev1.html` | **Revisi 1** via `edit_screens` |
| 3 | Katalog Pelatihan & Sertifikasi (v1) | `7635685ba44941d5b5dc1e89c1232cd8` | `stitch-02-pelatihan-v1.png`, `stitch-02-pelatihan-v1.html` | Desain awal dari Prompt 2 |
| 4 | **Katalog Pelatihan & Sertifikasi (Revisi 2)** | `e91e022813624dfc8bbabeba82bf3a6c` | `stitch-02-pelatihan-rev2.png`, `stitch-02-pelatihan-rev2.html` | **Revisi 2** via `edit_screens` |
| 5 | Beranda Mobile (`360px`) | `9ac43aac38784866833eebbec3369b4e` | `stitch-03-mobile-360px.png`, `stitch-03-mobile-360px.html` | Desain responsif mobile |
| 6 | Admin Portal Dashboard & Pelatihan | `12697e629d764604b59efbaab072b8b4` | `stitch-04-admin-dashboard.png`, `stitch-04-admin-dashboard.html` | Desain panel admin |

### Detail Perubahan Tiap Revisi

#### Revisi 1 — Beranda Desktop (`Landing Page Rev 1`)
1. Memperkuat posisi dan daya tarik visual bagian unggulan **Jadwal Pelatihan & Sertifikasi** tepat setelah Sambutan Direktur dengan badge status berwarna *Fresh Emerald Mint* (`Pendaftaran Dibuka`) dan tag sertifikasi *Champagne Gold*.
2. Menambahkan efek *frosted glassmorphism* pada bilah statistik Hero (`6 Program Studi • 4 Lab Terpadu • 15+ Sertifikasi`) untuk memberi kesan modern yang dekat dengan Generasi Z tanpa mengorbankan rasio kontras.
3. Memastikan penamaan ke-6 Program Studi (D3 Keperawatan, D3 Gizi, D3 Kesehatan Lingkungan, D3 Anestesi, D4 Keperawatan, D4 Gizi) serta ke-4 Laboratorium (Lab Keperawatan Dasar, Lab Dietetik, Lab Kamar Operasi, Lab Penyehatan Udara & Kebisingan) tampil konsisten dan mudah dibaca.

#### Revisi 2 — Katalog Jadwal Pelatihan & Sertifikasi (`Rev 2`)
1. Menyempurnakan bar filter mengambang dengan *active filter chips* dan ringkasan ketersediaan jadwal (`8 Jadwal Sertifikasi Tersedia`).
2. Menambahkan *progress bar* visual sisa kuota peserta (mis. `Sisa 8 dari 30 kursi`) dan lencana penyelenggara/sertifikasi (BNSP / Kemenkes / LSP Meratus Medika) pada setiap kartu pelatihan.
3. Memperjelas kontras tombol paginasi dan menambahkan banner panduan singkat cara mendaftar pelatihan sertifikasi di bawah grid.
