-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Bulan Mei 2026 pada 08.38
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
-- Database: `db_clothstore`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `subtitle` varchar(100) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `image`, `link`, `is_active`) VALUES
(9, 'Stay Rare, Stay You', 'Not just fashion — it’s your identity', 'banner_1777983941.png', '', 1),
(10, 'Wear Your Comfort', 'Cozy essentials for your everyday mood', 'banner_1777986398.png', '', 1),
(11, 'Less Noise, More Style', 'Timeless pieces for a calm and confident look', 'banner_1777986504.png', '', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `ukuran` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `produk_id`, `qty`, `harga_satuan`, `subtotal`, `ukuran`) VALUES
(28, 30, 42, 1, 145000, 145000, ''),
(29, 31, 55, 10, 135000, 1350000, 'L'),
(30, 32, 54, 10, 125000, 1250000, 'M');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `kode_pesanan` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `metode` varchar(50) NOT NULL,
  `total` int(11) NOT NULL,
  `diskon` int(11) DEFAULT 0,
  `ongkir` int(11) DEFAULT 0,
  `status` varchar(50) DEFAULT 'Menunggu Pembayaran',
  `status_bayar` varchar(20) DEFAULT 'Menunggu',
  `kurir` varchar(20) DEFAULT NULL,
  `resi` varchar(50) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `user_id`, `kode_pesanan`, `nama`, `alamat`, `no_hp`, `email`, `metode`, `total`, `diskon`, `ongkir`, `status`, `status_bayar`, `kurir`, `resi`, `tanggal`) VALUES
(22, NULL, 'YST26042198F7', 'ROBI', 'jaktim', '081641305491', 'robi@gmail.com', 'BNI Virtual Account', 154500, 25500, 10000, 'Selesai', 'Lunas', 'SiCepat', NULL, '2026-04-21 07:14:09'),
(30, 1, 'YST260507AC7D', 'rangga', 'Sawangan', '08193238138', 'bismillah@gmail.com', 'BCA Virtual Account', 133250, 21750, 10000, 'Selesai', 'Lunas', 'J&T', NULL, '2026-05-07 04:54:59'),
(31, NULL, 'YST26052656F5', 'rangga', 'margonda', '081932381381', 'atallahrasikah@gmail.com', 'BCA Virtual Account', 1360000, 0, 10000, 'Dikirim', 'Lunas', 'JNE', NULL, '2026-05-26 09:07:48'),
(32, 9, 'YST260526010C', 'Rangga Atallah', 'margonda', '12415611514141', 'atallahrasikah@gmail.com', 'BCA Virtual Account', 1072500, 187500, 10000, 'Selesai', 'Lunas', 'JNE', NULL, '2026-05-26 09:09:26'),
(33, NULL, 'YST2605290AA1', 'rangga', 'jauh', '081932381381', 'bacaajaenak@gmail.com', 'QRIS', 145555, 0, 10000, 'Selesai', 'Lunas', 'JNE', NULL, '2026-05-29 04:56:27'),
(34, 3, 'YST26052980C7', 'rang', 'sawangan', '081932381381', 'bacabismillah@gmail.com', 'BCA Virtual Account', 115839, 18677, 10000, 'Dikirim', 'Lunas', 'JNE', NULL, '2026-05-29 05:55:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) DEFAULT 10,
  `deskripsi` text DEFAULT NULL,
  `bahan` varchar(100) DEFAULT NULL,
  `ukuran` varchar(50) DEFAULT NULL,
  `sablon` varchar(100) DEFAULT NULL,
  `cutting` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `gambar2` varchar(255) DEFAULT NULL,
  `gambar3` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `stok`, `deskripsi`, `bahan`, `ukuran`, `sablon`, `cutting`, `gambar`, `gambar2`, `gambar3`) VALUES
(42, 'YESTEG \"GIRLS LOVE CLUB\" PINK GRAPHIC', 145000, 1, 'Grafis retro Los Angeles dengan warna pink yang mencolok. Memberikan kesan vintage tahun 2000-an (Y2K vibes)', 'Cotton Combed 20s', 'M, L, XL', 'Plastisol Digital Print', 'Oversized Fit', '1777987822_69f9f0ee6c7f7.jpeg', '1777987822_69f9f0ee6cb01.jpeg', '1777987822_69f9f0ee6cd20.jpeg'),
(43, 'YESTEG \"GALLOP CLUB\" RED BLAZE', 125000, 1, 'Menampilkan energi dan kebebasan lewat grafis kuda merah. Dilengkapi koordinat lokasi eksklusif di bagian depan.', 'Cotton Combed 20s', 'M, L, XL', 'Plastisol Digital Print', 'Reguler Fit', '1777988008_69f9f1a8d1e1e.jpeg', '1777988008_69f9f1a8d202a.jpeg', ''),
(44, 'YESTEG \"KALAM\" OVERSIZED WHITE', 135000, 1, 'Perpaduan minimalis modern dengan kaligrafi Arab yang estetik. Cocok untuk tampilan clean dan berkelas.', 'Cotton Combed 24s Premium', 'M, L, XL', 'Plastisol Digital Print', 'Oversized Fit', '1777988069_69f9f1e50224b.jpeg', '1777988069_69f9f1e50260c.jpeg', '1777988069_69f9f1e5028e8.jpeg'),
(45, 'YESTEG \"TAGGING\" EMERALD GREEN', 120000, 1, 'Gaya street art yang kuat dengan logo graffiti warna hijau zamrud. Simpel namun tetap ikonik.', 'Cotton Combed 20s', 'M, L, XL', 'Plastisol Digital Print', 'Reguler Fit', '1777988141_69f9f22dcb17f.jpeg', '1777988141_69f9f22dcb46a.jpeg', '1777988141_69f9f22dcb67b.jpeg'),
(46, 'YESTEG \"REFLECTION\" BLACK ARTSY', 140000, 1, 'Ilustrasi cermin antik yang artistik dengan detail garis yang tajam. Cocok bagi pecinta desain seni visual.', 'Cotton Combed 24s Premium', 'M, L, XL', 'Plastisol Digital Print', 'Oversized Fit', '1777988221_69f9f27d6e3ca.jpeg', '1777988221_69f9f27d6e5c4.jpeg', ''),
(48, 'YESTEG \"IN TRUST\" GOTHIC WHITE', 130000, 1, 'Tipografi Bold Gothic dengan ilustrasi senjata halftone di bagian belakang. Menonjolkan sisi dark dan berani', 'Cotton Combed 24s', 'M, L, XL', 'Plastisol Digital Print', 'Oversized Fit', '1777988522_69f9f3aa437b4.jpeg', '1777988522_69f9f3aa43ad4.jpeg', '1777988522_69f9f3aa43d38.jpeg'),
(49, 'YESTEG \"LIQUID METAL\" CHROME BLACK', 150000, 1, 'Logo futuristik dengan efek logam cair (chrome). Memberikan kesan mewah dan high-end streetwear.', 'Cotton Combed 24s Heavyweight', 'M, L, XL', 'Plastisol Digital Print', 'Boxy Fit', '1777988595_69f9f3f338b18.jpeg', '1777988595_69f9f3f338d42.jpeg', ''),
(51, 'YESTEG \"WORLDWIDE\" BLUE SKETCH', 135000, 1, 'Menampilkan logo ikonik Yesteg Studio dengan gaya hand-drawn sketch berwarna biru elektrik yang mencolok di bagian punggung. Desain ini memberikan kesan artistic streetwear yang kuat dan eksklusif.', 'Cotton Combed 24s Premium', 'M, L, XL', 'Plastisol Digital Print', 'Oversized Fit', '1777988770_69f9f4a20c548.jpeg', '1777988770_69f9f4a20c70e.jpeg', ''),
(52, 'YESTEG \"PEGASUS STRENGTH\" 00 EDITION', 145000, 1, 'Menggabungkan elemen mitologi Pegasus dan angka sport 00. Desain punggung yang besar menjadikannya pusat perhatian.', 'Cotton Combed 24s Premium', 'M, L, XL', 'Plastisol Digital Print', 'Boxy Fit', '1777988835_69f9f4e33874b.jpeg', '1777988835_69f9f4e338a5d.jpeg', '1777988835_69f9f4e338bb3.jpeg'),
(53, 'YESTEG \"WEST SIDE\" DIAGRAM WHITE', 145000, 1, 'Perpaduan tipografi street-spray di bagian depan dan diagram teknis \"schematic\" senjata di bagian belakang. Desain ini mengusung konsep industrial yang sangat diminati di skena fashion urban saat ini.', 'Cotton Combed 24s', 'M, L, XL', 'Plastisol Digital Print', 'Boxy Fit', '1777988902_69f9f526a3100.jpeg', '1777988902_69f9f526a339a.jpeg', '1777988902_69f9f526a3521.jpeg'),
(54, 'YESTEG \"SIGNET\" OLIVE WAX', 125000, 0, 'Menghadirkan grafis stempel lilin antik (wax seal) berwarna hijau zaitun di bagian dada. Efek visual 3D pada desain stempelnya memberikan kesan klasik, mewah, dan berwibawa pada penampilan Anda.', 'Cotton Combed 30s High Quality', 'M, L, XL', 'Plastisol Digital Print', 'Reguler Fit', '1777988961_69f9f5611a544.jpeg', '1777988961_69f9f5611a7f2.jpeg', ''),
(55, 'YESTEG \"PANTHERA\" HOME BLACK', 135000, 0, 'Grafis macan kumbang dengan pesan \"It\'s Our Home\". Desain yang solid untuk karakter yang kuat.', 'Cotton Combed 24s', 'M, L, XL', 'Plastisol Digital Print', 'Oversized Fit', '1777989260_69f9f68c3e97d.jpeg', '1777989260_69f9f68c3ec6e.jpeg', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `produk_id`, `pesanan_id`, `rating`, `komentar`, `created_at`) VALUES
(12, 9, 54, 32, 5, '', '2026-05-26 09:10:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `urutan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_ukuran`
--

CREATE TABLE `stok_ukuran` (
  `id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `ukuran` varchar(10) NOT NULL,
  `stok` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `stok_ukuran`
--

INSERT INTO `stok_ukuran` (`id`, `produk_id`, `ukuran`, `stok`) VALUES
(8, 55, '1L', 0),
(9, 55, 'L', 0),
(10, 42, 'M', 1),
(11, 43, 'M', 1),
(12, 44, 'M', 1),
(13, 45, 'M', 1),
(14, 46, 'M', 1),
(15, 48, 'M', 1),
(16, 49, 'M', 1),
(17, 51, 'M', 1),
(18, 52, 'M', 1),
(19, 53, 'M', 1),
(20, 55, 'M', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `alamat`, `no_hp`, `created_at`) VALUES
(1, 'Ranggaa', 'bismillah@gmail.com', '$2y$10$8GEC/rGf./8H4Z84vVU/yevk7lTF.e7Uqe47VQ7mTv1UHRa38qs.y', 'Sawangan', '1234', '2026-04-16 09:33:44'),
(3, 'rangskuy', 'bismillahberkah@gmail.com', '$2y$10$3s5VghW3302I.LnjTqsFjOa12WUAKKAjEK/6m6Eg6VlgBcRJ3NQwS', 'sawangan', '081234174191', '2026-04-17 03:00:57'),
(8, 'ranggaa', 'bismillah123@gmail.com', '$2y$10$rOMsu6ukwU6VGUYj9MDPHuw9Q/vWX7fxkqsJbhcM8CRUW.mwTQqRO', 'sawangan kubro', '', '2026-05-05 13:56:29'),
(9, 'rangga', 'atallahrasikah@gmail.com', '$2y$10$D9ijwixxz6z50FjTwbL05.khLEj.T.k7grCjETALPXHpaIvncQCMC', '', '', '2026-05-26 09:08:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `produk_id`, `created_at`) VALUES
(6, 1, 42, '2026-05-07 04:54:09');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `detail_pesanan_ibfk_2` (`produk_id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review` (`user_id`,`produk_id`,`pesanan_id`),
  ADD KEY `produk_id` (`produk_id`),
  ADD KEY `pesanan_id` (`pesanan_id`);

--
-- Indeks untuk tabel `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `stok_ukuran`
--
ALTER TABLE `stok_ukuran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_produk_ukuran` (`produk_id`,`ukuran`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`produk_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `stok_ukuran`
--
ALTER TABLE `stok_ukuran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stok_ukuran`
--
ALTER TABLE `stok_ukuran`
  ADD CONSTRAINT `stok_ukuran_ibfk_1` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
