-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 01 Agu 2025 pada 07.36
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lhkk_kulim`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bidang`
--

CREATE TABLE `bidang` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_kerja_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bidang`
--

INSERT INTO `bidang` (`id`, `nama`, `unit_kerja_id`, `created_at`, `updated_at`) VALUES
(1, 'Surat Menyurat', 3, '2025-07-21 18:29:35', '2025-07-21 18:29:35'),
(2, 'Balik Nama Sertifikattu', 5, '2025-07-21 18:32:19', '2025-07-28 10:35:24'),
(3, 'PELAKSANAAN PROGRAM PESIAR DI KOTA PEKANBARU TAHUN 2025', 9, '2025-07-21 19:06:53', '2025-07-21 19:06:53'),
(4, 'Penyusunan Rencana Kerja (Renja) dan Rencana Kerja Anggaran (RKA) Kecamatan', 4, '2025-07-21 21:16:24', '2025-07-21 21:16:24'),
(7, 'll', 5, '2025-07-28 11:41:47', '2025-07-28 11:41:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `unit_kerja_id` bigint UNSIGNED NOT NULL,
  `bidang_id` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `uraian_kegiatan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto4` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lampiran_pdf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `review_camat` text COLLATE utf8mb4_unicode_ci,
  `review_sekcam` text COLLATE utf8mb4_unicode_ci,
  `seen_review_camat` tinyint(1) NOT NULL DEFAULT '0',
  `seen_review_sekcam` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `user_id`, `unit_kerja_id`, `bidang_id`, `tanggal`, `uraian_kegiatan`, `foto1`, `foto2`, `foto3`, `foto4`, `lampiran_pdf`, `review_camat`, `review_sekcam`, `seen_review_camat`, `seen_review_sekcam`, `created_at`, `updated_at`) VALUES
(4, 5, 5, 2, '1222-12-12', 'weaaw', 'sMOMpSRZRoECdmtSUSqCrDY5u2DlkG3jb2tajD1W.webp', 'biJpxY2npSdftw3jkDTQ4jox3upme2dUXDD7MmnI.webp', 'wTxbIlMRx1W3CdkPcA1qVnrDoYLc2aVbiQ5uGoLP.webp', NULL, 'c3ylC10LiIl1x0TltpWI4lCHZwKqcW2Tv01g60HA.pdf', 'review camatll', 'eqwewqeqw sekcam', 1, 1, '2025-07-28 19:37:57', '2025-07-31 11:28:41'),
(5, 5, 5, 7, '1222-12-09', 'rewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrewrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrrr', '87Fg7uyMFXake4NasRnTB8pwjkzZNRGsbFt83r5B.webp', 'JcgPJJnRtafyy9iJx6rk3ujEvCxrzymx3fOW7tRp.webp', '8RcnEtHHwoaUM6ERkhEviqmJ5allbOv6gtaXjx7O.webp', 'q6d2Ln75cIzQnO5GfWJYEe10GITJVIVho7TfENWt.webp', 'TM4DCp30QYUYHOacmrZ0dtebrJgrrDKpKkc7CHlb.pdf', 'aaa', '0999coba', 1, 1, '2025-07-29 09:10:00', '2025-07-31 11:11:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(15, '2014_10_12_000000_create_users_table', 1),
(16, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(17, '2019_08_19_000000_create_failed_jobs_table', 1),
(18, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(19, '2025_07_20_073042_create_unit_kerja_table', 1),
(20, '2025_07_20_073121_add_role_and_unit_kerja_id_to_users_table', 1),
(21, '2025_07_20_125054_create_kegiatan_table', 1),
(22, '2025_07_21_021520_change_sub_kegiatan_id_type_in_kegiatan_table', 2),
(23, '2025_07_21_021943_create_sub_kegiatan_table', 3),
(24, '2025_07_21_024724_add_unit_kerja_id_to_sub_kegiatan_table', 4),
(25, '2025_07_21_025126_add_foreign_key_to_sub_kegiatan_id_in_kegiatan_table', 5),
(26, '2025_07_27_171108_add_review_fields_to_kegiatans_table', 6),
(27, '2025_07_28_181545_change_bidang_id_to_not_nullable_in_kegiatan_table', 7),
(28, '2025_07_31_162817_add_review_seen_columns_to_kegiatan_table', 7),
(29, '2025_07_31_172027_add_explicit_review_columns_to_kegiatan_table', 8),
(30, '2025_07_31_172243_remove_review1_review2_from_kegiatan_table', 9),
(31, '2025_07_31_175426_add_seen_review_columns_to_kegiatan_table', 10),
(32, '2025_07_31_182447_remove_role_from_users_table', 11);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `unit_kerja`
--

CREATE TABLE `unit_kerja` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `unit_kerja`
--

INSERT INTO `unit_kerja` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Camat Kulim', NULL, NULL),
(2, 'Sekretaris Camat', NULL, NULL),
(3, 'Kepala Sub Bagian Umum', NULL, NULL),
(4, 'Kepala Sub Bagian Keuangan', NULL, NULL),
(5, 'Kepala Seksi Pemerintahan', NULL, NULL),
(6, 'Kepala Seksi Ketentraman dan Ketertiban', NULL, NULL),
(7, 'Kepala Seksi Pembangunan dan Pemberdayaan Masyarakat', NULL, NULL),
(8, 'Kepala Seksi Kesejahteraan Sosial', NULL, NULL),
(9, 'Kepala Seksi Pelayanan Terpadu', NULL, NULL),
(10, 'Lurah Pebatuan', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `unit_kerja_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `unit_kerja_id`) VALUES
(1, 'Camat', 'camat@kulim.com', NULL, '$2y$12$CcWujXzCrhLDkFNa.yQRw.Ek4QFpobK4ziIEoGHzSUfelcLQWA/OO', NULL, '2025-07-21 18:28:54', '2025-07-21 18:28:54', 1),
(2, 'Sekretaris Camat', 'sekcam@kulim.com', NULL, '$2y$12$20rCO93pHrbiFuqU0o0oWes9rJXztIZo6s8NIRg89SR7Rflqf8Vn6', NULL, '2025-07-21 18:28:54', '2025-07-21 18:28:54', 2),
(3, 'Kasubbag Umum', 'kasum@kulim.com', NULL, '$2y$12$RNrUspEWXY20KZV/EkDRnOrmptzPUkvJN5Fzzmgk9wq1n1bUZWVIm', NULL, '2025-07-21 18:28:54', '2025-07-21 18:28:54', 3),
(4, 'Kasubbag Keuangan', 'kasuke@kulim.com', NULL, '$2y$12$8C5RgXo5gBSDsGOE6By1eOhMf8HJUfVTPHBCbU9cn/L6R2YUvysNC', 'osHxWtg6BfHWH7s2sn8OBdg9BGzgxGU5Z5TgdAvIzQckblL3hBYgtWXry7rw', '2025-07-21 18:28:54', '2025-07-21 18:28:54', 4),
(5, 'Kepala Seksi Pemerintahann', 'kasipem@kulim.com', NULL, '$2y$12$tELU3flNfpMr2oZVLWf7Mu294AQxzXx4yJFJ9N7gg8PZEoAJEvEqq', NULL, '2025-07-21 18:28:55', '2025-07-28 19:10:05', 5),
(6, 'Kepala Seksi Ketentraman dan Ketertiban', 'kasitrantib@kulim.com', NULL, '$2y$12$GAtbN/wlF5wW7wKd.7Zm6.KJNy.eEDPESrWu.Eatlk1fP8JFBsErm', NULL, '2025-07-21 18:28:55', '2025-07-21 18:28:55', 6),
(7, 'Kepala Seksi Pembangunan dan Pemberdayaan Masyarakat', 'kasippm@kulim.com', NULL, '$2y$12$4XqjfB.M4VXkDKODnBMjB.Ja9982B6cO8JWKQ1EpqAqfM8AhavJ0K', NULL, '2025-07-21 18:28:55', '2025-07-21 18:28:55', 7),
(8, 'Kepala Seksi Kesejahteraan Sosial', 'kasikesos@kulim.com', NULL, '$2y$12$UGVfVKKUD6uYQi6j.8R7aOh4YZrTqBj8jlpnzM4CZURA3iG1RplEe', NULL, '2025-07-21 18:28:55', '2025-07-21 18:28:55', 8),
(9, 'Kepala Seksi Pelayanan Terpadu', 'kasipaten@kulim.com', NULL, '$2y$12$T3NuVzpgSdnbyvADtYpSYesQtaap.pK3EcH44bKk0RUymfbjRtNY2', NULL, '2025-07-21 18:28:56', '2025-07-21 18:28:56', 9);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bidang`
--
ALTER TABLE `bidang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_kegiatan_unit_kerja_id_foreign` (`unit_kerja_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kegiatan_user_id_foreign` (`user_id`),
  ADD KEY `kegiatan_unit_kerja_id_foreign` (`unit_kerja_id`),
  ADD KEY `kegiatan_bidang_id_foreign` (`bidang_id`);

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
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `unit_kerja`
--
ALTER TABLE `unit_kerja`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_unit_kerja_id_foreign` (`unit_kerja_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bidang`
--
ALTER TABLE `bidang`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `unit_kerja`
--
ALTER TABLE `unit_kerja`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bidang`
--
ALTER TABLE `bidang`
  ADD CONSTRAINT `sub_kegiatan_unit_kerja_id_foreign` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerja` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD CONSTRAINT `kegiatan_bidang_id_foreign` FOREIGN KEY (`bidang_id`) REFERENCES `bidang` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kegiatan_unit_kerja_id_foreign` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerja` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kegiatan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_unit_kerja_id_foreign` FOREIGN KEY (`unit_kerja_id`) REFERENCES `unit_kerja` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
