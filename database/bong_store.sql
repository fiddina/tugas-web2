-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2025 at 07:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bong_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `boygroup`
--

CREATE TABLE `boygroup` (
  `id_group` int(11) NOT NULL,
  `nama_group` varchar(50) NOT NULL,
  `nama_lightstick` varchar(50) DEFAULT NULL,
  `Perusahaan` varchar(50) NOT NULL,
  `Persediaan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `boygroup`
--

INSERT INTO `boygroup` (`id_group`, `nama_group`, `nama_lightstick`, `Perusahaan`, `Persediaan`) VALUES
(1, 'BTS', 'ARMY Bomb', 'Big Hit Music', 'Tersedia '),
(2, 'EXO', 'Pharynx atau Eribong', 'SM Entertainment', 'Tersedia '),
(3, 'Seventeen', 'CARATbong', 'Pledis Entertainment', 'Tersedia '),
(4, 'Super Junior', 'Suju Bong atau Super Wand', ' SM Entertainment', 'Sold Out'),
(5, 'ENHYPEN', 'Enlight', 'Belift Lab', 'Tersedia '),
(6, 'BoyNextDoor', 'BND Light Stick', ' KOZ Entertainment', 'Tersedia '),
(7, 'Treasure', 'Teulight', 'YG Entertainment', 'Sold Out'),
(8, 'Tomorrow X Together', 'Moabong', 'Big Hit Music', 'Tersedia '),
(9, 'TWS', 'Official Light Stick atau LS 42 (SAI)', 'Pledis Entertainment', 'Tersedia '),
(10, '&Team', '&TEAM OFFICIAL LIGHT STICK', ' YX Labels', 'Sold Out');

-- --------------------------------------------------------

--
-- Table structure for table `girlgroup`
--

CREATE TABLE `girlgroup` (
  `id_group` int(11) NOT NULL,
  `nama_group` varchar(50) NOT NULL,
  `nama_lightstick` varchar(50) NOT NULL,
  `Perusahaan` varchar(50) NOT NULL,
  `Persediaan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `girlgroup`
--

INSERT INTO `girlgroup` (`id_group`, `nama_group`, `nama_lightstick`, `Perusahaan`, `Persediaan`) VALUES
(1, 'Blackpink', 'Bl-ping-bong', 'YG Entertainment', 'Pre-Order'),
(2, 'Red Velvet', 'Kimmanbong', ' SM Entertainment', 'Pre-Order'),
(3, 'Apink', 'Panda Bong', 'IST Entertainment', 'Tersedia '),
(4, 'Fromis 9', 'OFFICIAL LIGHT STICK FROMIS_9', 'ASND Entertainment', 'Tersedia '),
(5, 'aespa', 'YEBONG', 'SM Entertainment', 'Pre-Order'),
(6, 'Le Sserafim', 'FIMBONG', ' Source Music', 'Pre-Order'),
(7, 'Babymonster', 'LS BABYMONSTER', 'YG Entertainment', 'Sold Out'),
(8, 'Illit', 'ILLIT OFFICIAL LIGHT STICK', 'Belift Lab', 'Tersedia '),
(9, 'Nmixx', 'MIXXTICK', 'JYP Entertainment', 'Sold Out'),
(10, 'NewJeans', 'Binky Bong', 'ADOR', 'Pre-Order');

-- --------------------------------------------------------

--
-- Table structure for table `komentar`
--

CREATE TABLE `komentar` (
  `komentar_id` int(5) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pesan` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `komentar`
--

INSERT INTO `komentar` (`komentar_id`, `nama`, `email`, `pesan`, `date`) VALUES
(2, 'Budi', 'budi@gmail.com', 'Secara desain sudah bisa, tetapi sebaiknya dilakukan update secara berkala pada website agar lebih informatif ', '2023-12-18 03:05:51'),
(4, 'uyu', 'uyu@gmail.com', ' Tes', '2025-12-22 03:49:16'),
(5, 'diva', 'diva@gmail.com', ' 12345', '2025-12-22 09:10:21');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat_lengkap` text NOT NULL,
  `nama_lightstick` enum('ARMY Bomb','Bl-ping-bong','Pharynx atau Eribong','Kimmanbong','CARATbong','Panda Bong','Suju Bong atau Super Wand','OFFICIAL LIGHT STICK FROMIS_9','Enlight','YEBONG','BND Light Stick','FIMBONG','Teulight','LS BABYMONSTER','Moabong','ILLIT OFFICIAL LIGHT STICK','Official Light Stick atau LS 42 (SAI)','MIXXTICK','&TEAM OFFICIAL LIGHT STICK','Binky Bong') NOT NULL,
  `jumlah_barang` int(11) NOT NULL,
  `harga` decimal(10,3) NOT NULL,
  `total_harga` decimal(10,3) NOT NULL,
  `metode_pembayaran` enum('Dana','BRI','BSI','Mandiri') NOT NULL,
  `tanggal_pesanan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `nama`, `email`, `no_hp`, `alamat_lengkap`, `nama_lightstick`, `jumlah_barang`, `harga`, `total_harga`, `metode_pembayaran`, `tanggal_pesanan`) VALUES
(1, 'Dian Sarah', 'dian@gmail.com', '081234567890', 'jl permata indah', 'ARMY Bomb', 4, 100.000, 400.000, 'BRI', '2025-11-26 00:45:06'),
(2, 'putra', 'putra@gmail.com', '081234567890', 'jl setia', 'ARMY Bomb', 3, 100.000, 300.000, 'Dana', '2025-11-26 01:44:52'),
(3, 'nurul', 'nurul@gmail.com', '081234567890', 'stabat', 'ARMY Bomb', 1, 100.000, 100.000, 'Mandiri', '2025-12-15 01:46:30'),
(4, 'Fiddina', 'fiddina@gmail.com', '081234567890', 'Tanjung Pura', 'ARMY Bomb', 1, 100.000, 100.000, 'Dana', '2025-12-17 02:24:06'),
(5, 'uyu', 'uyu@gmail.com', '081234567890', 'Medan', 'ARMY Bomb', 1, 100.000, 100.000, 'BSI', '2025-12-17 02:25:55'),
(6, 'Adi', 'adi@gmail.com', '081234567890', 'Stabat', 'ARMY Bomb', 1, 100.000, 100.000, 'BRI', '2025-12-17 02:33:48'),
(7, 'Lia', 'lia@gmail.com', '081234567890', 'stabat', 'ARMY Bomb', 1, 100.000, 100.000, 'Mandiri', '2025-12-17 03:35:07'),
(8, 'sara', 'sara@gmail.com', '081234567890', 'jl. bersama', 'ARMY Bomb', 1, 100.000, 100.000, 'BSI', '2025-12-22 00:41:17'),
(9, 'Dian', 'dian@gmail.com', '081234567890', 'jl.koko', 'Teulight', 1, 100.000, 100.000, 'Dana', '2025-12-22 01:31:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `last_login`, `created_at`) VALUES
(1, 'fiddina', 'a01610228fe998f515a72dd730294d87', 'admin@gmail.com', '2025-12-22 17:10:03', '2025-12-12 11:02:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `boygroup`
--
ALTER TABLE `boygroup`
  ADD PRIMARY KEY (`id_group`);

--
-- Indexes for table `girlgroup`
--
ALTER TABLE `girlgroup`
  ADD PRIMARY KEY (`id_group`);

--
-- Indexes for table `komentar`
--
ALTER TABLE `komentar`
  ADD PRIMARY KEY (`komentar_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `boygroup`
--
ALTER TABLE `boygroup`
  MODIFY `id_group` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `girlgroup`
--
ALTER TABLE `girlgroup`
  MODIFY `id_group` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `komentar`
--
ALTER TABLE `komentar`
  MODIFY `komentar_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
