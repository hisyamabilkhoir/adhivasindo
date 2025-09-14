-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Sep 2025 pada 03.03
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
-- Database: `adhivasindo`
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

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('6sjK8SqGA49KIMFI', 's:7:\"forever\";', 2073137723),
('7kDvaNQPwYULDA6j', 's:7:\"forever\";', 2073171727),
('CP2WGB8DXLJWOGA5', 's:7:\"forever\";', 2073137019),
('eEvP3eLGx7NmwuWi', 's:7:\"forever\";', 2073171396),
('HO1NozQpx3gxFGVW', 's:7:\"forever\";', 2073165716),
('NnTsgvRZRpL06xoV', 's:7:\"forever\";', 2073171577),
('SuN0iTHgq4nihGKX', 's:7:\"forever\";', 2073103896),
('VZScSfii853dBP2X', 's:7:\"forever\";', 2073137053),
('zE4GcHq8FAx7E8GJ', 's:7:\"forever\";', 2073137406);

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
-- Struktur dari tabel `classes`
--

CREATE TABLE `classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `classes`
--

INSERT INTO `classes` (`id`, `name`, `image`, `description`, `created_at`, `updated_at`) VALUES
(8, 'Digital Marketing', 'BojCDWVE3tWooOQP3bshIjj2ZT5feQo35tWengZo.jpg', 'Belajar Digital MarketingTerkini', '2025-09-12 23:17:23', '2025-09-13 17:40:37'),
(9, 'Programming', 'wATES2SixMxwfWIXxFOWyhA7cLIMMvZ04GO1gaUl.jpg', 'Belajar ProgrammingTerkini', '2025-09-12 23:17:34', '2025-09-13 17:41:55'),
(13, 'Parenting', 'gRDmp52bYt7UrcJpE8Qtxv6UwALcfuaPXDEQXdnP.png', 'Belajar ParentingTerkini', '2025-09-13 18:01:19', '2025-09-13 18:01:19');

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
(13, '0001_01_01_000000_create_users_table', 1),
(14, '0001_01_01_000001_create_cache_table', 1),
(15, '0001_01_01_000002_create_jobs_table', 1),
(16, '2025_09_12_143719_create_personal_access_tokens_table', 1),
(17, '2025_09_12_182344_create_classes_table', 1),
(18, '2025_09_12_182613_create_moduls_table', 1),
(19, '2025_09_12_183359_create_reports_table', 1),
(20, '2025_09_12_183512_create_schedules_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `moduls`
--

CREATE TABLE `moduls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `synopsis` longtext NOT NULL,
  `content` longtext NOT NULL,
  `active` int(11) NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `moduls`
--

INSERT INTO `moduls` (`id`, `user_id`, `class_id`, `name`, `code`, `synopsis`, `content`, `active`, `date`, `created_at`, `updated_at`) VALUES
(2, 1, 9, 'Pengenalan Pemrograman', 'LM1', 'Memahami dasar-dasar pemrograman, tipe data, variabel, dan logika dasar.', 'ini content', 1, '2025-09-13', '2025-09-13 00:10:22', '2025-09-13 00:10:22'),
(3, 1, 9, 'Struktur Kontrol', 'LM2', 'Belajar if-else, switch-case, loop (for, while) untuk mengatur alur program.', 'ini content', 1, '2025-09-13', '2025-09-13 00:10:26', '2025-09-13 00:10:26'),
(5, 1, 9, 'Pemrograman Berorientasi Objek', 'LM3', 'Memahami class, objek, inheritance, dan encapsulation dalam OOP.', 'ini content', 1, '2025-09-13', '2025-09-13 01:31:52', '2025-09-13 01:31:52'),
(6, 4, 8, 'Pengenalan Digital Marketing', 'DM1', 'Memahami konsep dasar digital marketing, platform, dan strategi umum.', 'ini content', 1, '2025-09-14', '2025-09-13 17:46:38', '2025-09-13 17:46:38'),
(7, 4, 8, 'Social Media Marketing', 'DM2', 'Belajar strategi promosi di media sosial seperti Instagram, Facebook, dan TikTok.', 'ini content', 1, '2025-09-14', '2025-09-13 17:47:03', '2025-09-13 17:47:03'),
(8, 4, 8, 'SEO (Search Engine Optimization)', 'DM3', 'Teknik optimasi website agar mudah ditemukan di mesin pencari.', 'ini content', 1, '2025-09-14', '2025-09-13 17:47:18', '2025-09-13 17:47:18');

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
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `modul_id` bigint(20) UNSIGNED NOT NULL,
  `class_id` bigint(20) NOT NULL,
  `point` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `modul_id`, `class_id`, `point`, `created_at`, `updated_at`) VALUES
(2, 6, 3, 9, 100, '2025-09-13 10:55:46', '2025-09-13 10:55:46'),
(3, 7, 3, 9, 100, '2025-09-13 10:55:51', '2025-09-13 10:55:51'),
(4, 8, 3, 9, 100, '2025-09-13 10:55:54', '2025-09-13 10:55:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `schedules`
--

INSERT INTO `schedules` (`id`, `user_id`, `name`, `description`, `date`, `start_time`, `end_time`, `image`, `created_at`, `updated_at`) VALUES
(3, 3, 'Pengembangan API', 'ini deskripsi', '2025-08-20', '17:00:00', '19:00:00', 'vE1s41JmumcEO2ooAV5pZcFo4wuVIchzXzFt91Od.jpg', '2025-09-13 02:04:06', '2025-09-13 02:04:06'),
(4, 4, 'Pengembangan Marketing', 'ini deskripsi 123', '2025-08-20', '17:00:00', '19:00:00', 'VkswkJNnTFgvOKiGxqlZCPufoI1yVUZcqMAPp6ep.jpg', '2025-09-13 10:58:47', '2025-09-13 11:01:13'),
(5, 5, 'Pengembangan Arsitektur', 'ini deskripsi', '2025-08-20', '17:00:00', '19:00:00', 'qirhBjiyK5DXjYPJyD6ouwTdFs6AxkFx0XvsH4PX.jpg', '2025-09-13 11:00:19', '2025-09-13 11:00:19');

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
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `image`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Hisyam Abilkhoir', 'hisyam@gmail.com', NULL, '$2y$12$RILRURDFH4R13hFwDqolCeRkBetkCorhYsu9ByC6y3MDDmUFM21jK', 'atQ9JKIXqgjYbnWLT3RNBRmOjLWLOq56IYGLxjq4.jpg', 1, NULL, '2025-09-12 22:58:15', '2025-09-12 22:58:15'),
(2, 'd', 'dsarongge@gmail.com', NULL, '$2y$12$RzhoSC0nu5DDGlY1k68UdeUHfq1sXeTYEB0Y4GPOcFl/M7Qn8R3iO', 'cRUDtXtBTcwXIWCPq1nQUkTQ0Av1K2hG8S9bVaPr.png', 3, NULL, '2025-09-13 08:13:58', '2025-09-13 08:13:58'),
(3, 'Fayyaz', 'fayyaz@gmail.com', NULL, '$2y$12$AhPIQ/zTgfAFQ7dFffoIyeACBKtU5b0dFDghARNQwon1w2qor7POi', 'OnxalIPehDLOGgTRTYyQEx5XSWgqbvHQbLFodByd.jpg', 2, NULL, '2025-09-13 16:32:55', '2025-09-13 16:32:55'),
(4, 'Ahmad', 'ahmad@gmail.com', NULL, '$2y$12$aomEz6XdY0EBwiXJq2FV7esX5hqqOHH77DNwBSLOCP4sUJfh4RR1G', 'xNhWZlawLpCKPK6pgKuaJYa5ybu39x70S0WeW0eC.jpg', 2, NULL, '2025-09-13 16:33:12', '2025-09-13 16:33:12'),
(5, 'Zhorief', 'zhorief@gmail.com', NULL, '$2y$12$cFkzDeo3ZwQiJJAamxCdk.J8GDO3D8QmcV76Vwf8TXe8zIT0pmjTu', '5PEjq1AUc1E9floyVrIUBJf49JHB0MKIxd8s2gK2.jpg', 2, NULL, '2025-09-13 16:33:30', '2025-09-13 16:33:30'),
(6, 'Annisa', 'annisa@gmail.com', NULL, '$2y$12$PkkH3q8IXmPOJiMIAbARGOi7B1EeFSzY8TyFmGtSOOxN6WWNfQoOm', 'c2nUTq6pgW4hSVLEPb1jtIhKa1Plt3MOGM2Tn42z.jpg', 3, NULL, '2025-09-13 16:34:28', '2025-09-13 16:34:28'),
(7, 'Siti', 'siti@gmail.com', NULL, '$2y$12$ekQ79ADkY63eBwLd9hubXeJ7ycetpZqhd.bsUzx/tsjULj/mWnH/O', 'F7ThqVsaU7jecbQTYH9x8oMzMcBh33OjENklC3rs.jpg', 3, NULL, '2025-09-13 16:34:55', '2025-09-13 16:34:55'),
(8, 'Khadijah', 'khadijah@gmail.com', NULL, '$2y$12$/6m9G3O1UqypVity20esO.YwYKVT1kyG51yCEYaNfKLPNW.6G0Ckm', 'gkT9tDdAkjXaUAOoMV2Owg3gK1qlVnRQCYOB7d5Z.jpg', 3, NULL, '2025-09-13 16:35:14', '2025-09-13 16:35:14'),
(9, 'Siswa 2', 'siswa2@gmail.com', NULL, '$2y$12$AXxZc26RNV.GzeQtqPbsyesQHRDGKaNiwa36ISrGi/boonS.Ja1cK', 'lZSb1relrSanpkZULXFb1eKeJbQqtDZIPe43g2Zv.jpg', 3, NULL, '2025-09-13 17:56:06', '2025-09-13 17:56:06'),
(10, 'siswa 3', 'siswa3@gmail.com', NULL, '$2y$12$qAFu541NY.yLbV9znOQxLeLsu7ApJMSKf1edDv7cpMx2c3wz9X2Ri', 'IxuO9hI6jAco8ads2P9UhbV0JqsAzrFyCRfhRCKJ.jpg', 3, NULL, '2025-09-13 18:00:31', '2025-09-13 18:00:31');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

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
-- Indeks untuk tabel `moduls`
--
ALTER TABLE `moduls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `moduls_user_id_index` (`user_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indeks untuk tabel `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_user_id_index` (`user_id`),
  ADD KEY `reports_modul_id_index` (`modul_id`);

--
-- Indeks untuk tabel `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_user_id_index` (`user_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT untuk tabel `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `moduls`
--
ALTER TABLE `moduls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
