-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Jan 2026 pada 02.44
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
-- Database: `sistem_penjualan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id_barang` int(11) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `kategori` varchar(50) DEFAULT 'Umum',
  `id_supplier` int(11) DEFAULT NULL,
  `harga_beli` decimal(15,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(15,2) NOT NULL DEFAULT 0.00,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id_barang`, `kode_barang`, `nama_barang`, `kategori`, `id_supplier`, `harga_beli`, `harga_jual`, `stok`, `created_at`, `updated_at`) VALUES
(1, 'BRG001', 'Buku Tulis Sinar Dunia 38', 'Alat Tulis', NULL, 2500.00, 3000.00, 22, '2025-12-07 20:27:20', '2025-12-31 00:41:37'),
(2, 'BRG002', 'Pulpen Pilot Hitam', 'Alat Tulis', NULL, 1500.00, 2000.00, 48, '2025-12-07 20:27:20', '2025-12-30 11:56:31'),
(3, 'BRG003', 'Pensil 2B Faber Castel', 'Alat Tulis', NULL, 3000.00, 4000.00, 10, '2025-12-07 20:27:20', '2025-12-30 11:56:31'),
(4, 'BRG004', 'Penghapus Karet', 'Alat Tulis', NULL, 500.00, 1000.00, 66, '2025-12-07 20:27:20', '2025-12-16 10:35:39'),
(5, 'BRG005', 'Penggaris 30cm', 'Alat Tulis', NULL, 1000.00, 1500.00, 30, '2025-12-07 20:27:20', '2025-12-27 14:09:42'),
(6, 'BRG006', 'Pensil Warna Isi 12', 'Alat Tulis', NULL, 9000.00, 12000.00, 16, '2025-12-07 14:25:13', '2025-12-26 17:43:34'),
(7, 'BRG007', 'Crayon Isi 12', 'Alat Tulis', NULL, 12000.00, 15000.00, 27, '2025-12-08 04:18:04', '2025-12-31 00:41:37'),
(8, 'BRG008', 'Buku Gambar A3', 'Alat Tulis', NULL, 3000.00, 5500.00, 11, '2025-12-08 15:02:24', '2025-12-31 00:41:37'),
(10, 'BRG009', 'Kalkulator Scientific', 'Alat Tulis', 1, 30000.00, 42000.00, 31, '2025-12-27 14:08:34', '2025-12-30 11:56:31'),
(11, 'BRG0010', 'Tip X Cair', 'Alat Tulis', 1, 1500.00, 2500.00, 50, '2025-12-30 12:01:24', '2025-12-30 12:01:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cms_about`
--

CREATE TABLE `cms_about` (
  `id` int(11) NOT NULL,
  `subtitle` varchar(150) DEFAULT NULL,
  `title` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(150) DEFAULT NULL,
  `point1_title` varchar(150) DEFAULT NULL,
  `point1_desc` text DEFAULT NULL,
  `point2_title` varchar(150) DEFAULT NULL,
  `point2_desc` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cms_about`
--

INSERT INTO `cms_about` (`id`, `subtitle`, `title`, `description`, `image`, `point1_title`, `point1_desc`, `point2_title`, `point2_desc`, `created_at`, `updated_at`) VALUES
(1, 'Tentang Nexus Digital', 'Mitra Transformasi Digital Terpercaya', 'Berdiri sejak 2020, Nexus Digital hadir untuk membantu UMKM hingga perusahaan korporat dalam mengadopsi teknologi digital. Kami percaya bahwa software yang baik bukan hanya tentang kode, tapi tentang solusi yang memecahkan masalah nyata.', 'about.jpg', 'Tim Berpengalaman', 'Didukung oleh developer senior dengan pengalaman 5+ tahun di industri startup.', 'Garansi Maintenance', 'Layanan purna jual gratis selama 6 bulan untuk memastikan sistem berjalan lancar.', '2025-12-21 20:14:11', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cms_clients`
--

CREATE TABLE `cms_clients` (
  `id` int(11) NOT NULL,
  `logo` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cms_contact`
--

CREATE TABLE `cms_contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cms_contact`
--

INSERT INTO `cms_contact` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'Mahardhika', 'mahardhika@gmail.com', 'Permintaan Test Sistem Kasir', 'Saya Tertarik dengan sistem kasir anda, hubungi saya untuk detail lebih lanjut', '2025-12-22 08:13:05'),
(3, 'test', 'email@contoh.com', 'test', 'test', '2025-12-29 06:13:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cms_portfolio`
--

CREATE TABLE `cms_portfolio` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cms_portfolio`
--

INSERT INTO `cms_portfolio` (`id`, `title`, `category`, `image`, `description`) VALUES
(4, 'Website E-Commerce', 'app', '1766379245_d095abe9af82cdddfd63.png', '-'),
(5, 'Website Kasir UMKM', 'system', '1766770468_2b779f4f58aa91fb3f0c.png', '-');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cms_services`
--

CREATE TABLE `cms_services` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cms_services`
--

INSERT INTO `cms_services` (`id`, `title`, `description`, `icon`, `created_at`) VALUES
(6, 'Web Development', 'Pembuatan website Company Profile, E-Commerce, dan Landing Page yang responsif dan SEO friendly.', 'bi bi-laptop', '2025-12-22 08:21:18'),
(7, 'Testing', 'test', 'bi bi-activity', '2025-12-28 08:40:21'),
(8, 'Nyacak', 'nyaghhhhh', 'bi bi-graph-up', '2026-01-05 02:17:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cms_settings`
--

CREATE TABLE `cms_settings` (
  `id` int(11) NOT NULL,
  `nama_toko` varchar(100) DEFAULT NULL,
  `hero_title` varchar(150) DEFAULT NULL,
  `hero_desc` text DEFAULT NULL,
  `contact_address` varchar(255) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `contact_map` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cms_settings`
--

INSERT INTO `cms_settings` (`id`, `nama_toko`, `hero_title`, `hero_desc`, `contact_address`, `contact_email`, `contact_phone`, `contact_map`, `created_at`, `updated_at`) VALUES
(1, 'Nexus Digital', 'Mengubah Ide Menjadi Realitas Digital', 'Kami adalah tim pengembang software profesional yang berfokus pada pembuatan Website, Aplikasi Mobile, dan Sistem Informasi yang cepat, aman, dan scalable.', 'Jl. Patriot No.25, Dukuh, Kec. Pekalongan Utara, Kota Pekalongan, Jawa Tengah 51146', 'hello@nexusdigital.id', '+62 812 3456 7890', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d990.2821702359281!2d109.66349387221373!3d-6.875182!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7025d80e03b5e9%3A0x3be4e1ed9ecee65c!2sSchool%20of%20Management%20Information%20and%20Computer%20Widya%20Pratama%20Pekalongan!5e0!3m2!1sen!2sid!4v1766387872738!5m2!1sen!2sid\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '2025-12-21 19:56:52', '2025-12-22 15:17:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cms_team`
--

CREATE TABLE `cms_team` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT 'default.jpg',
  `twitter` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cms_team`
--

INSERT INTO `cms_team` (`id`, `name`, `role`, `image`, `twitter`, `facebook`, `instagram`, `linkedin`, `created_at`) VALUES
(4, 'MJ', 'Web Developer', '1766380375_3edc1a99e29fe7078386.png', '#', '#', '#', '#', '2025-12-22 05:12:55'),
(5, 'Peter', 'UI/UX Designer', '1766380858_4764f84e735835b58da9.png', '#', '#', '#', '#', '2025-12-22 05:20:58'),
(6, 'Najma', 'QA Tester', '1766380998_9f0168172c7aa7876c5e.png', '#', '#', '#', '#', '2025-12-22 05:23:18'),
(7, 'Tony', 'Project Manager', '1766381047_0760efe4e72c521d1f1a.png', '#', '#', '#', '#', '2025-12-22 05:24:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pembelian`
--

CREATE TABLE `detail_pembelian` (
  `id_detail` int(11) NOT NULL,
  `id_beli` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `harga_beli` decimal(15,2) DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `subtotal` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pembelian`
--

INSERT INTO `detail_pembelian` (`id_detail`, `id_beli`, `id_barang`, `harga_beli`, `qty`, `subtotal`) VALUES
(1, 1, 3, 3000.00, 5, 15000.00),
(2, 2, 5, 1000.00, 10, 10000.00),
(3, 2, 6, 9000.00, 10, 90000.00),
(4, 3, 7, 12000.00, 6, 72000.00),
(5, 4, 6, 9000.00, 5, 45000.00),
(6, 4, 8, 3000.00, 5, 15000.00),
(7, 5, 1, 2500.00, 12, 30000.00),
(8, 5, 6, 9000.00, 10, 90000.00),
(9, 5, 5, 1000.00, 12, 12000.00),
(10, 6, 1, 2500.00, 12, 30000.00),
(11, 6, 6, 9000.00, 10, 90000.00),
(12, 6, 5, 1000.00, 12, 12000.00),
(13, 7, 7, 12000.00, 16, 192000.00),
(14, 7, 6, 9000.00, 15, 135000.00),
(15, 8, 3, 3000.00, 4, 12000.00),
(16, 9, 8, 3000.00, 5, 15000.00),
(17, 9, 1, 2500.00, 8, 20000.00),
(18, 9, 7, 12000.00, 7, 84000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id_detail` int(11) NOT NULL,
  `id_jual` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `harga_satuan` decimal(15,2) DEFAULT 0.00,
  `qty` int(11) NOT NULL DEFAULT 0,
  `subtotal` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id_detail`, `id_jual`, `id_barang`, `harga_satuan`, `qty`, `subtotal`) VALUES
(1, 8, 6, 12000.00, 5, 60000.00),
(2, 9, 6, 12000.00, 5, 60000.00),
(3, 9, 7, 15000.00, 6, 90000.00),
(4, 10, 4, 1000.00, 100, 100000.00),
(5, 10, 1, 3000.00, 50, 150000.00),
(6, 11, 8, 5500.00, 15, 82500.00),
(7, 11, 6, 12000.00, 15, 180000.00),
(8, 12, 3, 4000.00, 15, 60000.00),
(9, 12, 8, 5500.00, 10, 55000.00),
(10, 12, 6, 12000.00, 15, 180000.00),
(11, 13, 4, 1000.00, 25, 25000.00),
(12, 13, 5, 1500.00, 22, 33000.00),
(13, 13, 1, 3000.00, 13, 39000.00),
(14, 14, 1, 3000.00, 9, 27000.00),
(15, 14, 3, 4000.00, 9, 36000.00),
(16, 14, 4, 1000.00, 9, 9000.00),
(17, 15, 1, 3000.00, 15, 45000.00),
(18, 15, 6, 12000.00, 10, 120000.00),
(19, 15, 3, 4000.00, 20, 80000.00),
(20, 15, 7, 15000.00, 3, 45000.00),
(21, 15, 8, 5500.00, 2, 11000.00),
(22, 16, 1, 3000.00, 15, 45000.00),
(23, 16, 6, 12000.00, 10, 120000.00),
(24, 16, 3, 4000.00, 20, 80000.00),
(25, 16, 7, 15000.00, 3, 45000.00),
(26, 16, 8, 5500.00, 2, 11000.00),
(27, 17, 6, 12000.00, 4, 48000.00),
(28, 17, 1, 3000.00, 8, 24000.00),
(29, 17, 3, 4000.00, 9, 36000.00),
(30, 17, 5, 1500.00, 7, 10500.00),
(31, 18, 10, 42000.00, 3, 126000.00),
(32, 18, 5, 1500.00, 5, 7500.00),
(33, 19, 10, 42000.00, 1, 42000.00),
(34, 19, 2, 2000.00, 1, 2000.00),
(35, 19, 3, 4000.00, 1, 4000.00),
(36, 19, 2, 2000.00, 1, 2000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kas`
--

CREATE TABLE `kas` (
  `id_kas` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `jenis` enum('Masuk','Keluar') DEFAULT NULL,
  `jumlah` decimal(15,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kas`
--

INSERT INTO `kas` (`id_kas`, `tanggal`, `keterangan`, `jenis`, `jumlah`, `created_at`) VALUES
(1, '2025-12-07', 'Modal Awal Toko', 'Masuk', 1000000.00, '2025-12-07 20:27:20'),
(2, '2025-12-07', 'Penjualan Faktur #1', 'Masuk', 10000.00, '2025-12-07 20:27:20'),
(3, '2025-12-07', 'Pembelian Stok #1', 'Keluar', 15000.00, '2025-12-07 14:25:55'),
(10, '2025-12-07', 'Penjualan Faktur #8', 'Masuk', 60000.00, '2025-12-07 21:55:33'),
(11, '2025-12-08', 'Penjualan Faktur #9', 'Masuk', 150000.00, '2025-12-08 11:18:35'),
(12, '2025-12-08', 'Pembelian Stok #2', 'Keluar', 100000.00, '2025-12-08 22:11:25'),
(13, '2025-12-08', 'Penjualan Faktur #10', 'Masuk', 250000.00, '2025-12-08 22:12:15'),
(14, '2025-12-09', 'Pembelian Stok #3', 'Keluar', 72000.00, '2025-12-09 10:30:19'),
(15, '2025-12-09', 'Penjualan Faktur #11', 'Masuk', 262500.00, '2025-12-09 10:35:57'),
(16, '2025-12-09', 'Pembelian Stok #4', 'Keluar', 60000.00, '2025-12-09 17:44:47'),
(17, '2025-12-09', 'Penjualan Faktur #12', 'Masuk', 295000.00, '2025-12-09 17:48:48'),
(18, '2025-12-09', 'Penjualan Faktur #13', 'Masuk', 97000.00, '2025-12-09 17:50:36'),
(21, '2025-12-09', 'Biaya Listrik / Air / Internet', 'Keluar', 150000.00, '2025-12-09 18:10:45'),
(22, '2025-12-09', 'Beban Lain-lain (Biaya Iklan)', 'Keluar', 100000.00, '2025-12-09 18:28:02'),
(23, '2025-12-16', 'Penjualan Faktur #14', 'Masuk', 72000.00, '2025-12-16 17:35:39'),
(24, '2025-12-16', 'Pembelian Stok #5', 'Keluar', 132000.00, '2025-12-16 18:05:22'),
(25, '2025-12-16', 'Pembelian Stok #6', 'Keluar', 132000.00, '2025-12-16 18:05:22'),
(26, '2025-12-16', 'Penjualan Faktur #15', 'Masuk', 301000.00, '2025-12-16 18:08:21'),
(27, '2025-12-16', 'Penjualan Faktur #16', 'Masuk', 301000.00, '2025-12-16 18:08:21'),
(28, '2025-12-17', 'Pembelian Stok #7', 'Keluar', 327000.00, '2025-12-17 07:46:19'),
(29, '2025-12-17', 'Pembelian Stok #8 (PT Media Pustaka Abadi)', 'Keluar', 12000.00, '2025-12-17 08:47:05'),
(30, '2025-12-26', 'Penjualan Faktur #17', 'Masuk', 118500.00, '2025-12-27 00:43:34'),
(31, '2025-12-27', 'Penjualan Faktur #18', 'Masuk', 133500.00, '2025-12-27 21:09:42'),
(32, '2025-12-30', 'Penjualan Faktur #19', 'Masuk', 50000.00, '2025-12-30 18:56:31'),
(33, '2025-12-31', 'Pembelian Stok #9 (PT Media Pustaka Abadi)', 'Keluar', 119000.00, '2025-12-31 07:41:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id_beli` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `id_supplier` int(11) DEFAULT NULL,
  `nama_supplier` varchar(100) DEFAULT 'Umum',
  `total` decimal(15,2) NOT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `harga_beli` decimal(15,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id_beli`, `tanggal`, `id_supplier`, `nama_supplier`, `total`, `kode_barang`, `qty`, `harga_beli`, `created_at`) VALUES
(1, '2025-12-07', NULL, 'Umum', 15000.00, NULL, NULL, NULL, '2025-12-07 14:25:55'),
(2, '2025-12-08', NULL, 'Umum', 100000.00, NULL, NULL, NULL, '2025-12-08 15:11:25'),
(3, '2025-12-09', NULL, 'Umum', 72000.00, NULL, NULL, NULL, '2025-12-09 03:30:19'),
(4, '2025-12-09', NULL, 'Umum', 60000.00, NULL, NULL, NULL, '2025-12-09 10:44:47'),
(5, '2025-12-16', NULL, 'Umum', 132000.00, NULL, NULL, NULL, '2025-12-16 11:05:22'),
(6, '2025-12-16', NULL, 'Umum', 132000.00, NULL, NULL, NULL, '2025-12-16 11:05:22'),
(7, '2025-12-17', NULL, 'Umum', 327000.00, NULL, NULL, NULL, '2025-12-17 00:46:18'),
(8, '2025-12-17', 1, 'Umum', 12000.00, NULL, NULL, NULL, '2025-12-17 08:47:05'),
(9, '2025-12-31', 1, 'Umum', 119000.00, NULL, NULL, NULL, '2025-12-31 07:41:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `id_jual` int(11) NOT NULL,
  `no_faktur` varchar(50) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `harga_jual` decimal(15,2) DEFAULT NULL,
  `total` decimal(15,2) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penjualan`
--

INSERT INTO `penjualan` (`id_jual`, `no_faktur`, `tanggal`, `kode_barang`, `qty`, `harga_jual`, `total`, `user_id`, `created_at`) VALUES
(1, NULL, '2025-12-07', NULL, NULL, NULL, 10000.00, NULL, '2025-12-07 20:27:20'),
(8, NULL, '2025-12-07', 'MULTI-ITEM', 0, 0.00, 60000.00, NULL, '2025-12-07 21:55:33'),
(9, NULL, '2025-12-08', 'MULTI-ITEM', 0, 0.00, 150000.00, NULL, '2025-12-08 11:18:35'),
(10, NULL, '2025-12-08', 'MULTI-ITEM', 0, 0.00, 250000.00, NULL, '2025-12-08 22:12:15'),
(11, NULL, '2025-12-09', 'MULTI-ITEM', 0, 0.00, 262500.00, NULL, '2025-12-09 10:35:56'),
(12, NULL, '2025-12-09', 'MULTI-ITEM', 0, 0.00, 295000.00, NULL, '2025-12-09 17:48:48'),
(13, NULL, '2025-12-09', 'MULTI-ITEM', 0, 0.00, 97000.00, NULL, '2025-12-09 17:50:36'),
(14, NULL, '2025-12-16', 'MULTI-ITEM', 0, 0.00, 72000.00, NULL, '2025-12-16 17:35:39'),
(15, NULL, '2025-12-16', 'MULTI-ITEM', 0, 0.00, 301000.00, NULL, '2025-12-16 18:08:21'),
(16, NULL, '2025-12-16', 'MULTI-ITEM', 0, 0.00, 301000.00, NULL, '2025-12-16 18:08:21'),
(17, NULL, '2025-12-26', 'MULTI-ITEM', 0, 0.00, 118500.00, NULL, '2025-12-27 00:43:34'),
(18, NULL, '2025-12-27', 'MULTI-ITEM', 0, 0.00, 133500.00, NULL, '2025-12-27 21:09:42'),
(19, NULL, '2025-12-30', 'MULTI-ITEM', 0, 0.00, 50000.00, NULL, '2025-12-30 18:56:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `alamat`, `no_telp`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'PT Media Pustaka Abadi', 'Jl. Pasar Pagi No. 10', '081234567890', 'Alat Tulis Kantor & Perlengkapan', '2025-12-17 08:29:16', '2025-12-17 08:29:16'),
(2, 'PT Boga Sejahtera', 'Komp. Ruko Blok A', '089876543210', 'Makanan(Snack & Sembako)', '2025-12-17 08:29:16', '2025-12-17 08:29:16'),
(3, 'PT Tirta Segar Alami', 'Jl. Industri 5', '0215551234', 'Distributor Minuman', '2025-12-17 08:29:16', '2025-12-17 08:29:16'),
(4, 'PT Techindo Global', 'Jl. Kangguru No. 4', '088534561234', 'Elektronik & Gadget', '2025-12-17 08:29:16', '2025-12-17 08:29:16'),
(5, 'UD Tekstil Sejati', 'Jl. Melati No. 21', '088743219999', 'Pakaian & Tekstil', '2025-12-17 08:29:16', '2025-12-17 08:29:16'),
(6, 'PT Global Industri', 'Jl. Mawar No. 33', '087659044423', 'Umum', '2025-12-17 08:29:16', '2025-12-17 08:29:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin','petugas') DEFAULT 'admin',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', '2025-12-07 20:27:20'),
(2, 'kasir', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kasir Toko', 'petugas', '2025-12-07 20:27:20'),
(3, 'mahardhika', '$2y$10$KVS3Av5G3A9LzRm6fds1W.VWqohHqyfYVdPGhks7bZRzJIlmnGwwG', 'Mahardhika Arenu Putra', 'admin', '2025-12-07 15:17:34'),
(4, 'velsou', '$2y$10$cucutNoXZ5og7mIcLtlWLejh39HVRQfg2xPSsj3L6XnLhRo.lIlom', 'VELSOU', 'petugas', '2025-12-08 15:19:33'),
(6, 'rennn', '$2y$10$QQHhrRy/NC2/S4vBcsN2su/BhC7Wrt4oLpot76PJu2vmApIvsb9tm', NULL, 'petugas', '2025-12-27 14:18:47');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `fk_barang_supplier` (`id_supplier`);

--
-- Indeks untuk tabel `cms_about`
--
ALTER TABLE `cms_about`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cms_clients`
--
ALTER TABLE `cms_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cms_contact`
--
ALTER TABLE `cms_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cms_portfolio`
--
ALTER TABLE `cms_portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cms_services`
--
ALTER TABLE `cms_services`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cms_settings`
--
ALTER TABLE `cms_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cms_team`
--
ALTER TABLE `cms_team`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_db_beli` (`id_beli`),
  ADD KEY `fk_db_barang` (`id_barang`);

--
-- Indeks untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_jual` (`id_jual`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `kas`
--
ALTER TABLE `kas`
  ADD PRIMARY KEY (`id_kas`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_beli`),
  ADD KEY `fk_pembelian_supplier` (`id_supplier`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_jual`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `cms_about`
--
ALTER TABLE `cms_about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `cms_clients`
--
ALTER TABLE `cms_clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cms_contact`
--
ALTER TABLE `cms_contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `cms_portfolio`
--
ALTER TABLE `cms_portfolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `cms_services`
--
ALTER TABLE `cms_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `cms_settings`
--
ALTER TABLE `cms_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `cms_team`
--
ALTER TABLE `cms_team`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `kas`
--
ALTER TABLE `kas`
  MODIFY `id_kas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_beli` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_jual` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `fk_barang_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD CONSTRAINT `fk_db_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_db_beli` FOREIGN KEY (`id_beli`) REFERENCES `pembelian` (`id_beli`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `fk_fix_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fix_jual` FOREIGN KEY (`id_jual`) REFERENCES `penjualan` (`id_jual`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD CONSTRAINT `fk_pembelian_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
