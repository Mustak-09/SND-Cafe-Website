-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2025 at 03:16 PM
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
-- Database: `online_cafe`
--

-- --------------------------------------------------------

--
-- Table structure for table `mst_admin`
--

CREATE TABLE `mst_admin` (
  `id` int(10) NOT NULL,
  `user` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_admin`
--

INSERT INTO `mst_admin` (`id`, `user`, `email`, `pass`, `phone`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin@1234', '7410253980');

-- --------------------------------------------------------

--
-- Table structure for table `mst_category`
--

CREATE TABLE `mst_category` (
  `cid` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_category`
--

INSERT INTO `mst_category` (`cid`, `category_name`, `category_image`) VALUES
(8, 'Pizza', 'upload/pizza.jpg'),
(9, 'Coffee', 'upload/coffee.jpg'),
(10, 'Shake', 'upload/choco-malt-shake.jpg'),
(11, 'Fries', 'upload/fries.jpg'),
(12, 'Burger', 'upload/Burger.jpg'),
(13, 'Sandwich', 'upload/sandiwich.jpg'),
(15, 'Maggi', 'upload/maggi.jpg'),
(16, 'Non-Veg', 'upload/chicken.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `mst_city`
--

CREATE TABLE `mst_city` (
  `cid` int(11) NOT NULL,
  `city_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_city`
--

INSERT INTO `mst_city` (`cid`, `city_name`) VALUES
(1, 'Ichalkaranji'),
(2, 'Hatkanangale'),
(3, 'Kabnur'),
(4, 'Khotwadi'),
(5, 'Vadgaon'),
(6, 'Tardal');

-- --------------------------------------------------------

--
-- Table structure for table `mst_enquiry`
--

CREATE TABLE `mst_enquiry` (
  `eid` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` bigint(10) NOT NULL,
  `query` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_enquiry`
--

INSERT INTO `mst_enquiry` (`eid`, `first_name`, `last_name`, `email`, `phone_number`, `query`) VALUES
(1, 'abc', 'def', 'abc@gmail.com', 9988775544, 'sfsfdsdfsfdsff'),
(2, 'abc', 'def', 'abc@gmail.com', 9988775544, 'sfsfdsdfsfdsff');

-- --------------------------------------------------------

--
-- Table structure for table `mst_order`
--

CREATE TABLE `mst_order` (
  `oid` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `product_price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `Total` int(11) NOT NULL,
  `Time` datetime NOT NULL DEFAULT current_timestamp(),
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_order`
--

INSERT INTO `mst_order` (`oid`, `uid`, `pid`, `product_price`, `quantity`, `Total`, `Time`, `status`) VALUES
(30, 1, 7, 250, 1, 250, '2024-12-12 12:33:31', 2),
(33, 1, 31, 159, 1, 159, '2024-12-12 13:20:33', 2),
(36, 1, 9, 250, 1, 250, '2025-01-11 15:59:55', 2),
(37, 1, 18, 150, 2, 300, '2025-01-18 12:09:38', 2),
(38, 1, 9, 250, 1, 250, '2025-01-20 10:21:01', 2),
(39, 1, 9, 250, 1, 250, '2025-01-20 10:22:41', 2),
(46, 6, 9, 250, 1, 250, '2025-02-09 19:31:40', 1),
(48, 7, 18, 150, 1, 150, '2025-02-09 19:44:25', 1),
(49, 7, 23, 199, 1, 199, '2025-02-09 19:44:29', 1),
(50, 5, 17, 200, 1, 200, '2025-02-09 19:45:18', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mst_product`
--

CREATE TABLE `mst_product` (
  `pid` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` int(11) NOT NULL,
  `product_detail` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_rate` int(11) NOT NULL,
  `cid` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `comboo_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_product`
--

INSERT INTO `mst_product` (`pid`, `product_name`, `product_price`, `product_detail`, `product_image`, `product_rate`, `cid`, `status`, `comboo_status`) VALUES
(7, 'Cheese Pizza', 250, ' Pizza with Cheese', 'upload/pizza.jpg', 4, 8, 0, 0),
(9, 'Cold Coffee', 250, '  Cold Coffee', 'upload/cold_coffee.jpg', 3, 9, 0, 0),
(11, 'Hot Coffee', 100, ' Hot Coffee', 'upload/hot_coffee.jpg', 3, 9, 0, 0),
(12, 'Cappuccino', 180, ' Cappuccino is an espresso-based coffee drink that is traditionally prepared with steamed milk including a layer of milk foam.', 'upload/cappuccino.jpg', 4, 9, 0, 0),
(13, 'Humburger', 50, ' Burger King', 'upload/humburger.jpg', 5, 12, 0, 0),
(16, 'Chicken Burger', 70, ' Bread crumbs and milk keep these chicken burgers unbelievably moist and flavourful. Try them ', 'upload/chicken_burger.jpg', 4, 12, 0, 0),
(17, 'Tandoori Pizza', 200, ' This indian style, vegetarian tandoori mushroom pizza is easy to make and delightfully cheesy & tasty.', 'upload/Tandoori-Mushroom-Pizza.jpg', 5, 8, 0, 0),
(18, 'Strowbery Milk Shake', 150, ' Strowbery Milk Shake', 'upload/Strawberry_milk_shake1.jpg', 3, 10, 0, 0),
(19, 'French Fries', 60, ' French Fries', 'upload/french_fries.jpg', 4, 11, 0, 0),
(20, 'Fries Egg Sandwich', 150, ' A quick and easy breakfast, this Fried Egg Sandwich features mayonnaise, avocado, and tomato.', 'upload/fried-egg-sandwich.jpg', 4, 13, 0, 0),
(21, 'Peri-Peri Maggi', 110, ' Want a twist in your regular Maggi? Then try this delicious and spicy Peri Peri Maggi.', 'upload/Peri-Peri-Maggi.jpg', 3, 15, 0, 0),
(22, 'Crispy Chicken 4 Strips', 99, '  crispy fried chicken tenders are golden brown and ready in under 15 minutes.', 'upload/crispy_chicken_4.jpg', 4, 16, 1, 0),
(23, 'Crispy Chicken 10 Strips', 199, ' crispy chicken strips', 'upload/crispy_chicken_10.jpg', 5, 16, 1, 0),
(24, 'Crispy Chicken Pop-Corn (M-Size)', 99, ' Crispy Chicken Pop-Corn (M-Size)', 'upload/m-Chicken-Popcorn.webp', 4, 16, 2, 0),
(25, 'Crispy Chicken Pop-Corn (L-Size)', 199, ' Crispy Chicken Pop-Corn (L-Size)', 'upload/L-popcorn.jpg', 3, 16, 2, 0),
(26, 'Drum Stick', 99, ' 1 Drum Stick in Rs.99/-', 'upload/chicken-leg-1.avif', 4, 16, 3, 0),
(27, 'Drum Stick', 179, ' 2 Drum Stick in Rs.179/-', 'upload/drum-stick2.jpg', 5, 16, 3, 0),
(28, 'Chicken Lollypop - 3Pieces', 120, ' Chicken Lollypop - 3Pieces', 'upload/chicken-lollypop-3.jpg', 3, 16, 4, 0),
(29, 'Chicken Lollypop - 5Pieces', 199, ' Chicken Lollypop - 5Pieces', 'upload/chicken-lollypop-5.jpg', 4, 16, 4, 0),
(30, 'Chicken Lollypop - 8Pieces', 299, ' Chicken Lollypop - 8Pieces', 'upload/chicken-lollypop-8.jpg', 4, 16, 4, 0),
(31, 'Mini Combo', 159, ' 4 strips + crunchy Pop Corn', 'upload/mini-combo.jpg', 5, 16, 0, 1),
(32, 'Special Offer', 250, ' 3 Lollypop + 4 Boneless strips + Popcorn', 'upload/special_offer.jpg', 4, 16, 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `mst_user`
--

CREATE TABLE `mst_user` (
  `uid` int(11) NOT NULL,
  `uname` varchar(255) NOT NULL,
  `upassword` varchar(255) NOT NULL,
  `umobile` varchar(10) NOT NULL,
  `uemail` varchar(255) NOT NULL,
  `uaddress` varchar(255) NOT NULL,
  `city` varchar(50) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mst_user`
--

INSERT INTO `mst_user` (`uid`, `uname`, `upassword`, `umobile`, `uemail`, `uaddress`, `city`, `status`) VALUES
(1, 'abc', '123', '9977885544', 'abc@gmail.com', 'ichalkarnji', '1', 1),
(4, 'Reshma', '456', '9876543210', 'reshma@gmail.com', 'ichalkaranji', '3', 1),
(5, 'xyz', '789', '8794561230', 'xyz@gmail.com', 'Delhi', '1', 1),
(7, 'usman', '1234', '8521479630', 'usman@gmail.com', 'Vasant House, Ground Floor,mumbai', ' 2', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mst_admin`
--
ALTER TABLE `mst_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mst_category`
--
ALTER TABLE `mst_category`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `mst_city`
--
ALTER TABLE `mst_city`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `mst_enquiry`
--
ALTER TABLE `mst_enquiry`
  ADD PRIMARY KEY (`eid`);

--
-- Indexes for table `mst_order`
--
ALTER TABLE `mst_order`
  ADD PRIMARY KEY (`oid`);

--
-- Indexes for table `mst_product`
--
ALTER TABLE `mst_product`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `mst_user`
--
ALTER TABLE `mst_user`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mst_category`
--
ALTER TABLE `mst_category`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `mst_city`
--
ALTER TABLE `mst_city`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mst_enquiry`
--
ALTER TABLE `mst_enquiry`
  MODIFY `eid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mst_order`
--
ALTER TABLE `mst_order`
  MODIFY `oid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `mst_product`
--
ALTER TABLE `mst_product`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `mst_user`
--
ALTER TABLE `mst_user`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
