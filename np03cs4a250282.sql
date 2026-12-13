-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 06:54 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250282`
--

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `Phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`CustomerID`, `Phone`) VALUES
('C01', '9841000001'),
('C01', '9841000009'),
('C02', '9862000002'),
('C03', '9803000004');

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
('C01', 'Sunita Rai', 'Kathmandu'),
('C02', 'Rajan Thapa', 'Pokhara'),
('C03', 'Anisha Gurung', 'Lalitpur');

-- --------------------------------------------------------

--
-- Table structure for table `Lessons`
--

CREATE TABLE `Lessons` (
  `LessonID` int(11) NOT NULL,
  `SubjectID` int(11) NOT NULL,
  `LessonTitle` varchar(200) NOT NULL,
  `DurationMinutes` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Lessons`
--

INSERT INTO `Lessons` (`LessonID`, `SubjectID`, `LessonTitle`, `DurationMinutes`) VALUES
(1, 1, 'Algebra', 15),
(2, 1, 'Derivative', 40),
(3, 2, 'Rotational motion', 42),
(4, 2, 'Ionic bond', 50),
(5, 3, 'Present tense', 25);

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C01', 'P01'),
(102, 'C01', 'P02'),
(103, 'C02', 'P01');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`) VALUES
('P01', 'Wireless Mouse', 850.00),
('P02', 'USB-C Cable', 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `Subjects`
--

CREATE TABLE `Subjects` (
  `SubjectID` int(11) NOT NULL,
  `SubjectName` varchar(50) NOT NULL,
  `Description` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Subjects`
--

INSERT INTO `Subjects` (`SubjectID`, `SubjectName`, `Description`) VALUES
(1, 'Math', 'Algebra and derivative'),
(2, 'Science', 'Physics and chemistry'),
(3, 'English', 'Different type of tenses'),
(4, 'Computer', 'SQL query');

-- --------------------------------------------------------

--
-- Stand-in structure for view `Subject_Lessons`
-- (See below for the actual view)
--
CREATE TABLE `Subject_Lessons` (
`SubjectName` varchar(50)
,`LessonTitle` varchar(200)
,`DurationMinutes` int(11)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_KathmanduOrders` (
`CustomerName` varchar(100)
,`CustomerCity` varchar(50)
,`OrderID` int(11)
,`ProductName` varchar(100)
,`Price` decimal(10,2)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`Phone`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `Lessons`
--
ALTER TABLE `Lessons`
  ADD PRIMARY KEY (`LessonID`),
  ADD KEY `SubjectID` (`SubjectID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Subjects`
--
ALTER TABLE `Subjects`
  ADD PRIMARY KEY (`SubjectID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Lessons`
--
ALTER TABLE `Lessons`
  MODIFY `LessonID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Subjects`
--
ALTER TABLE `Subjects`
  MODIFY `SubjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `Subject_Lessons`
--
DROP TABLE IF EXISTS `Subject_Lessons`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250282`@`localhost` SQL SECURITY DEFINER VIEW `Subject_Lessons`  AS SELECT `s`.`SubjectName` AS `SubjectName`, `l`.`LessonTitle` AS `LessonTitle`, `l`.`DurationMinutes` AS `DurationMinutes` FROM (`Subjects` `s` join `Lessons` `l` on(`s`.`SubjectID` = `l`.`SubjectID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_KathmanduOrders`
--
DROP TABLE IF EXISTS `vw_KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250282`@`localhost` SQL SECURITY DEFINER VIEW `vw_KathmanduOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Lessons`
--
ALTER TABLE `Lessons`
  ADD CONSTRAINT `Lessons_ibfk_1` FOREIGN KEY (`SubjectID`) REFERENCES `Subjects` (`SubjectID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
