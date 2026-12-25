# 🎓 Gamelab School Management System

Aplikasi web **Sistem Informasi Manajemen Sekolah** berbasis *Full-Stack* yang dibangun menggunakan **Laravel ^12.0**, **Bootstrap 5**, dan **MySQL** untuk mengelola data akademik sekolah secara terpusat, responsif, dan terintegrasi.

---

## ✨ Fitur Utama

- **🔐 Autentikasi, Reset Password & RBAC**
  - **Administrator (`admin`):** Akses penuh untuk mengelola pengguna, data master sekolah, arsip, log aktivitas, serta ekspor laporan.
  - **Tenaga Pendidik (`teacher`):** Mengakses portal pendidik, melihat data master (read-only), serta menginput Penilaian/Nilai dan Absensi.
  - **Siswa (`student`):** Melihat profil, kartu pelajar, jadwal, nilai, dan absensi miliknya sendiri serta memperbarui profil mandiri.
  - Dilengkapi *Rate Limiter* pada login (5 percobaan per menit per kombinasi username + IP) dan alur lupa/reset password berbasis Laravel Password Broker.
- **📊 Dashboard Interaktif Multi-Role**
  - Kartu identitas dinamis sesuai peran (*Admin Control Panel*, *Portal Tenaga Pendidik*, dan *Kartu Pelajar Digital*).
  - Ringkasan statistik dan grafik sesuai role; akun login siswa perlu dihubungkan melalui kolom akun pada form data siswa agar data pribadi tampil.
- **🗂️ Manajemen Arsip Data (Trash) & Log Aktivitas**
  - Penghapusan data master masuk ke arsip (`archived = 1`) dengan fitur *Restore* dan hapus permanen beserta pembersihan file foto lama saat diganti.
  - Pencatatan riwayat aktivitas (`activity_logs`) untuk memantau aksi create/update/archive/restore.
- **📄 Export Laporan, CSV, Kartu Pelajar & Rapor PDF**
  - Export daftar siswa ke **CSV** (mendukung filter server-side, UTF-8 BOM, dan delimiter `;` agar rapi di Excel/WPS) serta **PDF** via **DomPDF**.
  - Cetak **Kartu Pelajar PDF** per siswa dan **Rapor PDF** berdasarkan rekap nilai.
- **📱 Antarmuka Pastel Modern & Responsif**
  - Tema pastel terang sebagai bawaan dengan dukungan toggle dark mode yang tersimpan di browser.

---

## 🛠️ Teknologi yang Digunakan

| Kategori | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel ^12.0 (PHP 8.2+) |
| **Frontend & UI** | Blade Templating, Bootstrap 5, Custom CSS3 & Vanilla JS |
| **Database** | MySQL (`db_school_gamelab`) |
| **Library Tambahan** | DataTables, Chart.js, Barryvdh Laravel DomPDF, Laravel Pint |

---

## 🗄️ Struktur Tabel Database

Database `db_school_gamelab` menggunakan tabel utama berikut:
- `tbl_users` — Akun pengguna dan role (`admin`, `teacher`, `student`)
- `tbl_students` — Biodata siswa beserta relasi ke `tbl_classes` dan `tbl_users`
- `tbl_teachers` — Biodata guru pengampu beserta relasi ke `tbl_subjects` dan `tbl_users`
- `tbl_classes` & `tbl_subjects` — Rombongan belajar dan mata pelajaran
- `tbl_announcements` & `tbl_schedules` — Pengumuman dan jadwal belajar
- `academic_years`, `class_subject_teacher`, `grades`, `attendances` — Periode dan aktivitas akademik
- `activity_logs` & `password_reset_tokens` — Riwayat aktivitas dan token reset password

---

## 🚀 Cara Instalasi & Menjalankan Proyek

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/zhraarayaa/School-Management-System.git](https://github.com/zhraarayaa/School-Management-System.git)
   cd School-Management-System
   
Install dependensi dan siapkan .env:

Bash
composer install
cp .env.example .env
php artisan key:generate
Konfigurasikan database MySQL di .env:

Cuplikan kode
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_school_gamelab
DB_USERNAME=root
DB_PASSWORD=
Jalankan migrasi, storage link, seeder (opsional untuk demo), dan server:

Bash
php artisan migrate
php artisan storage:link
php artisan db:seed
php artisan serve