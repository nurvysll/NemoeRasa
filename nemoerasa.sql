-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 06:18 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nemoerasa`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `slug` varchar(60) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `harga` int(11) DEFAULT NULL,
  `gambar` varchar(100) NOT NULL DEFAULT 'kosong',
  `warna` varchar(20) NOT NULL,
  `terlaris` tinyint(1) NOT NULL DEFAULT 0,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `slug`, `nama`, `kategori`, `harga`, `gambar`, `warna`, `terlaris`, `deskripsi`) VALUES
(1, 'coklat', 'Coklat', 'non-kopi', 8000, 'coklat.jpg', '#9C6B52', 0, 'Minuman coklat dingin yang manis dan creamy, cocok untuk semua usia.'),
(16, 'butterscotch-coffee', 'Butterscotch Coffee', 'kopi', 12000, 'butterscotch-coffee.jpg', '#F0C16B', 1, 'Kopi susu dingin dengan sentuhan rasa butterscotch yang manis dan sedikit gurih. Teman yang pas untuk begadang mengerjakan tugas.'),
(17, 'americano', 'Americano', 'kopi', 5000, 'americano.jpg', '#6bf0de', 0, 'Kopi hitam dingin dengan rasa espresso yang tegas dan menyegarkan tanpa ampas. Cocok diminum saat butuh dorongan fokus ekstra di pagi atau siang hari.'),
(18, 'coffee-latte', 'Coffee Latte', 'kopi', 9000, 'coffee-latte.jpg', '#f06bb9', 0, 'Perpaduan klasik espresso pilihan dan susu segar dingin yang creamy dan seimbang. Pilihan aman buat kamu yang suka rasa kopi lembut tanpa terlalu manis.'),
(19, 'coffee-aren-latte', 'Coffee Aren Latte', 'kopi', 11000, 'coffee-aren-latte.jpg', '#f06b6b', 0, 'Kopi susu dingin dengan manis alami dan aroma karamel khas gula aren nusantara. Paling pas untuk menemani obrolan santai di sore hari.'),
(20, 'coffee-vanilla-latte', 'Coffee Vanilla Latte', 'kopi', 12000, 'coffee-vanilla-latte.jpg', '#f0c66b', 0, 'Kopi susu dingin yang lembut dengan tambahan aroma vanila yang harum dan menenangkan. Cocok untuk mengembalikan mood di tengah padatnya aktivitas.'),
(21, 'coffee-caramel-latte', 'Coffee Caramel Latte', 'kopi', 12000, 'coffee-caramel-latte.jpg', '#a7f06b', 0, 'Paduan espresso, susu dingin, dan saus karamel dengan rasa manis legit yang memanjakan lidah. Pas dinikmati saat ingin minuman kopi yang terasa spesial.'),
(22, 'matcha-latte', 'Matcha Latte', 'non-kopi', 15000, 'matcha.jpg', '#A9C48A', 1, 'Minuman matcha susu dengan rasa teh hijau yang lembut. Pilihan untuk kamu yang ingin segar tanpa kopi.'),
(23, 'matcha-strawberry', 'Matcha Strawberry', 'non-kopi', 18000, 'matcha-strawberry.jpg', '#76e4a7', 1, 'Kombinasi unik antara matcha latte yang creamy dengan lapisan selai stroberi yang asam manis segar. Pilihan seru buat kamu yang suka eksplorasi rasa baru.'),
(24, 'greentea', 'Greentea', 'non-kopi', 10000, 'greentea.jpg', '#82dd9e', 0, 'Teh hijau dingin dengan aroma melati yang harum dan tingkat kemanisan yang pas. Minuman ringan yang paling ampuh menghilangkan dahaga.'),
(25, 'thaitea', 'Thaitea', 'non-kopi', 10000, 'thaitea.jpg', '#cc7045', 0, 'Teh khas Thailand bercita rasa pekat dan berempah yang dipadukan dengan susu creamy. Teman setia untuk menyegarkan hari setelah beraktivitas di luar ruangan.'),
(26, 'red-velvet', 'Red Velvet', 'non-kopi', 8000, 'red-velvet.jpg', '#D2605F', 0, 'Minuman red velvet dengan rasa manis yang lembut dan warna merah yang menarik.'),
(27, 'taro', 'Taro', 'non-kopi', 8000, 'taro.jpg', '#B9A5D8', 0, 'Minuman taro berwarna ungu dengan rasa manis dan gurih yang khas.'),
(28, 'sempol', 'Sempol', 'jajanan', 1000, 'sempol.jpg', '#E9B77A', 0, 'Jajanan sempol yang gurih, pas dinikmati bersama minuman favoritmu.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
