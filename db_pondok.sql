-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 02 Des 2026 pada 21.17
-- Versi server: 10.11.10-MariaDB-log
-- Versi PHP: 8.2.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_pondok`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `santri_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `sesi` enum('Subuh','Sekolah Pagi','Diniyah Sore','Ngaji Malam') DEFAULT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpa') DEFAULT 'Hadir'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `asatid`
--

CREATE TABLE `asatid` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT 'Laki-laki',
  `lembaga` varchar(20) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT 'Guru',
  `tugas` varchar(100) DEFAULT '',
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `username` varchar(50) DEFAULT '',
  `password` varchar(100) DEFAULT '',
  `foto` varchar(255) DEFAULT '',
  `status_kepegawaian` varchar(20) DEFAULT 'Induk'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `asatid`
--

INSERT INTO `asatid` (`id`, `nama`, `jenis_kelamin`, `lembaga`, `jabatan`, `tugas`, `no_hp`, `alamat`, `status`, `created_at`, `username`, `password`, `foto`, `status_kepegawaian`) VALUES
(1, 'Ky. ABD RAHMAT,S.Pd.I', 'Laki-laki', '1313351324', 'Guru', '', '085236555607', '', 'Aktif', '2026-12-01 08:04:35', 'yayasan', 'kosim123', '', 'Induk'),
(2, 'siti alfiyah', 'Perempuan', '1313351324', 'Guru', '', '', '', 'Aktif', '2026-12-01 08:04:52', 'siti_alfiyah', '123456', '', 'Induk'),
(3, 'moh aqil azizi', 'Laki-laki', '70036407', 'Kepala', 'Kepala Madrasah Tsanawiyah KUNFAYAKUN', '', '', 'Aktif', '2026-12-01 08:05:13', 'aqil', '123456', '', 'Induk'),
(4, 'Nur Azizah', 'Perempuan', '1313351324', 'Bendahara', 'Bendahara Madrasah Aliyah KUNFAYAKUN', '', '', 'Aktif', '2026-12-01 08:09:16', 'nur_azizah', '', '', 'Induk'),
(5, 'abd rahmat', 'Laki-laki', '1313351324', 'Kepala', 'Kepala Madrasah Aliyah KUNFAYAKUN', '', '', 'Aktif', '2026-12-01 08:09:49', 'abd_rahmat', '12345678', 'uploads/asatid/guru_1796202299_abd_rahmat.jpg', 'Induk'),
(6, 'ali', 'Laki-laki', '1313351324', 'Admin', 'Operator Madrasah Aliyah KUNFAYAKUN', '', '', 'Aktif', '2026-12-01 08:10:12', 'ali', '123456', '', 'Induk'),
(7, 'sriwijayanti', 'Perempuan', '70036407', 'Guru', '', '', '', 'Aktif', '2026-12-01 09:16:12', 'sriwijayanti', '123456', '', 'Induk'),
(8, 'abdul mufid', 'Laki-laki', '70036407', 'Guru', '', '', '', 'Aktif', '2026-12-02 03:56:29', 'abdul_mufid', '123456', '', 'Induk'),
(9, 'iqbaliya masruro', 'Perempuan', '70036407', 'Guru', '', '', '', 'Aktif', '2026-12-02 03:57:01', 'iqbaliya_masruro', '123456', '', 'Induk'),
(10, 'khoridatul husnia', 'Perempuan', '1313351324', 'Guru', '', '', '', 'Aktif', '2026-12-02 03:57:31', 'khoridatul_husnia', '123456', '', 'Induk'),
(11, 'MOH IMAM BUKHORI', 'Laki-laki', '1313351324', 'Guru', '', '', '', 'Aktif', '2026-12-02 05:08:59', 'moh_imam_bukhori', '123456', '', 'Induk'),
(12, 'TANZILATUL QODRIYAH', 'Laki-laki', '1313351324', 'Guru', '', '', '', 'Aktif', '2026-12-02 05:09:21', 'tanzilatul_qodriyah', '123456', '', 'Induk'),
(13, 'MUAWANAH', 'Perempuan', '70036407', 'Guru', '', '', '', 'Aktif', '2026-12-02 05:10:16', 'muawanah', '123456', '', 'Induk'),
(14, 'ilil', 'Perempuan', '111', 'Guru', '', '', '', 'Aktif', '2026-12-02 05:20:46', 'ilil', '123456', '', 'Induk');

-- --------------------------------------------------------

--
-- Struktur dari tabel `asatid_jabatan`
--

CREATE TABLE `asatid_jabatan` (
  `id` int(11) NOT NULL,
  `asatid_id` int(11) DEFAULT NULL,
  `lembaga` varchar(20) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `tugas` varchar(100) DEFAULT '',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `asatid_jabatan`
--

INSERT INTO `asatid_jabatan` (`id`, `asatid_id`, `lembaga`, `jabatan`, `tugas`, `created_at`) VALUES
(1, 1, '70036407', 'Admin', 'Operator Madrasah Tsanawiyah KUNFAYAKUN', '2026-12-01 08:20:46'),
(2, 2, '70036407', 'Bendahara', 'Bendahara Madrasah Tsanawiyah KUNFAYAKUN', '2026-12-01 08:20:46'),
(3, 3, '70036407', 'Kepala', 'Kepala Madrasah Tsanawiyah KUNFAYAKUN', '2026-12-01 08:20:46'),
(4, 4, 'MA', 'Bendahara', 'Bendahara Madrasah Aliyah KUNFAYAKUN', '2026-12-01 08:20:46'),
(5, 5, 'MA', 'Kepala', 'Kepala Madrasah Aliyah KUNFAYAKUN', '2026-12-01 08:20:46'),
(6, 6, 'MA', 'Admin', 'Operator Madrasah Aliyah KUNFAYAKUN', '2026-12-01 08:20:46'),
(7, 7, 'Belum Ditentukan', 'Guru', '', '2026-12-01 09:16:12'),
(11, 9, '70036407', 'Guru', '', '2026-12-02 03:57:56'),
(13, 12, 'Belum Ditentukan', 'Guru', '', '2026-12-02 05:09:21'),
(16, 8, '70036407', 'Guru', '', '2026-12-02 07:36:22'),
(17, 6, '70036407', 'Guru', '', '2026-12-02 07:36:39'),
(19, 4, '70036407', 'Guru', '', '2026-12-02 07:37:50'),
(20, 13, '70036407', 'Guru', '', '2026-12-02 07:38:07'),
(21, 14, '111', 'Guru', '', '2026-12-02 09:05:39'),
(22, 10, '1313351324', 'Guru', '', '2026-12-02 09:05:56'),
(23, 1, '1313351324', 'Guru', '', '2026-12-02 09:06:21'),
(24, 2, '70036407', 'Guru', '', '2026-12-02 09:06:56'),
(25, 2, '1313351324', 'Guru', '', '2026-12-02 09:07:12'),
(26, 7, '70036407', 'Guru', '', '2026-12-02 09:07:29'),
(27, 12, '1313351324', 'Guru', '', '2026-12-02 09:07:47'),
(28, 11, '1313351324', 'Guru', '', '2026-12-02 09:27:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `asatid_keluarga`
--

CREATE TABLE `asatid_keluarga` (
  `id` int(11) NOT NULL,
  `asatid_id` int(11) DEFAULT NULL,
  `hubungan` enum('Istri','Suami','Anak','Ayah','Ibu','Saudara') DEFAULT 'Istri',
  `nama` varchar(150) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `pendidikan` varchar(100) DEFAULT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `asatid_pendidikan`
--

CREATE TABLE `asatid_pendidikan` (
  `id` int(11) NOT NULL,
  `asatid_id` int(11) DEFAULT NULL,
  `jenjang` varchar(50) DEFAULT NULL,
  `nama_sekolah` varchar(150) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `tahun_masuk` int(11) DEFAULT NULL,
  `tahun_lulus` int(11) DEFAULT NULL,
  `ijazah` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `asatid_pendidikan`
--

INSERT INTO `asatid_pendidikan` (`id`, `asatid_id`, `jenjang`, `nama_sekolah`, `jurusan`, `tahun_masuk`, `tahun_lulus`, `ijazah`) VALUES
(1, 1, 'SD / MI', 'sdn percobaan 1', '', 2005, 2026, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `asatid_profil`
--

CREATE TABLE `asatid_profil` (
  `asatid_id` int(11) NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT 'Laki-laki',
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status_pernikahan` enum('Belum Menikah','Menikah','Duda','Janda') DEFAULT 'Belum Menikah',
  `foto` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `asatid_profil`
--

INSERT INTO `asatid_profil` (`asatid_id`, `nik`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `no_hp`, `email`, `status_pernikahan`, `foto`, `updated_at`) VALUES
(1, '3513232001930003', 'PROBOLINGGO', '2018-02-08', 'Laki-laki', '', '085236555607', '', 'Menikah', NULL, '2026-12-02 09:37:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kamar`
--

CREATE TABLE `kamar` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `gedung` varchar(50) DEFAULT NULL,
  `kapasitas` int(11) DEFAULT NULL,
  `terisi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kamar`
--

INSERT INTO `kamar` (`id`, `nama`, `gedung`, `kapasitas`, `terisi`) VALUES
(1, 'Kamar 1', 'Asrama A', 10, 0),
(2, 'Kamar 2', 'Asrama A', 10, 0),
(3, 'Kamar 5', 'Asrama B', 12, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keuangan`
--

CREATE TABLE `keuangan` (
  `id` int(11) NOT NULL,
  `santri_id` int(11) DEFAULT NULL,
  `jenis` varchar(100) DEFAULT NULL,
  `nominal` int(11) DEFAULT NULL,
  `status` enum('Lunas','Belum','Menunggak') DEFAULT 'Belum',
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `lembaga`
--

CREATE TABLE `lembaga` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jenis` enum('Formal','NonFormal','Ekstra') DEFAULT NULL,
  `aktif` tinyint(4) DEFAULT 1,
  `jenjang` varchar(50) DEFAULT '',
  `kepala` varchar(100) DEFAULT '',
  `alamat` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Aktif',
  `kepala_id` int(11) DEFAULT 0,
  `operator_id` int(11) DEFAULT 0,
  `bendahara_id` int(11) DEFAULT 0,
  `ppdb_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `bendahara` varchar(100) DEFAULT NULL,
  `admin_lembaga` varchar(100) DEFAULT NULL,
  `ketua` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lembaga`
--

INSERT INTO `lembaga` (`id`, `kode`, `nama`, `jenis`, `aktif`, `jenjang`, `kepala`, `alamat`, `status`, `kepala_id`, `operator_id`, `bendahara_id`, `ppdb_aktif`, `bendahara`, `admin_lembaga`, `ketua`) VALUES
(13, '70036407', 'Madrasah Tsanawiyah KUNFAYAKUN', NULL, 1, 'MTs', 'moh aqil azizi', 'Jl. Raya Lumbang Ds. Purut', 'Aktif', 3, 1, 2, 1, 'siti alfiyah', 'mohammad kosim', NULL),
(14, '1313351324', 'Madrasah Aliyah KUNFAYAKUN', NULL, 1, 'MA', 'abd rahmat', '', 'Aktif', 5, 6, 4, 1, 'Nur Azizah', 'ali', NULL),
(15, '3213123', 'Madrasah Ula', NULL, 1, 'ULA', 'sriwijayanti', NULL, 'Aktif', 0, 0, 0, 1, 'siti alfiyah', 'moh aqil azizi', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `aksi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai`
--

CREATE TABLE `nilai` (
  `id` int(11) NOT NULL,
  `santri_id` int(11) DEFAULT NULL,
  `lembaga_kode` varchar(20) DEFAULT NULL,
  `mapel` varchar(100) DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL,
  `semester` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `orang_tua_santri`
--

CREATE TABLE `orang_tua_santri` (
  `id` int(11) NOT NULL,
  `orang_tua_id` int(11) DEFAULT NULL,
  `santri_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggaran`
--

CREATE TABLE `pelanggaran` (
  `id` int(11) NOT NULL,
  `santri_id` int(11) DEFAULT NULL,
  `jenis` varchar(100) DEFAULT NULL,
  `poin` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ppdb_panitia`
--

CREATE TABLE `ppdb_panitia` (
  `id` int(11) NOT NULL,
  `periode_id` int(11) DEFAULT NULL,
  `asatid_id` int(11) DEFAULT NULL,
  `peran` varchar(30) DEFAULT 'Anggota',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ppdb_panitia`
--

INSERT INTO `ppdb_panitia` (`id`, `periode_id`, `asatid_id`, `peran`, `created_at`) VALUES
(7, 3, 5, 'Ketua', '2026-12-02 07:32:26'),
(8, 3, 6, 'Sekretaris', '2026-12-02 07:32:26'),
(9, 3, 4, 'Bendahara', '2026-12-02 07:32:26'),
(10, 4, 3, 'Ketua', '2026-12-02 07:39:22'),
(11, 4, 1, 'Sekretaris', '2026-12-02 07:39:22'),
(12, 4, 2, 'Bendahara', '2026-12-02 07:39:22'),
(13, 4, 4, 'Verifikator', '2026-12-02 07:39:22'),
(14, 4, 8, 'Anggota', '2026-12-02 07:39:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ppdb_periode`
--

CREATE TABLE `ppdb_periode` (
  `id` int(11) NOT NULL,
  `lembaga` varchar(20) DEFAULT NULL,
  `tahun_ajaran` varchar(20) DEFAULT NULL,
  `gelombang` varchar(20) DEFAULT 'Gelombang 1',
  `tgl_buka` date DEFAULT NULL,
  `tgl_tutup` date DEFAULT NULL,
  `kuota` int(11) DEFAULT 0,
  `status` varchar(20) DEFAULT 'Dibuka',
  `dibuka_oleh` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `biaya` int(11) DEFAULT 0,
  `syarat` text DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `kontak` varchar(50) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ppdb_periode`
--

INSERT INTO `ppdb_periode` (`id`, `lembaga`, `tahun_ajaran`, `gelombang`, `tgl_buka`, `tgl_tutup`, `kuota`, `status`, `dibuka_oleh`, `created_at`, `biaya`, `syarat`, `keterangan`, `kontak`) VALUES
(3, 'MA', '2026/2027', 'Gelombang 1', '2026-12-02', '2027-01-29', 50, 'Dibuka', 'ali', '2026-12-02 07:32:26', 0, '', '', ''),
(4, '70036407', '2026/2027', 'Gelombang 1', '2026-12-02', '2027-01-27', 50, 'Dibuka', 'mohammad_kosim', '2026-12-02 07:39:22', 0, '', '', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `santri`
--

CREATE TABLE `santri` (
  `id` int(11) NOT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `ttl` varchar(100) DEFAULT NULL,
  `jk` enum('L','P') DEFAULT 'L',
  `ayah` varchar(100) DEFAULT NULL,
  `ibu` varchar(100) DEFAULT NULL,
  `hp_wali` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status_tinggal` enum('Mukim','Kalong') DEFAULT 'Mukim',
  `kamar` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('Pendaftar Baru','Menunggu Penempatan','Sebagian Ditempatkan','Santri Aktif','Ditolak','Boyong','Lulus') DEFAULT 'Pendaftar Baru',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `lembaga` varchar(20) DEFAULT 'Belum Ditentukan',
  `kelas` varchar(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `santri`
--

INSERT INTO `santri` (`id`, `nis`, `nama`, `nik`, `ttl`, `jk`, `ayah`, `ibu`, `hp_wali`, `alamat`, `status_tinggal`, `kamar`, `foto`, `status`, `created_at`, `lembaga`, `kelas`) VALUES
(1, 'KF-2026-420', 'tes', '1245', NULL, 'L', 'tes ayah', 'tes ibu', '08975347', 'purut', 'Mukim', NULL, NULL, 'Menunggu Penempatan', '2026-12-01 06:49:17', 'Belum Ditentukan', ''),
(2, 'KF-2026-291', 'tes siswa mts', '8934', NULL, 'L', 'mts ayah', 'mts ibu', '088995845858394', '', 'Mukim', NULL, NULL, 'Menunggu Penempatan', '2026-12-02 03:45:33', 'Belum Ditentukan', ''),
(3, 'KF-2026-683', 'tes siswa mts2', '89767468238', NULL, 'L', 'tes ayah 2', 'tes ibu 2', '978268819', '', 'Mukim', NULL, NULL, 'Menunggu Penempatan', '2026-12-02 03:46:18', 'Belum Ditentukan', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `santri_lembaga`
--

CREATE TABLE `santri_lembaga` (
  `id` int(11) NOT NULL,
  `santri_id` int(11) DEFAULT NULL,
  `lembaga_kode` varchar(20) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `jenjang` varchar(50) DEFAULT NULL,
  `wali_kelas` varchar(100) DEFAULT NULL,
  `tahun_ajaran` varchar(20) DEFAULT '2026/2027',
  `status` enum('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
  `alasan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `santri_lembaga`
--

INSERT INTO `santri_lembaga` (`id`, `santri_id`, `lembaga_kode`, `kelas`, `jenjang`, `wali_kelas`, `tahun_ajaran`, `status`, `alasan`) VALUES
(1, 1, 'MTs', 'Kelas 7A', NULL, NULL, '2026/2027', 'Diterima', NULL),
(2, 1, 'WUSTHA', 'Kelas 7A', NULL, NULL, '2026/2027', 'Diterima', NULL),
(3, 1, 'EKSTRA', 'Kelas 7A', NULL, NULL, '2026/2027', 'Diterima', NULL),
(4, 2, 'MTs', 'Kelas 7A', NULL, NULL, '2026/2027', 'Diterima', NULL),
(5, 2, 'ULA', 'Kelas 7A', NULL, NULL, '2026/2027', 'Diterima', NULL),
(6, 2, 'WUSTHA', 'Kelas 7A', NULL, NULL, '2026/2027', 'Diterima', NULL),
(7, 3, 'MTs', 'Kelas 7A', NULL, NULL, '2026/2027', 'Diterima', NULL),
(8, 3, 'WUSTHA', 'Kelas 7A', NULL, NULL, '2026/2027', 'Diterima', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tahfidz`
--

CREATE TABLE `tahfidz` (
  `id` int(11) NOT NULL,
  `santri_id` int(11) DEFAULT NULL,
  `surat` varchar(100) DEFAULT NULL,
  `juz` int(11) DEFAULT NULL,
  `ayat` varchar(50) DEFAULT NULL,
  `predikat` varchar(50) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'yayasan',
  `lembaga` varchar(20) DEFAULT 'YAYASAN',
  `lembaga_kode` varchar(20) DEFAULT NULL,
  `aktif` tinyint(4) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`, `lembaga`, `lembaga_kode`, `aktif`, `created_at`) VALUES
(1, 'yayasan', '$2y$10$luEh5Ckt3s9diukYMjdWsuWbqZmI9AB2pvQYAHfHbhSCqsE9Gs1ge', 'Ky. ABD RAHMAT,S.Pd.I', 'yayasan', 'YAYASAN', NULL, 1, '2026-12-01 06:42:36'),
(2, 'adminpondok', 'admin123', 'Admin Pondok', 'adminpondok', 'YAYASAN', NULL, 1, '2026-12-01 06:42:36'),
(3, 'admin_mi', 'mi123', 'Admin MI', 'admin_lembaga', 'YAYASAN', 'MI', 1, '2026-12-01 06:42:36'),
(4, 'admin_mts', 'mts123', 'Admin MTs', 'admin_lembaga', 'YAYASAN', 'MTs', 1, '2026-12-01 06:42:36'),
(5, 'admin_ma', 'ma123', 'Admin MA', 'admin_lembaga', 'YAYASAN', 'MA', 1, '2026-12-01 06:42:36'),
(6, 'kepala_mts', 'kepala123', 'Kepala MTs', 'kepala_lembaga', 'YAYASAN', 'MTs', 1, '2026-12-01 06:42:36'),
(7, 'santri001', 'santri123', 'Ahmad Santri', 'siswa', 'YAYASAN', NULL, 1, '2026-12-01 06:42:36'),
(8, 'wali001', 'wali123', 'Bapak Ahmad - Wali Santri', 'orang_tua', 'YAYASAN', NULL, 1, '2026-12-01 06:42:36'),
(11, 'mohammad_kosim', '$2y$10$f62VpeDAsj2fntG8Q/Frcu43AftsXeY.46fbR9sU7JYTXp6xX0i2.', 'mohammad kosim', 'admin_mts', '70036407', NULL, 1, '2026-12-01 08:22:49'),
(12, 'siti_alfiyah', '$2y$10$564NZynMIAc6JLlyfokbOerm.AWJW1iCT29mZYuzh8PsO6L0P5Ju2', 'siti alfiyah', 'bendahara_mts', '70036407', NULL, 1, '2026-12-01 08:33:16'),
(13, 'mohammad_aqil_azizi', '$2y$10$zT/k49Jd5RNpsFTcEc4xaOPpcMR6FPFNqyuvfumN9uN20F6XQ7paO', 'mohammad aqil azizi', 'admin_mts', '70036407', NULL, 1, '2026-12-01 08:33:16'),
(14, 'nur_azizah', '$2y$10$6Nz6uatWOlBSNkY.ILfRquu7vv1N0H78JKaQbSnY6us50US/SRQLa', 'Nur Azizah', 'admin_ma', 'MA', NULL, 1, '2026-12-01 08:33:16'),
(15, 'abd_rahmat', '$2y$10$4gPp9gtZRNzIsmk0cGLXGOTB0KES9olkl.Wb.39L3DsTQVNKNq8KS', 'abd rahmat', 'admin_ma', 'MA', NULL, 1, '2026-12-01 08:33:16'),
(16, 'ali', '$2y$10$9B2AZou/b1kD0uxhR2u9NOy9tnznTpRsPSZx9iVYKgIU9pNyMay1C', 'ali', 'admin_ma', 'MA', NULL, 1, '2026-12-01 08:33:16'),
(17, 'sriwijayanti', '$2y$10$vj7RoJi92SvrCW/.Whi37uYt96TW/zrm2z2zlav7PAwkcqDy.KQnS', 'sriwijayanti', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-01 09:16:12'),
(18, 'abdul_mufid', '$2y$10$i9rpto/vp7fWzWyC9NTLQ.NU.SGXmacGLo1PoBQr.D/oJtKzZ8uxS', 'abdul mufid', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-02 03:56:29'),
(19, 'iqbaliya_masruro', '$2y$10$/b7.vRLQRJnnZDcDcE0D5eGAnYLjST8PqdRALv05/wr/u02OJjTqa', 'iqbaliya masruro', 'guru', '70036407', NULL, 1, '2026-12-02 03:57:01'),
(20, 'khoridatul_husnia', '$2y$10$rOkMm15dZhb.mfJNaf3JMeqq9U3h6cQC8QUrbLglA3iEWQG2apGhy', 'khoridatul husnia', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-02 03:57:31'),
(21, 'moh_imam_bukhori', '$2y$10$SR3nqjNOEoRyeGiTQknmPe5yjJi3.IhTWAR4rQkHOMc9M9UFNzwri', 'MOH IMAM BUKHORI', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-02 05:09:00'),
(22, 'tanzilatul_qodriyah', '$2y$10$RUNq9d.BU7//./hbebLTRObVSDVVJhg2RBX9nf/yVGQvjMphLeJKC', 'TANZILATUL QODRIYAH', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-02 05:09:21'),
(23, 'muawanah', '$2y$10$V9OSf7AbgPGyWwXJ6q8WDui7DNE0tfW5AjiYi02HhzKRJcCo3tHN6', 'MUAWANAH', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-02 05:10:16'),
(24, 'ilil', '$2y$10$rNZ24mw784MxiBV28YRqhedDXNtzm9pFyDqxXtU9PgqztZ3l7YTFm', 'ilil', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-02 05:20:46'),
(25, 'moh_aqil_azizi', '$2y$10$mehP0Wx30BKe4Yco.f8lsuWELTQVzpACGqKlxEfq5Ee8pBRN.Rm5m', 'moh aqil azizi', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-02 10:33:59'),
(26, 'aqil', '$2y$10$t18Dya03tX5m8gAR/lxV1.rM5yvTpivuqiYPmFpzBJ7jzSo6RiIlG', 'moh aqil azizi', 'admin_mts', 'Belum Ditentukan', NULL, 1, '2026-12-02 11:13:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_lembaga`
--

CREATE TABLE `user_lembaga` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lembaga` varchar(50) NOT NULL,
  `is_utama` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user_lembaga`
--

INSERT INTO `user_lembaga` (`id`, `user_id`, `lembaga`, `is_utama`) VALUES
(1, 1, 'YAYASAN', 1),
(2, 2, 'YAYASAN', 1),
(3, 3, 'YAYASAN', 1),
(4, 4, 'YAYASAN', 1),
(5, 5, 'YAYASAN', 1),
(6, 6, 'YAYASAN', 1),
(7, 7, 'YAYASAN', 1),
(8, 8, 'YAYASAN', 1),
(9, 11, '70036407', 1),
(10, 12, '70036407', 1),
(11, 13, '70036407', 1),
(12, 14, 'MA', 1),
(13, 15, 'MA', 1),
(14, 16, 'MA', 1),
(15, 17, 'Belum Ditentukan', 1),
(16, 18, 'Belum Ditentukan', 1),
(17, 19, '70036407', 1),
(18, 20, 'Belum Ditentukan', 1),
(19, 21, 'Belum Ditentukan', 1),
(20, 22, 'Belum Ditentukan', 1),
(21, 23, 'Belum Ditentukan', 1),
(22, 24, 'Belum Ditentukan', 1);

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `asatid`
--
ALTER TABLE `asatid`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `asatid_jabatan`
--
ALTER TABLE `asatid_jabatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `asatid_keluarga`
--
ALTER TABLE `asatid_keluarga`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `asatid_pendidikan`
--
ALTER TABLE `asatid_pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `asatid_profil`
--
ALTER TABLE `asatid_profil`
  ADD PRIMARY KEY (`asatid_id`);

--
-- Indeks untuk tabel `kamar`
--
ALTER TABLE `kamar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `keuangan`
--
ALTER TABLE `keuangan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lembaga`
--
ALTER TABLE `lembaga`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orang_tua_santri`
--
ALTER TABLE `orang_tua_santri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pelanggaran`
--
ALTER TABLE `pelanggaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ppdb_panitia`
--
ALTER TABLE `ppdb_panitia`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ppdb_periode`
--
ALTER TABLE `ppdb_periode`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `santri`
--
ALTER TABLE `santri`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`);

--
-- Indeks untuk tabel `santri_lembaga`
--
ALTER TABLE `santri_lembaga`
  ADD PRIMARY KEY (`id`),
  ADD KEY `santri_id` (`santri_id`);

--
-- Indeks untuk tabel `tahfidz`
--
ALTER TABLE `tahfidz`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `user_lembaga`
--
ALTER TABLE `user_lembaga`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`lembaga`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `asatid`
--
ALTER TABLE `asatid`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `asatid_jabatan`
--
ALTER TABLE `asatid_jabatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `asatid_keluarga`
--
ALTER TABLE `asatid_keluarga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `asatid_pendidikan`
--
ALTER TABLE `asatid_pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kamar`
--
ALTER TABLE `kamar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `keuangan`
--
ALTER TABLE `keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `lembaga`
--
ALTER TABLE `lembaga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `orang_tua_santri`
--
ALTER TABLE `orang_tua_santri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pelanggaran`
--
ALTER TABLE `pelanggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `ppdb_panitia`
--
ALTER TABLE `ppdb_panitia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `ppdb_periode`
--
ALTER TABLE `ppdb_periode`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `santri`
--
ALTER TABLE `santri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `santri_lembaga`
--
ALTER TABLE `santri_lembaga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tahfidz`
--
ALTER TABLE `tahfidz`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `user_lembaga`
--
ALTER TABLE `user_lembaga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `santri_lembaga`
--
ALTER TABLE `santri_lembaga`
  ADD CONSTRAINT `santri_lembaga_ibfk_1` FOREIGN KEY (`santri_id`) REFERENCES `santri` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
