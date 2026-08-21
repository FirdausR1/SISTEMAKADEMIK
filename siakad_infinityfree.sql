-- Siakad Complete Database Export for InfinityFree
SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- --------------------------------------------------------
-- Table structure for table `absen_ekskuls`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `absen_ekskuls`;
CREATE TABLE `absen_ekskuls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ekstrakurikuler_id` bigint unsigned NOT NULL,
  `siswa_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanda_tangan` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `absen_mengajars`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `absen_mengajars`;
CREATE TABLE `absen_mengajars` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jadwal_id` int NOT NULL,
  `guru_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_keluar` time DEFAULT NULL,
  `materi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanda_tangan` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tapel_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `absensi_guru`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `absensi_guru`;
CREATE TABLE `absensi_guru` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tapel_id` int DEFAULT NULL,
  `tanggal` date NOT NULL,
  `guru_id` int NOT NULL,
  `kehadiran_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `absensi_siswa`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `absensi_siswa`;
CREATE TABLE `absensi_siswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint unsigned NOT NULL,
  `tapel_id` bigint unsigned DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `kehadiran_id` bigint unsigned NOT NULL DEFAULT '1',
  `scanned_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `status_masuk` enum('Tepat Waktu','Terlambat') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_pulang` enum('Sesuai','Cepat') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `absensi_siswa_siswa_id_tanggal_unique` (`siswa_id`,`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `ekstrakurikulers`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `ekstrakurikulers`;
CREATE TABLE `ekstrakurikulers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_ekskul` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_id` int DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hari` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `tempat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `failed_jobs`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `guru`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `guru`;
CREATE TABLE `guru` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_card` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_guru` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mapel_id` int NOT NULL,
  `kode` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jk` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_bk` tinyint(1) NOT NULL DEFAULT '0',
  `telp` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tmp_lahir` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ttd` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `hari`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `hari`;
CREATE TABLE `hari` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_hari` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30002;

-- Dumping data for table `hari`
INSERT INTO `hari` (`id`, `nama_hari`, `created_at`, `updated_at`) VALUES ('1', 'Senin', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `hari` (`id`, `nama_hari`, `created_at`, `updated_at`) VALUES ('2', 'Selasa', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `hari` (`id`, `nama_hari`, `created_at`, `updated_at`) VALUES ('3', 'Rabu', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `hari` (`id`, `nama_hari`, `created_at`, `updated_at`) VALUES ('4', 'Kamis', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `hari` (`id`, `nama_hari`, `created_at`, `updated_at`) VALUES ('5', 'Jum\'at', '2026-08-20 15:13:35', '2026-08-20 15:13:35');

-- --------------------------------------------------------
-- Table structure for table `izin_siswa`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `izin_siswa`;
CREATE TABLE `izin_siswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint unsigned NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `jenis_izin` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `jadwal`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jadwal`;
CREATE TABLE `jadwal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tapel_id` int DEFAULT NULL,
  `hari_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `guru_id` int NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruang_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `jawaban_siswa`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jawaban_siswa`;
CREATE TABLE `jawaban_siswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sesi_ujian_id` bigint unsigned NOT NULL,
  `soal_id` bigint unsigned NOT NULL,
  `pilihan_jawaban_id` bigint unsigned DEFAULT NULL,
  `jawaban_teks` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_jawaban` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `jawaban_siswa_sesi_ujian_id_foreign` (`sesi_ujian_id`),
  KEY `jawaban_siswa_soal_id_foreign` (`soal_id`),
  CONSTRAINT `jawaban_siswa_sesi_ujian_id_foreign` FOREIGN KEY (`sesi_ujian_id`) REFERENCES `sesi_ujian` (`id`) ON DELETE CASCADE,
  CONSTRAINT `jawaban_siswa_soal_id_foreign` FOREIGN KEY (`soal_id`) REFERENCES `soal` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `kehadiran`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `kehadiran`;
CREATE TABLE `kehadiran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tapel_id` int DEFAULT NULL,
  `ket` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30002;

-- Dumping data for table `kehadiran`
INSERT INTO `kehadiran` (`id`, `tapel_id`, `ket`, `color`, `created_at`, `updated_at`) VALUES ('1', NULL, 'Hadir', '3C0', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `kehadiran` (`id`, `tapel_id`, `ket`, `color`, `created_at`, `updated_at`) VALUES ('2', NULL, 'Izin', '0CF', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `kehadiran` (`id`, `tapel_id`, `ket`, `color`, `created_at`, `updated_at`) VALUES ('3', NULL, 'Bertugas Keluar', 'F90', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `kehadiran` (`id`, `tapel_id`, `ket`, `color`, `created_at`, `updated_at`) VALUES ('4', NULL, 'Sakit', 'FF0', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `kehadiran` (`id`, `tapel_id`, `ket`, `color`, `created_at`, `updated_at`) VALUES ('5', NULL, 'Terlambat', '7F0', '2026-08-20 15:13:35', '2026-08-20 15:13:35');
INSERT INTO `kehadiran` (`id`, `tapel_id`, `ket`, `color`, `created_at`, `updated_at`) VALUES ('6', NULL, 'Tanpa Keterangan', 'F00', '2026-08-20 15:13:35', '2026-08-20 15:13:35');

-- --------------------------------------------------------
-- Table structure for table `kelas`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `kelas`;
CREATE TABLE `kelas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `paket_id` int NOT NULL,
  `guru_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `konselings`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `konselings`;
CREATE TABLE `konselings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `topik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hasil_konseling` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_bk_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `mapel`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `mapel`;
CREATE TABLE `mapel` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_mapel` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `paket_id` int NOT NULL,
  `kelompok` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capaian_pembelajaran` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30002;

-- Dumping data for table `mapel`
INSERT INTO `mapel` (`id`, `nama_mapel`, `paket_id`, `kelompok`, `capaian_pembelajaran`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Bahasa Indonesia', '9', 'A', NULL, '2026-08-20 15:13:36', '2026-08-20 15:13:36', NULL);
INSERT INTO `mapel` (`id`, `nama_mapel`, `paket_id`, `kelompok`, `capaian_pembelajaran`, `created_at`, `updated_at`, `deleted_at`) VALUES ('2', 'Bahasa Inggris', '9', 'A', NULL, '2026-08-20 15:13:36', '2026-08-20 15:13:36', NULL);
INSERT INTO `mapel` (`id`, `nama_mapel`, `paket_id`, `kelompok`, `capaian_pembelajaran`, `created_at`, `updated_at`, `deleted_at`) VALUES ('3', 'Matematika', '9', 'A', NULL, '2026-08-20 15:13:36', '2026-08-20 15:13:36', NULL);
INSERT INTO `mapel` (`id`, `nama_mapel`, `paket_id`, `kelompok`, `capaian_pembelajaran`, `created_at`, `updated_at`, `deleted_at`) VALUES ('4', 'Pendidikan Agama dan Budi Pekerti', '9', 'A', NULL, '2026-08-20 15:13:36', '2026-08-20 15:13:36', NULL);
INSERT INTO `mapel` (`id`, `nama_mapel`, `paket_id`, `kelompok`, `capaian_pembelajaran`, `created_at`, `updated_at`, `deleted_at`) VALUES ('5', 'Pendidikan Pancasila dan Kewarganegaraan', '9', 'A', NULL, '2026-08-20 15:13:36', '2026-08-20 15:13:36', NULL);

-- --------------------------------------------------------
-- Table structure for table `materi`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `materi`;
CREATE TABLE `materi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_id` bigint unsigned NOT NULL,
  `kelas_id` bigint unsigned NOT NULL,
  `mapel_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `materi_read`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `materi_read`;
CREATE TABLE `materi_read` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `materi_id` bigint unsigned NOT NULL,
  `siswa_id` bigint unsigned NOT NULL,
  `read_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `materi_read_materi_id_siswa_id_unique` (`materi_id`,`siswa_id`),
  KEY `materi_read_siswa_id_foreign` (`siswa_id`),
  CONSTRAINT `materi_read_materi_id_foreign` FOREIGN KEY (`materi_id`) REFERENCES `materi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `materi_read_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `migrations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=376300;

-- Dumping data for table `migrations`
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '2014_10_12_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '2014_10_12_100000_create_password_resets_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '2019_08_19_000000_create_failed_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2020_03_12_092809_create_hari_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2020_03_12_092854_create_guru_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2020_03_12_092926_create_absensi_guru_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2020_03_12_092941_create_jadwal_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('8', '2020_03_12_092953_create_kehadiran_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('9', '2020_03_12_093010_create_kelas_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('10', '2020_03_12_093018_create_mapel_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('11', '2020_03_12_093027_create_nilai_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('12', '2020_03_12_093036_create_paket_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('13', '2020_03_12_093050_create_pengumuman_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('14', '2020_03_12_093102_create_rapot_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('15', '2020_03_12_093117_create_ruang_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('16', '2020_03_12_093130_create_siswa_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('17', '2020_03_16_102220_create_ulangan_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('18', '2020_04_07_094355_create_sikap_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('19', '2026_08_03_000000_add_capaian_pembelajaran_to_mapel_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('20', '2026_08_03_000001_create_sekolah_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('21', '2026_08_04_000000_make_p_predikat_nullable_in_rapot_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('22', '2026_08_05_000000_change_kelompok_in_mapel_table_and_make_p_deskripsi_nullable_in_rapot_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('23', '2026_08_05_010000_create_cbt_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('24', '2026_08_05_020000_add_media_and_anticheat_columns', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('25', '2026_08_05_030000_remove_wacana_header_from_questions', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('26', '2026_08_10_084405_add_tapel_id_to_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('27', '2026_08_10_084405_create_tapels_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('28', '2026_08_10_100000_add_tapel_id_to_siswa_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('29', '2026_08_10_110000_create_absensi_siswa_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('30', '2026_08_10_120000_add_ttd_to_siswa_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('31', '2026_08_10_130000_add_alamat_to_sekolah_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('32', '2026_08_10_131610_add_deleted_at_to_tapel_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('33', '2026_08_10_132422_add_time_columns_to_absensi_siswa_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('34', '2026_08_10_132700_create_izin_siswa_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('35', '2026_08_10_132755_add_status_to_izin_siswa_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('36', '2026_08_10_133300_add_dapodik_fields_to_siswa_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('37', '2026_08_10_133646_create_prestasis_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('38', '2026_08_10_134000_create_elearning_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('39', '2026_08_10_135147_create_materi_read_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('40', '2026_08_10_141403_create_absen_mengajars_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('41', '2026_08_10_160729_add_batas_jam_to_sekolahs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('42', '2026_08_11_071609_add_background_login_to_sekolah_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('43', '2026_08_11_072519_add_link_to_tugas_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('44', '2026_08_11_074842_create_ekstrakurikulers_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('45', '2026_08_11_074852_create_siswa_ekskuls_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('46', '2026_08_11_083625_add_ttd_to_guru_and_sekolah_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('47', '2026_08_11_092739_add_tipe_ttd_rapor_to_sekolah_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('48', '2026_08_11_093601_add_is_bk_to_guru_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('49', '2026_08_11_093613_add_jadwal_to_ekstrakurikulers_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('50', '2026_08_11_093623_create_absen_ekskuls_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('51', '2026_08_11_093634_create_pelanggarans_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('52', '2026_08_11_093636_create_konselings_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('53', '2026_08_11_103128_add_kategori_and_status_to_pelanggarans_table', '1');

-- --------------------------------------------------------
-- Table structure for table `nilai`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `nilai`;
CREATE TABLE `nilai` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guru_id` int NOT NULL,
  `kkm` int NOT NULL DEFAULT '70',
  `deskripsi_a` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi_b` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi_c` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi_d` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `paket`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `paket`;
CREATE TABLE `paket` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ket` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30002;

-- Dumping data for table `paket`
INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES ('1', 'Bisnis kontruksi dan Properti', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES ('2', 'Desain Permodelan dan Informasi Bangunan', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES ('3', 'Elektronika Industri', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES ('4', 'Otomasi Industri', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES ('5', 'Teknik Pemesinan', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES ('6', 'Teknik dan Bisnis Sepeda Motor', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES ('7', 'Rekayasa Perangkat Lunak', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `paket` (`id`, `ket`, `created_at`, `updated_at`) VALUES ('8', 'Teknik Pengelasan', '2026-08-20 15:13:36', '2026-08-20 15:13:36');

-- --------------------------------------------------------
-- Table structure for table `password_resets`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `pelanggarans`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pelanggarans`;
CREATE TABLE `pelanggarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pelanggaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Ringan','Sedang','Berat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ringan',
  `poin` int NOT NULL,
  `tindak_lanjut` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_penyelesaian` enum('Belum Selesai','Selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Selesai',
  `dilaporkan_oleh` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `pengumuman`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pengumuman`;
CREATE TABLE `pengumuman` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `opsi` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30002;

-- Dumping data for table `pengumuman`
INSERT INTO `pengumuman` (`id`, `opsi`, `isi`, `created_at`, `updated_at`) VALUES ('1', 'pengumuman', 'pengumuman', '2026-08-20 15:13:35', '2026-08-20 15:13:35');

-- --------------------------------------------------------
-- Table structure for table `pilihan_jawaban`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pilihan_jawaban`;
CREATE TABLE `pilihan_jawaban` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `soal_id` bigint unsigned NOT NULL,
  `kode` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teks` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `pilihan_jawaban_soal_id_foreign` (`soal_id`),
  CONSTRAINT `pilihan_jawaban_soal_id_foreign` FOREIGN KEY (`soal_id`) REFERENCES `soal` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `prestasi`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `prestasi`;
CREATE TABLE `prestasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` bigint unsigned NOT NULL,
  `nama_prestasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('Sekolah','Kabupaten','Provinsi','Nasional','Internasional') COLLATE utf8mb4_unicode_ci NOT NULL,
  `juara` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `penyelenggara` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_sertifikat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `rapot`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `rapot`;
CREATE TABLE `rapot` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tapel_id` int DEFAULT NULL,
  `siswa_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `guru_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `p_nilai` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `p_predikat` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `p_deskripsi` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `k_nilai` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `k_predikat` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `k_deskripsi` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `ruang`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `ruang`;
CREATE TABLE `ruang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_ruang` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30002;

-- Dumping data for table `ruang`
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('1', 'Ruang 01', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('2', 'Ruang 02', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('3', 'Ruang 03', '2026-08-20 15:13:36', '2026-08-20 15:13:36');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('4', 'Ruang 04', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('5', 'Ruang 05', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('6', 'Ruang 06', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('7', 'Ruang 07', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('8', 'Ruang 08', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('9', 'Ruang 09', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('10', 'Ruang 10', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('11', 'Ruang 11', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('12', 'Ruang 12', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('13', 'Ruang 13', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('14', 'Ruang 14', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('15', 'Ruang 15', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('16', 'Ruang 16', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('17', 'Ruang 17', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('18', 'Ruang 18', '2026-08-20 15:13:37', '2026-08-20 15:13:37');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('19', 'Ruang 19', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('20', 'Ruang 20', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('21', 'Ruang 21', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('22', 'Ruang 22', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('23', 'Ruang 23', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('24', 'Ruang 24', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('25', 'Ruang 25', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('26', 'Ruang 26', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('27', 'Ruang 27', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('28', 'Ruang 28', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('29', 'Ruang 29', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('30', 'Ruang 30', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('31', 'Ruang 31', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('32', 'Ruang 32', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('33', 'Ruang 33', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('34', 'Ruang 34', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('35', 'Ruang 35', '2026-08-20 15:13:38', '2026-08-20 15:13:38');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('36', 'Ruang 36', '2026-08-20 15:13:39', '2026-08-20 15:13:39');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('37', 'Ruang 37', '2026-08-20 15:13:39', '2026-08-20 15:13:39');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('38', 'Ruang 38', '2026-08-20 15:13:39', '2026-08-20 15:13:39');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('39', 'Ruang 39', '2026-08-20 15:13:39', '2026-08-20 15:13:39');
INSERT INTO `ruang` (`id`, `nama_ruang`, `created_at`, `updated_at`) VALUES ('40', 'Ruang 40', '2026-08-20 15:13:39', '2026-08-20 15:13:39');

-- --------------------------------------------------------
-- Table structure for table `sekolah`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sekolah`;
CREATE TABLE `sekolah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_sekolah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kepala_sekolah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ttd` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_ttd_rapor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'qr',
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `npsn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `batas_jam_masuk` time NOT NULL DEFAULT '07:00:00',
  `batas_jam_pulang` time NOT NULL DEFAULT '16:00:00',
  `background_login` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `sesi_ujian`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sesi_ujian`;
CREATE TABLE `sesi_ujian` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ujian_id` bigint unsigned NOT NULL,
  `siswa_id` int NOT NULL,
  `waktu_mulai` datetime NOT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `status` enum('sedang','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sedang',
  `jumlah_pelanggaran` int NOT NULL DEFAULT '0',
  `total_nilai` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_terkunci` tinyint(1) NOT NULL DEFAULT '0',
  `soal_terakhir` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `sesi_ujian_ujian_id_foreign` (`ujian_id`),
  CONSTRAINT `sesi_ujian_ujian_id_foreign` FOREIGN KEY (`ujian_id`) REFERENCES `ujian` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `sikap`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sikap`;
CREATE TABLE `sikap` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tapel_id` int DEFAULT NULL,
  `siswa_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `guru_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `sikap_1` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sikap_2` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sikap_3` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `siswa`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `siswa`;
CREATE TABLE `siswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_induk` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nis` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nisn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_siswa` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jk` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `telp` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tmp_lahir` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `agama` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ttd` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelas_id` int NOT NULL,
  `tapel_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ayah` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ibu` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan_ayah` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan_ibu` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telp_ortu` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `siswa_ekskuls`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `siswa_ekskuls`;
CREATE TABLE `siswa_ekskuls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `siswa_id` int NOT NULL,
  `ekstrakurikuler_id` int NOT NULL,
  `tapel_id` int NOT NULL,
  `predikat` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `soal`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `soal`;
CREATE TABLE `soal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ujian_id` bigint unsigned NOT NULL,
  `nomor_urut` int NOT NULL DEFAULT '1',
  `tipe` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pertanyaan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `audio` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bobot` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pembahasan` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  KEY `soal_ujian_id_foreign` (`ujian_id`),
  CONSTRAINT `soal_ujian_id_foreign` FOREIGN KEY (`ujian_id`) REFERENCES `ujian` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `tapel`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tapel`;
CREATE TABLE `tapel` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun_pelajaran` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` enum('Ganjil','Genap') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `tugas`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tugas`;
CREATE TABLE `tugas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due_date` datetime NOT NULL,
  `guru_id` bigint unsigned NOT NULL,
  `kelas_id` bigint unsigned NOT NULL,
  `mapel_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `tugas_submission`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tugas_submission`;
CREATE TABLE `tugas_submission` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tugas_id` bigint unsigned NOT NULL,
  `siswa_id` bigint unsigned NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan_siswa` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai` int DEFAULT NULL,
  `catatan_guru` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `tugas_submission_tugas_id_siswa_id_unique` (`tugas_id`,`siswa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `ujian`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `ujian`;
CREATE TABLE `ujian` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mapel_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `guru_id` int NOT NULL,
  `tipe` enum('pg','isian','penugasan','campuran') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'campuran',
  `acak_soal` tinyint(1) NOT NULL DEFAULT '0',
  `durasi` int DEFAULT NULL,
  `tanggal_mulai` datetime DEFAULT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `instruksi` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `acak_opsi` tinyint(1) NOT NULL DEFAULT '0',
  `tampil_nilai` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `ulangan`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `ulangan`;
CREATE TABLE `ulangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tapel_id` int DEFAULT NULL,
  `siswa_id` int NOT NULL,
  `kelas_id` int NOT NULL,
  `guru_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `ulha_1` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ulha_2` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uts` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ulha_3` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uas` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Admin','Guru','Siswa','Operator') COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_induk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_card` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) /*T![clustered_index] CLUSTERED */,
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=30002;

-- Dumping data for table `users`
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `no_induk`, `id_card`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES ('1', 'Admin', 'admin@gmail.com', NULL, '$2y$10$mgjDQwMxDBGVX3pAv/50KufbqQZ1fMnw8orQtP2jhEjz8K8Gr5TNO', 'Admin', NULL, NULL, NULL, '2026-08-20 15:13:39', '2026-08-20 15:13:39', NULL);

SET FOREIGN_KEY_CHECKS=1;
