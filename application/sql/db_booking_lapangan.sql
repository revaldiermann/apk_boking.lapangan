-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 10 Bulan Mei 2026 pada 16.40
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_booking_lapangan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lapangan_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status` enum('pending','approved','cancelled') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `alasan_ditolak` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `lapangan_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `total_harga`, `status`, `created_at`, `alasan_ditolak`) VALUES
(2, 12, 2, '2025-06-01', '21:16:35', '26:16:35', 5000000.00, 'pending', '2025-06-23 19:16:35', NULL),
(3, 3, 2, '2025-06-25', '10:00:00', '12:00:00', 100000.00, 'pending', '2025-06-23 19:38:20', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_diri`
--

CREATE TABLE `data_diri` (
  `id_data_diri` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `status` enum('Bekerja','Kuliah','Belum Bekerja','Wirausaha') DEFAULT NULL,
  `tahun_lulus` year(4) DEFAULT NULL,
  `prodi` varchar(100) DEFAULT NULL,
  `id_prodi` int(11) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `nama_ayah` varchar(100) DEFAULT NULL,
  `pekerjaan_ayah` varchar(100) DEFAULT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL,
  `pekerjaan_ibu` varchar(100) DEFAULT NULL,
  `tahun_masuk` year(4) DEFAULT NULL,
  `no_ijazah` varchar(100) DEFAULT NULL,
  `no_skhun` varchar(100) DEFAULT NULL,
  `deskripsi_status` text DEFAULT NULL,
  `jenis_kelamin` enum('LAKI-LAKI','PEREMPUAN') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_diri`
--

INSERT INTO `data_diri` (`id_data_diri`, `id_user`, `nama_lengkap`, `alamat`, `no_hp`, `tanggal_lahir`, `status`, `tahun_lulus`, `prodi`, `id_prodi`, `tempat_lahir`, `nik`, `no_telp`, `nama_ayah`, `pekerjaan_ayah`, `nama_ibu`, `pekerjaan_ibu`, `tahun_masuk`, `no_ijazah`, `no_skhun`, `deskripsi_status`, `jenis_kelamin`) VALUES
(2, 5, '', '青山町', NULL, '2025-06-24', 'Kuliah', '2005', 'sistem informasi', NULL, 'CIREBON', '2217020001123456', '08017676999', 'qwewq', 'TENTARA NASIONAL INDONESIA', 'qeqwe', 'PETERNAK', '2001', '123143', '21231', 'ds', 'LAKI-LAKI'),
(3, 6, '', '青山町', NULL, '2025-06-04', 'Wirausaha', '2010', 'sistem informasi', NULL, 'CIREBON', '2217020001123435', '45245425242', 'qwewq', 'PEGAWAI NEGERI SIPIL', 'qeqwe', 'PELAJAR/MAHASISWA', '2000', '34143141', '14324241', 'h3wrbhhhh', 'LAKI-LAKI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `lapangan_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `status` enum('tersedia','tidak_tersedia') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id`, `lapangan_id`, `tanggal`, `jam_mulai`, `jam_selesai`, `status`) VALUES
(22, 2, '2025-06-11', '04:35:00', '05:35:00', 'tidak_tersedia'),
(23, 3, '2025-06-26', '03:52:00', '05:52:00', 'tidak_tersedia'),
(24, 5, '2025-06-27', '04:52:00', '06:52:00', 'tidak_tersedia'),
(26, 7, '2025-07-02', '21:37:00', '22:35:00', 'tidak_tersedia'),
(27, 8, '2025-06-25', '03:09:00', '03:36:00', 'tidak_tersedia'),
(29, 9, '2025-06-30', '14:18:00', '15:16:00', 'tidak_tersedia'),
(30, 10, '2025-06-28', '19:13:00', '22:13:00', 'tidak_tersedia'),
(32, 9, '2025-06-30', '12:01:00', '13:33:00', 'tidak_tersedia'),
(33, 3, '2025-06-29', '21:33:00', '21:33:00', 'tersedia'),
(34, 2, '2025-02-27', '11:22:00', '13:11:00', 'tidak_tersedia'),
(35, 2, '2025-07-08', '10:40:00', '11:40:00', 'tidak_tersedia'),
(36, 3, '2025-07-10', '11:40:00', '13:40:00', 'tidak_tersedia'),
(37, 4, '2025-07-20', '12:40:00', '14:40:00', 'tidak_tersedia'),
(38, 5, '2025-07-15', '11:41:00', '13:41:00', 'tidak_tersedia'),
(40, 11, '2026-05-12', '18:30:00', '19:30:00', 'tidak_tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `id_kontak` int(11) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `no_fax` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `maps_iframe` text DEFAULT NULL,
  `livechat_api` text DEFAULT NULL,
  `whatsapp_number` varchar(20) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kontak`
--

INSERT INTO `kontak` (`id_kontak`, `alamat`, `no_telp`, `no_fax`, `email`, `maps_iframe`, `livechat_api`, `whatsapp_number`, `facebook_url`, `instagram_url`, `twitter_url`) VALUES
(1, 'Jl. Riau Ujung, Kota Pekanbaru, Riau', '08017676999', '', 'admin@gmail.com', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangan`
--

CREATE TABLE `lapangan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `lokasi` text NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `harga_per_jam` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lapangan`
--

INSERT INTO `lapangan` (`id`, `nama`, `lokasi`, `jenis`, `harga_per_jam`) VALUES
(2, 'lokasi A', 'Jl. duyung.1', 'Futsal', 500000.00),
(3, 'lokasi B', 'Jl. duyung.1', 'Futsal', 200000.00),
(4, 'lokasi C', 'Jl. duyung.1', 'Futsal', 2000000.00),
(5, 'lapangan R', 'Jl. Sehat No.4', 'Badminton', 500000.00),
(7, 'lapangan kulim gelugur ball', 'Jl. Olahraga No.19', 'Basket', 200000.00),
(8, 'lapangan (hal pempuda)', 'Jl. Sehat No.2', 'Badminton', 100000.00),
(9, 'llapangan RC', 'Jl. Sehat No.98', 'Badminton', 200000.00),
(10, 'lapangan RJ', 'Jl. Olahraga No.12', 'Badminton', 250000.00),
(11, 'fudal motionn', 'Jl. duyung.3', 'Futsal', 100000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangann`
--

CREATE TABLE `lapangann` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `harga_per_jam` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lapangann`
--

INSERT INTO `lapangann` (`id`, `nama`, `jenis`, `lokasi`, `harga_per_jam`) VALUES
(1, 'lapangan B', 'Futsal', 'Jl. duyung.1', 200000),
(2, 'lapangan C', 'Basket', 'Jl. duyung.1', 250000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_bookings`
--

CREATE TABLE `riwayat_bookings` (
  `id` int(25) NOT NULL,
  `id_user` int(25) NOT NULL,
  `id_jadwal` int(25) NOT NULL,
  `status` enum('disetujui','ditolak','pending') NOT NULL,
  `tanggal_booking` date NOT NULL,
  `alasan_ditolak` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_bookings`
--

INSERT INTO `riwayat_bookings` (`id`, `id_user`, `id_jadwal`, `status`, `tanggal_booking`, `alasan_ditolak`) VALUES
(1, 12, 23, 'ditolak', '0000-00-00', 'test'),
(2, 12, 22, 'ditolak', '0000-00-00', ''),
(3, 12, 23, 'ditolak', '0000-00-00', 'penuh'),
(5, 12, 24, 'disetujui', '2025-06-23', ''),
(6, 12, 27, 'ditolak', '2025-06-23', 'sudah di bokiing duluan\r\n'),
(7, 12, 28, 'ditolak', '2025-06-24', ''),
(8, 12, 32, 'disetujui', '2025-06-27', ''),
(9, 12, 31, 'disetujui', '2025-06-27', ''),
(10, 14, 30, 'disetujui', '2025-06-28', ''),
(11, 16, 29, 'ditolak', '2025-06-28', 'lama'),
(12, 12, 34, 'ditolak', '2025-06-28', 'bola tidak ada'),
(13, 17, 35, 'disetujui', '2025-07-07', ''),
(14, 12, 39, 'disetujui', '2025-07-07', ''),
(15, 19, 38, 'ditolak', '2026-03-19', 'sudah penuh kak'),
(16, 19, 37, 'disetujui', '2026-03-19', ''),
(17, 21, 36, 'disetujui', '2026-05-10', ''),
(18, 28, 40, 'disetujui', '2026-05-10', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `situs`
--

CREATE TABLE `situs` (
  `id_situs` int(11) NOT NULL,
  `nama_situs` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `app_name` varchar(100) DEFAULT 'eAlumni',
  `app_slogan` varchar(150) DEFAULT 'Sistem Informasi Alumni',
  `meta_deskripsi` text DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `logo_website` varchar(255) DEFAULT 'logo.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `situs`
--

INSERT INTO `situs` (`id_situs`, `nama_situs`, `deskripsi`, `logo`, `alamat`, `email`, `telepon`, `app_name`, `app_slogan`, `meta_deskripsi`, `meta_keyword`, `logo_website`) VALUES
(1, 'eAlumni', 'Aplikasi informasi alumni', 'logo.png', 'Jl.Riau ujung, Pekanbaru', 'admin@eAlumni.ac.id', '081245621234', 'eAlumni', 'Sistem Informasi Alumni', 'Platform alumni untuk membangun koneksi, berbagi info kerja, dan menginspiras', 'alumni, karir, kampus, jejaring, informasi pekerjaan', 'logo.png.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimoni`
--

CREATE TABLE `testimoni` (
  `id_testimoni` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `testimoni` text NOT NULL,
  `is_tampil` enum('YA','TIDAK') DEFAULT 'TIDAK',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `testimoni`
--

INSERT INTO `testimoni` (`id_testimoni`, `id_user`, `testimoni`, `is_tampil`, `created_at`) VALUES
(1, 3, 'bvjhvhvhvkvh', 'TIDAK', '2025-06-21 01:00:00'),
(2, 6, 'Menurut saya, organisasi/perusahaan Anda menunjukkan citra yang profesional dan berkomitmen dalam memberikan pelayanan yang berkualitas. Tampilan informasi yang disediakan jelas dan mudah dipahami, serta komunikasi yang dibangun terasa responsif dan terbuka terhadap masukan.', 'YA', '2025-06-21 19:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','pengelola','user') DEFAULT 'user',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$TnBXzxx2NlYAtP1cF9l1NOMfAjPCNDgCWrRQqz8S8.R3UDrx3mSwm', 'Admin Utama', 'admin', '2025-06-17 23:15:23'),
(2, 'pengelola', '$2y$10$9tOTUO5Y7WcFTyr6y0zWuOHfX.KjChwKPQ0Oc6DQoJbTV3mGzcu5G', 'Pengelola Lapangan', 'pengelola', '2025-06-17 23:15:23'),
(3, 'user1', '$2y$10$Ub7yY6dZ2oqjN/lo9OmJUuAiwFV3ly3T3flAq6nYxgi5vHjVKjAy6', 'User Biasa', 'user', '2025-06-17 23:15:23'),
(9, 'cinta', '$2y$10$1b1fsd2PxDIqGRFUatrA0uy2U3aRinPCQwsrjX3dyGCSXyj8oNLwm', 'cinta', 'user', '2025-06-18 02:15:39'),
(10, 'valdi', '$2y$10$euQEbbC4PiZylNB.j40av.ZjQ2EOa9yov21x8YrzgdgZ0rhriNf8y', 'valdi', 'admin', '2025-06-18 02:17:08'),
(11, 'reno', '$2y$10$QTwl9XkCPrq6nPq4mw38NOe0gUcT6Hvf6m/TVfxDglgZFlCBoEF8q', 'reno', 'pengelola', '2025-06-18 22:39:22'),
(12, 'yuda', '$2y$10$uzMNkryENLwVOf/V1.v7ue99NLtOu297/7h.bEAQ5pQUmj1kOa7UO', 'yuda', 'user', '2025-06-20 00:33:16'),
(13, 'bayu', '$2y$10$szqwaukuaZLv/h7R2x1zmO5rzAseo3JMQG8lJqBL/jgg9EhQLkIaa', 'bayu', 'user', '2025-06-27 17:35:22'),
(14, 'iim cantikk', '$2y$10$clMSO./MFWZ6SbV.NPauRO8NQ6CVW9yRq7frx1HLmUbCs/esGPi3O', 'fatimatu zahra', 'user', '2025-06-28 13:53:08'),
(15, 'uci', '$2y$10$eoV4pEntwdXugQDwOLKaOe6KOP9RFXH2DSOKvZqvgupnyo8MhLEh6', 'Kusy Andriani', 'pengelola', '2025-06-28 14:06:08'),
(16, 'darman', '$2y$10$tP8yOTXZHkZ6YeIEQtwGje8d3fleHBCyOzydl.uPCfONtzM9E4VCi', 'darman', 'user', '2025-06-28 18:29:53'),
(17, 'anto', '$2y$10$dOMi0S/TywKAv30YWNVKeeP.xuZ3U4xmhITKzkFzzGIQiZb4dCaai', 'anto', 'user', '2025-07-07 09:59:09'),
(18, 'zahra', '$2y$10$6I/2xSH3VlvG3OVvhAjC5OKSFQ0f1GP5QAG8SC/.F3HsRCc5OnglG', 'zahra', 'admin', '2026-03-19 14:29:06'),
(19, 'suci', '$2y$10$jzDnrQILhp2xhuN7oUo1euWLWqJFNrqns2oYJSPd2fBVH62qnUHHC', 'suci', 'user', '2026-03-19 14:39:17'),
(20, 'inal', '$2y$10$c6uvcytg3jXo5kJqnzt4Qe1P/dbrSijZ5fvaD4CtppyD9isgzJWA2', 'inal', 'pengelola', '2026-03-19 14:44:29'),
(21, 'ipal', '$2y$10$eAOMAyoy80stCIor5rrYLetyKSyh7t/eG2MeI7jTK.DhaJmr.DZaG', 'ipal', 'user', '2026-05-10 17:44:25'),
(22, 'reza', '$2y$10$6SFBQ51ZSTqS0WqfZj2AYu84im0fOuZ6JXFoyX1a59C/yhhCZtoli', 'reza', 'pengelola', '2026-05-10 17:55:46'),
(23, 'jak', '$2y$10$sxbuQKIFl/1lTrhHPHuS6OW8MfAvxG1QRm7Br1j2nfXrOutWplTn.', 'jaki ', 'admin', '2026-05-10 21:21:32'),
(24, 'jaki', '$2y$10$UnaYBB03.Oil7E0BYfTqfOnJY1ohYt8VouQVkxzK3ztRhwh3W0CxK', 'jakii', 'admin', '2026-05-10 21:22:19'),
(25, 'jakii', '$2y$10$pQDqh85XBdro1jfwkD7gkOO9ViUk.ZAKrnhyrA0uRIiPMBe/rV/nm', 'jakiii', 'admin', '2026-05-10 21:22:51'),
(26, 'revall', '$2y$10$wAoNIMx5rfOsvMZ4YJWaweDqnXwPT8bHTuQWSO5J7FuVZCXR97GsC', 'revall', 'pengelola', '2026-05-10 21:23:41'),
(28, 'rezaq', '$2y$10$WMpldT4mzVtUqzaqSHlakOkhzGU3HM/eBEIqZ3Tw9G8dxC5ozRT/i', 'rezaq', 'user', '2026-05-10 21:32:01');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `lapangan_id` (`lapangan_id`);

--
-- Indeks untuk tabel `data_diri`
--
ALTER TABLE `data_diri`
  ADD PRIMARY KEY (`id_data_diri`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lapangan_id` (`lapangan_id`);

--
-- Indeks untuk tabel `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id_kontak`);

--
-- Indeks untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indeks untuk tabel `lapangann`
--
ALTER TABLE `lapangann`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `riwayat_bookings`
--
ALTER TABLE `riwayat_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `situs`
--
ALTER TABLE `situs`
  ADD PRIMARY KEY (`id_situs`);

--
-- Indeks untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id_testimoni`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `data_diri`
--
ALTER TABLE `data_diri`
  MODIFY `id_data_diri` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id_kontak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `lapangann`
--
ALTER TABLE `lapangann`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `riwayat_bookings`
--
ALTER TABLE `riwayat_bookings`
  MODIFY `id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `situs`
--
ALTER TABLE `situs`
  MODIFY `id_situs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id_testimoni` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`lapangan_id`) REFERENCES `lapangan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
