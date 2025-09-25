-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 25 Agu 2025 pada 09.19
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
-- Database: `portofolio_minggu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `big_title` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `about`
--

INSERT INTO `about` (`id`, `big_title`, `title`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Tentang Diriku', 'Halo guys ini adalah tentang aku', 'saya adalah seorang freelancer, yang sekarang sedang menjadi peserta di PPKD Jakarta Pusat Jurusan WebPrograming, Keseharian Saya KERJA KERJA KERJA', '1660611d6ac172bdb2786305f7e43760.jpg', '2025-08-24 16:38:36', '2025-08-25 03:03:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `blog`
--

CREATE TABLE `blog` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `blog`
--

INSERT INTO `blog` (`id`, `title`, `content`, `penulis`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Berita Seorang Riyo PPKD Melompat dari lantai 2', 'Masih bersama ppkd, disini ada kejadian yang sangat menegangkan dimana salah seorang riyo melompat karena galau', 'admin', 'a4f6c009e71be5e72e4885717e59d305.jpg', '2025-08-24 18:49:25', NULL),
(2, 'Berita Kemenangan 17 Agustus yang Menggemparkan', 'Kembali bersama kami disini, terjadi sebuah hari kemenangan 17 agustus diperingati hari kemerdekaan indonesia yang dimana padahal belum merdeka sama sekali', 'admin', '5dddf772c69647b655492a6ab612229d.jpg', '2025-08-24 18:51:11', NULL),
(3, 'Berita menjelang hari Natal', 'Selamat pagi teman\" dirumah, menyaksikan kembali siaran langsung yang dimana sedikit lagi akan menjelang hari natal diindonesia.', 'admin', '4dd979d444810a5f52b6067508ba5008.jpg', '2025-08-24 18:52:39', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `fax` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `contact`
--

INSERT INTO `contact` (`id`, `title`, `email`, `phone`, `fax`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Silahkan Kontak Saya', 'teukuamjad@gmail.com', '087856563566', '8329432787234', 'Sahid Sudirman Residence', '2025-08-24 19:27:24', '2025-08-25 02:47:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hero`
--

CREATE TABLE `hero` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `big_title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hero`
--

INSERT INTO `hero` (`id`, `title`, `big_title`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Hello Guys GG MU', 'Teuku Muhammad Amjad Kana', 'Selamat datang di websiteku', '3bdd3a6d0c01ed53ae42971df8e4cca5.png', '2025-08-24 15:39:49', '2025-08-25 03:07:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `portofolio`
--

INSERT INTO `portofolio` (`id`, `judul`, `title`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Portofolio Amjad', 'Web Compro 2025', 'Web PPKD', '4388da514cc4723d3927ae458d42959b.PNG', '2025-08-24 16:07:56', '2025-08-25 02:54:49'),
(2, 'Portofolio Amjad', 'Web Blog Berita', 'Web PPKD', '1d8332000ac66587ab17c8b94375f38c.PNG', '2025-08-24 16:16:24', '2025-08-25 02:54:35'),
(3, 'Portofolio Amjad', 'Web Olshop', 'Web PPKD', 'c7da2202001ef3739c67954b4c9dbb31.PNG', '2025-08-24 16:24:47', '2025-08-25 02:54:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `skills`
--

INSERT INTO `skills` (`id`, `title`, `content`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Web Desain', 'Saya bisa mendesain web menggunakan canva maupun dengan software figma yang sangat bagus dengan hasil yang sangat maximal', 'c366d6dc7b1a12105c4ca8208d83517b.png', '2025-08-24 18:25:17', NULL),
(2, 'Apps Development', 'Saya bisa membuat aplikasi menggunakan bahasa pemrograman dart yaitu dengan flutter dengan hasil yang sangat bagus dan maximal', 'd3094bd4d34aa93101cdb0fa80110a55.png', '2025-08-24 18:25:59', NULL),
(3, 'Video Editting', 'Saya menguasai skill video editing dengan menggunakan software adobe premmier pro maupun capcut dengan hasil yang sangat maximal', 'b44c0bf7b77eb55ba7553b77f5fe3302.png', '2025-08-24 18:26:58', NULL),
(4, 'Pendamping Lawyer', 'saya memiliki skill untuk mendampingi lawyer menyelesaikan kasus', '', '2025-08-25 02:56:19', '2025-08-25 02:56:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimoni`
--

CREATE TABLE `testimoni` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `testimoni`
--

INSERT INTO `testimoni` (`id`, `name`, `title`, `content`, `image`, `created_at`, `updated_at`) VALUES
(1, 'CTO, Google Dev', 'CTO, Google Dev', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.', 'f28f57f6f9c217b70f118b75425e9ef0.jpg', '2025-08-24 16:51:35', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@admin.com', '12345678', '2025-08-24 13:58:51', NULL),
(2, 'Teuku Amjad', 'amjad@gmail.com', '12345678', '2025-08-24 15:21:50', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hero`
--
ALTER TABLE `hero`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `hero`
--
ALTER TABLE `hero`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
