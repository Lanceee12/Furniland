-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 13, 2025 at 08:03 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `furniland`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cartID` int(10) NOT NULL,
  `userID` int(10) NOT NULL,
  `productID` int(10) NOT NULL,
  `quantity` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productID` int(10) NOT NULL,
  `productName` varchar(30) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `price` float DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `vendorID` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productID`, `productName`, `description`, `price`, `image`, `vendorID`) VALUES
(1, 'Nova Mirror Cabinet', 'Multipurpose cabinet with soft-close mirror doors.', 1780000, '693bae1d55af0_1765518877.png', 1),
(2, 'Arva Bookshelf Tower', 'Vertical bookshelf with 6 tiers, compact yet spacious.', 1299000, '693c2ea23e00e_1765551778.png', 2),
(3, 'Tuscany 2-Door Shoe Rack', 'Space-saving cabinet with ventilated slats and hidden compartments.', 899000, '693c2faecb746_1765552046.png', 3),
(4, 'Chae\'s Study Table + Drawer', 'Study desk with twice side drawer unit and smooth oak finish.', 1675000, '693c31b9e1b6c_1765552569.png', 4),
(5, 'Felix Accent Armchair', 'Mid-century armchair with soft velvet fabric and gold metal legs.', 1950000, '693c32202dcf8_1765552672.png', 1),
(6, 'Zeno Floating Wall Shelf', 'Wall-mounted shelf made of engineered wood and easy to install.', 499000, '693c3260c32cf_1765552736.png', 2),
(7, 'Kyra Dining Set(4 Chairs)', 'Stylish wood table with cushioned chairs perfect for modern homes.', 3790000, '693c3296e83be_1765552790.png', 3),
(8, 'Natura Queen Bed Frame', 'Solid teak wood bed frame with headboard and under-bed storage.', 5600000, '693c32e88387a_1765552872.png', 4),
(9, 'Othello Ergonomic Work Desk', 'Compact desk with cable management and adjustable height shelf.', 2300000, '693c33277d1e8_1765552935.png', 1),
(10, 'Astra Modular Wardrobe', 'Customizeable wardrobe with sliding doors and built-in LED lights.', 3850000, '693c33583c14f_1765552984.png', 2),
(11, 'Verra Minimalist Coffee Table', 'Round table with tempered glass top and matte black steel frame.', 1150000, '693c3398106b6_1765553048.png', 3),
(12, 'Luna Scandinavian Sofa', 'A sleek 3-seater with oak wood legs and washable linen upholstery.', 4299000, '693c33d956832_1765553113.png', 4);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transactionID` int(10) NOT NULL,
  `userID` int(10) NOT NULL,
  `totalPrice` float DEFAULT NULL,
  `transactionDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transactionID`, `userID`, `totalPrice`, `transactionDate`) VALUES
(1, 4, 4649000, '2025-12-12'),
(2, 4, 6150000, '2025-12-12');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_details`
--

CREATE TABLE `transaction_details` (
  `detailID` int(10) NOT NULL,
  `transactionID` int(10) NOT NULL,
  `productID` int(10) NOT NULL,
  `quantity` int(5) DEFAULT NULL,
  `subtotal` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_details`
--

INSERT INTO `transaction_details` (`detailID`, `transactionID`, `productID`, `quantity`, `subtotal`) VALUES
(1, 1, 4, 2, 3350000),
(2, 1, 2, 1, 1299000),
(3, 2, 10, 1, 3850000),
(4, 2, 11, 2, 2300000);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int(10) NOT NULL,
  `username` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(6) NOT NULL,
  `dob` date NOT NULL,
  `role` varchar(6) NOT NULL DEFAULT 'member'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `username`, `email`, `password`, `gender`, `dob`, `role`) VALUES
(1, 'LS015', 'admin@gmail.com', 'adminers', 'male', '1987-01-12', 'admin'),
(2, 'LS016', 'admin2@gmail.com', 'adminers', 'female', '1999-03-20', 'admin'),
(3, 'LS017', 'admin3@gmail.com', 'adminers', 'male', '2001-05-29', 'admin'),
(4, 'shan', 'shn.tw9@gmail.com', 'shanties', 'female', '2005-07-26', 'member'),
(5, 'dummy1', 'dummy1@gmail.com', 'dummyiers', 'male', '2009-05-12', 'member'),
(6, 'dummy2', 'dummy2@gmail.com', 'dummyiers', 'male', '2012-12-12', 'member'),
(7, 'dummy3', 'dummy3@gmail.com', 'dummyiers', 'male', '1990-11-10', 'member');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `vendorID` int(10) NOT NULL,
  `vendorName` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendors`
--

INSERT INTO `vendors` (`vendorID`, `vendorName`, `location`) VALUES
(1, 'Nordico', 'Jakarta Selatan'),
(2, 'Rustika', 'Yogyakarta, DIY'),
(3, 'UrbanNest', 'Surabaya, East Java'),
(4, 'WoodCraft', 'Bandung, West Java');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cartID`),
  ADD KEY `userID` (`userID`),
  ADD KEY `productID` (`productID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productID`),
  ADD KEY `vendorID` (`vendorID`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transactionID`),
  ADD KEY `userID` (`userID`);

--
-- Indexes for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`detailID`),
  ADD KEY `transactionID` (`transactionID`),
  ADD KEY `productID` (`productID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`vendorID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cartID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transactionID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `detailID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `vendorID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`productID`) REFERENCES `products` (`productID`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`vendorID`) REFERENCES `vendors` (`vendorID`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`userID`) REFERENCES `users` (`userID`) ON DELETE CASCADE;

--
-- Constraints for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD CONSTRAINT `transaction_details_ibfk_1` FOREIGN KEY (`transactionID`) REFERENCES `transactions` (`transactionID`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_details_ibfk_2` FOREIGN KEY (`productID`) REFERENCES `products` (`productID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
