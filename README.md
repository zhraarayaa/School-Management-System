# 🎓 Gamelab School Management System

Aplikasi web **Sistem Informasi Manajemen Sekolah** berbasis *Full-Stack* yang dibangun menggunakan **Laravel 11**, **Bootstrap 5**, dan **MySQL** untuk mengelola data akademik sekolah secara terpusat, responsif, dan terintegrasi.

---

## ✨ Fitur Utama

- **🔐 Autentikasi & Multi-Role Access Control (RBAC)**
  - **Administrator (`admin`):** Akses penuh (*Full CRUD* & *Soft Delete*) untuk mengelola Pengguna, Guru, Siswa, Kelas, Mata Pelajaran, serta mencetak laporan PDF.
  - **Tenaga Pendidik (`teacher`):** Portal identitas pengajar, statistik akademik, akses *read-only* data master, serta ekspor laporan PDF siswa.
  - **Siswa (`student`):** Kartu Pelajar Digital interaktif, daftar teman sekelas, akses *read-only* informasi akademik, dan pengelolaan profil mandiri.
- **📊 Dashboard Interaktif Multi-Role**
  - Kartu identitas dinamis sesuai peran pengguna (*Admin Control Panel*, *Portal Tenaga Pendidik*, dan *Kartu Pelajar Digital*).
  - Ringkasan statistik real-time (Total Siswa, Total Guru, Total Kelas, dan Mata Pelajaran) lengkap dengan grafik distribusi siswa per kelas menggunakan **Chart.js**.
- **📄 Export Laporan PDF**
  - Cetak dan unduh daftar data siswa dalam format dokumen PDF siap cetak menggunakan **DomPDF**.
- **📱 Antarmuka Pastel Modern & Responsif**
  - Desain bersih bernuansa pastel dengan animasi interaktif halus serta dukungan penuh tampilan Desktop dan Mobile (*hamburger navigation*).

---

## 🛠️ Teknologi yang Digunakan

| Kategori | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 11 (PHP 8.2+) |
| **Frontend & UI** | Blade Templating, Bootstrap 5, Custom CSS3 & Vanilla JS |
| **Database** | MySQL (`db_school_management`) |
| **Library Tambahan** | DataTables, Chart.js, Barryvdh Laravel DomPDF |

---

## 🗄️ Struktur Tabel Database

Database `db_school_management` terdiri dari 5 tabel utama dengan mekanisme *soft-delete* (`archived`):
- `tbl_users` — Akun pengguna dan pengaturan role (`admin`, `teacher`, `student`)
- `tbl_students` — Biodata siswa beserta relasi ke `tbl_classes` dan `tbl_users`
- `tbl_teachers` — Biodata guru pengampu beserta relasi ke `tbl_subjects` dan `tbl_users`
- `tbl_classes` — Data rombongan belajar / kelas
- `tbl_subjects` — Data mata pelajaran kurikulum

---

## 🚀 Cara Instalasi & Menjalankan Proyek

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/zhraarayaa/School-Management-System.git](https://github.com/zhraarayaa/School-Management-System.git)
   cd School-Management-System