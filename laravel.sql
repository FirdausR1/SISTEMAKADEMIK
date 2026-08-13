-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Agu 2026 pada 05.42
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi_guru`
--

CREATE TABLE `absensi_guru` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tapel_id` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `guru_id` int(11) NOT NULL,
  `kehadiran_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi_siswa`
--

CREATE TABLE `absensi_siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `tapel_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `status_masuk` enum('Tepat Waktu','Terlambat') DEFAULT NULL,
  `status_pulang` enum('Sesuai','Cepat') DEFAULT NULL,
  `kehadiran_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `scanned_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `absensi_siswa`
--

INSERT INTO `absensi_siswa` (`id`, `siswa_id`, `tapel_id`, `tanggal`, `jam_masuk`, `jam_pulang`, `status_masuk`, `status_pulang`, `kehadiran_id`, `scanned_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-08-10', NULL, '15:42:53', NULL, 'Cepat', 1, 2, '2026-08-10 03:46:05', '2026-08-10 08:42:53'),
(2, 2, NULL, '2026-08-10', NULL, NULL, NULL, NULL, 2, NULL, '2026-08-10 06:40:57', '2026-08-10 06:40:57'),
(3, 2, NULL, '2026-08-11', NULL, NULL, NULL, NULL, 4, NULL, '2026-08-10 06:40:57', '2026-08-10 07:49:39'),
(4, 2, NULL, '2026-08-12', NULL, NULL, NULL, NULL, 4, NULL, '2026-08-10 06:40:57', '2026-08-10 07:49:39'),
(5, 2, NULL, '2026-08-13', NULL, NULL, NULL, NULL, 4, NULL, '2026-08-10 06:40:57', '2026-08-10 07:49:39'),
(6, 2, NULL, '2026-08-14', NULL, NULL, NULL, NULL, 4, NULL, '2026-08-10 06:40:57', '2026-08-10 07:49:39'),
(7, 2, NULL, '2026-08-15', NULL, NULL, NULL, NULL, 4, NULL, '2026-08-10 06:40:57', '2026-08-10 07:49:39'),
(8, 3, NULL, '2026-08-10', '16:04:45', NULL, 'Terlambat', NULL, 1, 1, '2026-08-10 09:04:45', '2026-08-10 09:04:45'),
(9, 3, NULL, '2026-08-11', NULL, NULL, NULL, NULL, 4, NULL, '2026-08-11 01:34:39', '2026-08-11 01:34:39'),
(10, 3, NULL, '2026-08-12', NULL, NULL, NULL, NULL, 4, NULL, '2026-08-11 01:34:39', '2026-08-11 01:34:39'),
(11, 4, NULL, '2026-08-11', NULL, NULL, NULL, NULL, 2, NULL, '2026-08-11 02:23:54', '2026-08-11 02:23:54'),
(12, 4, NULL, '2026-08-12', NULL, NULL, NULL, NULL, 2, NULL, '2026-08-11 02:23:54', '2026-08-11 02:23:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `absen_ekskuls`
--

CREATE TABLE `absen_ekskuls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ekstrakurikuler_id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `tanda_tangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `absen_mengajars`
--

CREATE TABLE `absen_mengajars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jadwal_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_keluar` time DEFAULT NULL,
  `materi` varchar(255) DEFAULT NULL,
  `tanda_tangan` longtext DEFAULT NULL,
  `tapel_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ekstrakurikulers`
--

CREATE TABLE `ekstrakurikulers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_ekskul` varchar(100) NOT NULL,
  `guru_id` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hari` varchar(255) DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `tempat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ekstrakurikulers`
--

INSERT INTO `ekstrakurikulers` (`id`, `nama_ekskul`, `guru_id`, `deskripsi`, `foto`, `created_at`, `updated_at`, `hari`, `jam_mulai`, `jam_selesai`, `tempat`) VALUES
(2, 'pramuka', 1, NULL, NULL, '2026-08-11 02:40:31', '2026-08-11 02:40:31', 'Senin', '09:40:00', '00:43:00', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_card` varchar(10) NOT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `nama_guru` varchar(50) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `kode` varchar(5) DEFAULT NULL,
  `jk` enum('L','P') NOT NULL,
  `is_bk` tinyint(1) NOT NULL DEFAULT 0,
  `telp` varchar(15) DEFAULT NULL,
  `tmp_lahir` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `ttd` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`id`, `id_card`, `nip`, `nama_guru`, `mapel_id`, `kode`, `jk`, `is_bk`, `telp`, `tmp_lahir`, `tgl_lahir`, `foto`, `ttd`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '00001', '23456789', 'andi', 1, '001', 'L', 1, '234324234', 'wonosobo', '2026-08-02', 'uploads/guru/56321403082026_Kuning Ilustratif Coding Mewarnai Pemandangan Kabah Lembar Kerja.pdf', NULL, '2026-08-03 07:32:56', '2026-08-11 03:00:08', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `hari`
--

CREATE TABLE `hari` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_hari` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hari`
--

INSERT INTO `hari` (`id`, `nama_hari`, `created_at`, `updated_at`) VALUES
(1, 'Senin', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(2, 'Selasa', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(3, 'Rabu', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(4, 'Kamis', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(5, 'Jum\'at', '2026-08-03 05:57:03', '2026-08-03 05:57:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `izin_siswa`
--

CREATE TABLE `izin_siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `jenis_izin` varchar(255) NOT NULL,
  `keterangan` text NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') NOT NULL DEFAULT 'Pending',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `izin_siswa`
--

INSERT INTO `izin_siswa` (`id`, `siswa_id`, `tanggal_mulai`, `tanggal_selesai`, `jenis_izin`, `keterangan`, `status`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 2, '2026-08-10', '2026-08-15', 'Izin', 'demam', 'Disetujui', 1, '2026-08-10 06:40:57', '2026-08-10 06:40:57'),
(2, 2, '2026-08-11', '2026-08-15', 'Sakit', 'asdfasfads', 'Disetujui', 1, '2026-08-10 06:50:21', '2026-08-10 07:49:39'),
(3, 3, '2026-08-11', '2026-08-12', 'Sakit', 'sakit demam', 'Disetujui', 1, '2026-08-11 01:34:39', '2026-08-11 01:34:39'),
(4, 4, '2026-08-11', '2026-08-12', 'Izin', 'hajatan', 'Disetujui', 1, '2026-08-11 02:23:54', '2026-08-11 02:23:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tapel_id` int(11) DEFAULT NULL,
  `hari_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruang_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id`, `tapel_id`, `hari_id`, `kelas_id`, `mapel_id`, `guru_id`, `jam_mulai`, `jam_selesai`, `ruang_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 1, 1, 1, 1, '12:30:00', '15:00:00', 1, '2026-08-03 07:38:31', '2026-08-03 07:38:31', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jawaban_siswa`
--

CREATE TABLE `jawaban_siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sesi_ujian_id` bigint(20) UNSIGNED NOT NULL,
  `soal_id` bigint(20) UNSIGNED NOT NULL,
  `pilihan_jawaban_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jawaban_teks` text DEFAULT NULL,
  `file_jawaban` varchar(255) DEFAULT NULL,
  `nilai` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jawaban_siswa`
--

INSERT INTO `jawaban_siswa` (`id`, `sesi_ujian_id`, `soal_id`, `pilihan_jawaban_id`, `jawaban_teks`, `file_jawaban`, `nilai`, `created_at`, `updated_at`) VALUES
(37, 10, 81, 334, NULL, NULL, 0.00, '2026-08-10 08:49:15', '2026-08-10 08:49:15'),
(38, 10, 84, 346, NULL, NULL, 0.00, '2026-08-10 08:49:16', '2026-08-10 08:49:16'),
(39, 10, 86, NULL, '20', NULL, 0.00, '2026-08-10 08:49:22', '2026-08-10 08:50:20'),
(40, 10, 88, NULL, '260', NULL, 0.00, '2026-08-10 08:49:26', '2026-08-10 08:50:20'),
(41, 10, 83, 339, NULL, NULL, 3.00, '2026-08-10 08:49:26', '2026-08-10 08:49:26'),
(42, 10, 82, 338, NULL, NULL, 0.00, '2026-08-10 08:49:27', '2026-08-10 08:49:28'),
(43, 10, 85, NULL, '20', NULL, 0.00, '2026-08-10 08:49:31', '2026-08-10 08:50:20'),
(44, 10, 87, NULL, '20', NULL, 0.00, '2026-08-10 08:49:37', '2026-08-10 08:50:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kehadiran`
--

CREATE TABLE `kehadiran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tapel_id` int(11) DEFAULT NULL,
  `ket` varchar(30) NOT NULL,
  `color` varchar(6) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kehadiran`
--

INSERT INTO `kehadiran` (`id`, `tapel_id`, `ket`, `color`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Hadir', '3C0', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(2, NULL, 'Izin', '0CF', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(3, NULL, 'Bertugas Keluar', 'F90', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(4, NULL, 'Sakit', 'FF0', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(5, NULL, 'Terlambat', '7F0', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(6, NULL, 'Tanpa Keterangan', 'F00', '2026-08-03 05:57:03', '2026-08-03 05:57:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `paket_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `paket_id`, `guru_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'KELAS X', 7, 1, '2026-08-03 07:38:08', '2026-08-03 07:38:08', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `konselings`
--

CREATE TABLE `konselings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `topik` varchar(255) NOT NULL,
  `hasil_konseling` text NOT NULL,
  `guru_bk_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `konselings`
--

INSERT INTO `konselings` (`id`, `siswa_id`, `tanggal`, `topik`, `hasil_konseling`, `guru_bk_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, '2026-08-11', '5e6thhe', 'etyrtye', 1, '2026-08-11 03:17:20', '2026-08-11 03:17:20', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `mapel`
--

CREATE TABLE `mapel` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_mapel` varchar(50) NOT NULL,
  `paket_id` int(11) NOT NULL,
  `kelompok` varchar(10) NOT NULL,
  `capaian_pembelajaran` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `mapel`
--

INSERT INTO `mapel` (`id`, `nama_mapel`, `paket_id`, `kelompok`, `capaian_pembelajaran`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Bahasa Indonesia', 9, 'A', NULL, '2026-08-03 05:57:03', '2026-08-03 05:57:03', NULL),
(2, 'Bahasa Inggris', 9, 'A', NULL, '2026-08-03 05:57:03', '2026-08-03 05:57:03', NULL),
(3, 'Matematika', 9, 'A', NULL, '2026-08-03 05:57:03', '2026-08-03 05:57:03', NULL),
(4, 'Pendidikan Agama dan Budi Pekerti', 9, 'A', NULL, '2026-08-03 05:57:03', '2026-08-03 05:57:03', NULL),
(5, 'Pendidikan Pancasila dan Kewarganegaraan', 9, 'A', NULL, '2026-08-03 05:57:03', '2026-08-03 05:57:03', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `materi`
--

CREATE TABLE `materi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `materi_read`
--

CREATE TABLE `materi_read` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `materi_id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `read_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2020_03_12_092809_create_hari_table', 1),
(5, '2020_03_12_092854_create_guru_table', 1),
(6, '2020_03_12_092926_create_absensi_guru_table', 1),
(7, '2020_03_12_092941_create_jadwal_table', 1),
(8, '2020_03_12_092953_create_kehadiran_table', 1),
(9, '2020_03_12_093010_create_kelas_table', 1),
(10, '2020_03_12_093018_create_mapel_table', 1),
(11, '2020_03_12_093027_create_nilai_table', 1),
(12, '2020_03_12_093036_create_paket_table', 1),
(13, '2020_03_12_093050_create_pengumuman_table', 1),
(14, '2020_03_12_093102_create_rapot_table', 1),
(15, '2020_03_12_093117_create_ruang_table', 1),
(16, '2020_03_12_093130_create_siswa_table', 1),
(17, '2020_03_16_102220_create_ulangan_table', 1),
(18, '2020_04_07_094355_create_sikap_table', 1),
(19, '2026_08_03_000001_create_sekolah_table', 2),
(20, '2026_08_03_000000_add_capaian_pembelajaran_to_mapel_table', 3),
(21, '2026_08_04_000000_make_p_predikat_nullable_in_rapot_table', 3),
(22, '2026_08_05_000000_change_kelompok_in_mapel_table_and_make_p_deskripsi_nullable_in_rapot_table', 4),
(23, '2026_08_05_010000_create_cbt_tables', 5),
(24, '2026_08_05_020000_add_media_and_anticheat_columns', 6),
(25, '2026_08_05_030000_remove_wacana_header_from_questions', 7),
(26, '2026_08_10_084405_add_tapel_id_to_tables', 7),
(27, '2026_08_10_084405_create_tapels_table', 7),
(28, '2026_08_10_100000_add_tapel_id_to_siswa_table', 8),
(29, '2026_08_10_110000_create_absensi_siswa_table', 8),
(30, '2026_08_10_120000_add_ttd_to_siswa_table', 9),
(31, '2026_08_10_130000_add_alamat_to_sekolah_table', 10),
(32, '2026_08_10_140000_create_izin_siswa_table', 11),
(33, '2026_08_10_150000_create_elearning_tables', 12),
(34, '2026_08_10_131610_add_deleted_at_to_tapel_table', 13),
(35, '2026_08_10_132422_add_time_columns_to_absensi_siswa_table', 14),
(36, '2026_08_10_132755_add_status_to_izin_siswa_table', 15),
(37, '2026_08_10_133300_add_dapodik_fields_to_siswa_table', 16),
(38, '2026_08_10_133646_create_prestasis_table', 17),
(39, '2026_08_10_135147_create_materi_read_table', 18),
(40, '2026_08_10_141403_create_absen_mengajars_table', 19),
(41, '2026_08_10_160729_add_batas_jam_to_sekolahs_table', 20),
(42, '2026_08_11_071609_add_background_login_to_sekolah_table', 21),
(43, '2026_08_11_072519_add_link_to_tugas_table', 21),
(44, '2026_08_11_074842_create_ekstrakurikulers_table', 22),
(45, '2026_08_11_074852_create_siswa_ekskuls_table', 22),
(46, '2026_08_11_083625_add_ttd_to_guru_and_sekolah_table', 23),
(47, '2026_08_11_092739_add_tipe_ttd_rapor_to_sekolah_table', 24),
(48, '2026_08_11_093601_add_is_bk_to_guru_table', 25),
(49, '2026_08_11_093613_add_jadwal_to_ekstrakurikulers_table', 25),
(50, '2026_08_11_093623_create_absen_ekskuls_table', 25),
(51, '2026_08_11_093634_create_pelanggarans_table', 25),
(52, '2026_08_11_093636_create_konselings_table', 25),
(53, '2026_08_11_103128_add_kategori_and_status_to_pelanggarans_table', 26);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai`
--

CREATE TABLE `nilai` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `guru_id` int(11) NOT NULL,
  `kkm` int(11) NOT NULL DEFAULT 70,
  `deskripsi_a` text DEFAULT NULL,
  `deskripsi_b` text DEFAULT NULL,
  `deskripsi_c` text DEFAULT NULL,
  `deskripsi_d` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `nilai`
--

INSERT INTO `nilai` (`id`, `guru_id`, `kkm`, `deskripsi_a`, `deskripsi_b`, `deskripsi_c`, `deskripsi_d`, `created_at`, `updated_at`) VALUES
(1, 1, 70, NULL, NULL, NULL, NULL, '2026-08-03 07:32:56', '2026-08-03 07:32:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket`
--

CREATE TABLE `paket` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ket` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `paket`
--

INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES
(1, 'Bisnis kontruksi dan Properti', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(2, 'Desain Permodelan dan Informasi Bangunan', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(3, 'Elektronika Industri', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(4, 'Otomasi Industri', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(5, 'Teknik Pemesinan', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(6, 'Teknik dan Bisnis Sepeda Motor', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(7, 'Rekayasa Perangkat Lunak', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(8, 'Teknik Pengelasan', '2026-08-03 05:57:03', '2026-08-03 05:57:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggarans`
--

CREATE TABLE `pelanggarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pelanggaran` varchar(255) NOT NULL,
  `kategori` enum('Ringan','Sedang','Berat') NOT NULL DEFAULT 'Ringan',
  `poin` int(11) NOT NULL,
  `tindak_lanjut` text DEFAULT NULL,
  `status_penyelesaian` enum('Belum Selesai','Selesai') NOT NULL DEFAULT 'Belum Selesai',
  `dilaporkan_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pelanggarans`
--

INSERT INTO `pelanggarans` (`id`, `siswa_id`, `tanggal`, `jenis_pelanggaran`, `kategori`, `poin`, `tindak_lanjut`, `status_penyelesaian`, `dilaporkan_oleh`, `created_at`, `updated_at`, `deleted_at`) VALUES
(4, 2, '2026-08-11', 'sdfghjk', 'Ringan', 5, 'ytrewq', 'Belum Selesai', 1, '2026-08-11 03:16:12', '2026-08-11 03:20:36', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `opsi` varchar(32) NOT NULL,
  `isi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `opsi`, `isi`, `created_at`, `updated_at`) VALUES
(1, 'pengumuman', 'pengumuman', '2026-08-03 05:57:03', '2026-08-03 05:57:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pilihan_jawaban`
--

CREATE TABLE `pilihan_jawaban` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `soal_id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(5) NOT NULL,
  `teks` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pilihan_jawaban`
--

INSERT INTO `pilihan_jawaban` (`id`, `soal_id`, `kode`, `teks`, `is_correct`, `created_at`, `updated_at`) VALUES
(267, 65, 'A', 'Bangunan sekolah megah di tepi pantai yang padat dan ramai.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(268, 65, 'B', 'Sekolah terpencil di wilayah pesisir/pulau kecil dengan pemandangan laut yang terbentang luas.', 1, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(269, 65, 'C', 'Dermaga pelabuhan kapal nelayan yang bising dan penuh sesak di siang hari.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(270, 65, 'D', 'Ruang kelas modern yang berada tepat di pinggir jalan raya pesisir.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(271, 66, 'A', 'Personifikasi, menggambarkan kendaraan/teknologi darat yang menjadi tidak berfungsi ideal atau kehilangan identitasnya di lingkungan pesisir tersebut.', 1, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(272, 66, 'B', 'Hiperbola, menggambarkan kecepatan motor matik yang sangat tinggi hingga spionnya terlepas.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(273, 66, 'C', 'Metafora, membandingkan secara langsung antara motor matik dengan kapal mesin milik nelayan.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(274, 66, 'D', 'Ironi, menyindir pengendara motor yang sengaja melepas spion untuk gaya hidup modern.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(275, 67, 'A', 'Kemarahan guru terhadap anak-anak sekolah yang membeli jajan sembarangan saat jam istirahat.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(276, 67, 'B', 'Kelelahan fisik pendidik akibat panas terik matahari di wilayah pesisir.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(277, 67, 'C', 'Perasaan keterasingan, kejenuhan, dan pergolakan batin seorang guru yang bertugas di daerah terpencil.', 1, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(278, 67, 'D', 'Sikap tidak peduli dan apatis seorang guru terhadap keselamatan murid-muridnya di tepi laut.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(279, 68, 'A', 'Penyair menunjukkan bahwa keterbatasan sarana darat digantikan oleh sarana laut, menciptakan kehidupan sekolah yang bersahaja namun tetap hidup oleh kepolosan anak-anak dan beban sunyi pengajarnya.', 1, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(280, 68, 'B', 'Penyair mengritik pemerintah karena tidak membangun jalan aspal dan jembatan untuk akses kendaraan roda empat menuju sekolah.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(281, 68, 'C', 'Penyair menggambarkan kemajuan ekonomi masyarakat pesisir yang ditandai dengan banyaknya kapal mesin dan jualan mie instan.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(282, 68, 'D', 'Penyair menegaskan bahwa proses pendidikan di daerah tersebut telah gagal total akibat minimnya fasilitas modern.', 0, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(283, 69, 'A', 'Sekolah di pusat kota yang padat kendaraan motor', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(284, 69, 'B', 'Sekolah di kawasan pesisir atau pulau terpencil dengan akses terbatas', 1, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(285, 69, 'C', 'Sekolah di daerah pegunungan tinggi yang berudara dingin', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(286, 69, 'D', 'Sekolah modern yang dibangun tepat di tepi pelabuhan besar', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(287, 70, 'A', 'Kondisi kendaraan yang rusak parah akibat tenggelam di laut', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(288, 70, 'B', 'Adaptasi atau keterbatasan sarana transportasi yang tak lagi sesuai standar di daerah terpencil', 1, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(289, 70, 'C', 'Ketidakmampuan warga lokal dalam merawat teknologi modern', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(290, 70, 'D', 'Kekesalan warga terhadap masuknya kendaraan bermotor ke pulau mereka', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(291, 71, 'A', 'Guru merasa kesal dan marah karena para siswa enggan masuk kelas tepat waktu', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(292, 71, 'B', 'Guru merasa terasing dan lelah secara emosional akibat keterisolasian tempat bertugas', 1, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(293, 71, 'C', 'Guru membenci kehadiran pedagang mie instan di depan pagar sekolah', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(294, 71, 'D', 'Guru merasa bangga dapat mengajar anak-anak nelayan di tengah terik matahari', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(295, 72, 'A', 'Keindahan panorama alam pulau-pulau kecil di Indonesia', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(296, 72, 'B', 'Potret ketimpangan dan realitas kehidupan pendidikan di daerah terpencil', 1, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(297, 72, 'C', 'Dinamika kegiatan ekonomi masyarakat pesisir pada siang hari', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(298, 72, 'D', 'Keceriaan anak-anak sekolah saat menyambut jam istirahat', 0, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(299, 73, 'A', 'mencekam dan menakutkan', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(300, 73, 'B', 'sedih dan cemas', 1, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(301, 73, 'C', 'hangat dan mengharukan', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(302, 73, 'D', 'marah dan tegang', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(303, 74, 'A', 'nilai politik dan kekuasaan', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(304, 74, 'B', 'nilai sosial dan kemanusiaan', 1, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(305, 74, 'C', 'nilai budaya dan tradisi', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(306, 74, 'D', 'nilai estetika dan keindahan', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(307, 75, 'A', 'Majas personifikasi dan simile memperkuat gambaran kedalaman kepedihan batin yang dialami tokoh Aris.', 1, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(308, 75, 'B', 'Majas hiperbola dan metafora menunjukkan kesombongan tokoh Aris di hadapan anak kandungnya.', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(309, 75, 'C', 'Majas ironi dan litotes menegaskan kerendahan hati tokoh Aris saat menerima kritik dari majikannya.', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(310, 75, 'D', 'Majas alegori dan asosiasi menggambarkan kebahagiaan terselubung keluarga Aris di malam hari.', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(311, 76, 'A', 'Kalimat (1) dan (2) menunjukkan bahwa Maya sedang menunggu waktu makan siang, bukan malas.', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(312, 76, 'B', 'Kalimat (3) menggambarkan kecemasan/ketegangan psikologis tokoh, sehingga simpulan narator pada kalimat (4) bahwa Maya \'malas\' tidak kontradiktif.', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(313, 76, 'C', 'Kalimat (1) sampai (3) memperlihatkan kecemasan atau kecemasan menunggu sesuatu, sehingga simpulan bahwa Maya \'malas\' pada kalimat (4) tidak konsisten dengan perilaku tokoh.', 1, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(314, 76, 'D', 'Kalimat (4) sudah sangat tepat karena mondar-mandir merupakan bukti fisik dari rasa malas seseorang dalam bekerja.', 0, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(315, 77, 'A', 'Rp5.500,00', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(316, 77, 'B', 'Rp6.250,00', 1, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(317, 77, 'C', 'Rp6.500,00', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(318, 77, 'D', 'Rp7.000,00', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(319, 78, 'A', '1', 1, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(320, 78, 'B', '3', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(321, 78, 'C', '5', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(322, 78, 'D', '7', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(323, 79, 'A', '5', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(324, 79, 'B', '10', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(325, 79, 'C', '13', 1, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(326, 79, 'D', '25', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(327, 80, 'A', '36 tahun', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(328, 80, 'B', '42 tahun', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(329, 80, 'C', '48 tahun', 1, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(330, 80, 'D', '54 tahun', 0, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(331, 81, 'A', '-1', 1, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(332, 81, 'B', '1', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(333, 81, 'C', '3', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(334, 81, 'D', '7', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(335, 82, 'A', '[[5, 11], [2, 8]]', 1, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(336, 82, 'B', '[[5, 12], [2, -1]]', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(337, 82, 'C', '[[3, 4], [4, 0]]', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(338, 82, 'D', '[[5, 11], [0, 8]]', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(339, 83, 'A', '[[1, -5], [1, 8]]', 1, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(340, 83, 'B', '[[1, 5], [-1, 8]]', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(341, 83, 'C', '[[-1, -5], [1, -8]]', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(342, 83, 'D', '[[5, -1], [8, 1]]', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(343, 84, 'A', '5', 1, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(344, 84, 'B', '2', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(345, 84, 'C', '3', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(346, 84, 'D', '10', 0, '2026-08-10 08:13:39', '2026-08-10 08:13:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `prestasi`
--

CREATE TABLE `prestasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `nama_prestasi` varchar(255) NOT NULL,
  `tingkat` enum('Sekolah','Kabupaten','Provinsi','Nasional','Internasional') NOT NULL,
  `juara` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `penyelenggara` varchar(255) DEFAULT NULL,
  `bukti_sertifikat` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rapot`
--

CREATE TABLE `rapot` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tapel_id` int(11) DEFAULT NULL,
  `siswa_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `p_nilai` varchar(5) NOT NULL,
  `p_predikat` varchar(5) DEFAULT NULL,
  `p_deskripsi` text DEFAULT NULL,
  `k_nilai` varchar(5) DEFAULT NULL,
  `k_predikat` varchar(5) DEFAULT NULL,
  `k_deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rapot`
--

INSERT INTO `rapot` (`id`, `tapel_id`, `siswa_id`, `kelas_id`, `guru_id`, `mapel_id`, `p_nilai`, `p_predikat`, `p_deskripsi`, `k_nilai`, `k_predikat`, `k_deskripsi`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 1, 1, 1, '89', NULL, '-', '80', NULL, '-', '2026-08-04 02:36:41', '2026-08-05 00:57:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ruang`
--

CREATE TABLE `ruang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_ruang` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ruang`
--

INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES
(1, 'Ruang 01', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(2, 'Ruang 02', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(3, 'Ruang 03', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(4, 'Ruang 04', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(5, 'Ruang 05', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(6, 'Ruang 06', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(7, 'Ruang 07', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(8, 'Ruang 08', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(9, 'Ruang 09', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(10, 'Ruang 10', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(11, 'Ruang 11', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(12, 'Ruang 12', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(13, 'Ruang 13', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(14, 'Ruang 14', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(15, 'Ruang 15', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(16, 'Ruang 16', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(17, 'Ruang 17', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(18, 'Ruang 18', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(19, 'Ruang 19', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(20, 'Ruang 20', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(21, 'Ruang 21', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(22, 'Ruang 22', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(23, 'Ruang 23', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(24, 'Ruang 24', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(25, 'Ruang 25', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(26, 'Ruang 26', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(27, 'Ruang 27', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(28, 'Ruang 28', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(29, 'Ruang 29', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(30, 'Ruang 30', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(31, 'Ruang 31', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(32, 'Ruang 32', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(33, 'Ruang 33', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(34, 'Ruang 34', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(35, 'Ruang 35', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(36, 'Ruang 36', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(37, 'Ruang 37', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(38, 'Ruang 38', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(39, 'Ruang 39', '2026-08-03 05:57:03', '2026-08-03 05:57:03'),
(40, 'Ruang 40', '2026-08-03 05:57:03', '2026-08-03 05:57:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sekolah`
--

CREATE TABLE `sekolah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_sekolah` varchar(255) NOT NULL,
  `kepala_sekolah` varchar(255) DEFAULT NULL,
  `ttd` varchar(255) DEFAULT NULL,
  `tipe_ttd_rapor` varchar(255) NOT NULL DEFAULT 'qr',
  `logo` varchar(255) DEFAULT NULL,
  `npsn` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `batas_jam_masuk` time NOT NULL DEFAULT '07:00:00',
  `batas_jam_pulang` time NOT NULL DEFAULT '16:00:00',
  `background_login` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sekolah`
--

INSERT INTO `sekolah` (`id`, `nama_sekolah`, `kepala_sekolah`, `ttd`, `tipe_ttd_rapor`, `logo`, `npsn`, `created_at`, `updated_at`, `alamat`, `batas_jam_masuk`, `batas_jam_pulang`, `background_login`) VALUES
(1, 'SMK Kebangsaan', 'Nuryanto', NULL, 'qr', 'uploads/sekolah/1785746628_1-201608050750340-removebg-preview.png', '7346871624723', '2026-08-03 08:43:48', '2026-08-03 08:43:48', NULL, '07:00:00', '16:00:00', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sesi_ujian`
--

CREATE TABLE `sesi_ujian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ujian_id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `waktu_mulai` datetime NOT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `status` enum('sedang','selesai') NOT NULL DEFAULT 'sedang',
  `jumlah_pelanggaran` int(11) NOT NULL DEFAULT 0,
  `is_terkunci` tinyint(1) NOT NULL DEFAULT 0,
  `soal_terakhir` int(11) NOT NULL DEFAULT 1,
  `total_nilai` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sesi_ujian`
--

INSERT INTO `sesi_ujian` (`id`, `ujian_id`, `siswa_id`, `waktu_mulai`, `waktu_selesai`, `status`, `jumlah_pelanggaran`, `is_terkunci`, `soal_terakhir`, `total_nilai`, `created_at`, `updated_at`) VALUES
(10, 5, 2, '2026-08-10 15:49:06', '2026-08-10 15:49:40', 'selesai', 0, 0, 1, 18.75, '2026-08-10 08:49:06', '2026-08-10 08:50:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sikap`
--

CREATE TABLE `sikap` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tapel_id` int(11) DEFAULT NULL,
  `siswa_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `sikap_1` varchar(5) DEFAULT NULL,
  `sikap_2` varchar(5) DEFAULT NULL,
  `sikap_3` varchar(5) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_induk` varchar(30) NOT NULL,
  `nis` varchar(30) DEFAULT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nama_siswa` varchar(50) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `telp` varchar(15) DEFAULT NULL,
  `tmp_lahir` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `agama` varchar(30) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nama_ayah` varchar(50) DEFAULT NULL,
  `nama_ibu` varchar(50) DEFAULT NULL,
  `pekerjaan_ayah` varchar(50) DEFAULT NULL,
  `pekerjaan_ibu` varchar(50) DEFAULT NULL,
  `no_telp_ortu` varchar(20) DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `ttd` varchar(255) DEFAULT NULL,
  `kelas_id` int(11) NOT NULL,
  `tapel_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `no_induk`, `nis`, `nisn`, `nama_siswa`, `jk`, `telp`, `tmp_lahir`, `tgl_lahir`, `agama`, `alamat`, `nama_ayah`, `nama_ibu`, `pekerjaan_ayah`, `pekerjaan_ibu`, `no_telp_ortu`, `foto`, `ttd`, `kelas_id`, `tapel_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '081230821', '123213', NULL, 'YANTO', 'L', '08234234664', 'wSB', '2026-08-03', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/siswa/42441010082026_ChatGPT Image 4 Agu 2026, 11.33.11.png', 'uploads/siswa/ttd_6a7949a7ad155.png', 1, 1, '2026-08-03 07:39:38', '2026-08-10 03:46:47', NULL),
(2, '1001', '0051234001', NULL, 'Aditya Pratama', 'L', '081234567801', 'Jakarta', '2007-05-14', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/siswa/52471919042020_male.jpg', NULL, 1, NULL, '2026-08-05 03:39:03', '2026-08-05 03:39:03', NULL),
(3, '1002', '0051234002', NULL, 'Annisa Rahmawati', 'P', '081234567802', 'Bandung', '2007-08-22', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/siswa/50271431012020_female.jpg', NULL, 1, NULL, '2026-08-05 03:39:03', '2026-08-05 03:39:03', NULL),
(4, '1003', '0051234003', NULL, 'Bagus Kurniawan', 'L', '081234567803', 'Surabaya', '2007-03-10', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/siswa/52471919042020_male.jpg', NULL, 1, NULL, '2026-08-05 03:39:03', '2026-08-05 03:39:03', NULL),
(5, '1004', '0051234004', NULL, 'Dian Sastro', 'P', '081234567804', 'Yogyakarta', '2007-11-05', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/siswa/50271431012020_female.jpg', NULL, 1, NULL, '2026-08-05 03:39:03', '2026-08-05 03:39:03', NULL),
(6, '1005', '0051234005', NULL, 'Fajar Ramadhan', 'L', '081234567805', 'Semarang', '2007-09-19', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/siswa/52471919042020_male.jpg', NULL, 1, NULL, '2026-08-05 03:39:03', '2026-08-05 03:39:03', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa_ekskuls`
--

CREATE TABLE `siswa_ekskuls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `ekstrakurikuler_id` int(11) NOT NULL,
  `tapel_id` int(11) NOT NULL,
  `predikat` varchar(5) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswa_ekskuls`
--

INSERT INTO `siswa_ekskuls` (`id`, `siswa_id`, `ekstrakurikuler_id`, `tapel_id`, `predikat`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 1, NULL, NULL, '2026-08-11 02:29:48', '2026-08-11 02:29:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal`
--

CREATE TABLE `soal` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ujian_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_urut` int(11) NOT NULL DEFAULT 1,
  `tipe` varchar(30) NOT NULL,
  `pertanyaan` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `audio` varchar(255) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `pembahasan` text DEFAULT NULL,
  `bobot` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `soal`
--

INSERT INTO `soal` (`id`, `ujian_id`, `nomor_urut`, `tipe`, `pertanyaan`, `gambar`, `audio`, `video`, `pembahasan`, `bobot`, `created_at`, `updated_at`) VALUES
(65, 4, 1, 'pilihan_ganda', '<div class=\"mb-2\" data-gen-gambar=\"1\" data-prompt=\"A small coastal school building surrounded by wide ocean and clear blue sky\"><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C3</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Berdasarkan bait pertama puisi tersebut, latar tempat dan suasana yang tergambar secara dominan melalui citraan penglihatan adalah...</div>', 'uploads/soal/ai_img_65_1786349089.jpg', NULL, NULL, 'Pembahasan: Bait pertama menyebutkan \'sebuah sekolah—sedikit daratan\', \'halamannya laut\', dan \'langit terbentang... di batas lazuardi\'. Hal ini menggambarkan latar tempat sekolah terpencil di wilayah pesisir atau pulau kecil dengan pemandangan alam yang sangat luas.', 1, '2026-08-10 08:04:28', '2026-08-10 08:04:50'),
(66, 4, 2, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C4</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Perhatikan baris puisi berikut:\n\'motor matik melupakan masa lalu\nmenanggalkan spion kepalanya.\' \n\nMajas yang digunakan pada penggalan puisi di atas beserta maknanya yang tepat adalah...</div>', NULL, NULL, NULL, 'Pembahasan: Larik tersebut menggunakan majas personifikasi karena memberikan sifat manusia (\'melupakan\', \'menanggalkan\') kepada benda mati (\'motor matik\'). Maknanya menunjukkan ketidakrelevanan atau kemunduran fungsi kendaraan darat modern di lingkungan sekolah pesisir yang terisolasi.', 1, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(67, 4, 3, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C3</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Bait terakhir puisi menghadirkan penggambaran figur seorang guru:\n\'di kejauhan seorang guru berwajah datar\nmemantau di depan pagar—barangkali\nmenyimpan amarah, mungkin pula\nsedikit kesepian.\'\n\nMakna tersirat yang paling mendalam mengenai realitas sosial pendidik dalam bait tersebut adalah...</div>', NULL, NULL, NULL, 'Pembahasan: Ekspresi \'berwajah datar\', \'menyimpan amarah\', dan \'sedikit kesepian\' mencerminkan kondisi psikologis dan pergolakan batin seorang pendidik yang menghadapi keterasingan serta tantangan emosional saat bertugas di daerah yang terisolasi.', 3, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(68, 4, 4, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C4</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Secara keseluruhan, bagaimana puisi tersebut mengontraskan keterbatasan fisik/geografis dengan dinamika kehidupan di sekolah pesisir?</div>', NULL, NULL, NULL, 'Pembahasan: Puisi secara utuh mengontraskan ketiadaan akses darat (tanpa roda empat/aspal) dengan kearifan lokal (kapal/perahu), keceriaan anak-anak saat istirahat, serta kesepian sang guru. Ini membentuk gambaran kehidupan sekolah pesisir yang bersahaja namun kontemplatif.', 3, '2026-08-10 08:04:28', '2026-08-10 08:04:28'),
(69, 4, 5, 'pilihan_ganda', '<div class=\"mb-2\" data-gen-gambar=\"1\" data-prompt=\"A small remote wooden school on a tiny island surrounded by vast blue ocean under a bright sky.\"><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Berdasarkan bait pertama dan kedua pada puisi tersebut, latar tempat yang digambarkan oleh penyair adalah....</div>', 'uploads/soal/ai_img_69_1786349132.jpg', NULL, NULL, 'Pembahasan: Bait pertama dan kedua menggambarkan sekolah dengan halaman berupa laut, tidak ada jalan aspal, dan tidak ada kendaraan roda empat. Hal ini menunjukkan latar sekolah di wilayah pesisir atau pulau terpencil.', 1, '2026-08-10 08:04:42', '2026-08-10 08:05:35'),
(70, 4, 6, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C4</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Ungkapan \'motor matik melupakan masa lalu / menanggalkan spion kepalanya\' pada bait kedua menggunakan gaya bahasa yang memberikan citraan tentang....</div>', NULL, NULL, NULL, 'Pembahasan: Baris tersebut secara personifikasi menggambarkan sepeda motor yang telah dimodifikasi atau kehilangan kelengkapannya (tanpa spion) menyesuaikan kondisi daerah terpencil yang tidak membutuhkan kelengkapan jalan raya seperti di kota.', 1, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(71, 4, 7, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C5</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Pernyataan yang paling tepat untuk menjelaskan suasana psikologis tokoh \'guru\' pada bait terakhir adalah....</div>', NULL, NULL, NULL, 'Pembahasan: Penggambaran raut wajah datar, amarah tersimpan, dan rasa kesepian mencerminkan beban emosional serta keterasingan (kesepian) seorang pendidik yang bertugas di daerah terisolasi.', 3, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(72, 4, 8, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Tema utama yang tersirat dari keseluruhan teks puisi tersebut adalah....</div>', NULL, NULL, NULL, 'Pembahasan: Puisi ini merekam realitas pendidikan di daerah pesisir/terpencil yang penuh dengan keterbatasan fasilitas fisik (akses jalan, transportasi, jajanan) serta perjuangan psikologis para pengajarnya.', 3, '2026-08-10 08:04:42', '2026-08-10 08:04:42'),
(73, 4, 9, 'pilihan_ganda', '<div class=\"mb-2\" data-gen-gambar=\"1\" data-prompt=\"An old Indonesian woman sitting alone at night in a modest wooden house, looking wistfully at a framed photograph on the wall during a heavy rainstorm.\"><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Bacalah kutipan cerpen berikut!\n\n\"Malam makin larut, tetapi Ibu belum juga memejamkan mata. Ditatapnya foto Ayah yang pudar di dinding kayu rumah bambu kami. Tangannya gemetar mengelus pinggiran bingkai, sementara riuh angin malam terus memukul seng atap yang longgar. Di luar, hujan deras mengguyur tanpa henti, seolah memahami kegundahan yang bersarang di dada Ibu.\"\n\nLatar suasana yang paling dominan tergambar dalam kutipan cerpen tersebut adalah ....</div>', 'uploads/soal/ai_img_73_1786349368.jpg', NULL, NULL, 'Pembahasan: Kutipan menunjukkan suasana penuh duka dan kegelisahan melalui gestur Ibu yang menatap foto almarhum suaminya dengan tangan gemetar, diiringi hujan deras dan frasa \'kegundahan yang bersarang di dada Ibu\'.', 1, '2026-08-10 08:09:08', '2026-08-10 08:09:29'),
(74, 4, 10, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C4</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Bacalah kutipan cerpen berikut!\n\n\"Pak Karto rela membagikan separuh dari hasil panen singkongnya kepada warga desa yang terdampak kekeringan, meskipun stok pangan untuk keluarganya sendiri hanya cukup untuk dua bulan ke depan. Bagi Pak Karto, rezeki tidak akan berkurang hanya karena dibagikan kepada tetangga yang membutuhkan.\"\n\nNilai kehidupan yang paling dominan dalam kutipan cerpen tersebut adalah ....</div>', NULL, NULL, NULL, 'Pembahasan: Tindakan Pak Karto yang rela berbagi hasil panen demi membantu tetangganya yang sedang tertimpa musibah merupakan wujud nyata nilai sosial dan kemanusiaan.', 1, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(75, 4, 11, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C5</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Bacalah kutipan cerpen berikut!\n\n\"Kata-kata majikannya siang tadi terus menari-nari di dalam benaknya seperti sembilu yang mengiris tipis-tipis dadanya. Aris mencoba memenjarakan rasa kecewanya di balik senyum palsu saat menyapa putrinya. Namun, jeritan batinnya terlalu nyaring untuk dibendung, merobek keterdiaman malam yang dingin.\"\n\nPenggunaan gaya bahasa (majas) dan dampaknya terhadap penyampaian konflik batin tokoh dalam kutipan tersebut yang paling tepat adalah ....</div>', NULL, NULL, NULL, 'Pembahasan: Penggunaan frasa \'kata-kata... menari-nari\' dan \'jeritan batin... merobek\' menggunakan majas personifikasi, sedangkan \'seperti sembilu\' menggunakan simile. Kombinasi majas ini secara dramatis menggambarkan rasa sakit batin tokoh Aris.', 3, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(76, 4, 12, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Bacalah kutipan cerpen berikut!\n\n\"(1) Sejak pagi, Maya mondar-mandir di depan meja kerjanya tanpa menyentuh satu pun dokumen.\n(2) Tatapannya kerap tertuju pada jam dinding yang berdetik lambat.\n(3) Ia beberapa kali meremas jemarinya hingga memerah, lalu menghela napas panjang setiap kali mendengar langkah kaki di koridor.\n(4) Maya adalah sosok pegawai yang sangat malas dan selalu menghindari pekerjaan berat.\"\n\nAnalisis yang tepat mengenai ketidaksesuaian/inkonsistensi narasi antara bukti gestur tokoh dengan simpulan narator dalam kutipan di atas adalah ....</div>', NULL, NULL, NULL, 'Pembahasan: Gestur seperti mondar-mandir, menatap jam, meremas jemari, dan menghela napas (kalimat 1-3) menunjukkan indikasi cemas/gelisah (anxiety), bukan pemalas. Simpulan narator pada kalimat (4) mengalami inkonsistensi logis dengan deskripsi perilaku tokoh sebelumnya.', 3, '2026-08-10 08:09:08', '2026-08-10 08:09:08'),
(77, 4, 13, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Budi membeli 3 buku tulis dan 2 pensil seharga Rp16.500,00. Di toko yang sama, Ani membeli 2 buku tulis dan 4 pensil seharga Rp17.000,00. Jika Candra ingin membeli 1 buku tulis dan 1 pensil, berapakah total harga yang harus dibayar Candra?</div>', NULL, NULL, NULL, 'Pembahasan: Misal buku = x, pensil = y.\n(1) 3x + 2y = 16.500\n(2) 2x + 4y = 17.000 -> x + 2y = 8.500\nEliminasi (1) dan (2): 2x = 8.000 -> x = 4.000.\nSubstitusi nilai x: 4.000 + 2y = 8.500 -> 2y = 4.500 -> y = 2.250.\nMaka harga 1 buku + 1 pensil (x + y) = 4.000 + 2.250 = Rp6.250,00.', 1, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(78, 4, 14, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C4</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Jika x dan y merupakan penyelesaian dari sistem persamaan 2x + 3y = 13 dan 3x - y = 3, maka nilai dari 2x - y adalah...</div>', NULL, NULL, NULL, 'Pembahasan: Dari persamaan (2): y = 3x - 3.\nSubstitusi y ke persamaan (1):\n2x + 3(3x - 3) = 13\n2x + 9x - 9 = 13\n11x = 22 -> x = 2.\nSubstitusi x = 2 ke y = 3(2) - 3 = 3.\nNilai dari 2x - y = 2(2) - 3 = 1.', 1, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(79, 4, 15, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C5</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Diketahui sistem persamaan pecahan berikut:\n(2/x) + (3/y) = 2\n(4/x) - (3/y) = 1\nJika x dan y merupakan bilangan real positif, maka nilai dari x² + y² adalah...</div>', NULL, NULL, NULL, 'Pembahasan: Misalkan a = 1/x dan b = 1/y.\nSistem menjadi:\n(1) 2a + 3b = 2\n(2) 4a - 3b = 1\nJumlahkan kedua persamaan: 6a = 3 -> a = 1/2 -> x = 2.\nSubstitusi a = 1/2 ke (1): 2(1/2) + 3b = 2 -> 1 + 3b = 2 -> b = 1/3 -> y = 3.\nNilai dari x² + y² = 2² + 3² = 4 + 9 = 13.', 3, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(80, 4, 16, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Lima tahun yang lalu, umur Pak Andi adalah 4 kali umur Budi. Tiga tahun yang akan datang, umur Pak Andi menjadi 3 kali umur Budi. Berapakah selisih umur Pak Andi dan Budi saat ini?</div>', NULL, NULL, NULL, 'Pembahasan: Misal umur Pak Andi = A dan Budi = B.\n(1) A - 5 = 4(B - 5) -> A - 4B = -15\n(2) A + 3 = 3(B + 3) -> A - 3B = 6\nKurangkan (2) dengan (1):\n(A - 3B) - (A - 4B) = 6 - (-15)\nB = 21 tahun.\nSubstitusi B = 21 ke (2): A - 3(21) = 6 -> A = 69 tahun.\nSelisih umur mereka: 69 - 21 = 48 tahun.', 3, '2026-08-10 08:11:05', '2026-08-10 08:11:05'),
(81, 5, 1, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Diketahui matriks A = [[2x, 3], [4, y]], B = [[1, -1], [2, 5]], dan C = [[7, 2], [6, 1]]. Jika A + B = C, maka nilai dari x + y adalah...</div>', NULL, NULL, NULL, 'Pembahasan: Dari kesamaan matriks A + B = C, diperoleh:\n1) 2x + 1 = 7 => 2x = 6 => x = 3\n2) y + 5 = 1 => y = -4\nNilai x + y = 3 + (-4) = -1.', 1, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(82, 5, 2, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C3</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Jika matriks A = [[3, 1], [2, 0]] dan B = [[1, 4], [2, -1]], hasil dari perkalian matriks A × B adalah...</div>', NULL, NULL, NULL, 'Pembahasan: Baris 1 × Kolom 1: (3)(1) + (1)(2) = 5\nBaris 1 × Kolom 2: (3)(4) + (1)(-1) = 11\nBaris 2 × Kolom 1: (2)(1) + (0)(2) = 2\nBaris 2 × Kolom 2: (2)(4) + (0)(-1) = 8\nHasil A × B = [[5, 11], [2, 8]].', 1, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(83, 5, 3, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C4</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Diketahui persamaan matriks A · X = B dengan A = [[3, 2], [1, 1]] dan B = [[5, 1], [2, 3]]. Matriks X yang memenuhi persamaan tersebut adalah...</div>', NULL, NULL, NULL, 'Pembahasan: X = A⁻¹ · B\nDeterminan A = (3)(1) - (2)(1) = 1\nA⁻¹ = [[1, -2], [-1, 3]]\nX = [[1, -2], [-1, 3]] · [[5, 1], [2, 3]] = [[1(5)+(-2)(2), 1(1)+(-2)(3)], [-1(5)+3(2), -1(1)+3(3)]] = [[1, -5], [1, 8]].', 3, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(84, 5, 4, 'pilihan_ganda', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Nilai x positif yang memenuhi agar matriks A = [[x+1, 2], [3, x-4]] menjadi matriks singular adalah...</div>', NULL, NULL, NULL, 'Pembahasan: Matriks singular memiliki determinan = 0.\ndet(A) = (x+1)(x-4) - (2)(3) = 0\nx² - 3x - 4 - 6 = 0\nx² - 3x - 10 = 0\n(x - 5)(x + 2) = 0\nx = 5 atau x = -2.\nJadi, nilai x positif yang memenuhi adalah 5.', 3, '2026-08-10 08:13:39', '2026-08-10 08:13:39'),
(85, 5, 5, 'isian', '<div class=\"mb-2\" data-gen-gambar=\"1\" data-prompt=\"A triangular building roof structure with two marked sides of 8m and 10m forming a 30-degree angle\"><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Sebuah atap gedung berbentuk segitiga memiliki dua sisi samping dengan panjang 8 m dan 10 m. Sudut yang dibentuk oleh kedua sisi tersebut adalah 30°. Luas permukaan atap gedung tersebut adalah ... m².</div>', 'uploads/soal/ai_img_85_1786350819.jpg', NULL, NULL, 'Pembahasan/Kunci Jawaban: 20 m². Pembahasan: Menggunakan rumus luas segitiga dengan trigonometri: Luas = 1/2 × a × b × sin(C) = 1/2 × 8 × 10 × sin(30°) = 40 × 0,5 = 20 m².', 1, '2026-08-10 08:33:18', '2026-08-10 08:33:40'),
(86, 5, 6, 'isian', '<div class=\"mb-2\" data-gen-gambar=\"1\" data-prompt=\"A 2D blueprint of a building footprint shaped as a parallelogram plotted on a Cartesian coordinate plane\"><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C3</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sedang</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Denah fondasi dasar suatu bangunan pada sistem koordinat Kartesius berbentuk jajaran genjang dengan titik-titik sudut A(1, 2), B(5, 2), C(6, 6), dan D(2, 6) dalam satuan meter. Luas tanah yang ditempati fondasi bangunan tersebut adalah ... m².</div>', 'uploads/soal/ai_img_86_1786350912.jpg', NULL, NULL, 'Pembahasan/Kunci Jawaban: 16 m². Pembahasan: Panjang alas (AB) = 5 - 1 = 4 m. Tinggi jajaran genjang (selisih koordinat y) = 6 - 2 = 4 m. Luas = alas × tinggi = 4 m × 4 m = 16 m².', 1, '2026-08-10 08:33:18', '2026-08-10 08:35:14'),
(87, 5, 7, 'isian', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C4</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Atap sebuah auditorium berbentuk segitiga sembarang dengan panjang ketiga sisinya masing-masing adalah 7 m, 8 m, dan 9 m. Luas permukaan atap auditorium tersebut adalah ... m² (tuliskan dalam bentuk akar paling sederhana, contoh: 12√5).</div>', NULL, NULL, NULL, 'Pembahasan/Kunci Jawaban: 12√5 m². Pembahasan: Menggunakan rumus Heron. s = (7 + 8 + 9) / 2 = 12 m. Luas = √(s × (s - a) × (s - b) × (s - c)) = √(12 × (12 - 7) × (12 - 8) × (12 - 9)) = √(12 × 5 × 4 × 3) = √720 = √(144 × 5) = 12√5 m².', 3, '2026-08-10 08:33:18', '2026-08-10 08:33:18'),
(88, 5, 8, 'isian', '<div class=\"mb-2\" ><span class=\"badge badge-primary mr-1\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-brain mr-1\"></i> Level C2</span> <span class=\"badge badge-info mr-2\" style=\"font-size: 11px; padding: 4px 8px;\"><i class=\"fas fa-chart-line mr-1\"></i> Sulit</span></div><div class=\"mt-2\" style=\"font-size: 15px;\">Sebuah bangunan memiliki atap berbentuk limas segiempat beraturan dengan alas berbentuk persegi berukuran 10 m × 10 m dan tinggi puncak limas 12 m dari bidang alas. Luas total bidang miring atap gedung tersebut yang akan dipasang genteng adalah ... m².</div>', NULL, NULL, NULL, 'Pembahasan/Kunci Jawaban: 260 m². Pembahasan: Jarak dari titik tengah alas ke tepi alas = 10 / 2 = 5 m. Tinggi segitiga bidang miring = √(5² + 12²) = √(25 + 144) = √169 = 13 m. Luas satu segitiga bidang miring = 1/2 × 10 × 13 = 65 m². Total luas 4 bidang miring atap = 4 × 65 = 260 m².', 3, '2026-08-10 08:33:18', '2026-08-10 08:33:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tapel`
--

CREATE TABLE `tapel` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tahun_pelajaran` varchar(20) NOT NULL,
  `semester` enum('Ganjil','Genap') NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tapel`
--

INSERT INTO `tapel` (`id`, `tahun_pelajaran`, `semester`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '2026/2027', 'Ganjil', 1, '2026-08-10 02:48:41', '2026-08-10 03:27:49', NULL),
(2, '2026/2027', 'Genap', 0, '2026-08-10 02:48:56', '2026-08-10 03:27:49', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tugas`
--

CREATE TABLE `tugas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `due_date` datetime NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `mapel_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tugas`
--

INSERT INTO `tugas` (`id`, `judul`, `deskripsi`, `file_path`, `due_date`, `guru_id`, `kelas_id`, `mapel_id`, `created_at`, `updated_at`, `link`) VALUES
(1, 'Implementasi Artificial Intelligence untuk Prediksi Kepadatan Trayek pada Sistem Informasi Transportasi Kabupaten Wonosobo', 'baca', 'uploads/elearning/tugas/1786341750_Cara_menajalankan_system.docx', '2026-08-14 13:02:00', 1, 1, 1, '2026-08-10 06:02:30', '2026-08-10 06:02:30', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tugas_submission`
--

CREATE TABLE `tugas_submission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tugas_id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `catatan_siswa` text DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL,
  `catatan_guru` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tugas_submission`
--

INSERT INTO `tugas_submission` (`id`, `tugas_id`, `siswa_id`, `file_path`, `catatan_siswa`, `nilai`, `catatan_guru`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'uploads/elearning/submissions/1786344662_1001_1786341750_Cara_menajalankan_system.docx', NULL, NULL, NULL, '2026-08-10 06:51:02', '2026-08-10 06:51:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ujian`
--

CREATE TABLE `ujian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `tipe` enum('pg','isian','penugasan','campuran') NOT NULL DEFAULT 'campuran',
  `acak_soal` tinyint(1) NOT NULL DEFAULT 0,
  `acak_opsi` tinyint(1) NOT NULL DEFAULT 0,
  `tampil_nilai` tinyint(1) NOT NULL DEFAULT 1,
  `durasi` int(11) DEFAULT NULL,
  `tanggal_mulai` datetime DEFAULT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `instruksi` text DEFAULT NULL,
  `status` enum('draft','published','closed') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ujian`
--

INSERT INTO `ujian` (`id`, `judul`, `mapel_id`, `kelas_id`, `guru_id`, `tipe`, `acak_soal`, `acak_opsi`, `tampil_nilai`, `durasi`, `tanggal_mulai`, `tanggal_selesai`, `instruksi`, `status`, `created_at`, `updated_at`) VALUES
(4, 'Ujian', 1, 1, 1, 'pg', 1, 1, 1, 60, '2026-08-10 21:02:00', '2026-08-11 15:02:00', NULL, 'draft', '2026-08-10 08:02:35', '2026-08-10 08:02:35'),
(5, 'Ujian', 1, 1, 1, 'isian', 1, 1, 1, 60, '2026-08-10 06:02:00', '2026-08-11 15:02:00', NULL, 'published', '2026-08-10 08:12:41', '2026-08-10 08:48:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulangan`
--

CREATE TABLE `ulangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tapel_id` int(11) DEFAULT NULL,
  `siswa_id` int(11) NOT NULL,
  `kelas_id` int(11) NOT NULL,
  `guru_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `ulha_1` varchar(5) DEFAULT NULL,
  `ulha_2` varchar(5) DEFAULT NULL,
  `uts` varchar(5) DEFAULT NULL,
  `ulha_3` varchar(5) DEFAULT NULL,
  `uas` varchar(5) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ulangan`
--

INSERT INTO `ulangan` (`id`, `tapel_id`, `siswa_id`, `kelas_id`, `guru_id`, `mapel_id`, `ulha_1`, `ulha_2`, `uts`, `ulha_3`, `uas`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 1, 1, 1, '80', '85', '86', '85', '85', '2026-08-03 07:50:20', '2026-08-04 02:28:55');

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
  `role` enum('Admin','Guru','Siswa','Operator') NOT NULL,
  `no_induk` varchar(255) DEFAULT NULL,
  `id_card` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `no_induk`, `id_card`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$10$NZuPA5ZCLP6Hc4lIEIibO.0HDy/r.SHDLDwMGgKQBgkWDkCDnd1Ai', 'Admin', NULL, NULL, NULL, '2026-08-03 05:57:03', '2026-08-03 05:57:03', NULL),
(2, 'andi', 'andi@gmail.com', NULL, '$2y$10$ZCzjlVuXyYVidit0PFJNsuzV4VPIeB.jr.s76mpjP5CBcHfZqtgvO', 'Guru', NULL, '00001', NULL, '2026-08-03 07:32:56', '2026-08-03 07:32:56', NULL),
(3, 'YANTO', '081230821@siswa.com', NULL, '$2y$10$gfyLcOtcvN2/Dez.yw8Age5oS5Mk.q1QyF97OfmpT120SH0CoyxJe', 'Siswa', '081230821', NULL, NULL, '2026-08-05 03:38:16', '2026-08-05 03:40:35', NULL),
(4, 'Aditya Pratama', '1001@siswa.com', NULL, '$2y$10$NngKAeTntktxPM3fFI6XCe0vAhHtMwBpCjAshv6cx0nVo8IlMuKS2', 'Siswa', '1001', NULL, NULL, '2026-08-05 03:39:03', '2026-08-05 03:40:35', NULL),
(5, 'Annisa Rahmawati', '1002@siswa.com', NULL, '$2y$10$6sMuMSnMCWXkLtoL3oMNxeuTOLcgNxE7JqGxShmGTx/SwNJRGgxbG', 'Siswa', '1002', NULL, NULL, '2026-08-05 03:39:03', '2026-08-05 03:40:35', NULL),
(6, 'Bagus Kurniawan', '1003@siswa.com', NULL, '$2y$10$gfV3Bp4RphfN..V/1k86r./LZrI/0hn71qwzmUXClwcPK2vyIMLzm', 'Siswa', '1003', NULL, NULL, '2026-08-05 03:39:03', '2026-08-05 03:40:35', NULL),
(7, 'Dian Sastro', '1004@siswa.com', NULL, '$2y$10$76ZIBftHGMRAB5TwEfJUl.btO.VuIvsXJ2HUSUsKzRDrhFZNOlAYS', 'Siswa', '1004', NULL, NULL, '2026-08-05 03:39:03', '2026-08-05 03:40:35', NULL),
(8, 'Fajar Ramadhan', '1005@siswa.com', NULL, '$2y$10$f/vlgcOrCjQuzxkL5gFVRu96Gfkh5tq7jMO470lwW/QOerqFi.lFu', 'Siswa', '1005', NULL, NULL, '2026-08-05 03:39:03', '2026-08-05 03:40:35', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi_guru`
--
ALTER TABLE `absensi_guru`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `absensi_siswa`
--
ALTER TABLE `absensi_siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `absensi_siswa_siswa_id_tanggal_unique` (`siswa_id`,`tanggal`);

--
-- Indeks untuk tabel `absen_ekskuls`
--
ALTER TABLE `absen_ekskuls`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `absen_mengajars`
--
ALTER TABLE `absen_mengajars`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ekstrakurikulers`
--
ALTER TABLE `ekstrakurikulers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hari`
--
ALTER TABLE `hari`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `izin_siswa`
--
ALTER TABLE `izin_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jawaban_siswa_sesi_ujian_id_foreign` (`sesi_ujian_id`),
  ADD KEY `jawaban_siswa_soal_id_foreign` (`soal_id`);

--
-- Indeks untuk tabel `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `konselings`
--
ALTER TABLE `konselings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `materi_read`
--
ALTER TABLE `materi_read`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `materi_read_materi_id_siswa_id_unique` (`materi_id`,`siswa_id`),
  ADD KEY `materi_read_siswa_id_foreign` (`siswa_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `paket`
--
ALTER TABLE `paket`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `pelanggarans`
--
ALTER TABLE `pelanggarans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pilihan_jawaban_soal_id_foreign` (`soal_id`);

--
-- Indeks untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `rapot`
--
ALTER TABLE `rapot`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ruang`
--
ALTER TABLE `ruang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sekolah`
--
ALTER TABLE `sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sesi_ujian`
--
ALTER TABLE `sesi_ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sesi_ujian_ujian_id_foreign` (`ujian_id`);

--
-- Indeks untuk tabel `sikap`
--
ALTER TABLE `sikap`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `siswa_ekskuls`
--
ALTER TABLE `siswa_ekskuls`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `soal_ujian_id_foreign` (`ujian_id`);

--
-- Indeks untuk tabel `tapel`
--
ALTER TABLE `tapel`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tugas_submission`
--
ALTER TABLE `tugas_submission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tugas_submission_tugas_id_siswa_id_unique` (`tugas_id`,`siswa_id`);

--
-- Indeks untuk tabel `ujian`
--
ALTER TABLE `ujian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ulangan`
--
ALTER TABLE `ulangan`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT untuk tabel `absensi_guru`
--
ALTER TABLE `absensi_guru`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `absensi_siswa`
--
ALTER TABLE `absensi_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `absen_ekskuls`
--
ALTER TABLE `absen_ekskuls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `absen_mengajars`
--
ALTER TABLE `absen_mengajars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ekstrakurikulers`
--
ALTER TABLE `ekstrakurikulers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `hari`
--
ALTER TABLE `hari`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `izin_siswa`
--
ALTER TABLE `izin_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT untuk tabel `kehadiran`
--
ALTER TABLE `kehadiran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `konselings`
--
ALTER TABLE `konselings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `materi`
--
ALTER TABLE `materi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `materi_read`
--
ALTER TABLE `materi_read`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT untuk tabel `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `paket`
--
ALTER TABLE `paket`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pelanggarans`
--
ALTER TABLE `pelanggarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=347;

--
-- AUTO_INCREMENT untuk tabel `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `rapot`
--
ALTER TABLE `rapot`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `ruang`
--
ALTER TABLE `ruang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `sekolah`
--
ALTER TABLE `sekolah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `sesi_ujian`
--
ALTER TABLE `sesi_ujian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `sikap`
--
ALTER TABLE `sikap`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `siswa_ekskuls`
--
ALTER TABLE `siswa_ekskuls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `soal`
--
ALTER TABLE `soal`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT untuk tabel `tapel`
--
ALTER TABLE `tapel`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tugas_submission`
--
ALTER TABLE `tugas_submission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `ulangan`
--
ALTER TABLE `ulangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD CONSTRAINT `jawaban_siswa_sesi_ujian_id_foreign` FOREIGN KEY (`sesi_ujian_id`) REFERENCES `sesi_ujian` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jawaban_siswa_soal_id_foreign` FOREIGN KEY (`soal_id`) REFERENCES `soal` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `materi_read`
--
ALTER TABLE `materi_read`
  ADD CONSTRAINT `materi_read_materi_id_foreign` FOREIGN KEY (`materi_id`) REFERENCES `materi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `materi_read_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  ADD CONSTRAINT `pilihan_jawaban_soal_id_foreign` FOREIGN KEY (`soal_id`) REFERENCES `soal` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sesi_ujian`
--
ALTER TABLE `sesi_ujian`
  ADD CONSTRAINT `sesi_ujian_ujian_id_foreign` FOREIGN KEY (`ujian_id`) REFERENCES `ujian` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `soal`
--
ALTER TABLE `soal`
  ADD CONSTRAINT `soal_ujian_id_foreign` FOREIGN KEY (`ujian_id`) REFERENCES `ujian` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
