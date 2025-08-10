-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 03, 2023 at 07:41 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_siakad_stitusa`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata_mahasiswa`
--

CREATE TABLE `biodata_mahasiswa` (
  `id_mhs` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `nisn` varchar(255) DEFAULT NULL,
  `nama_mahasiswa` varchar(255) NOT NULL,
  `jenis_kelamin` varchar(255) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` varchar(255) NOT NULL,
  `nohp` varchar(255) DEFAULT NULL,
  `penerima_kps` varchar(255) DEFAULT NULL,
  `nomor_kps` varchar(255) DEFAULT NULL,
  `jalan` varchar(255) DEFAULT NULL,
  `dusun` varchar(255) DEFAULT NULL,
  `rt` varchar(255) DEFAULT NULL,
  `rw` varchar(255) DEFAULT NULL,
  `kelurahan` varchar(255) DEFAULT NULL,
  `kode_pos` varchar(255) DEFAULT NULL,
  `id_agama` varchar(255) DEFAULT NULL,
  `id_negara` varchar(255) DEFAULT NULL,
  `id_wilayah` varchar(255) DEFAULT NULL,
  `id_jenis_tinggal` varchar(255) DEFAULT NULL,
  `id_alat_transportasi` varchar(255) DEFAULT NULL,
  `nik_ayah` varchar(255) DEFAULT NULL,
  `nama_ayah` varchar(255) NOT NULL,
  `tanggal_lahir_ayah` varchar(255) DEFAULT NULL,
  `id_pendidikan_ayah` varchar(255) DEFAULT NULL,
  `id_pekerjaan_ayah` varchar(255) DEFAULT NULL,
  `id_penghasilan_ayah` varchar(255) DEFAULT NULL,
  `nik_ibu` varchar(255) DEFAULT NULL,
  `nama_ibu` varchar(255) NOT NULL,
  `tanggal_lahir_ibu` varchar(255) DEFAULT NULL,
  `id_pendidikan_ibu` varchar(255) DEFAULT NULL,
  `id_pekerjaan_ibu` varchar(255) DEFAULT NULL,
  `id_penghasilan_ibu` varchar(255) DEFAULT NULL,
  `nama_wali` varchar(255) DEFAULT NULL,
  `tanggal_lahir_wali` varchar(255) DEFAULT NULL,
  `id_pendidikan_wali` varchar(255) DEFAULT NULL,
  `id_pekerjaan_wali` varchar(255) DEFAULT NULL,
  `id_penghasilan_wali` varchar(255) DEFAULT NULL,
  `kd_prodi` varchar(100) NOT NULL,
  `periode_masuk` varchar(255) DEFAULT NULL,
  `periode_keluar` varchar(255) DEFAULT NULL,
  `status_mahasiswa` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id_dosen` bigint(20) UNSIGNED NOT NULL,
  `nidn` varchar(255) NOT NULL,
  `nama_dosen` varchar(255) NOT NULL,
  `jenis_kelamin` varchar(255) NOT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `kd_prodi` varchar(255) NOT NULL,
  `status_dosen` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id_dosen`, `nidn`, `nama_dosen`, `jenis_kelamin`, `jabatan`, `kd_prodi`, `status_dosen`, `created_at`, `updated_at`) VALUES
(1, '123123', 'Faizin Ahmad', 'L', 'Staff IT', '86232', 'Dosen Tetap', '2023-11-03 16:49:19', '2023-11-03 16:49:19'),
(2, '1231234', 'asasaa', 'L', 'asdasd', '86231', 'Dosen Tidak Tetap', '2023-11-03 16:56:55', '2023-11-03 16:56:55'),
(3, '123456', 'Abdul Haris FY, M.Si', 'L', 'Ketua', '86232', 'Dosen Tetap', '2023-11-03 17:01:47', '2023-11-03 17:01:47');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_kuliah`
--

CREATE TABLE `jadwal_kuliah` (
  `id_jk` bigint(20) UNSIGNED NOT NULL,
  `id_kelas` varchar(255) NOT NULL,
  `kd_dosen` varchar(255) NOT NULL,
  `kd_mk` varchar(255) NOT NULL,
  `nama_ruangan` varchar(255) NOT NULL,
  `hari` varchar(255) NOT NULL,
  `pukul` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `status_jadwal` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kat_ref`
--

CREATE TABLE `kat_ref` (
  `id_kat` int(11) NOT NULL,
  `kd_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kat_ref`
--

INSERT INTO `kat_ref` (`id_kat`, `kd_kategori`) VALUES
(1, 'Pendidikan');

-- --------------------------------------------------------

--
-- Table structure for table `kat_referensi`
--

CREATE TABLE `kat_referensi` (
  `kd_kategori` varchar(100) NOT NULL,
  `referensi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kat_referensi`
--

INSERT INTO `kat_referensi` (`kd_kategori`, `referensi`) VALUES
('Pendidikan', 'ips');

-- --------------------------------------------------------

--
-- Table structure for table `kelas_kuliah`
--

CREATE TABLE `kelas_kuliah` (
  `id_kelas` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) NOT NULL,
  `nim` varchar(255) NOT NULL,
  `kd_dosen` varchar(255) NOT NULL,
  `kd_prodi` varchar(255) NOT NULL,
  `status_smt` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `krs_khs`
--

CREATE TABLE `krs_khs` (
  `id_krs` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `jenis_krs` varchar(255) NOT NULL,
  `kd_prodi` varchar(255) NOT NULL,
  `kd_smt` varchar(255) NOT NULL,
  `kd_mk` varchar(255) NOT NULL,
  `nilai_huruf` varchar(255) DEFAULT NULL,
  `nilai_angka` varchar(255) DEFAULT NULL,
  `nilai_skala` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `status_krs` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lembaga`
--

CREATE TABLE `lembaga` (
  `id_lembaga` bigint(20) UNSIGNED NOT NULL,
  `kd_lembaga` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `nama_lembaga` varchar(255) NOT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `faximile` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `jalan` varchar(255) DEFAULT NULL,
  `dusun` varchar(255) DEFAULT NULL,
  `rt_rw` varchar(255) DEFAULT NULL,
  `kelurahan` varchar(255) DEFAULT NULL,
  `kota` varchar(255) DEFAULT NULL,
  `kode_pos` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lembaga`
--

INSERT INTO `lembaga` (`id_lembaga`, `kd_lembaga`, `logo`, `nama_lembaga`, `telepon`, `faximile`, `email`, `website`, `jalan`, `dusun`, `rt_rw`, `kelurahan`, `kota`, `kode_pos`) VALUES
(1, '213622', NULL, 'STIT Tunas Bangsa', NULL, NULL, 'admin@stitusa.ac.id', 'stitusa.ac.id', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliah`
--

CREATE TABLE `mata_kuliah` (
  `id_mk` bigint(20) UNSIGNED NOT NULL,
  `kd_mk` varchar(255) NOT NULL,
  `nama_mk` varchar(255) NOT NULL,
  `sks_mk` varchar(255) NOT NULL,
  `mk_smt` varchar(255) NOT NULL,
  `kd_prodi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_kuliah`
--

INSERT INTO `mata_kuliah` (`id_mk`, `kd_mk`, `nama_mk`, `sks_mk`, `mk_smt`, `kd_prodi`, `created_at`, `updated_at`) VALUES
(1, 'MKU101', 'Pendidikan Kewarganegaraan', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(2, 'MKU102', 'Pendidikan Pancasila', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(3, 'MKU103', 'Filsafat Umum', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(4, 'MKU104', 'Bahasa Indonesia', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(5, 'MKU105', 'Bahasa Inggris ', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(6, 'MKU111', 'Bahasa Arab ', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(7, 'MKU113', 'Sejarah Peradaban Islam', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(8, 'MKU114', 'Ulumul Qur’an', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(9, 'MT202', 'Sejarah Pendidikan Islam ', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(10, 'MT203', 'Ushul Fiqih', '2', '1', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(11, 'MKU106', 'Bahasa Inggris Lanjutan 1', '2', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(12, 'MKU112', 'Bahasa Arab Lanjutan', '2', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(13, 'MT204', 'Tahfidzul Qur\'an', '2', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(14, 'MT212', 'Teknologi Informasi dan Komunikasi', '2', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(15, 'MT215', 'Psikologi Umum', '2', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(16, 'PG301', 'Kajian Bahasa Indonesia SD/MI ', '2', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(17, 'PG303', 'Kajian Matematika SD/MI 1', '3', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(18, 'PG306', 'Kajian Sains SD/MI', '3', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(19, 'PG308', 'Kajian Ilmu Pengetahuan Sosial SD/MI ', '2', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(20, 'PG310', 'Kajian Pendidikan Kewarganegaraan SD/MI ', '2', '2', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(21, 'MKU107', 'Bahasa Inggris Lanjutan 2', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(22, 'MKU109', 'Ahlussunah Waljamaah (ASWAJA)', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(23, 'MKU115', 'Ulumul Hadits', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(24, 'MT201', 'Pengantar Studi Islam', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(25, 'MT205', 'Manajemen Pendidikan Islam', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(26, 'MT214', 'Ilmu Pendidikan ', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(27, 'MT216', 'Psikologi Pendidikan', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(28, 'MT218', 'Teori Belajar dan Pembelajaran', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(29, 'PG304', 'Kajian Matematika SD/MI 2', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(30, 'PG325', 'Pendidikan Jurnalistik', '2', '3', '86232', '2023-11-03 15:09:32', '2023-11-03 15:09:32'),
(31, 'PG327', 'Kepramukaan', '2', '3', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(32, 'MKU108', 'Bahasa Inggris Lanjutan 3', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(33, 'MT206', 'Pengantar Kurikulum', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(34, 'MT217', 'Filsafat Pendidikan', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(35, 'MT213', 'Aplikasi Komputer', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(36, 'MT219', 'Perencanaan Pembelajaran', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(37, 'MT220', 'Strategi Pembelajaran', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(38, 'PG315', 'Pembelajaran SKI MI', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(39, 'PG316', 'Pembelajaran Bahasa Arab MI', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(40, 'PG317', 'Seni Budaya dan Keterampilan (SBK)', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(41, 'PG322', 'Model Pembelajaran MI/SD', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(42, 'PG324', 'Kewirausahaan', '2', '4', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(43, 'MT210', 'Teknologi Pendidikan', '2', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(44, 'MT207', 'Statistik Pendidikan', '2', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(45, 'MT221', 'Evaluasi Pembelajaran', '2', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(46, 'PG302', 'Pembelajaran Bahasa Indonesia SD/MI', '2', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(47, 'PG305', 'Pembelajaran Matematika SD/MI', '3', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(48, 'PG307', 'Pembelajaran Sains SD/MI', '3', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(49, 'PG309', 'Pembelajaran IPS SD/MI', '2', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(50, 'PG311', 'Pembelajaran PKn SD/MI', '2', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(51, 'PG318', 'Pembelajaran Tematik Terpadu', '2', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(52, 'PG319', 'Pend. Jasmani, Olahraga dan Kesehatan ', '2', '5', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(53, 'MT208', 'Metodologi Penelitian Pendidikan', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(54, 'MT209', 'Seminar Proposal Penelitian', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(55, 'MT211', 'Media Pembelajaran', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(56, 'PG312', 'Pembelajaran Akidah Akhlak MI', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(57, 'PG313', 'Pembelajaran Fiqh MI', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(58, 'PG314', 'Pembelajaran Al-Qur\'an Hadis MI', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(59, 'PG320', 'Pengembangan Kurikulum MI/SD', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(60, 'PG321', 'Pengembangan Bahan Ajar MI/SD', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(61, 'PG323', 'Pendidikan Inklusi', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(62, 'PG326', 'Etika Profesi Guru', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(63, 'PG328', 'Microteaching', '2', '6', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(64, 'MKU110', 'Kuliah Kerja Nyata', '4', '7', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(65, 'MT222', 'Praktek  Pengalaman Lapangan', '4', '7', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33'),
(66, 'MT223', 'Skripsi', '6', '8', '86232', '2023-11-03 15:09:33', '2023-11-03 15:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2022_09_26_172532_setting_app_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_bayar` bigint(20) UNSIGNED NOT NULL,
  `kd_bayar` varchar(255) NOT NULL,
  `nim` varchar(255) NOT NULL,
  `kd_prodi` varchar(255) NOT NULL,
  `kd_smt` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `status_bayar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `periode`
--

CREATE TABLE `periode` (
  `id_periode` bigint(20) UNSIGNED NOT NULL,
  `kd_periode` varchar(255) NOT NULL,
  `nama_periode` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `status` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `periode`
--

INSERT INTO `periode` (`id_periode`, `kd_periode`, `nama_periode`, `keterangan`, `status`) VALUES
(2, '20231', '2023/2024', 'Ganjil', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prodi`
--

CREATE TABLE `prodi` (
  `id_prodi` bigint(20) UNSIGNED NOT NULL,
  `kd_prodi` varchar(255) NOT NULL,
  `nama_prodi` varchar(255) NOT NULL,
  `jenjang` varchar(4) NOT NULL,
  `akreditasi` varchar(255) NOT NULL,
  `kepala` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prodi`
--

INSERT INTO `prodi` (`id_prodi`, `kd_prodi`, `nama_prodi`, `jenjang`, `akreditasi`, `kepala`) VALUES
(3, '86232', 'Pendidikan Guru Madrasah Ibtidaiyah', 'S1', 'Baik', 'Nur Innayah Ganjarjati, M.A');

-- --------------------------------------------------------

--
-- Table structure for table `setting_app`
--

CREATE TABLE `setting_app` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fav_app` varchar(255) DEFAULT NULL,
  `logo_app` varchar(255) DEFAULT NULL,
  `logo_web` varchar(255) DEFAULT NULL,
  `nama_app` varchar(255) DEFAULT NULL,
  `meta_app` varchar(255) DEFAULT NULL,
  `keyword_app` varchar(255) DEFAULT NULL,
  `email_app` varchar(255) DEFAULT NULL,
  `telp` varchar(255) DEFAULT NULL,
  `jam` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `maps` text DEFAULT NULL,
  `copyright` varchar(255) DEFAULT NULL,
  `notifikasi` enum('on','off') NOT NULL DEFAULT 'off',
  `driver` varchar(255) DEFAULT NULL,
  `host` varchar(255) DEFAULT NULL,
  `ssl_tls` varchar(255) DEFAULT NULL,
  `port` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `from` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `setting_app`
--

INSERT INTO `setting_app` (`id`, `fav_app`, `logo_app`, `logo_web`, `nama_app`, `meta_app`, `keyword_app`, `email_app`, `telp`, `jam`, `alamat`, `maps`, `copyright`, `notifikasi`, `driver`, `host`, `ssl_tls`, `port`, `username`, `pass`, `from`) VALUES
(1, '8zKJ1LIPSLZHIQgUSX9V_1689920220.png', '7v6cRJDZG2S2Lrchab1L_1690010936.png', 'adxLIV1aYhkJXw8Yuvp8_1690010960.png', 'SIAKAD STITUSA', 'Sistem Informasi Akademik Sekolah Tinggi Ilmu Tarbiyah (STIT) Tunas Bangsa Banjarnegara', 'siakad, stitusa', 'admin@domain.com', '(0286) 591892', 'Senin-Jumat: 08:00 -16:00 WIB', 'Jl. Letnan Karjono No.193 Parakancanggah, Banjarnegara 53412 - Jawa Tengah', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d506454.68982182664!2d109.18629675000001!3d-7.390014999999994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7aa93bd9e6b989%3A0x7b68ccf91a9d20c5!2sDinas%20Sosial%2C%20Pemberdayaan%20Perempuan%20dan%20Perlindungan%20Anak%20Kab.%20Banjarnegara!5e0!3m2!1sid!2sid!4v1658771182583!5m2!1sid!2sid', 'stitusa.ac.id', 'off', 'smtp', 'smtp.mailtrap.io', 'tls', '2525', '61b9387df61398', 'eyJpdiI6IlJBdFc3anM1RThNbWJUbWZmVDN2d1E9PSIsInZhbHVlIjoiU1ZmRXNHMWdpd3QrUGpHV01iM0JrRVRmTStKRTUxOXMwdlhwOXVXMWlNcz0iLCJtYWMiOiI2ZGIwNmQ1NzFlY2FlN2U3YjJkZmRmOTNlMTNmYTdlNTlhM2U2NGE5NDE3OTRiNGY0OTdjMmRmOTBmNzU0NTdhIiwidGFnIjoiIn0=', 'admin@domain.com');

-- --------------------------------------------------------

--
-- Table structure for table `skala_nilai`
--

CREATE TABLE `skala_nilai` (
  `id_skala` int(11) NOT NULL,
  `nilai_min` varchar(5) NOT NULL,
  `nilai_max` varchar(5) NOT NULL,
  `nilai_huruf` varchar(3) NOT NULL,
  `nilai_bobot` varchar(5) NOT NULL,
  `predikat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skala_nilai`
--

INSERT INTO `skala_nilai` (`id_skala`, `nilai_min`, `nilai_max`, `nilai_huruf`, `nilai_bobot`, `predikat`) VALUES
(2, '0', '25', 'E', '0.00', 'E'),
(3, '25', '40', 'D', '1.00', 'D'),
(4, '40', '50', 'C-', '1.25', 'C-');

-- --------------------------------------------------------

--
-- Table structure for table `status_mahasiswa`
--

CREATE TABLE `status_mahasiswa` (
  `id_sm` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `kd_smt` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transkrip`
--

CREATE TABLE `transkrip` (
  `id_transkrip` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `total_sks` varchar(255) NOT NULL,
  `ips` varchar(255) NOT NULL,
  `ipk` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `role` enum('0','1','2','3') NOT NULL DEFAULT '0',
  `account_status` enum('0','1') NOT NULL DEFAULT '0',
  `blokir` enum('0','1') NOT NULL DEFAULT '0',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `email`, `remember_token`, `role`, `account_status`, `blokir`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', '$2y$10$tpWa9Yz.Y3/AO9xUI4..AuTaZrONUVNNHNW.D.3Dj0CVYPcCW1Ogq', 'admin@domain.com', NULL, '1', '1', '0', '2023-11-03 18:19:09', '127.0.0.1', '2023-04-09 22:36:11', '2023-11-03 18:19:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata_mahasiswa`
--
ALTER TABLE `biodata_mahasiswa`
  ADD PRIMARY KEY (`id_mhs`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id_dosen`),
  ADD UNIQUE KEY `nidn` (`nidn`);

--
-- Indexes for table `jadwal_kuliah`
--
ALTER TABLE `jadwal_kuliah`
  ADD PRIMARY KEY (`id_jk`);

--
-- Indexes for table `kat_ref`
--
ALTER TABLE `kat_ref`
  ADD PRIMARY KEY (`id_kat`);

--
-- Indexes for table `kat_referensi`
--
ALTER TABLE `kat_referensi`
  ADD PRIMARY KEY (`kd_kategori`);

--
-- Indexes for table `kelas_kuliah`
--
ALTER TABLE `kelas_kuliah`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indexes for table `krs_khs`
--
ALTER TABLE `krs_khs`
  ADD PRIMARY KEY (`id_krs`);

--
-- Indexes for table `lembaga`
--
ALTER TABLE `lembaga`
  ADD PRIMARY KEY (`id_lembaga`);

--
-- Indexes for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  ADD PRIMARY KEY (`id_mk`),
  ADD UNIQUE KEY `kd_mk` (`kd_mk`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_bayar`);

--
-- Indexes for table `periode`
--
ALTER TABLE `periode`
  ADD PRIMARY KEY (`id_periode`),
  ADD UNIQUE KEY `kd_periode` (`kd_periode`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `prodi`
--
ALTER TABLE `prodi`
  ADD PRIMARY KEY (`id_prodi`),
  ADD UNIQUE KEY `kd_prodi` (`kd_prodi`);

--
-- Indexes for table `setting_app`
--
ALTER TABLE `setting_app`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skala_nilai`
--
ALTER TABLE `skala_nilai`
  ADD PRIMARY KEY (`id_skala`);

--
-- Indexes for table `status_mahasiswa`
--
ALTER TABLE `status_mahasiswa`
  ADD PRIMARY KEY (`id_sm`);

--
-- Indexes for table `transkrip`
--
ALTER TABLE `transkrip`
  ADD PRIMARY KEY (`id_transkrip`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata_mahasiswa`
--
ALTER TABLE `biodata_mahasiswa`
  MODIFY `id_mhs` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id_dosen` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jadwal_kuliah`
--
ALTER TABLE `jadwal_kuliah`
  MODIFY `id_jk` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kat_ref`
--
ALTER TABLE `kat_ref`
  MODIFY `id_kat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kelas_kuliah`
--
ALTER TABLE `kelas_kuliah`
  MODIFY `id_kelas` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `krs_khs`
--
ALTER TABLE `krs_khs`
  MODIFY `id_krs` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lembaga`
--
ALTER TABLE `lembaga`
  MODIFY `id_lembaga` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mata_kuliah`
--
ALTER TABLE `mata_kuliah`
  MODIFY `id_mk` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_bayar` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `periode`
--
ALTER TABLE `periode`
  MODIFY `id_periode` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prodi`
--
ALTER TABLE `prodi`
  MODIFY `id_prodi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `setting_app`
--
ALTER TABLE `setting_app`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `skala_nilai`
--
ALTER TABLE `skala_nilai`
  MODIFY `id_skala` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `status_mahasiswa`
--
ALTER TABLE `status_mahasiswa`
  MODIFY `id_sm` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transkrip`
--
ALTER TABLE `transkrip`
  MODIFY `id_transkrip` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
