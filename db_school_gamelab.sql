-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Des 2026 pada 11.37
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_school_gamelab`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_08_052712_create_tbl_classes_table', 1),
(5, '2026_12_08_052712_create_tbl_users_table', 1),
(6, '2026_12_08_052713_create_tbl_students_table', 1),
(7, '2026_12_08_052713_create_tbl_subjects_table', 1),
(8, '2026_12_08_052713_create_tbl_teachers_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_classes`
--

CREATE TABLE `tbl_classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `archived` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tbl_classes`
--

INSERT INTO `tbl_classes` (`id`, `code`, `name`, `description`, `archived`, `created_at`, `updated_at`) VALUES
(1, 'X-IPA-1', '10 IPA 1', 'Kelas 10 Jurusan IPA', 0, '2026-12-07 22:33:49', '2026-12-07 22:33:49'),
(2, 'XI-IPS-2', '11 IPS 2', 'Kelas 11 Jurusan IPS', 0, '2026-12-07 22:33:49', '2026-12-07 22:33:49'),
(3, 'XII-IPA-1', '12 IPA 1', 'Kelas 12 Jurusan IPA', 0, '2026-12-07 22:33:49', '2026-12-07 22:33:49'),
(4, 'X-IPA-2', '10 IPA 2', 'Kelas 10 Jurusan IPA', 0, '2026-12-12 01:39:15', '2026-12-12 01:39:15'),
(5, 'X-IPS-1', '10 IPS 1', 'Kelas 10 Jurusan IPS', 0, '2026-12-12 01:39:34', '2026-12-12 01:39:34'),
(6, 'X-IPS-2', '10 IPS 2', 'Kelas 10 Jurusan IPS', 0, '2026-12-12 01:39:53', '2026-12-12 01:39:53'),
(7, 'XI-IPA-1', '11 IPA 1', 'Kelas 11 Jurusan IPA', 0, '2026-12-12 01:40:09', '2026-12-12 01:40:09'),
(8, 'XI-IPA-2', '11 IPA 2', 'Kelas 11 Jurusan IPA', 0, '2026-12-12 01:40:25', '2026-12-12 01:40:25'),
(9, 'XI-IPS-1', '11 IPS 1', 'Kelas 11 Jurusan IPS', 0, '2026-12-12 01:40:38', '2026-12-12 01:40:38'),
(10, 'XII-IPA-2', '12 IPA 2', 'Kelas 12 Jurusan IPA', 0, '2026-12-12 01:40:52', '2026-12-12 01:40:52'),
(11, 'XII-IPS-1', '12 IPS 1', 'Kelas 12 Jurusan IPS', 0, '2026-12-12 01:41:06', '2026-12-12 01:41:06'),
(12, 'XII-IPS-2', '12 IPS 2', 'Kelas 12 Jurusan IPS', 0, '2026-12-12 01:41:21', '2026-12-12 01:41:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_students`
--

CREATE TABLE `tbl_students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `class_id` bigint(20) UNSIGNED NOT NULL,
  `nis` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` enum('L','P') NOT NULL,
  `birth_date` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `img_url` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `archived` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tbl_students`
--

INSERT INTO `tbl_students` (`id`, `user_id`, `class_id`, `nis`, `name`, `gender`, `birth_date`, `address`, `img_url`, `status`, `archived`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'STD-001', 'Aisyah Dzakirah', 'P', '2008-05-14', 'Jl. Raya Mantingan No. 12', NULL, 'Aktif', 0, '2026-12-07 22:33:49', '2026-12-12 03:35:13'),
(2, 5, 2, 'STD-002', 'Zahra Araya', 'P', '2007-08-21', 'Jl. Pendidikan No. 05', NULL, 'Aktif', 0, '2026-12-07 22:33:49', '2026-12-08 01:45:12'),
(3, NULL, 3, 'STD-003', 'Andi Saputra', 'L', '2006-11-02', 'Jl. Merdeka No. 88', NULL, 'Pindah', 0, '2026-12-07 22:33:49', '2026-12-07 22:33:49'),
(4, 6, 1, 'STD-004', 'Muhammad Rizky Pratama', 'L', '2008-03-05', 'Jl. Merdeka No. 12', NULL, 'Aktif', 0, '2026-12-12 01:35:43', '2026-12-12 03:13:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_subjects`
--

CREATE TABLE `tbl_subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `archived` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tbl_subjects`
--

INSERT INTO `tbl_subjects` (`id`, `code`, `name`, `description`, `archived`, `created_at`, `updated_at`) VALUES
(1, 'MTK-01', 'Matematika Wajib', 'Aljabar, Geometri, dan Kalkulus Dasar', 0, '2026-12-07 22:33:49', '2026-12-07 22:33:49'),
(2, 'INF-02', 'Informatika', 'Algoritma dan Pemrograman Web', 0, '2026-12-07 22:33:49', '2026-12-07 22:33:49'),
(3, 'ING-03', 'Bahasa Inggris', 'Reading Comprehension & Grammar', 0, '2026-12-07 22:33:49', '2026-12-07 22:33:49'),
(4, 'IND-04', 'Bahasa Indonesia', 'Tata Bahasa, Literasi, dan Penulisan Karya Ilmiah', 0, '2026-12-12 01:30:22', '2026-12-12 01:30:22'),
(5, 'FIS-05', 'Fisika', 'Mekanika Klasik, Termodinamika, dan Elektromagnetisme', 0, '2026-12-12 01:32:18', '2026-12-12 01:32:18'),
(6, 'KIM-06', 'Kimia', 'Struktur Atom, Stoikiometri, dan Reaksi Kimia', 0, '2026-12-12 01:32:59', '2026-12-12 01:32:59'),
(7, 'BIO-07', 'Biologi', 'Biologi Sel, Genetika, dan Ekosistem Lingkungan', 0, '2026-12-12 01:33:24', '2026-12-12 01:33:24'),
(8, 'EKO-08', 'Ekonomi', 'Ekonomi Mikro, Makro, dan Akuntansi Dasar', 0, '2026-12-12 01:33:40', '2026-12-12 02:05:28'),
(9, 'SEJ-09', 'Sejarah Indonesia', 'Sejarah Nusantara, Pergerakan Nasional, dan Kemerdekaan', 0, '2026-12-12 01:33:56', '2026-12-12 01:33:56'),
(10, 'PKN-10', 'Pendidikan Pancasila', 'Konstitusi Negara, Hak Asasi Manusia, dan Kewarganegaraan', 0, '2026-12-12 01:34:21', '2026-12-12 01:34:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_teachers`
--

CREATE TABLE `tbl_teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `nip` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `img_url` varchar(255) DEFAULT NULL,
  `archived` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tbl_teachers`
--

INSERT INTO `tbl_teachers` (`id`, `user_id`, `subject_id`, `nip`, `name`, `phone`, `img_url`, `archived`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '198504122010011001', 'Budi Santoso, S.Pd.', '081234567890', 'uploads/teachers/20261212090431-cowo.png', 0, '2026-12-07 22:33:49', '2026-12-12 02:04:31'),
(2, 4, 2, '199008172015032004', 'Rina Amelia, M.Kom.', '085678901234', 'uploads/teachers/20261212090421-cewe.png', 0, '2026-12-07 22:33:49', '2026-12-12 02:04:21'),
(3, NULL, 4, '198605122011012008', 'Dra. Ratna Kusuma, M.Pd.', '081233445566', 'uploads/teachers/20261212090447-cewe.png', 0, '2026-12-12 01:36:22', '2026-12-12 02:04:47'),
(4, NULL, 5, '198908192014021009', 'Irfan Hakim, S.Si., M.Sc.', '085677889900', NULL, 0, '2026-12-12 01:36:49', '2026-12-12 01:36:49'),
(5, NULL, 8, '198512252010011011', 'Drs. Bambang Sutrisno', '087711223344', NULL, 0, '2026-12-12 01:37:11', '2026-12-12 01:37:11'),
(6, NULL, 6, '199204032016032010', 'Maya Anggraini, S.Pd.', '082144556677', NULL, 0, '2026-12-12 01:37:29', '2026-12-12 01:37:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_users`
--

CREATE TABLE `tbl_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL DEFAULT 'student',
  `img_url` varchar(255) DEFAULT NULL,
  `archived` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `name`, `username`, `email`, `password`, `role`, `img_url`, `archived`, `created_at`, `updated_at`) VALUES
(1, 'Administrator Sekolah', 'admin', 'admin@school.test', '$2y$12$Fvq7lhKVB6vx8sPhMY96l.pDPSHSjKssk7Rmn1bBiAYKauRvqDEW2', 'admin', 'uploads/users/20261212090506-cewe.png', 0, '2026-12-07 22:33:48', '2026-12-12 02:05:06'),
(2, 'Budi Santoso, S.Pd.', 'budi1', 'budisantoso@gmail.com', '$2y$12$3uYnjtA3tmeEhZIyb66DHeWBXg/bKXbMjz1nYh/OOjS.5.QDNepWu', 'teacher', 'uploads/users/20261212090602-cowo.png', 0, '2026-12-07 22:33:49', '2026-12-12 02:06:02'),
(3, 'Aisyah Dzakirah', 'siswa1', 'siswa@school.test', '$2y$12$oc6guPBj0U.cKjx4wzdIuOMUnUDy.2s.cNs63ptxZ6IC.U5LUYKIS', 'student', NULL, 0, '2026-12-07 22:33:49', '2026-12-07 22:33:49'),
(4, 'Rina Amelia, M.Kom.', 'Rina1', 'rinaamelia@gmail.com', '$2y$12$rBZvQAQpSU/aVyZ10By7WuO/ZZlixDYIEqJLp5ce4miojVsHbqP4W', 'teacher', 'uploads/users/20261212090343-cewe.png', 0, '2026-12-07 23:53:08', '2026-12-12 02:03:43'),
(5, 'zahra araya', 'zahra1', 'zahraaarayaaa@gmail.com', '$2y$12$bl5giNOFCwoOjXoArlqn6OZlSlI/FQWRmHA9TNPpCbegRhoyKqFoC', 'student', NULL, 0, '2026-12-08 01:44:57', '2026-12-08 01:44:57'),
(6, 'Muhammad Rizky Pratama', 'rizky1', 'rizkypratama@gmail.com', '$2y$12$Fkk6g6vcKUd9c3G7evkSK.Wnlir7pfQYxhrhLzLxcQtTgtGQP/Eqi', 'student', NULL, 0, '2026-12-12 03:12:58', '2026-12-12 03:12:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `tbl_classes`
--
ALTER TABLE `tbl_classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tbl_classes_code_unique` (`code`);

--
-- Indeks untuk tabel `tbl_students`
--
ALTER TABLE `tbl_students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tbl_students_nis_unique` (`nis`),
  ADD KEY `tbl_students_user_id_foreign` (`user_id`),
  ADD KEY `tbl_students_class_id_foreign` (`class_id`);

--
-- Indeks untuk tabel `tbl_subjects`
--
ALTER TABLE `tbl_subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tbl_subjects_code_unique` (`code`);

--
-- Indeks untuk tabel `tbl_teachers`
--
ALTER TABLE `tbl_teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tbl_teachers_nip_unique` (`nip`),
  ADD KEY `tbl_teachers_user_id_foreign` (`user_id`),
  ADD KEY `tbl_teachers_subject_id_foreign` (`subject_id`);

--
-- Indeks untuk tabel `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tbl_users_username_unique` (`username`),
  ADD UNIQUE KEY `tbl_users_email_unique` (`email`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tbl_classes`
--
ALTER TABLE `tbl_classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tbl_students`
--
ALTER TABLE `tbl_students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_subjects`
--
ALTER TABLE `tbl_subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `tbl_teachers`
--
ALTER TABLE `tbl_teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_students`
--
ALTER TABLE `tbl_students`
  ADD CONSTRAINT `tbl_students_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `tbl_classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `tbl_teachers`
--
ALTER TABLE `tbl_teachers`
  ADD CONSTRAINT `tbl_teachers_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `tbl_subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_teachers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
