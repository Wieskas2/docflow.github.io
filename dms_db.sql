-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jul 2026 pada 00.49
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
-- Database: `dms_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `kategori` varchar(100) DEFAULT NULL,
  `uploaded_by` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `documents`
--

INSERT INTO `documents` (`id`, `filename`, `file_path`, `uploaded_at`, `kategori`, `uploaded_by`) VALUES
(5, 'Modul Struktur Data.pdf', 'uploads/6a455ae9c93ff3.39763746.pdf', '2026-07-01 18:22:33', 'Surat Instruksi', 'Adolf Hitler'),
(6, 'Panduan Buku Praktikum Basis Data.pdf', 'uploads/6a4654d560e8f8.90065344.pdf', '2026-07-02 12:08:53', 'Surat Tugas', 'Adolf Hitler'),
(7, 'Isolasi_Karakterisasi_T_Asam_Humat_dan_Penentuan_D.pdf', 'uploads/6a4657210aad72.27983757.pdf', '2026-07-02 12:18:41', 'Surat Tugas', 'yudha'),
(8, 'Jalan.pdf', 'uploads/6a46572f0a4565.72328891.pdf', '2026-07-02 12:18:55', 'Surat Edaran', 'yudha');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `aktivitas` varchar(255) DEFAULT NULL,
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `username`, `aktivitas`, `waktu`) VALUES
(1, 'yudha', 'Mengupload dokumen: modul pemrograman web P,TI - 2025.docx (Kategori: Surat Instruksi)', '2026-07-02 00:57:47'),
(2, 'Adolf Hitler', 'Mengupload dokumen: SOAL UTS PEMROGRAMAN WEB.pdf (Kategori: Surat Instruksi)', '2026-07-02 01:18:00'),
(3, 'Adolf Hitler', 'Mengupload dokumen PDF: Modul Struktur Data.pdf (Kategori: Surat Instruksi)', '2026-07-02 01:22:33'),
(4, 'Adolf Hitler', 'Mengupload dokumen PDF: Panduan Buku Praktikum Basis Data.pdf (Kategori: Surat Tugas)', '2026-07-02 19:08:53'),
(5, 'yudha', 'Mengupload dokumen PDF: Isolasi_Karakterisasi_T_Asam_Humat_dan_Penentuan_D.pdf (Kategori: Surat Tugas)', '2026-07-02 19:18:41'),
(6, 'yudha', 'Mengupload dokumen PDF: Jalan.pdf (Kategori: Surat Edaran)', '2026-07-02 19:18:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `maintenance` int(11) DEFAULT 0,
  `app_name` varchar(100) DEFAULT 'DocManager',
  `max_upload` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`maintenance`, `app_name`, `max_upload`) VALUES
(0, 'DocFlow', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','anggota') DEFAULT 'anggota',
  `foto_profil` varchar(255) DEFAULT 'default.png',
  `last_login` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `foto_profil`, `last_login`) VALUES
(2, 'yuda', '$2y$10$8XynFfcDULXgyWTVWQR8te2HlPDgsna5XFkdIhVtWA0cqj/GvVtD2', 'anggota', 'uploads/profiles/6a455da359c5e_WhatsApp Image 2025-07-06 at 19.14.53_c40e1780.jpg', '2026-07-04 03:37:44'),
(8, 'Lilas Ikuta', '$2y$10$q3lrev5m.FJ0ZOgoOUbBpOxKRzexzvA2cit0xdKgfnEd.xBZ7BTtC', 'admin', 'uploads/profiles/6a483b9ac5b3d_Lilas Ikuta.jpg', '2026-07-04 05:48:59'),
(9, 'vlad', '$2y$10$sWBDgvAHwwihNxZhwMFomu.RvpqTYfudhudHEbnMulXFMj6ruKuuC', 'anggota', 'default.png', '2026-07-02 18:51:55'),
(15, 'prabowo', '$2y$10$qHFOPTLzfqgDJy0/kBve8.FXDKvLIoOCdp5sQabJM4/onBr8nj3Na', 'anggota', 'default.png', '2026-07-04 03:30:34');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT untuk tabel `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
