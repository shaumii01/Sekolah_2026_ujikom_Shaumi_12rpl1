-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Feb 2026 pada 12.12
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
-- Database: `ujikom_2026_shaumi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Sarana Kelas'),
(2, 'Sarana Kejuruan'),
(3, 'Sarana Ekstrakurikuler'),
(6, 'Lingkungan'),
(7, 'Prasarana'),
(8, 'Sarana hubin'),
(9, 'Kesiswaaan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id_pengaduan` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `id_kategori` int(30) NOT NULL,
  `lokasi` text NOT NULL,
  `keterangan` text NOT NULL,
  `status` enum('Menunggu','Proses','Selesai','Batal') NOT NULL DEFAULT 'Menunggu',
  `feedback` text DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaduan`
--

INSERT INTO `pengaduan` (`id_pengaduan`, `iduser`, `id_kategori`, `lokasi`, `keterangan`, `status`, `feedback`, `tanggal`) VALUES
(3, 4, 1, '12 tsm 2', 'kipas mati', 'Selesai', 'selesai y', '2026-02-02 00:00:00'),
(4, 4, 2, 'lab rpl', 'bocor', 'Selesai', 'done yak\r\n', '2026-02-03 00:00:00'),
(7, 6, 3, 'ekskul basket', 'bola robek', 'Menunggu', '', '2026-02-03 00:00:00'),
(8, 6, 2, 'bengkel tsm', 'oli', 'Menunggu', '', '2026-02-02 00:00:00'),
(9, 4, 3, 'ruang seni', 'butuh senar gitar', 'Batal', 'udah beli sendiri kan?', '2026-02-05 00:00:00'),
(10, 6, 3, 'ruang seni', 'biola patah', 'Menunggu', '', '2026-02-04 00:00:00'),
(13, 6, 2, 'basket', 'ring rusak', 'Batal', 'salah harusnya sarana eskul bukan kejuruan', '2026-02-05 00:00:00'),
(14, 4, 3, 'ruang seni', 'piano rusak', 'Proses', 'otw benerin\r\n', '2026-02-15 00:00:00'),
(15, 6, 7, 'toilet lt 3', 'ga ada air, lampu ga nyala', 'Proses', 'siap segera diperbaiki', '2026-02-15 00:00:00'),
(16, 6, 1, 'kelas 10 tsm 3', 'papan tulis bolong', 'Proses', 'ok siyap, segera diganti', '2026-02-16 00:00:00'),
(18, 12, 9, 'rak sepatu depan ruang seni', 'hp hilang. merk vivo bdbjfs case labubu abu', 'Proses', 'sedang dicari', '2026-02-16 00:00:00'),
(23, 6, 9, 'aula bkk', 'hp hilang setelah sosialisasi', 'Menunggu', NULL, '2026-02-19 00:00:00'),
(24, 13, 7, 'toilet dekat perpustakaan', 'lampu mati', 'Menunggu', NULL, '2026-02-21 00:00:00'),
(25, 11, 1, 'kelas 10 tm 2', 'bangku patah', 'Menunggu', NULL, '2026-02-27 10:06:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `kelas` varchar(35) DEFAULT NULL,
  `role` enum('admin','siswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `nama`, `kelas`, `role`) VALUES
(3, 'adminrpl', 'admin123*', 'Admin RPL', '-', 'admin'),
(4, '151703', 'password123', 'Caca', 'XI RPL 3', 'siswa'),
(6, '2324.5.29', 'somi123', 'Shaumi', 'XII TKJ S', 'siswa'),
(11, '2527.8.18', 'password123', 'Airin', '10 TBSM 1', 'siswa'),
(12, '2324.6.32', 'password123', 'Wisnu', '12 TKJ 2', 'siswa'),
(13, '2324.5.33', 'kiya123', 'Zakiyyah', '12 RPL 1', 'siswa'),
(14, 'admintkj', 'admin123*', 'Admin TKJ', '-', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`),
  ADD KEY `iduser` (`iduser`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id_pengaduan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD CONSTRAINT `pengaduan_ibfk_1` FOREIGN KEY (`iduser`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pengaduan_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
