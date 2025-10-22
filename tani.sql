-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Okt 2025 pada 17.10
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
-- Database: `tani`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan_tani`
--

CREATE TABLE `penjualan_tani` (
  `No` int(3) NOT NULL,
  `Gambar` varchar(25) NOT NULL,
  `Nama_Petani` varchar(50) NOT NULL,
  `Barang` text NOT NULL,
  `Harga` int(50) NOT NULL,
  `Jenis` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penjualan_tani`
--

INSERT INTO `penjualan_tani` (`No`, `Gambar`, `Nama_Petani`, `Barang`, `Harga`, `Jenis`) VALUES
(123, '3726mdpl.jpg', 'Akmal', 'hp', 123, 'elektronik');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `penjualan_tani`
--
ALTER TABLE `penjualan_tani`
  ADD PRIMARY KEY (`No`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
