-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Okt 2024 pada 15.56
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Database: `sig_map4`

-- --------------------------------------------------------

-- Struktur dari tabel `admin`

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `nama` varchar(250) NOT NULL,
  `username` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `admin`

INSERT INTO `admin` (`id`, `nama`, `username`, `password`) VALUES
(1, 'Damianus Christopher', 'chris', 'chris');

-- --------------------------------------------------------

-- Struktur dari tabel `wisata`
-- Changed CHARSET to utf8mb4 for consistency

CREATE TABLE `wisata` (
  `id_wisata` int(8) NOT NULL,
  `nama_wisata` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `latitude` varchar(100) NOT NULL,
  `longitude` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `wisata`

INSERT INTO `wisata` (`id_wisata`, `nama_wisata`, `alamat`, `deskripsi`, `gambar`, `latitude`, `longitude`) VALUES
(81, 'Danau Dendam Tak Sudah', 'Danau Dendam Tak Sudah, Kota Bengkulu, Bengkulu', '-', 'img1730781845.jpg', '-3.7806727', '102.2709624'),
(82, 'Napal Jungur', 'Napal Jungur, Kec. Lubuk Sandi, Kabupaten Seluma, Bengkulu', '-', 'img1730781937.jpg', '-3.8806126', '102.2211511'),
(83, 'Rumah Bekas Kediaman Bung Karno', 'Rumah Bekas Kediaman Bung Karno, Jl. Soekarno Hatta No.8, Anggut Atas, Kec. Gading Cemp., Kota Bengkulu, Bengkulu 38222', '-', 'img1730782051.jpg', '-3.7990292', '102.1788838'),
(84, 'Pantai Panjang', 'Pantai Panjang Bengkulu, Jl. Pariwisata, Pantai Panjang, Lempuing, Kec. Ratu Agung, Kota Bengkulu, Bengkulu', '-', 'img1730782446.jpg', '-3.8085024', '102.2216389'),
(85, 'Rumah Ibu Fatmawati Soekarno', 'Rumah Ibu Fatmawati Soekarno, Jl. Fatmawati No.10, Penurunan, Kec. Ratu Samban, Kota Bengkulu, Bengkulu 38222', '-', 'img1730782527.jpg', '-3.7983017', '102.2242477'),
(86, 'Danau Nibung', 'Bandar Ratu, Kec. Kota Mukomuko, Kabupaten Mukomuko, Bengkulu 38714', '-', 'img1730782628.jpg', '-2.5343244', '101.1373905'),
(87, 'Pantai Pandan Wangi', 'Pantai Pandan Wangi, 94GQ+8F5, Koto Jaya, Kec. Kota Mukomuko, Kabupaten Mukomuko, Bengkulu', '-', 'img1730782709.jpeg', '-2.6242265', '101.1387215'),
(88, 'Taman Wisata Pantai Batu Kumbang', 'Taman Wisata Pantai Batu Kumbang, XFCP+FMW, Pulau Baru, Kec. Ipuh, Kabupaten Mukomuko, Bengkulu', '-', 'img1730782808.jpg', '-3.0287654', '101.4867009'),
(89, 'Air Terjun Palak Siring', 'Air Terjun Palak Siring Kemumu, Jl. Jendral Ahmad Yani, kemumu, Kec. Arma Jaya, Kabupaten Bengkulu Utara, Bengkulu 38611', '-', 'img1730782912.jpg', '-3.4343438', '102.2410528'),
(90, 'Pantai Sungai Suci', 'Pantai Sungai Suci, Jalan Pesisir Pantai Panjang, Pondok Kelapa, Ps. Pedati, Kec. Pd. Klp., Kabupaten Bengkulu Tengah, Bengkulu 38121', '-', 'img1730783003.jpg', '-3.7195461', '102.235571'),
(91, 'Wahana Surya', 'Taman Wisata Wahana Surya, 76MQ+Q49, Jalan Gang Coko, Ps. Pedati, Kec. Pd. Klp., Kabupaten Bengkulu Tengah, Bengkulu 38121', '-', 'img1730783168.jpg', '-3.7155918', '102.2378559'),
(92, 'Kepahiang Mountain Valey', 'Spot Kepahiang Mountain Valley, CJ49+M99, Tugu Rejo, Kec. Kabawetan, Kabupaten Kepahiang, Bengkulu 39372', '-', 'img1730783252.jpg', '-3.5933334', '102.6184771'),
(93, 'Suban Air Panas', 'Kawasan Wisata Suban Air Panas Curup, Cawang Baru, Kec. Curup Tim., Kabupaten Rejang Lebong, Bengkulu 39119', '-', 'img1730783332.jpg', '-3.4613354', '102.5691449'),
(94, 'Bukit Kaba', 'Bukit Kaba, Sambirejo, Kec. Selupu Rejang, Kabupaten Rejang Lebong, Bengkulu', '-', 'img1730783419.jpg', '-3.5105547', '102.5843555'),
(95, 'Arung Jeram Manna Rafting', 'Tenam rafting, Ds. Air tenam kec.ulu manna, Air Tenam, Kota Manna, Kabupaten Bengkulu Selatan, Bengkulu 38571', '-', 'img1730783507.jpg', '-4.2650756', '103.0628416');

-- --------------------------------------------------------

-- Struktur dari tabel `komentar`

CREATE TABLE `komentar` (
  `id_komentar` int(11) NOT NULL,
  `id_wisata` int(8) NOT NULL,
  `nama_pengguna` varchar(250) NOT NULL,
  `isi_komentar` text NOT NULL,
  `tanggal_komentar` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur dari tabel `artikel`

CREATE TABLE `artikel` (
  `id_artikel` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi_artikel` text NOT NULL,
  `link_terkait` varchar(500) DEFAULT NULL,
  `tanggal_publikasi` datetime NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `id_admin` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Indeks untuk dumped tables

-- Indeks untuk tabel `admin`
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

-- Indeks untuk tabel `wisata`
ALTER TABLE `wisata`
  ADD PRIMARY KEY (`id_wisata`);

-- Indeks untuk tabel `komentar`
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`id_komentar`),
  ADD KEY `id_wisata` (`id_wisata`);

-- Indeks untuk tabel `artikel`
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id_artikel`),
  ADD KEY `id_admin` (`id_admin`);

-- AUTO_INCREMENT untuk tabel `admin`
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

-- AUTO_INCREMENT untuk tabel `wisata`
ALTER TABLE `wisata`
  MODIFY `id_wisata` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

-- AUTO_INCREMENT untuk tabel `komentar`
ALTER TABLE `komentar`
  MODIFY `id_komentar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- AUTO_INCREMENT untuk tabel `artikel`
ALTER TABLE `artikel`
  MODIFY `id_artikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- Foreign Keys untuk tabel `komentar` dan `artikel`

ALTER TABLE `komentar`
  ADD CONSTRAINT `fk_komentar_wisata`
  FOREIGN KEY (`id_wisata`) REFERENCES `wisata` (`id_wisata`)
  ON DELETE CASCADE
  ON UPDATE CASCADE;

ALTER TABLE `artikel`
  ADD CONSTRAINT `fk_artikel_admin`
  FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id`)
  ON DELETE SET NULL
  ON UPDATE CASCADE;

COMMIT;
