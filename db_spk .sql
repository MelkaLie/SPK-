-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Jun 2026 pada 11.05
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_spk`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_cs`
--

CREATE TABLE `tb_cs` (
  `id` int(11) NOT NULL,
  `nama` varchar(225) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `nip` varchar(50) DEFAULT NULL,
  `sekolah` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `tb_cs`
--

INSERT INTO `tb_cs` (`id`, `nama`, `email`, `jabatan`, `nip`, `sekolah`, `kelas`, `password`, `foto`) VALUES
(10, 'Administrator', 'admin@gmail.com', 'Administrator', NULL, NULL, NULL, 'admin', 'profile_10_1782202491.jpg'),
(14, 'Melka Andriana', 'melkaandriana627@gmail.com', 'Guru BK', '12345678910111', NULL, '1A', '202cb962ac59075b964b07152d234b70', 'profile_14_1779987081.jpeg'),
(25, 'santi', 'santi@gmail.com', 'Guru BK', '12345678910009', NULL, '1A', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'default.png'),
(29, 'Fransiska Nabila', 'fransiska@gmail.com', 'Kepala Sekolah', '123456789101106', NULL, '1a', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'profile_29_1780630818.jpeg'),
(30, 'Flavius', 'flavius@gmail.com', 'Guru BK', '12345678910111', NULL, '', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'default.png'),
(32, 'yuni', 'yuni@gmail.com', 'Guru BK', '87343563446', NULL, 'X IPA ', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'default.png'),
(33, 'Yuliana', 'Yuliana@gmail.com', 'Guru BK', '1123412345676', NULL, 'X IPA ', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'default.png'),
(34, 'Yunita Marien', 'yunitamarien7@gmail.com', 'Guru BK', '98274652534', 'SD 1 Putussibau', 'VI IPS 1', '8cb2237d0679ca88db6464eac60da96345513964', 'profile_34_1782198224.jpg'),
(35, 'Yunita Marien', 'yunitamarien7@gmail.com', 'Guru BK', '98274652534', 'SD 1 Putussibau', 'X IPA ', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'default.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_proses`
--

CREATE TABLE `tb_proses` (
  `id` int(11) NOT NULL,
  `cs_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `nama_siswa` varchar(100) DEFAULT NULL,
  `usia_siswa` varchar(10) DEFAULT NULL,
  `Jenis_kelamin` varchar(50) DEFAULT '',
  `Diintimidasi` varchar(225) DEFAULT '',
  `Diserang_fisik` varchar(50) DEFAULT '',
  `Berkelahi_fisik` varchar(50) DEFAULT '',
  `Bolos_sekolah` varchar(50) DEFAULT '',
  `Kesepian` varchar(50) DEFAULT '',
  `Teman_dekat` varchar(50) DEFAULT '',
  `keputusan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `tb_proses`
--

INSERT INTO `tb_proses` (`id`, `cs_id`, `tanggal`, `nama_siswa`, `usia_siswa`, `Jenis_kelamin`, `Diintimidasi`, `Diserang_fisik`, `Berkelahi_fisik`, `Bolos_sekolah`, `Kesepian`, `Teman_dekat`, `keputusan`) VALUES
(7, 14, '2026-06-05', 'joni', '11', '1', '1', '4', '0', '0', '1', '3', '0'),
(8, 14, '2026-06-05', 'dengdeng', '15', '1', '0', '0', '1', '3', '2', '3', '1'),
(9, 14, '2026-06-05', 'budi', '14', '1', '0', '0', '2', '0', '2', '2', '2'),
(14, 14, '2026-06-05', 'andre', '16', '1', '0', '4', '2', '10', '1', '0', '3'),
(16, 32, '2026-06-18', 'Risma', '12', '0', '0', '2', '0', '2', '4', '2', '0'),
(17, 34, '2026-06-18', 'Koji', '15', '1', '0', '1', '5', '1', '3', '3', '2'),
(18, 34, '2026-06-23', 'Risma', '15', '0', '1', '0', '0', '0', '2', '3', '1'),
(20, 34, '2026-06-23', 'Kumit', '15', '0', '1', '5', '3', '0', '3', '2', '3');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int(11) NOT NULL,
  `cs_id` int(225) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(250) NOT NULL,
  `haka` varchar(225) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `nip` varchar(50) DEFAULT NULL,
  `sekolah` varchar(100) DEFAULT NULL,
  `kelas` varchar(20) NOT NULL DEFAULT '',
  `jabatan` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id`, `cs_id`, `username`, `password`, `haka`, `status`, `nip`, `sekolah`, `kelas`, `jabatan`, `email`) VALUES
(7, 10, 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 'Administrator', 1, NULL, NULL, '', 'Administrator', 'admin@gmail.com'),
(21, 14, 'melka_andriana', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'guru', 1, '12345678910111', NULL, '', 'Guru BK', 'melkaandriana627@gmail.com'),
(31, 25, 'santi', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'guru', 1, '12345678910009', NULL, '1A', 'Guru BK', 'santi@gmail.com'),
(34, 29, 'fransiska_nabila', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'Kepala Sekolah', 1, '123456789101106', NULL, '1a', 'Kepala Sekolah', 'fransiska@gmail.com'),
(36, 30, 'flavius', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'guru', 1, '12345678910111', NULL, '', 'Kepala Sekolah', 'flavius@gmail.com'),
(38, 32, 'yuni', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'guru', 1, '87343563446', NULL, 'X IPA ', 'Guru BK', 'yuni@gmail.com'),
(39, 33, 'yuliana', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'guru', 1, '1123412345676', NULL, 'X IPA ', 'Guru BK', 'Yuliana@gmail.com'),
(40, 34, 'yunita_marien', '8cb2237d0679ca88db6464eac60da96345513964', 'guru', 1, '98274652534', 'SD 1 Putussibau', 'VI IPS 1', 'Guru BK', 'yunitamarien7@gmail.com'),
(41, 35, 'yunita_marien', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 'guru', 1, '98274652534', 'SD 1 Putussibau', 'X IPA ', 'Guru BK', 'yunitamarien7@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_cs`
--
ALTER TABLE `tb_cs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_proses`
--
ALTER TABLE `tb_proses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_proses_cs` (`cs_id`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_cs` (`cs_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_cs`
--
ALTER TABLE `tb_cs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `tb_proses`
--
ALTER TABLE `tb_proses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tb_proses`
--
ALTER TABLE `tb_proses`
  ADD CONSTRAINT `fk_proses_cs` FOREIGN KEY (`cs_id`) REFERENCES `tb_cs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD CONSTRAINT `fk_user_cs` FOREIGN KEY (`cs_id`) REFERENCES `tb_cs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
