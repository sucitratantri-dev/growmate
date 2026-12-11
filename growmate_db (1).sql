-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Des 2026 pada 03.50
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `growmate_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `recipient` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_activity_logs`
--

CREATE TABLE `admin_activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `admin_activity_logs`
--

INSERT INTO `admin_activity_logs` (`id`, `user_id`, `action`, `description`, `created_at`, `updated_at`, `store_id`, `reason`, `metadata`) VALUES
(1, 1, 'chat_reports_view', NULL, '2026-12-07 02:00:15', '2026-12-07 02:00:15', NULL, 'Membuka daftar pesan yang dilaporkan', '[]'),
(2, 1, 'ktp_accessed', NULL, '2026-12-07 02:16:36', '2026-12-07 02:16:36', 1, NULL, '[]'),
(3, 1, 'seller_approved', NULL, '2026-12-07 02:17:32', '2026-12-07 02:17:32', 1, NULL, '[]'),
(4, 1, 'chat_reports_view', NULL, '2026-12-07 02:20:15', '2026-12-07 02:20:15', NULL, 'Membuka daftar pesan yang dilaporkan', '[]'),
(5, 1, 'ktp_accessed', NULL, '2026-12-07 03:11:35', '2026-12-07 03:11:35', 1, NULL, '[]'),
(6, 1, 'qris_settings', NULL, '2026-12-07 06:21:31', '2026-12-07 06:21:31', NULL, 'Gambar QRIS diperbarui.', '[]'),
(7, 1, 'journal_approved', NULL, '2026-12-07 07:16:15', '2026-12-07 07:16:15', 1, NULL, '{\"article_id\":1}'),
(8, 1, 'qris_settings', NULL, '2026-12-07 07:51:50', '2026-12-07 07:51:50', NULL, 'Gambar QRIS diperbarui.', '[]'),
(9, 1, 'qris_settings', NULL, '2026-12-07 08:29:21', '2026-12-07 08:29:21', NULL, 'Gambar QRIS diperbarui.', '[]'),
(10, 1, 'qris_settings', NULL, '2026-12-07 09:07:19', '2026-12-07 09:07:19', NULL, 'Gambar QRIS diperbarui.', '[]'),
(11, 1, 'qris_proof_viewed', NULL, '2026-12-07 09:14:47', '2026-12-07 09:14:47', NULL, 'Bukti pembayaran diperiksa.', '{\"order_id\":12}'),
(12, 1, 'qris_proof_viewed', NULL, '2026-12-07 09:15:01', '2026-12-07 09:15:01', NULL, 'Bukti pembayaran diperiksa.', '{\"order_id\":12}'),
(13, 1, 'qris_proof_viewed', NULL, '2026-12-07 09:16:26', '2026-12-07 09:16:26', NULL, 'Bukti pembayaran diperiksa.', '{\"order_id\":12}'),
(14, 1, 'qris_proof_viewed', NULL, '2026-12-07 09:17:01', '2026-12-07 09:17:01', NULL, 'Bukti pembayaran diperiksa.', '{\"order_id\":12}'),
(15, 1, 'qris_proof_viewed', NULL, '2026-12-07 09:17:27', '2026-12-07 09:17:27', NULL, 'Bukti pembayaran diperiksa.', '{\"order_id\":12}');

-- --------------------------------------------------------

--
-- Struktur dari tabel `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `body` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_id` bigint(20) UNSIGNED DEFAULT NULL,
  `moderation_status` varchar(255) NOT NULL DEFAULT 'draft',
  `moderation_note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `articles`
--

INSERT INTO `articles` (`id`, `title`, `slug`, `excerpt`, `body`, `image`, `is_published`, `published_at`, `created_at`, `updated_at`, `store_id`, `moderation_status`, `moderation_note`) VALUES
(1, '5 Langkah Mudah Memulai Berkebun di Rumah', '5-langkah-mudah-memulai-berkebun-di-rumah-d6qlxinmbdf9', 'Memulai berkebun tidak harus memiliki halaman yang luas. Yuk, kenali langkah sederhana untuk menciptakan ruang hijau di rumahmu!', 'Berkebun merupakan kegiatan sederhana yang dapat memberikan banyak manfaat, mulai dari mempercantik lingkungan rumah hingga membantu mengurangi stres. Bahkan dengan lahan terbatas, kamu tetap bisa menikmati pengalaman merawat tanaman sendiri.\r\n\r\n**1. Pilih tanaman yang mudah dirawat**\r\n\r\nUntuk pemula, pilih tanaman seperti kangkung, bayam, cabai, atau kacang merah. Tanaman tersebut relatif mudah dibudidayakan dengan kondisi tumbuh yang sesuai.\r\n\r\n**2. Siapkan media tanam yang tepat**\r\n\r\nGunakan campuran tanah, kompos, dan sekam untuk membantu menjaga kelembapan serta sirkulasi udara pada akar tanaman.\r\n\r\n**3. Gunakan pot dengan drainase yang baik**\r\n\r\nPastikan pot memiliki lubang di bagian bawah agar air tidak menggenang dan menyebabkan akar membusuk.\r\n\r\n**4. Perhatikan kebutuhan air dan cahaya**\r\n\r\nSiram tanaman sesuai kebutuhan dan letakkan pada tempat yang mendapatkan cahaya matahari yang cukup. Hindari penyiraman berlebihan.\r\n\r\n**5. Lakukan perawatan secara rutin**\r\n\r\nPeriksa kondisi daun, batang, dan media tanam secara berkala. Bersihkan gulma serta berikan pupuk sesuai kebutuhan tanaman.\r\n\r\nBerkebun bukan tentang seberapa banyak tanaman yang kamu miliki, tetapi tentang menikmati setiap proses pertumbuhannya. Mulailah dari satu pot kecil dan tumbuhkan kebiasaan baik bersama GROWMATE.\r\n\r\n*Small steps, greener days.*', 'journal/9KEpCQjRGJEgYv3JD2B0d3UU7s1NmmCzlAFBSo5W.jpg', 1, '2026-12-07 07:16:15', '2026-12-07 07:15:11', '2026-12-07 07:16:15', 1, 'approved', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `article_categories`
--

CREATE TABLE `article_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `care_logs`
--

CREATE TABLE `care_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_garden_plant_id` bigint(20) UNSIGNED NOT NULL,
  `activity` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `performed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `care_schedules`
--

CREATE TABLE `care_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_garden_plant_id` bigint(20) UNSIGNED NOT NULL,
  `activity` varchar(255) NOT NULL,
  `due_date` date NOT NULL,
  `is_done` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_reports`
--

CREATE TABLE `chat_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `reporter_id` bigint(20) UNSIGNED NOT NULL,
  `message_id` bigint(20) UNSIGNED NOT NULL,
  `reason` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_archived_at` timestamp NULL DEFAULT NULL,
  `seller_archived_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `conversations`
--

INSERT INTO `conversations` (`id`, `customer_id`, `store_id`, `product_id`, `last_message_at`, `created_at`, `updated_at`, `customer_archived_at`, `seller_archived_at`) VALUES
(1, 3, 1, NULL, '2026-12-07 05:14:50', '2026-12-07 05:14:40', '2026-12-07 05:14:50', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `custom_kits`
--

CREATE TABLE `custom_kits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `custom_kit_items`
--

CREATE TABLE `custom_kit_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `custom_kit_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventory_movements`
--

CREATE TABLE `inventory_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `inventory_movements`
--

INSERT INTO `inventory_movements` (`id`, `product_id`, `supplier_id`, `type`, `quantity`, `reference`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'out', 1, 'GM-261207-Q9DZWSZ5QI', 'Reservasi QRIS manual', '2026-12-07 07:43:45', '2026-12-07 07:43:45'),
(2, 1, NULL, 'out', 1, 'GM-261207-0OTFRGCXDQ', 'Reservasi QRIS manual', '2026-12-07 07:46:27', '2026-12-07 07:46:27'),
(3, 1, NULL, 'out', 1, 'GM-261207-YSAAZRIQDK', 'Reservasi QRIS manual', '2026-12-07 07:54:41', '2026-12-07 07:54:41'),
(4, 1, NULL, 'out', 1, 'GM-261207-1J0ESFUE33', 'Reservasi QRIS manual', '2026-12-07 08:18:49', '2026-12-07 08:18:49'),
(5, 1, NULL, 'out', 6, 'GM-261207-69SZPGCWK9', 'Reservasi QRIS manual', '2026-12-07 08:23:52', '2026-12-07 08:23:52'),
(6, 1, NULL, 'out', 1, 'GM-261207-LYXUWHXK5K', 'Reservasi QRIS manual', '2026-12-07 08:27:01', '2026-12-07 08:27:01'),
(7, 1, NULL, 'out', 1, 'GM-261207-9PMZ4J2UOZ', 'Reservasi QRIS manual', '2026-12-07 08:33:19', '2026-12-07 08:33:19'),
(8, 1, NULL, 'out', 1, 'GM-261207-J9WREJOD49', 'Reservasi QRIS manual', '2026-12-07 08:39:04', '2026-12-07 08:39:04'),
(9, 1, NULL, 'out', 1, 'GM-261207-FR3IQ1BVUC', 'Reservasi QRIS manual', '2026-12-07 08:44:33', '2026-12-07 08:44:33'),
(10, 1, NULL, 'out', 1, 'GM-261207-JMG7DXIG0L', 'Reservasi QRIS manual', '2026-12-07 08:54:09', '2026-12-07 08:54:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `manual_qris_payments`
--

CREATE TABLE `manual_qris_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `checkout_token` varchar(64) NOT NULL,
  `qris_image` varchar(255) NOT NULL,
  `merchant` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `deadline` timestamp NOT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `proof_hash` varchar(64) DEFAULT NULL,
  `buyer_reference` varchar(255) DEFAULT NULL,
  `bank_reference` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `manual_qris_payments`
--

INSERT INTO `manual_qris_payments` (`id`, `order_id`, `checkout_token`, `qris_image`, `merchant`, `status`, `deadline`, `proof`, `proof_hash`, `buyer_reference`, `bank_reference`, `paid_at`, `reviewed_by`, `note`, `created_at`, `updated_at`) VALUES
(1, 3, 'Re0UCcghviHH9grAFOyVdRAM4xXKI5GrSE5CH8yULHTzYjVm', 'manual-qris/Pk3ljqHHkgwZk3reYgXtXsoqtxJRYhQnnOuRg90L.jpg', 'My Garden', 'pending', '2026-12-07 08:43:45', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 07:43:45', '2026-12-07 07:43:45'),
(2, 4, 'LIccyvunca8lxfGfgaQIqh8grK3xDKsE4PC4H4c7zIfW3Me0', 'manual-qris/Pk3ljqHHkgwZk3reYgXtXsoqtxJRYhQnnOuRg90L.jpg', 'My Garden', 'pending', '2026-12-07 08:46:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 07:46:27', '2026-12-07 07:46:27'),
(3, 5, '0kEAuUOTj9jrWTir2WIFZxTdZVy0TZpFPsQQV4mmq3Pl2TEP', 'manual-qris/NJldDaipOP8etfjKRUgpqSrWQV15zq8Ia8xZwEB0.jpg', 'GROWMATE', 'pending', '2026-12-07 08:54:41', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 07:54:41', '2026-12-07 07:54:41'),
(4, 6, 'u61yuRxEHDXbGcMJmslEqzYpOMasiOa2S8JZl3IjYcX0IMme', 'manual-qris/NJldDaipOP8etfjKRUgpqSrWQV15zq8Ia8xZwEB0.jpg', 'GROWMATE', 'pending', '2026-12-07 09:18:49', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 08:18:49', '2026-12-07 08:18:49'),
(5, 7, 'F1mt5YdOVenVkJD91TAA5CkvTkYCu4gY7Fu1qGlG67Cdih9z', 'manual-qris/NJldDaipOP8etfjKRUgpqSrWQV15zq8Ia8xZwEB0.jpg', 'GROWMATE', 'pending', '2026-12-07 09:23:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 08:23:52', '2026-12-07 08:23:52'),
(6, 8, 'fom59oL03qnq6gKcJDDZh19bLqcP7qwbRRXjN0D4VjkJo48Q', 'manual-qris/NJldDaipOP8etfjKRUgpqSrWQV15zq8Ia8xZwEB0.jpg', 'GROWMATE', 'pending', '2026-12-07 09:27:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 08:27:00', '2026-12-07 08:27:00'),
(7, 9, '7g6pstxOBJFSLZOmun84FLpSE2o7VuqYdUHINzwIiNl8IOas', 'manual-qris/eaOqwpEQPcaeXgT6FEDvGRDGh9Y8sxIPAtjzy5qq.jpg', 'GROWMATE', 'pending', '2026-12-07 09:33:19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 08:33:19', '2026-12-07 08:33:19'),
(8, 10, 'CYknOyQKh52huY6Mn39ONvP3YPr4zyPOhhE1fmcKMROKA69Z', 'manual-qris/eaOqwpEQPcaeXgT6FEDvGRDGh9Y8sxIPAtjzy5qq.jpg', 'GROWMATE', 'pending', '2026-12-07 09:39:04', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 08:39:04', '2026-12-07 08:39:04'),
(9, 11, 'EOACcEYDkYoQB8yxgMVDWS6dRuPe2D1cFdqaOj5WISSzZiT3', 'manual-qris/eaOqwpEQPcaeXgT6FEDvGRDGh9Y8sxIPAtjzy5qq.jpg', 'GROWMATE', 'pending', '2026-12-07 09:44:33', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 08:44:33', '2026-12-07 08:44:33'),
(10, 12, 'iP73jRcEJGyXEza3uiZXChWfRMTS0MCdfyxF0Z7F3y75OxjT', 'manual-qris/eaOqwpEQPcaeXgT6FEDvGRDGh9Y8sxIPAtjzy5qq.jpg', 'GROWMATE', 'review', '2026-12-07 09:54:09', 'payment-proofs/FVATEh62FBFsxow5QO0xgiWkKivYn9IGeyolkkKh.jpg', '7bd8bf6d0803f254cd14a3d92375bb2c6c37828b1e0bc4fa9f1e6d1171491e6a', '202612071112128001001', NULL, NULL, NULL, NULL, '2026-12-07 08:54:09', '2026-12-07 09:04:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `reference_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`reference_data`)),
  `attachment_path` varchar(255) DEFAULT NULL,
  `reply_to_id` bigint(20) UNSIGNED DEFAULT NULL,
  `automatic_kind` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `message`, `is_read`, `created_at`, `updated_at`, `reference_data`, `attachment_path`, `reply_to_id`, `automatic_kind`) VALUES
(1, 1, 3, 'Apakah stok tersedia?', 0, '2026-12-07 05:14:50', '2026-12-07 05:14:50', '{\"type\":\"product\",\"id\":1,\"title\":\"Kacang Merah\",\"price\":\"10000.00\",\"image\":\"storage\\/products\\/2KlKafEcfZlCD8jTx6B9fzyodMh1YnutgSWlcHzj.jpg\",\"slug\":\"kacang-merah-phca445tgxnk\"}', NULL, NULL, NULL);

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
(1, '2026_01_01_000001_create_growmate_tables', 1),
(2, '2026_12_05_000002_add_category_to_starter_kits', 1),
(3, '2026_12_05_000003_add_image_to_starter_kits', 1),
(4, '2026_12_06_020949_create_stores_table', 1),
(5, '2026_12_06_142831_create_conversations_table', 1),
(6, '2026_12_06_142942_create_messages_table', 1),
(7, '2026_12_06_144406_add_store_id_to_products_table', 1),
(8, '2026_12_07_004739_add_multi_seller_order_system', 1),
(9, '2026_12_07_012606_add_ktp_verification_to_stores_table', 1),
(10, '2026_12_07_022135_add_account_status_to_users_table', 1),
(11, '2026_12_07_034027_add_operational_status_to_stores_table', 1),
(12, '2026_12_07_035820_create_platform_settings_table', 1),
(13, '2026_12_07_042244_create_platform_commission_system', 1),
(14, '2026_12_07_051628_add_review_fields_to_stores_table', 1),
(15, '2026_12_07_070000_add_seller_workspace_fields', 1),
(16, '2026_12_07_080000_add_admin_operations', 1),
(17, '2026_12_07_090000_complete_chat_workspace', 1),
(18, '2026_12_07_090100_add_chat_preferences', 1),
(19, '2026_12_07_100000_add_manual_qris_finance', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending_payment',
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `shipping_name` varchar(255) NOT NULL,
  `shipping_phone` varchar(255) NOT NULL,
  `shipping_address` text NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `subtotal`, `shipping_cost`, `total`, `status`, `payment_status`, `shipping_name`, `shipping_phone`, `shipping_address`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, 'GM-261207-J97AYG7RGV', 10000.00, 15000.00, 25000.00, 'payment_setup_failed', 'pending', 'Sucitra', '081265810062', 'Jalan Bersama No.67, Bandar Selamat, Medan', NULL, '2026-12-07 05:15:38', '2026-12-07 05:15:38'),
(2, 3, 'GM-261207-UYSEWYHFKH', 10000.00, 15000.00, 25000.00, 'payment_setup_failed', 'pending', 'Sucitra', '081265810062', 'Jalan Bersama No.67, Bandar Selamat, Medan', NULL, '2026-12-07 05:16:39', '2026-12-07 05:16:39'),
(3, 3, 'GM-261207-Q9DZWSZ5QI', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'USU', NULL, '2026-12-07 07:43:45', '2026-12-07 07:43:45'),
(4, 3, 'GM-261207-0OTFRGCXDQ', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'usu', NULL, '2026-12-07 07:46:27', '2026-12-07 07:46:27'),
(5, 3, 'GM-261207-YSAAZRIQDK', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'USU', NULL, '2026-12-07 07:54:41', '2026-12-07 07:54:41'),
(6, 3, 'GM-261207-1J0ESFUE33', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'usu', NULL, '2026-12-07 08:18:49', '2026-12-07 08:18:49'),
(7, 3, 'GM-261207-69SZPGCWK9', 60000.00, 15000.00, 75000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'usu', NULL, '2026-12-07 08:23:52', '2026-12-07 08:23:52'),
(8, 3, 'GM-261207-LYXUWHXK5K', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'usu', NULL, '2026-12-07 08:27:00', '2026-12-07 08:27:00'),
(9, 3, 'GM-261207-9PMZ4J2UOZ', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'usu', NULL, '2026-12-07 08:33:19', '2026-12-07 08:33:19'),
(10, 3, 'GM-261207-J9WREJOD49', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'medan', NULL, '2026-12-07 08:39:04', '2026-12-07 08:39:04'),
(11, 3, 'GM-261207-FR3IQ1BVUC', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'binje', NULL, '2026-12-07 08:44:33', '2026-12-07 08:44:33'),
(12, 3, 'GM-261207-JMG7DXIG0L', 10000.00, 15000.00, 25000.00, 'pending_payment', 'pending', 'Sucitra', '081265810062', 'tembung', 'komplek griya fauzan', '2026-12-07 08:54:09', '2026-12-07 08:54:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `seller_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `commission_rate` decimal(5,2) DEFAULT NULL,
  `commission_amount` decimal(15,2) DEFAULT NULL,
  `seller_net_amount` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `seller_order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`, `created_at`, `updated_at`, `commission_rate`, `commission_amount`, `seller_net_amount`) VALUES
(1, 1, 1, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 05:15:38', '2026-12-07 05:15:38', 5.00, 500.00, 9500.00),
(2, 2, 2, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 05:16:39', '2026-12-07 05:16:39', 5.00, 500.00, 9500.00),
(3, 3, 3, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 07:43:45', '2026-12-07 07:43:45', 5.00, 500.00, 9500.00),
(4, 4, 4, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 07:46:27', '2026-12-07 07:46:27', 5.00, 500.00, 9500.00),
(5, 5, 5, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 07:54:41', '2026-12-07 07:54:41', 5.00, 500.00, 9500.00),
(6, 6, 6, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 08:18:50', '2026-12-07 08:18:50', 5.00, 500.00, 9500.00),
(7, 7, 7, 1, 'Kacang Merah', 10000.00, 6, 60000.00, '2026-12-07 08:23:52', '2026-12-07 08:23:52', 5.00, 3000.00, 57000.00),
(8, 8, 8, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 08:27:01', '2026-12-07 08:27:01', 5.00, 500.00, 9500.00),
(9, 9, 9, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 08:33:19', '2026-12-07 08:33:19', 5.00, 500.00, 9500.00),
(10, 10, 10, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 08:39:04', '2026-12-07 08:39:04', 5.00, 500.00, 9500.00),
(11, 11, 11, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 08:44:33', '2026-12-07 08:44:33', 5.00, 500.00, 9500.00),
(12, 12, 12, 1, 'Kacang Merah', 10000.00, 1, 10000.00, '2026-12-07 08:54:09', '2026-12-07 08:54:09', 5.00, 500.00, 9500.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_receipts`
--

CREATE TABLE `order_receipts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_status_histories`
--

CREATE TABLE `order_status_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_order_id` bigint(20) UNSIGNED NOT NULL,
  `changed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `old_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) NOT NULL,
  `actor_type` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_status_histories`
--

INSERT INTO `order_status_histories` (`id`, `seller_order_id`, `changed_by`, `old_status`, `new_status`, `actor_type`, `description`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 05:15:38', '2026-12-07 05:15:38'),
(2, 2, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 05:16:39', '2026-12-07 05:16:39'),
(3, 3, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 07:43:45', '2026-12-07 07:43:45'),
(4, 4, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 07:46:27', '2026-12-07 07:46:27'),
(5, 5, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 07:54:41', '2026-12-07 07:54:41'),
(6, 6, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 08:18:50', '2026-12-07 08:18:50'),
(7, 7, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 08:23:52', '2026-12-07 08:23:52'),
(8, 8, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 08:27:01', '2026-12-07 08:27:01'),
(9, 9, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 08:33:19', '2026-12-07 08:33:19'),
(10, 10, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 08:39:05', '2026-12-07 08:39:05'),
(11, 11, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 08:44:33', '2026-12-07 08:44:33'),
(12, 12, 3, NULL, 'pending_payment', 'customer', 'Customer membuat pesanan.', NULL, '2026-12-07 08:54:09', '2026-12-07 08:54:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `gateway` varchar(255) NOT NULL DEFAULT 'midtrans',
  `gateway_transaction_id` varchar(255) DEFAULT NULL,
  `payment_type` varchar(255) NOT NULL DEFAULT 'qris',
  `qr_url` text DEFAULT NULL,
  `gross_amount` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `expires_at` timestamp NULL DEFAULT NULL,
  `raw_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_response`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `gateway`, `gateway_transaction_id`, `payment_type`, `qr_url`, `gross_amount`, `status`, `expires_at`, `raw_response`, `created_at`, `updated_at`) VALUES
(1, 3, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 08:43:45', NULL, '2026-12-07 07:43:45', '2026-12-07 07:43:45'),
(2, 4, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 08:46:27', NULL, '2026-12-07 07:46:27', '2026-12-07 07:46:27'),
(3, 5, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 08:54:41', NULL, '2026-12-07 07:54:41', '2026-12-07 07:54:41'),
(4, 6, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 09:18:49', NULL, '2026-12-07 08:18:49', '2026-12-07 08:18:49'),
(5, 7, 'manual_qris', NULL, 'qris', NULL, 75000.00, 'pending', '2026-12-07 09:23:52', NULL, '2026-12-07 08:23:52', '2026-12-07 08:23:52'),
(6, 8, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 09:27:00', NULL, '2026-12-07 08:27:00', '2026-12-07 08:27:00'),
(7, 9, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 09:33:19', NULL, '2026-12-07 08:33:19', '2026-12-07 08:33:19'),
(8, 10, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 09:39:04', NULL, '2026-12-07 08:39:04', '2026-12-07 08:39:04'),
(9, 11, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 09:44:33', NULL, '2026-12-07 08:44:33', '2026-12-07 08:44:33'),
(10, 12, 'manual_qris', NULL, 'qris', NULL, 25000.00, 'pending', '2026-12-07 09:54:09', NULL, '2026-12-07 08:54:09', '2026-12-07 08:54:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payment_webhooks`
--

CREATE TABLE `payment_webhooks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gateway` varchar(255) NOT NULL,
  `event_key` varchar(255) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `plants`
--

CREATE TABLE `plants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `difficulty` varchar(255) DEFAULT NULL,
  `sunlight` varchar(255) DEFAULT NULL,
  `water_needs` varchar(255) DEFAULT NULL,
  `harvest_days` int(10) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `plant_care_guides`
--

CREATE TABLE `plant_care_guides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plant_id` bigint(20) UNSIGNED NOT NULL,
  `activity` varchar(255) NOT NULL,
  `instructions` text DEFAULT NULL,
  `frequency` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `plant_growth_stages`
--

CREATE TABLE `plant_growth_stages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plant_id` bigint(20) UNSIGNED NOT NULL,
  `stage` varchar(255) NOT NULL,
  `day_from` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `day_to` int(10) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `plant_journals`
--

CREATE TABLE `plant_journals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_garden_plant_id` bigint(20) UNSIGNED NOT NULL,
  `entry_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `platform_commissions`
--

CREATE TABLE `platform_commissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference_number` varchar(255) NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `seller_order_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `store_name` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `product_subtotal` decimal(15,2) NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL,
  `commission_amount` decimal(15,2) NOT NULL,
  `seller_net_amount` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `recognized_at` timestamp NULL DEFAULT NULL,
  `reversed_at` timestamp NULL DEFAULT NULL,
  `reversal_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `platform_settings`
--

CREATE TABLE `platform_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 5.00,
  `first_warning_days` int(10) UNSIGNED NOT NULL DEFAULT 7,
  `final_warning_days` int(10) UNSIGNED NOT NULL DEFAULT 14,
  `no_product_limit_days` int(10) UNSIGNED NOT NULL DEFAULT 30,
  `inactivity_warning_days` int(10) UNSIGNED NOT NULL DEFAULT 60,
  `inactivity_limit_days` int(10) UNSIGNED NOT NULL DEFAULT 90,
  `auto_deactivate` tinyint(1) NOT NULL DEFAULT 0,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `platform_settings`
--

INSERT INTO `platform_settings` (`id`, `commission_rate`, `first_warning_days`, `final_warning_days`, `no_product_limit_days`, `inactivity_warning_days`, `inactivity_limit_days`, `auto_deactivate`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 5.00, 7, 14, 30, 60, 90, 0, NULL, '2026-12-07 01:39:19', '2026-12-07 01:39:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `platform_setting_histories`
--

CREATE TABLE `platform_setting_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`new_values`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `min_stock` int(10) UNSIGNED NOT NULL DEFAULT 3,
  `difficulty` varchar(255) DEFAULT NULL,
  `sunlight` varchar(255) DEFAULT NULL,
  `water_needs` varchar(255) DEFAULT NULL,
  `harvest_days` int(10) UNSIGNED DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `store_id`, `category_id`, `name`, `slug`, `sku`, `description`, `price`, `stock`, `min_stock`, `difficulty`, `sunlight`, `water_needs`, `harvest_days`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Kacang Merah', 'kacang-merah-phca445tgxnk', 'GM-JASFUEOPFZXIBVYY', NULL, 10000.00, 10, 6, NULL, NULL, NULL, NULL, 'products/2KlKafEcfZlCD8jTx6B9fzyodMh1YnutgSWlcHzj.jpg', 1, '2026-12-07 05:02:52', '2026-12-07 08:54:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `review` text DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `qris_returns`
--

CREATE TABLE `qris_returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_order_id` bigint(20) UNSIGNED NOT NULL,
  `reason_type` varchar(255) NOT NULL,
  `reason` text NOT NULL,
  `evidence` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `seller_response` text DEFAULT NULL,
  `seller_decision` varchar(255) DEFAULT NULL,
  `return_tracking` varchar(255) DEFAULT NULL,
  `return_proof` varchar(255) DEFAULT NULL,
  `return_received_at` timestamp NULL DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `refund_items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`refund_items`)),
  `shipping_refund` decimal(15,2) NOT NULL DEFAULT 0.00,
  `refund_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `refund_reference` varchar(255) DEFAULT NULL,
  `refund_proof` varchar(255) DEFAULT NULL,
  `refund_destination` text NOT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `qris_settings`
--

CREATE TABLE `qris_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `merchant` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `qris_settings`
--

INSERT INTO `qris_settings` (`id`, `image`, `merchant`, `created_at`, `updated_at`) VALUES
(1, 'manual-qris/dYbcyG5K9fZ26C1piIsLiS1scP4bqDKhqvibiqwB.jpg', 'GROWMATE', '2026-12-07 06:10:46', '2026-12-07 09:07:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `refunds`
--

CREATE TABLE `refunds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'requested',
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `seller_orders`
--

CREATE TABLE `seller_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `store_name` varchar(255) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending_payment',
  `processed_at` timestamp NULL DEFAULT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `completion_type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `commission_total` decimal(15,2) DEFAULT NULL,
  `seller_net_total` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `seller_orders`
--

INSERT INTO `seller_orders` (`id`, `order_id`, `store_id`, `order_number`, `store_name`, `subtotal`, `shipping_cost`, `total`, `status`, `processed_at`, `received_at`, `completed_at`, `completion_type`, `created_at`, `updated_at`, `commission_total`, `seller_net_total`) VALUES
(1, 1, 1, 'GM-261207-J97AYG7RGV-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 05:15:38', '2026-12-07 05:15:38', 500.00, 9500.00),
(2, 2, 1, 'GM-261207-UYSEWYHFKH-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 05:16:39', '2026-12-07 05:16:39', 500.00, 9500.00),
(3, 3, 1, 'GM-261207-Q9DZWSZ5QI-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 07:43:45', '2026-12-07 07:43:45', 500.00, 9500.00),
(4, 4, 1, 'GM-261207-0OTFRGCXDQ-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 07:46:27', '2026-12-07 07:46:27', 500.00, 9500.00),
(5, 5, 1, 'GM-261207-YSAAZRIQDK-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 07:54:41', '2026-12-07 07:54:41', 500.00, 9500.00),
(6, 6, 1, 'GM-261207-1J0ESFUE33-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 08:18:50', '2026-12-07 08:18:50', 500.00, 9500.00),
(7, 7, 1, 'GM-261207-69SZPGCWK9-01', 'My Garden', 60000.00, 15000.00, 75000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 08:23:52', '2026-12-07 08:23:52', 3000.00, 57000.00),
(8, 8, 1, 'GM-261207-LYXUWHXK5K-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 08:27:01', '2026-12-07 08:27:01', 500.00, 9500.00),
(9, 9, 1, 'GM-261207-9PMZ4J2UOZ-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 08:33:19', '2026-12-07 08:33:19', 500.00, 9500.00),
(10, 10, 1, 'GM-261207-J9WREJOD49-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 08:39:04', '2026-12-07 08:39:05', 500.00, 9500.00),
(11, 11, 1, 'GM-261207-FR3IQ1BVUC-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 08:44:33', '2026-12-07 08:44:33', 500.00, 9500.00),
(12, 12, 1, 'GM-261207-JMG7DXIG0L-01', 'My Garden', 10000.00, 15000.00, 25000.00, 'pending_payment', NULL, NULL, NULL, NULL, '2026-12-07 08:54:09', '2026-12-07 08:54:09', 500.00, 9500.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `seller_payouts`
--

CREATE TABLE `seller_payouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `week_start` date NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `destination` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `transfer_reference` varchar(255) DEFAULT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `seller_payout_items`
--

CREATE TABLE `seller_payout_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_payout_id` bigint(20) UNSIGNED NOT NULL,
  `seller_order_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipments`
--

CREATE TABLE `shipments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `seller_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `courier` varchar(255) DEFAULT NULL,
  `tracking_number` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'processing',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `shipping_proof` varchar(255) DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `estimated_arrival_at` timestamp NULL DEFAULT NULL,
  `auto_complete_at` timestamp NULL DEFAULT NULL,
  `extension_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `extension_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `shipments`
--

INSERT INTO `shipments` (`id`, `order_id`, `seller_order_id`, `courier`, `tracking_number`, `status`, `created_at`, `updated_at`, `shipping_proof`, `shipped_at`, `estimated_arrival_at`, `auto_complete_at`, `extension_count`, `extension_reason`) VALUES
(1, 1, 1, NULL, NULL, 'pending_payment', '2026-12-07 05:15:38', '2026-12-07 05:15:38', NULL, NULL, NULL, NULL, 0, NULL),
(2, 2, 2, NULL, NULL, 'pending_payment', '2026-12-07 05:16:39', '2026-12-07 05:16:39', NULL, NULL, NULL, NULL, 0, NULL),
(3, 3, 3, NULL, NULL, 'pending_payment', '2026-12-07 07:43:45', '2026-12-07 07:43:45', NULL, NULL, NULL, NULL, 0, NULL),
(4, 4, 4, NULL, NULL, 'pending_payment', '2026-12-07 07:46:27', '2026-12-07 07:46:27', NULL, NULL, NULL, NULL, 0, NULL),
(5, 5, 5, NULL, NULL, 'pending_payment', '2026-12-07 07:54:41', '2026-12-07 07:54:41', NULL, NULL, NULL, NULL, 0, NULL),
(6, 6, 6, NULL, NULL, 'pending_payment', '2026-12-07 08:18:50', '2026-12-07 08:18:50', NULL, NULL, NULL, NULL, 0, NULL),
(7, 7, 7, NULL, NULL, 'pending_payment', '2026-12-07 08:23:52', '2026-12-07 08:23:52', NULL, NULL, NULL, NULL, 0, NULL),
(8, 8, 8, NULL, NULL, 'pending_payment', '2026-12-07 08:27:01', '2026-12-07 08:27:01', NULL, NULL, NULL, NULL, 0, NULL),
(9, 9, 9, NULL, NULL, 'pending_payment', '2026-12-07 08:33:19', '2026-12-07 08:33:19', NULL, NULL, NULL, NULL, 0, NULL),
(10, 10, 10, NULL, NULL, 'pending_payment', '2026-12-07 08:39:04', '2026-12-07 08:39:04', NULL, NULL, NULL, NULL, 0, NULL),
(11, 11, 11, NULL, NULL, 'pending_payment', '2026-12-07 08:44:33', '2026-12-07 08:44:33', NULL, NULL, NULL, NULL, 0, NULL),
(12, 12, 12, NULL, NULL, 'pending_payment', '2026-12-07 08:54:09', '2026-12-07 08:54:09', NULL, NULL, NULL, NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipping_disputes`
--

CREATE TABLE `shipping_disputes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'package_not_received',
  `reason` text NOT NULL,
  `evidence` varchar(255) DEFAULT NULL,
  `previous_status` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `seller_response` text DEFAULT NULL,
  `admin_response` text DEFAULT NULL,
  `resolved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `starter_kits`
--

CREATE TABLE `starter_kits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'beginner',
  `price` decimal(12,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `store_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `starter_kits`
--

INSERT INTO `starter_kits` (`id`, `name`, `slug`, `description`, `category`, `price`, `image`, `is_active`, `created_at`, `updated_at`, `store_id`) VALUES
(1, 'Paketan hosta lily', 'paketan-hosta-lily-mdb0fytprpgt', NULL, 'flower', 50000.00, 'kits/E6rHkg6LtNSgd0LwJqqywD1fGFQcxS6LH05mmEXk.jpg', 1, '2026-12-07 05:10:59', '2026-12-07 07:04:05', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `starter_kit_items`
--

CREATE TABLE `starter_kit_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `starter_kit_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `starter_kit_items`
--

INSERT INTO `starter_kit_items` (`id`, `starter_kit_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(3, 1, 1, 5, '2026-12-07 07:04:05', '2026-12-07 07:04:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stores`
--

CREATE TABLE `stores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `store_name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_account_number` varchar(255) DEFAULT NULL,
  `bank_account_name` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ktp_path` varchar(255) DEFAULT NULL,
  `ktp_consent_at` timestamp NULL DEFAULT NULL,
  `ktp_verified_at` timestamp NULL DEFAULT NULL,
  `operational_status` varchar(255) NOT NULL DEFAULT 'active',
  `first_product_uploaded_at` timestamp NULL DEFAULT NULL,
  `last_activity_at` timestamp NULL DEFAULT NULL,
  `first_warning_at` timestamp NULL DEFAULT NULL,
  `final_warning_at` timestamp NULL DEFAULT NULL,
  `deactivated_at` timestamp NULL DEFAULT NULL,
  `deactivation_reason` text DEFAULT NULL,
  `deactivation_type` varchar(255) DEFAULT NULL,
  `reactivation_requested_at` timestamp NULL DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `operational_since` timestamp NULL DEFAULT NULL,
  `inactivity_warning_at` timestamp NULL DEFAULT NULL,
  `chat_preferences` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`chat_preferences`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stores`
--

INSERT INTO `stores` (`id`, `user_id`, `store_name`, `slug`, `description`, `phone`, `address`, `bank_name`, `bank_account_number`, `bank_account_name`, `status`, `created_at`, `updated_at`, `ktp_path`, `ktp_consent_at`, `ktp_verified_at`, `operational_status`, `first_product_uploaded_at`, `last_activity_at`, `first_warning_at`, `final_warning_at`, `deactivated_at`, `deactivation_reason`, `deactivation_type`, `reactivation_requested_at`, `reviewed_at`, `reviewed_by`, `rejection_reason`, `logo`, `banner`, `operational_since`, `inactivity_warning_at`, `chat_preferences`) VALUES
(1, 2, 'My Garden', 'my-garden-ttwoywnu', 'Toko menjual perlangkapan tanam', '+6282170100992', 'Jalan Bersama No.67, Bandar Selamat, Medan', NULL, NULL, NULL, 'approved', '2026-12-07 02:13:43', '2026-12-07 07:15:11', 'seller-ktp/QkOG83QJqMxnKsxOh8hBuaNZzWEwpVSV9kmZZYxA.png', '2026-12-07 02:13:43', '2026-12-07 02:17:32', 'active', '2026-12-07 05:02:52', '2026-12-07 07:15:11', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-07 02:17:32', 1, NULL, NULL, NULL, '2026-12-07 02:17:32', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `store_settings`
--

CREATE TABLE `store_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
  `phone` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `account_status` varchar(255) NOT NULL DEFAULT 'active',
  `suspension_reason` text DEFAULT NULL,
  `suspended_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `role`, `remember_token`, `created_at`, `updated_at`, `account_status`, `suspension_reason`, `suspended_at`) VALUES
(1, 'Admin Growmate', 'admin@growmate.com', '2026-12-07 01:58:10', '$2y$12$k99svjJ4kdsPctucpB.c7eZRi.nWkp4Bb13SUWGDd04gknUou39By', NULL, 'admin', NULL, '2026-12-07 01:58:18', '2026-12-07 01:58:18', 'active', NULL, NULL),
(2, 'Shaufiah Tsamroh Qalbina', 'qalbina.26@gmail.com', NULL, '$2y$12$OL8eZIl5/PKnLWncfuxH6ej.0Xl7Wfig4oF0RJbnr1yAe86gKiwD6', '+6282170100992', 'seller', '3y0QadJ9KhjgGAzlIcydxIpzUEWtxKnkPIRCwVHUJRAwuULbEn1qi7MVsAww', '2026-12-07 02:01:10', '2026-12-07 02:17:32', 'active', NULL, NULL),
(3, 'Sucitra', 'sucit@gmail.com', NULL, '$2y$12$5tzQNPKz87fm/Rl6wHUmueyKtdarlG1Z8si5z7xSg3ub3upYL0wjS', '081265810062', 'customer', '9z7G9CbL6qpt4UWL4QgDxLWBOScbetNNxtQsaOh1rjqnFxi0Ch0hgjTwIqe3', '2026-12-07 05:12:58', '2026-12-07 05:12:58', 'active', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_gardens`
--

CREATE TABLE `user_gardens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT 'Kebun Saya',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_garden_plants`
--

CREATE TABLE `user_garden_plants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `garden_id` bigint(20) UNSIGNED DEFAULT NULL,
  `plant_id` bigint(20) UNSIGNED NOT NULL,
  `planted_at` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'growing',
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `admin_activity_logs_store_id_foreign` (`store_id`),
  ADD KEY `admin_activity_logs_action_index` (`action`);

--
-- Indeks untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`),
  ADD KEY `articles_store_id_foreign` (`store_id`);

--
-- Indeks untuk tabel `article_categories`
--
ALTER TABLE `article_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `article_categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `care_logs`
--
ALTER TABLE `care_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `care_logs_user_garden_plant_id_foreign` (`user_garden_plant_id`);

--
-- Indeks untuk tabel `care_schedules`
--
ALTER TABLE `care_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `care_schedules_user_garden_plant_id_foreign` (`user_garden_plant_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `chat_reports`
--
ALTER TABLE `chat_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chat_reports_conversation_id_foreign` (`conversation_id`),
  ADD KEY `chat_reports_reporter_id_foreign` (`reporter_id`),
  ADD KEY `chat_reports_message_id_foreign` (`message_id`);

--
-- Indeks untuk tabel `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gm_chat_pair_unique` (`customer_id`,`store_id`),
  ADD KEY `conversations_store_id_foreign` (`store_id`),
  ADD KEY `conversations_product_id_foreign` (`product_id`),
  ADD KEY `conversations_customer_id_store_id_index` (`customer_id`,`store_id`);

--
-- Indeks untuk tabel `custom_kits`
--
ALTER TABLE `custom_kits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `custom_kits_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `custom_kit_items`
--
ALTER TABLE `custom_kit_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `custom_kit_items_custom_kit_id_foreign` (`custom_kit_id`),
  ADD KEY `custom_kit_items_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `inventory_movements`
--
ALTER TABLE `inventory_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventory_movements_product_id_foreign` (`product_id`),
  ADD KEY `inventory_movements_supplier_id_foreign` (`supplier_id`);

--
-- Indeks untuk tabel `manual_qris_payments`
--
ALTER TABLE `manual_qris_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `manual_qris_payments_order_id_unique` (`order_id`),
  ADD UNIQUE KEY `manual_qris_payments_checkout_token_unique` (`checkout_token`),
  ADD UNIQUE KEY `manual_qris_payments_proof_hash_unique` (`proof_hash`),
  ADD UNIQUE KEY `manual_qris_payments_bank_reference_unique` (`bank_reference`),
  ADD KEY `manual_qris_payments_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `manual_qris_payments_status_index` (`status`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_sender_id_foreign` (`sender_id`),
  ADD KEY `messages_conversation_id_created_at_index` (`conversation_id`,`created_at`),
  ADD KEY `messages_reply_to_id_foreign` (`reply_to_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_seller_order_id_foreign` (`seller_order_id`);

--
-- Indeks untuk tabel `order_receipts`
--
ALTER TABLE `order_receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_receipts_order_id_unique` (`order_id`);

--
-- Indeks untuk tabel `order_status_histories`
--
ALTER TABLE `order_status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_status_histories_seller_order_id_foreign` (`seller_order_id`),
  ADD KEY `order_status_histories_changed_by_foreign` (`changed_by`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_order_id_foreign` (`order_id`),
  ADD KEY `payments_gateway_transaction_id_index` (`gateway_transaction_id`);

--
-- Indeks untuk tabel `payment_webhooks`
--
ALTER TABLE `payment_webhooks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_webhooks_event_key_unique` (`event_key`);

--
-- Indeks untuk tabel `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plants_slug_unique` (`slug`);

--
-- Indeks untuk tabel `plant_care_guides`
--
ALTER TABLE `plant_care_guides`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plant_care_guides_plant_id_foreign` (`plant_id`);

--
-- Indeks untuk tabel `plant_growth_stages`
--
ALTER TABLE `plant_growth_stages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plant_growth_stages_plant_id_foreign` (`plant_id`);

--
-- Indeks untuk tabel `plant_journals`
--
ALTER TABLE `plant_journals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plant_journals_user_garden_plant_id_foreign` (`user_garden_plant_id`);

--
-- Indeks untuk tabel `platform_commissions`
--
ALTER TABLE `platform_commissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `platform_commissions_reference_number_unique` (`reference_number`),
  ADD UNIQUE KEY `platform_commissions_order_item_id_unique` (`order_item_id`),
  ADD KEY `platform_commissions_seller_order_id_foreign` (`seller_order_id`),
  ADD KEY `platform_commissions_store_id_foreign` (`store_id`),
  ADD KEY `platform_commissions_status_index` (`status`);

--
-- Indeks untuk tabel `platform_settings`
--
ALTER TABLE `platform_settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `platform_settings_updated_by_foreign` (`updated_by`);

--
-- Indeks untuk tabel `platform_setting_histories`
--
ALTER TABLE `platform_setting_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `platform_setting_histories_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_store_id_foreign` (`store_id`);

--
-- Indeks untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_reviews_user_id_foreign` (`user_id`),
  ADD KEY `product_reviews_product_id_foreign` (`product_id`),
  ADD KEY `product_reviews_order_id_foreign` (`order_id`);

--
-- Indeks untuk tabel `qris_returns`
--
ALTER TABLE `qris_returns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `qris_returns_refund_reference_unique` (`refund_reference`),
  ADD KEY `qris_returns_seller_order_id_foreign` (`seller_order_id`),
  ADD KEY `qris_returns_status_index` (`status`);

--
-- Indeks untuk tabel `qris_settings`
--
ALTER TABLE `qris_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `refunds`
--
ALTER TABLE `refunds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `refunds_order_id_foreign` (`order_id`);

--
-- Indeks untuk tabel `seller_orders`
--
ALTER TABLE `seller_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_orders_order_id_store_id_unique` (`order_id`,`store_id`),
  ADD UNIQUE KEY `seller_orders_order_number_unique` (`order_number`),
  ADD KEY `seller_orders_store_id_foreign` (`store_id`),
  ADD KEY `seller_orders_status_index` (`status`);

--
-- Indeks untuk tabel `seller_payouts`
--
ALTER TABLE `seller_payouts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_payouts_store_id_week_start_unique` (`store_id`,`week_start`),
  ADD UNIQUE KEY `seller_payouts_transfer_reference_unique` (`transfer_reference`),
  ADD KEY `seller_payouts_status_index` (`status`);

--
-- Indeks untuk tabel `seller_payout_items`
--
ALTER TABLE `seller_payout_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seller_payout_items_seller_order_id_unique` (`seller_order_id`),
  ADD KEY `seller_payout_items_seller_payout_id_foreign` (`seller_payout_id`);

--
-- Indeks untuk tabel `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shipments_seller_order_id_unique` (`seller_order_id`),
  ADD KEY `shipments_order_id_foreign` (`order_id`),
  ADD KEY `shipments_auto_complete_at_index` (`auto_complete_at`);

--
-- Indeks untuk tabel `shipping_disputes`
--
ALTER TABLE `shipping_disputes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipping_disputes_seller_order_id_foreign` (`seller_order_id`),
  ADD KEY `shipping_disputes_user_id_foreign` (`user_id`),
  ADD KEY `shipping_disputes_resolved_by_foreign` (`resolved_by`),
  ADD KEY `shipping_disputes_status_index` (`status`);

--
-- Indeks untuk tabel `starter_kits`
--
ALTER TABLE `starter_kits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `starter_kits_slug_unique` (`slug`),
  ADD KEY `starter_kits_store_id_foreign` (`store_id`);

--
-- Indeks untuk tabel `starter_kit_items`
--
ALTER TABLE `starter_kit_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `starter_kit_items_starter_kit_id_foreign` (`starter_kit_id`),
  ADD KEY `starter_kit_items_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stores_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `stores_slug_unique` (`slug`),
  ADD KEY `stores_operational_status_index` (`operational_status`),
  ADD KEY `stores_reviewed_by_foreign` (`reviewed_by`);

--
-- Indeks untuk tabel `store_settings`
--
ALTER TABLE `store_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `store_settings_key_unique` (`key`);

--
-- Indeks untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_account_status_index` (`account_status`);

--
-- Indeks untuk tabel `user_gardens`
--
ALTER TABLE `user_gardens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_gardens_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `user_garden_plants`
--
ALTER TABLE `user_garden_plants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_garden_plants_user_id_foreign` (`user_id`),
  ADD KEY `user_garden_plants_garden_id_foreign` (`garden_id`),
  ADD KEY `user_garden_plants_plant_id_foreign` (`plant_id`);

--
-- Indeks untuk tabel `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `article_categories`
--
ALTER TABLE `article_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `care_logs`
--
ALTER TABLE `care_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `care_schedules`
--
ALTER TABLE `care_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `chat_reports`
--
ALTER TABLE `chat_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `custom_kits`
--
ALTER TABLE `custom_kits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `custom_kit_items`
--
ALTER TABLE `custom_kit_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `inventory_movements`
--
ALTER TABLE `inventory_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `manual_qris_payments`
--
ALTER TABLE `manual_qris_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `order_receipts`
--
ALTER TABLE `order_receipts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `order_status_histories`
--
ALTER TABLE `order_status_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `payment_webhooks`
--
ALTER TABLE `payment_webhooks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `plants`
--
ALTER TABLE `plants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `plant_care_guides`
--
ALTER TABLE `plant_care_guides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `plant_growth_stages`
--
ALTER TABLE `plant_growth_stages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `plant_journals`
--
ALTER TABLE `plant_journals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `platform_commissions`
--
ALTER TABLE `platform_commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `platform_settings`
--
ALTER TABLE `platform_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `platform_setting_histories`
--
ALTER TABLE `platform_setting_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `qris_returns`
--
ALTER TABLE `qris_returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `qris_settings`
--
ALTER TABLE `qris_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `refunds`
--
ALTER TABLE `refunds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `seller_orders`
--
ALTER TABLE `seller_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `seller_payouts`
--
ALTER TABLE `seller_payouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `seller_payout_items`
--
ALTER TABLE `seller_payout_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `shipping_disputes`
--
ALTER TABLE `shipping_disputes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `starter_kits`
--
ALTER TABLE `starter_kits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `starter_kit_items`
--
ALTER TABLE `starter_kit_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `stores`
--
ALTER TABLE `stores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `store_settings`
--
ALTER TABLE `store_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `user_gardens`
--
ALTER TABLE `user_gardens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user_garden_plants`
--
ALTER TABLE `user_garden_plants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD CONSTRAINT `admin_activity_logs_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admin_activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`);

--
-- Ketidakleluasaan untuk tabel `care_logs`
--
ALTER TABLE `care_logs`
  ADD CONSTRAINT `care_logs_user_garden_plant_id_foreign` FOREIGN KEY (`user_garden_plant_id`) REFERENCES `user_garden_plants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `care_schedules`
--
ALTER TABLE `care_schedules`
  ADD CONSTRAINT `care_schedules_user_garden_plant_id_foreign` FOREIGN KEY (`user_garden_plant_id`) REFERENCES `user_garden_plants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `chat_reports`
--
ALTER TABLE `chat_reports`
  ADD CONSTRAINT `chat_reports_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_reports_message_id_foreign` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_reports_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `conversations_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `custom_kits`
--
ALTER TABLE `custom_kits`
  ADD CONSTRAINT `custom_kits_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `custom_kit_items`
--
ALTER TABLE `custom_kit_items`
  ADD CONSTRAINT `custom_kit_items_custom_kit_id_foreign` FOREIGN KEY (`custom_kit_id`) REFERENCES `custom_kits` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `custom_kit_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ketidakleluasaan untuk tabel `inventory_movements`
--
ALTER TABLE `inventory_movements`
  ADD CONSTRAINT `inventory_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `inventory_movements_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `manual_qris_payments`
--
ALTER TABLE `manual_qris_payments`
  ADD CONSTRAINT `manual_qris_payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `manual_qris_payments_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_reply_to_id_foreign` FOREIGN KEY (`reply_to_id`) REFERENCES `messages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`);

--
-- Ketidakleluasaan untuk tabel `order_receipts`
--
ALTER TABLE `order_receipts`
  ADD CONSTRAINT `order_receipts_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_status_histories`
--
ALTER TABLE `order_status_histories`
  ADD CONSTRAINT `order_status_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_status_histories_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`);

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `plant_care_guides`
--
ALTER TABLE `plant_care_guides`
  ADD CONSTRAINT `plant_care_guides_plant_id_foreign` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `plant_growth_stages`
--
ALTER TABLE `plant_growth_stages`
  ADD CONSTRAINT `plant_growth_stages_plant_id_foreign` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `plant_journals`
--
ALTER TABLE `plant_journals`
  ADD CONSTRAINT `plant_journals_user_garden_plant_id_foreign` FOREIGN KEY (`user_garden_plant_id`) REFERENCES `user_garden_plants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `platform_commissions`
--
ALTER TABLE `platform_commissions`
  ADD CONSTRAINT `platform_commissions_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`),
  ADD CONSTRAINT `platform_commissions_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`),
  ADD CONSTRAINT `platform_commissions_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`);

--
-- Ketidakleluasaan untuk tabel `platform_settings`
--
ALTER TABLE `platform_settings`
  ADD CONSTRAINT `platform_settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `platform_setting_histories`
--
ALTER TABLE `platform_setting_histories`
  ADD CONSTRAINT `platform_setting_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `product_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `qris_returns`
--
ALTER TABLE `qris_returns`
  ADD CONSTRAINT `qris_returns_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`);

--
-- Ketidakleluasaan untuk tabel `refunds`
--
ALTER TABLE `refunds`
  ADD CONSTRAINT `refunds_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Ketidakleluasaan untuk tabel `seller_orders`
--
ALTER TABLE `seller_orders`
  ADD CONSTRAINT `seller_orders_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seller_orders_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`);

--
-- Ketidakleluasaan untuk tabel `seller_payouts`
--
ALTER TABLE `seller_payouts`
  ADD CONSTRAINT `seller_payouts_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`);

--
-- Ketidakleluasaan untuk tabel `seller_payout_items`
--
ALTER TABLE `seller_payout_items`
  ADD CONSTRAINT `seller_payout_items_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`),
  ADD CONSTRAINT `seller_payout_items_seller_payout_id_foreign` FOREIGN KEY (`seller_payout_id`) REFERENCES `seller_payouts` (`id`);

--
-- Ketidakleluasaan untuk tabel `shipments`
--
ALTER TABLE `shipments`
  ADD CONSTRAINT `shipments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shipments_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`);

--
-- Ketidakleluasaan untuk tabel `shipping_disputes`
--
ALTER TABLE `shipping_disputes`
  ADD CONSTRAINT `shipping_disputes_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `shipping_disputes_seller_order_id_foreign` FOREIGN KEY (`seller_order_id`) REFERENCES `seller_orders` (`id`),
  ADD CONSTRAINT `shipping_disputes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `starter_kits`
--
ALTER TABLE `starter_kits`
  ADD CONSTRAINT `starter_kits_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`);

--
-- Ketidakleluasaan untuk tabel `starter_kit_items`
--
ALTER TABLE `starter_kit_items`
  ADD CONSTRAINT `starter_kit_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `starter_kit_items_starter_kit_id_foreign` FOREIGN KEY (`starter_kit_id`) REFERENCES `starter_kits` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stores`
--
ALTER TABLE `stores`
  ADD CONSTRAINT `stores_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stores_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user_gardens`
--
ALTER TABLE `user_gardens`
  ADD CONSTRAINT `user_gardens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user_garden_plants`
--
ALTER TABLE `user_garden_plants`
  ADD CONSTRAINT `user_garden_plants_garden_id_foreign` FOREIGN KEY (`garden_id`) REFERENCES `user_gardens` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_garden_plants_plant_id_foreign` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`),
  ADD CONSTRAINT `user_garden_plants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
