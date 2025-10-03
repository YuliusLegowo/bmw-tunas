-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2025 at 09:22 AM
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
-- Database: `bmw_tunas`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `katalog`
--

CREATE TABLE `katalog` (
  `id` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL,
  `code_part` varchar(50) DEFAULT NULL,
  `kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `katalog`
--

INSERT INTO `katalog` (`id`, `foto`, `nama`, `warna`, `size`, `harga`, `code_part`, `kategori`) VALUES
(8, 'img/Keyblue.jpeg', 'BMW M Key Case', 'Black', 'All Size Models', 250000.00, 'B82.29.2.355.518', 'Accessories'),
(9, 'img/Keybrown.jpeg', 'BMW Leather Key Case', 'Brown Silver', 'All Size Models', 2500000.00, 'B82.29.2.408.818', 'Accessories'),
(10, 'img/KeyMocha.jpeg', 'BMW Leather Key Case ', 'Mocha Silver', 'All Size Models', 2500000.00, 'B82.29.2.408.819', 'Accessories'),
(11, 'img/pin.jpeg', 'BMW Pin', 'Black', '-', 2500000.00, 'B80.28.2.410.915', 'Accessories'),
(12, 'img/download.jpeg', 'BMW Hub Cap Fix', 'Black', '5 x 112', 2265097.00, '36122455268', 'Accessories'),
(13, 'img/hub.jpg', 'BMW Genuine Hub Cap Kit 50 Years M', 'White', '5 x 120', 4412727.00, '36122455269', 'Accessories'),
(14, 'img/pentil.png', 'BMW Wheels Stud Locks ', 'Black', '-', 1786616.00, '36132453961', 'Accessories'),
(15, 'img/gril.jpg', 'Front Grill Bumper Kidney Double Slat Edition', 'Black', 'Series G 20 2019-202', 3718943.00, '51138072085', 'Accessories'),
(16, 'img/eml.jpg', 'BMW 50 Year M Emblem', 'White', '82mm', 1509150.00, ' 51148087188 - 51148087199', 'Accessories'),
(17, 'img/download (1).jpeg', 'BMW Polo shirt', 'Blue', 'M', 1437503.00, '80142864024', 'Apparels'),
(18, 'img/download__3_-removebg-preview.png', 'BMW T-Shirt', 'Black', 'L', 937675.00, '80142864062', 'Apparels'),
(19, 'img/download (4).jpeg', 'BMW M T-Shirt Men', 'Black', 'M - XL', 1476512.00, '80142864068 - 80142864070', 'Apparels'),
(20, 'img/download__5_-removebg-preview.png', 'BMW M Sweate', 'Black', 'M - L', 2978040.00, '80142864072 - 80142864073', 'Apparels'),
(21, 'img/download__6_-removebg-preview.png', 'BMW M Sweatj Men', 'Orange', 'M - L', 3228195.00, '80142864079 - 80142864082', 'Apparels'),
(22, 'img/download (4).jpeg', 'BMW M T-Shirt Ladies', 'Black', 'S - XL', 1476512.00, '80142864084 - 80142864087', 'Apparels'),
(23, 'img/download__7_-removebg-preview.png', 'BMW M Sweatj Woman', 'Orange', 'M', 2978040.00, '80142864091', 'Apparels'),
(24, 'img/images__2_-removebg-preview.png', 'BMW T-Shirt Unisex', 'Grey', 'XS - XL', 1805533.00, '80142864096 - 80142864101', 'Apparels'),
(25, 'img/download__8_-removebg-preview.png', 'BMW T-Shirt Logo reverse Unisex', 'Light Grey', 'XS - S', 1040819.00, '80142864121 - 80142864128', 'Apparels'),
(26, 'img/80142864140_A_2-removebg-preview.png', 'BMW Polo shirt Logo tonal Ladies', 'Black', 'L', 1364458.00, '80142864142', 'Apparels'),
(27, 'img/download__8_-removebg-preview.png', 'BMW T-Shirt Logo reverse Kids', 'Light Grey', 'XS - S', 693787.00, '80142864152 - 80142864153', 'Apparels'),
(28, 'img/s-l400-removebg-preview.png', 'BMW M Hoodie Logo Unisex', 'Grey', 'XL', 3583296.00, '80142864169', 'Apparels'),
(29, 'img/download (10).jpeg', 'BMW Sweathoo', 'Blue', 'L - XL', 2289416.00, '80142864173 - 80142864174', 'Apparels'),
(30, 'img/80142864185_B_1-removebg-preview.png', 'BMW Sweat hoodie', 'Light Grey', 'L', 2289416.00, '80142864188', 'Apparels'),
(31, 'img/images (3).jpeg', 'BMW M MotorSport M8', 'White', 'M', 1247930.00, '80145A8F262', 'Apparels'),
(32, 'img/80162864014-01_16275-removebg-preview.png', 'BMW Cap', 'Black', '-', 940995.00, '80162864014', 'Cap'),
(33, 'img/download__12_-removebg-preview.png', 'BMW Cap', 'Beige', '-', 940995.00, '80162864015', 'Cap'),
(34, 'img/images__5_-removebg-preview.png', 'BMW Cap', 'Cognac', '- ', 940995.00, '80162864016', 'Cap'),
(35, 'img/images__6_-removebg-preview.png', 'BMW Cap Logo', 'Grey', '-', 699788.00, '80162864018', 'Cap'),
(36, 'img/download (14).jpeg', 'BMW Cap Logo', 'Dark Blue', '-', 699788.00, '80162864019', 'Cap'),
(37, 'img/download__15_-removebg-preview.png', 'BMW Cap Logo Tonal', 'Dark Blue', '-', 699788.00, '80162864020', 'Cap'),
(38, 'img/download (17).jpeg', 'Genuine BMW M Baseball Cap Hat', 'Grey', '-', 953393.00, '80162864021', 'Cap'),
(39, 'img/download__16_-removebg-preview (1).png', 'BMW M Cap', 'Black', '-', 1198070.00, '80162864022', 'Cap'),
(40, 'img/$_57.jpeg', 'BMW MotorSport Cap Flat', 'Black', '-', 886092.00, '801655D0E9', 'Cap'),
(41, 'img/s-l400__1_-removebg-preview.png', 'BMW Duffle Bag', 'Black', 'One Size', 3268140.00, '80222864103', 'Bags'),
(42, 'img/2864104-removebg-preview.png', 'BMW Genuine Duffle Bag', 'Beige', 'One Size', 3268140.00, '80222864104', 'Bags'),
(43, 'img/i-torba-sportowa-dufflebag-bmw-m-czarna-80222864105-removebg-preview.png', 'BMW M Duffle', 'Black', 'L', 5123198.00, '80222864105', 'Bags'),
(44, 'img/i-torba-sportowa-dufflebag-bmw-m-czarna-80222864105-removebg-preview.png', 'BMW M Duffle', 'Black', 'XL', 5591172.00, '80222864106', 'Bags'),
(45, 'img/images-removebg-preview.png', 'BMW M Shoulder', 'Black', 'One Size', 2001585.00, '80222864107', 'Bags'),
(46, 'img/download-removebg-preview.png', 'BMW Shoulder Bag', 'Beige', 'One Size', 2001585.00, '80222864108', 'Bags'),
(47, 'img/images-removebg-preview (1).png', 'BMW Backpack', 'Black', 'One Size', 2508087.00, '80222864109', 'Bags'),
(48, 'img/images-removebg-preview (2).png', 'BMW M Shoulder', 'Cognac', 'One Size', 3017740.00, '80222864111', 'Bags'),
(49, 'img/case_hitam-removebg-preview.png', 'BMW Trolley Suitcase', 'Black', 'One Size', 6055103.00, '80225A7C971', 'Bags'),
(50, 'img/s-l1200.jpg', 'BMW Boardcase Suitcase', 'Black Shiny', 'One Size', 5041798.00, '80225A7C972', 'Bags'),
(51, 'img/images-removebg-preview (3).png', 'BMW M Boardcase Suitcase', 'Dark Grey', 'One Size', 6292991.00, '80225A7C973', 'Bags'),
(52, 'img/download-removebg-preview (1).png', 'BMW M Board Suitcase', 'Red', 'One Size', 6292991.00, '80225A7C974', 'Bags'),
(53, 'img/s-l400 (2).jpg', 'BMW M Trolley Bag', 'Dark Grey Matte', 'One Size', 6994809.00, '80225A7C975', 'Bags'),
(55, 'img/logo pin.jpg', 'M Logo Pin ', '-', '-', 128760.00, '80232152291', 'Accessories'),
(56, 'img/80232864005-plu-responsive.jpg', 'BMW Stick Umbrella', 'Navy Blue', '-', 1552210.00, '80232864005', 'Accessories '),
(57, 'img/s-l1200-removebg-preview.png', 'BMW Pocket Umbrella Ultralight', 'Navy Blue', '-', 664062.00, '80232864006', 'Accessories'),
(58, 'img/images-removebg-preview (5).png', 'BMW M Stick Umbrella', 'Black', '-', 2285270.00, '80232864009', 'Accessories '),
(59, 'img/2295-termokubek-bmw-push-bezowy-330-ml-80232864160-1.jpg', 'BMW Thermo Mug Push', 'Beige', '330 ml', 888147.00, '80232864160', 'Accessories'),
(60, 'img/Termokubek-BMW-Yellow-530-ml-80235A87975.jpg', 'BMW Thermo Mug large sport', 'Yellow', '530 ml', 1054890.00, '80235A87975', 'Accessories'),
(61, 'img/$_57 (1).jpeg', 'BMW Pocket Umbrella Ultralight Black', 'Black', '-', 777161.00, '80235A87976', 'Accessories'),
(63, 'img/80-27-2-353-737-BOE-01.jpg', 'BMW Double Kidney Keyring', 'Black', '-', 1580618.00, '80272353737', 'Accessories '),
(64, 'img/images (9).jpeg', 'BMW Kidney Keyring', 'Black', '-', 608550.00, '80272353738', 'Accessories'),
(65, 'img/images (10).jpeg', 'BMW M Performance Keyring', 'Silver', '-', 1189869.00, '80272454760', 'Accessories'),
(66, 'img/s-l1200 (2).jpg', 'BMW Active Keyring', 'Gold Black', '-', 552574.00, '80272461021', 'Accessories'),
(67, 'img/1086367_x600-removebg-preview.png', 'BMW i Cell Phone Case', 'Multi color', 'Medium', 652851.00, '80282359292', 'Accessories'),
(68, 'img/s-l1200 (3).jpg', 'BMW M Logo Emblem', 'Silver', '-', 98235.00, '80282410915', 'Accessories'),
(69, 'img/images (11).jpeg', 'BMW Miniatur Heritage 1800 ti', 'Silver', '1:8', 2532936.00, '80432454790', 'Accessories'),
(70, 'img/s-l1200 (4).jpg', 'BMW 507 Miniature ', 'Red', '1:8', 2532936.00, '80435A51950', 'Accessories'),
(71, 'img/images (13).jpeg', 'BMW Car Model Miniature X7', 'Scale Blue', '1:8', 3070335.00, '80435A51987', 'Accessories'),
(72, 'img/Miniatura-BMW-i7-G70-118-80435A8F295.jpg', 'BMW i7 (G70)', 'Black', '1:8', 5091750.00, '80435A8F295', 'Accessories'),
(73, 'img/i-miniatura-bmw-i4-m50-g26-1-18-80435a8f296-removebg-preview.png', 'BMW Miniatur i4 M50 G26', 'Matte Blue', '1:8', 4605502.00, '80435A8F296', 'Accessories'),
(74, 'img/80442406539.jpg', 'Miniatur BMW Z4 Puzzle Car', 'Red', '1:32', 431790.00, '80442406539', 'Accessories'),
(75, 'img/11341958_11594d3f-3c5d-46f1-98e4-aa4a0e56fd0e-removebg-preview.png', 'Original MINI R50 R53 R52 Universal Gleitspray', 'White', '250ml', 304319.00, '81229407711', 'Sparepart'),
(76, 'img/Etui-na-klucze-BMW-Sport-82292219909.jpg', 'BMW KeyFob Sport', 'Red', '-', 938374.00, '82292219909', 'Accessories'),
(77, 'img/s-l1200 (6).jpg', 'BMW Key Case ', 'Black', '-', 1071333.00, '82292344033', 'Accessories'),
(78, 'img/71GVpl23rhL.jpg', 'BMW M Performance Keyc ase', 'Blue', '-', 1583987.00, '82292355518', 'Accessories'),
(79, 'img/61ad0tTJFGL.jpg', 'BMW Display Key Case', 'Black', '-', 1570565.00, '82292365436', 'Accessories'),
(80, 'img/20_82292408818_01_5216.jpg', 'BMW M Performance Key Case', 'Brown', '-', 1071333.00, '82292408818', 'Accessories'),
(81, 'img/82292408819_A.jpg', 'BMW Key Case', 'Mocha Silver', '-', 1071333.00, '82292408819', 'Accessories'),
(82, 'img/images (14).jpeg', 'BMW Leather Key Case', 'Black', '-', 1236251.00, '82295A2C220', 'Apparels'),
(83, 'img/images (15).jpeg', 'MW M Performance Key Case', 'Black', '-', 1663889.00, '82295A56C32', 'Accessories'),
(84, 'img/s-l1200 (7).jpg', 'NEW GENUINE BMW CRYSTAL CLARITY KEY CASE', '-', '-', 2644774.00, '82295A56C37', 'Accessories'),
(85, 'img/s-l1200 (8).jpg', 'BMW Genuine Roof Rack Bag Fits', 'Black', 'Series E81 E87 E87 L', 576588.00, '82712289107', 'Sparepart'),
(86, 'img/41OXi6cdyAL.jpg', 'Roof Rack F48', 'Silver', '-', 8471786.00, '82712350126', 'Sparepart'),
(87, 'img/images (16).jpeg', 'Refill Kit BMW Purifying Green Tea', 'Green', '-', 175328.00, '83122285674', 'Cars Care'),
(88, 'img/images (18).jpeg', 'Refill Kit BMW Balancing Amber', 'Purle', '-', 175328.00, '83122285676', 'Cars Care'),
(89, 'img/s-l1200 (9).jpg', 'Refill Kit BMW Vitalizing Woods', 'Yellow', '-', 175328.00, '83122285677', 'Cars Care'),
(90, 'img/51GV9jtfeqL._UF894,1000_QL80_.jpg', 'Refill Kit Fragrance Harmonizing Flowers', 'Purle', '-', 184016.00, '83122285678', 'Cars Care'),
(91, 'img/download (18).jpeg', 'Refill Kit BMW Sparkling Raindrops', 'Blue', '-', 175327.00, '83122285679', 'Cars Care'),
(92, 'img/51npvKPXDlL.jpg', 'BMW Genuine Car Care Interior/Exterior Cleaning Wash Shampoo ', 'White', '100ml', 205479.00, '83122298191', 'Cars Care'),
(93, 'img/s-l400-removebg-preview (1).png', 'BMW MINI Leather Guard Car Care Interior Protection ', 'White', '100ml', 412185.00, '83124A2A7D8', 'Cars Care'),
(94, 'img/$_10.jpeg', 'BMW NATURAL AIR CAR FRESHENER FASCINATING ROOTS REFILL', 'Purle', '-', 203495.00, '83125A04C57', 'Cars Care'),
(95, 'img/51npvKPXDlL.jpg', 'Original BMW Car shampoo ', 'White', '100ml', 235494.00, '83125A16110', 'Cars Care'),
(96, 'img/download (19).jpeg', 'Leather Care Kit BMW', 'White', '250ml', 652329.00, '83125A16457', 'Cars Care'),
(97, 'img/83122285673.jpg', 'Original BMW Starter kit', 'White', '-', 409099.00, '83125A680E7', 'Sparepart'),
(98, 'img/s-l1200 (10).jpg', 'BMW NATURAL AIR CAR FRESHENER GREEN FRESHNESS REFILL', 'Green', '-', 112147.00, '83125A71A34', 'Cars Care'),
(99, 'img/ac34808adb05cb30e9a0976fcd682f7a.jpg', 'Bmw Oem Natural Air Starter Kit', 'White', '-', 498868.00, '83125A7DC77', 'Sparepart'),
(100, 'img/download-removebg-preview (2).png', 'BMW Natural Air Refill Relaxing Ocean', 'Blue', '-', 225610.00, '83125A7DC98', 'Cars Care'),
(101, 'img/images (19).jpeg', 'BMW Natural Air Refill Mountain View ', 'Blue', '-', 225610.00, '83125A7DCA2', 'Cars Care'),
(102, 'img/s-l400.png', 'BMW Natural Air Refill Forest Air', 'Green', '-', 225610.00, '83125A7DCA3', 'Cars Care'),
(103, 'img/s-l400 (3).jpg', 'BMW Natural Air Refill Car Freshener Endless Desert ', 'Orange', '-', 225610.00, '83125A7DCA4', 'Cars Care'),
(104, 'img/images (20).jpeg', 'BMW Natural Air Refill Tropical Forest Limited Edition', 'Blue', '-', 249303.00, '83125A97D49', 'Cars Care'),
(106, 'img/s-l1200 (11).jpg', 'Genuine BMW Petrol Fuel Additive', 'Dark Blue', '100ml', 272810.00, '83195A07750', 'Cars Care'),
(107, 'img/s-l1200 (12).jpg', '6 X Genuine BMW Acetone', 'Silver', '500ml', 271614.00, '83195A260A6', 'Cars Care');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `katalog`
--
ALTER TABLE `katalog`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code_part` (`code_part`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `katalog`
--
ALTER TABLE `katalog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
