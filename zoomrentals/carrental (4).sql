-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2025 at 09:03 PM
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
-- Database: `carrental`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `BookingID` int(11) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `VehicleID` int(11) NOT NULL,
  `PickupLocation` varchar(100) NOT NULL,
  `PickupDate` datetime NOT NULL,
  `ReturnLocation` varchar(100) NOT NULL,
  `ReturnDate` datetime NOT NULL,
  `BookingStatus` enum('Booked','Completed','Cancelled') NOT NULL,
  `PromoCode` varchar(6) DEFAULT NULL,
  `BookingDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`BookingID`, `CustomerID`, `VehicleID`, `PickupLocation`, `PickupDate`, `ReturnLocation`, `ReturnDate`, `BookingStatus`, `PromoCode`, `BookingDate`) VALUES
(31250, 18, 105700, 'Pavillion', '2025-06-26 00:39:00', 'Pavillion', '2025-06-27 00:39:00', 'Booked', NULL, '2025-06-25'),
(31251, 18, 108900, 'Pavillion', '2025-06-26 00:41:00', 'Pavillion', '2025-06-28 00:41:00', 'Booked', NULL, '2025-06-25'),
(31252, 18, 107900, 'Kolej Dahlia', '2025-06-26 00:43:00', 'Kolej Dahlia', '2025-06-27 00:43:00', 'Booked', NULL, '2025-06-25'),
(31253, 18, 115120, 'Pavillion', '2025-06-26 00:46:00', 'Kolej Dahlia', '2025-06-26 00:46:00', 'Booked', 'sdaasd', '2025-06-25'),
(31254, 18, 115121, 'Pavillion', '2025-06-26 00:50:00', 'Kolej Dahlia', '2025-06-27 00:50:00', 'Booked', NULL, '2025-06-25'),
(31255, 18, 105900, 'Pavillion', '2025-06-10 01:28:00', 'Kolej Dahlia', '2025-06-12 01:28:00', 'Booked', '12345', '2025-06-25'),
(31256, 18, 115123, 'Pavillion', '2025-06-09 01:38:00', 'Pavillion', '2025-06-14 01:38:00', 'Booked', '16HA', '2025-06-25');

-- --------------------------------------------------------

--
-- Table structure for table `cash`
--

CREATE TABLE `cash` (
  `PaymentID` int(11) NOT NULL,
  `CashReceivedBy` varchar(100) DEFAULT NULL,
  `ReceiptSerial` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cash`
--

INSERT INTO `cash` (`PaymentID`, `CashReceivedBy`, `ReceiptSerial`) VALUES
(9, '1234', NULL),
(11, '1234', NULL),
(12, '1234', NULL),
(14, '98724', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `creditcard`
--

CREATE TABLE `creditcard` (
  `PaymentID` int(11) NOT NULL,
  `CardHolderName` varchar(100) DEFAULT NULL,
  `CardNumber` varchar(20) DEFAULT NULL,
  `CardExpiry` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `creditcard`
--

INSERT INTO `creditcard` (`PaymentID`, `CardHolderName`, `CardNumber`, `CardExpiry`) VALUES
(8, 'MEEEEEE', 'DNA1809', '06/26'),
(10, 'MEEEEEE', '12345', 'sadasd'),
(13, 'MEEEEEE', 'DNA9017', '07/27');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CustomerID` int(10) NOT NULL,
  `FullName` varchar(100) DEFAULT NULL,
  `DriversLicenseNum` varchar(50) DEFAULT NULL,
  `Nationality` varchar(50) DEFAULT NULL,
  `DateOfBirth` date DEFAULT NULL,
  `Gender` varchar(10) DEFAULT NULL,
  `ContactNum` int(20) DEFAULT NULL,
  `Membership` enum('PREMIUM','FREE','','') DEFAULT NULL,
  `TotalPromoCodes` int(7) DEFAULT 0,
  `Password` varchar(255) NOT NULL,
  `TotalSpent` decimal(10,2) NOT NULL,
  `RentalsOrdered` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`CustomerID`, `FullName`, `DriversLicenseNum`, `Nationality`, `DateOfBirth`, `Gender`, `ContactNum`, `Membership`, `TotalPromoCodes`, `Password`, `TotalSpent`, `RentalsOrdered`) VALUES
(18, 'Ian', 'DRV1060', 'Malaysian', '2003-06-25', 'Male', 163368579, '', 0, '$2y$10$0f/WT1JOBHkfc9SziWO2CeJLCIV1Y1gGjz1ONeV6090kECvny4u5K', 0.00, 1),
(1227, 'DNA', 'DNA1227', 'Malaysian', '2023-06-23', 'Non-binary', 1234567, 'PREMIUM', 1, '', 0.00, 0),
(2222, 'Felycianna Entang', 'ABC234', 'MALAYSIAN', '2025-12-21', 'FEMALE', 11223344, 'PREMIUM', 0, '', 0.00, 0),
(3333, 'Jeon Jungkook\r\n', 'JJK123', 'KOREAN', '2025-09-01', 'MALE', 6132564, 'PREMIUM', 0, '', 0.00, 0),
(4444, 'Samuel Agal Dicky', 'SAD190', 'MALAYSIAN', '2025-06-05', 'MALE', 13345679, 'FREE', 0, '', 0.00, 0),
(5555, 'Damia Amirah', 'DA777', 'MALAYSIAN', '2025-12-25', 'FEMALE', 11789456, 'PREMIUM', 0, '', 0.00, 0),
(6666, 'Najwa Atma', 'NA666', 'MALAYSIAN', '2025-12-27', 'FEMALE', 1456798, 'FREE', 0, '', 0.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `customer_extend`
--

CREATE TABLE `customer_extend` (
  `RentalsOrdered` int(11) NOT NULL,
  `TotalSpent` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inspection`
--

CREATE TABLE `inspection` (
  `InspectionID` int(11) NOT NULL,
  `CustomerID` int(11) DEFAULT NULL,
  `InspectionDate` date DEFAULT NULL,
  `InspectionType` enum('Pre-Delivery Inspection (before delivering the car)','Final Inspection (after pickup by staff)','Maintenance Check') DEFAULT NULL,
  `FuelLevel` int(2) DEFAULT NULL,
  `Mileage` int(11) DEFAULT NULL,
  `TotalPickup` int(3) DEFAULT NULL,
  `TotalReturn` int(3) DEFAULT NULL,
  `MissedInspection` int(11) DEFAULT NULL,
  `StaffID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inspection`
--

INSERT INTO `inspection` (`InspectionID`, `CustomerID`, `InspectionDate`, `InspectionType`, `FuelLevel`, `Mileage`, `TotalPickup`, `TotalReturn`, `MissedInspection`, `StaffID`) VALUES
(1, 2222, '2025-06-25', '', 5, 20, 3, 3, 2, 1234);

-- --------------------------------------------------------

--
-- Table structure for table `monthlysalesrecord`
--

CREATE TABLE `monthlysalesrecord` (
  `RecordID` int(11) NOT NULL,
  `YearMonth` date NOT NULL,
  `TotalSales` decimal(10,2) NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `CreatedBy` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `PaymentID` int(11) NOT NULL,
  `BookingID` int(11) NOT NULL,
  `AmountPaid` decimal(10,2) NOT NULL,
  `PaymentStatus` enum('COMPLETED','PENDING','FAILED','REFUNDED') NOT NULL,
  `PaymentMethod` enum('Credit Card','Cash') NOT NULL,
  `PaymentDate` date NOT NULL,
  `CustomerID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`PaymentID`, `BookingID`, `AmountPaid`, `PaymentStatus`, `PaymentMethod`, `PaymentDate`, `CustomerID`) VALUES
(8, 31250, 70.00, 'COMPLETED', '', '2025-06-25', 18),
(9, 31251, 900.00, 'COMPLETED', 'Cash', '2025-06-25', 18),
(10, 31252, 90.00, 'COMPLETED', '', '2025-06-25', 18),
(11, 31253, 0.00, 'COMPLETED', 'Cash', '2025-06-25', 18),
(12, 31254, 420.00, 'COMPLETED', 'Cash', '2025-06-25', 18),
(13, 31255, 256.50, 'COMPLETED', '', '2025-06-25', 18),
(14, 31256, 1482.00, 'COMPLETED', 'Cash', '2025-06-25', 18);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` int(11) NOT NULL,
  `StaffName` varchar(100) DEFAULT NULL,
  `Department` enum('Sales','Inspector','','') DEFAULT NULL,
  `StaffPosition` enum('Senior Staff','Junior Staff','','') DEFAULT NULL,
  `ClockIn` time DEFAULT NULL,
  `ClockOut` time DEFAULT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `StaffName`, `Department`, `StaffPosition`, `ClockIn`, `ClockOut`, `Password`) VALUES
(1234, 'He love my nunu', 'Inspector', 'Senior Staff', '08:00:00', '13:00:00', ''),
(98724, 'hehehe', 'Inspector', 'Senior Staff', '07:50:00', '17:50:00', '');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `VehicleID` int(11) NOT NULL,
  `VehicleType` enum('Car','Van') NOT NULL,
  `VehicleBrand` enum('Perodua','Proton','Nissan','Toyota') NOT NULL,
  `VehicleModel` varchar(50) NOT NULL,
  `PlateNum` varchar(20) NOT NULL,
  `Availability` enum('Available','Rented','Maintenance') NOT NULL,
  `RentPrice` double NOT NULL,
  `LifetimeRentalCount` int(11) NOT NULL,
  `MonthlyRentalFrequency` int(11) DEFAULT 0,
  `Seaters` enum('5 seater','7 seater','11 seater','14 seater') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle`
--

INSERT INTO `vehicle` (`VehicleID`, `VehicleType`, `VehicleBrand`, `VehicleModel`, `PlateNum`, `Availability`, `RentPrice`, `LifetimeRentalCount`, `MonthlyRentalFrequency`, `Seaters`) VALUES
(105700, 'Car', 'Perodua', 'Viva', 'QTN 2033D', '', 70, 120, 20, '5 seater'),
(105900, 'Car', 'Proton', 'Axia', 'QTF 1507', '', 90, 65, 18, '5 seater'),
(107900, 'Car', 'Perodua', 'Myvi', 'QAM 6652', '', 90, 67, 33, '7 seater'),
(108900, 'Car', 'Perodua', 'Camry Hybrid', 'QAB 9132', '', 450, 56, 13, '5 seater'),
(115120, 'Car', 'Proton', 'Iriz', 'QAM 3587', '', 120, 78, 12, '5 seater'),
(115121, 'Car', 'Toyota', 'Vellfire', 'QAV 5621', '', 420, 150, 30, '7 seater'),
(115122, 'Car', 'Toyota', 'Avanza', 'QAY 3740', 'Available', 160, 123, 26, '7 seater'),
(115123, 'Van', 'Toyota', 'Hiace', 'QCB 8105', '', 260, 57, 14, '11 seater'),
(115124, 'Van', 'Nissan', 'Urvan NV350', 'QAK 2294', 'Available', 320, 67, 18, '14 seater');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`BookingID`),
  ADD KEY `fk_vehicle` (`VehicleID`),
  ADD KEY `fk_booking_customer` (`CustomerID`);

--
-- Indexes for table `cash`
--
ALTER TABLE `cash`
  ADD PRIMARY KEY (`PaymentID`);

--
-- Indexes for table `creditcard`
--
ALTER TABLE `creditcard`
  ADD PRIMARY KEY (`PaymentID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `customer_extend`
--
ALTER TABLE `customer_extend`
  ADD PRIMARY KEY (`RentalsOrdered`);

--
-- Indexes for table `inspection`
--
ALTER TABLE `inspection`
  ADD PRIMARY KEY (`InspectionID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `StaffID` (`StaffID`);

--
-- Indexes for table `monthlysalesrecord`
--
ALTER TABLE `monthlysalesrecord`
  ADD PRIMARY KEY (`RecordID`),
  ADD KEY `CreatedBy` (`CreatedBy`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`PaymentID`),
  ADD KEY `fk_booking` (`BookingID`),
  ADD KEY `fk_creditcard_customer` (`CustomerID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`VehicleID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `BookingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31257;

--
-- AUTO_INCREMENT for table `cash`
--
ALTER TABLE `cash`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `creditcard`
--
ALTER TABLE `creditcard`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `CustomerID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6667;

--
-- AUTO_INCREMENT for table `customer_extend`
--
ALTER TABLE `customer_extend`
  MODIFY `RentalsOrdered` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inspection`
--
ALTER TABLE `inspection`
  MODIFY `InspectionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `monthlysalesrecord`
--
ALTER TABLE `monthlysalesrecord`
  MODIFY `RecordID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98725;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `VehicleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115125;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `fk_booking_customer` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_vehicle` FOREIGN KEY (`VehicleID`) REFERENCES `vehicle` (`VehicleID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cash`
--
ALTER TABLE `cash`
  ADD CONSTRAINT `cash_ibfk_1` FOREIGN KEY (`PaymentID`) REFERENCES `payment` (`PaymentID`) ON DELETE CASCADE;

--
-- Constraints for table `creditcard`
--
ALTER TABLE `creditcard`
  ADD CONSTRAINT `creditcard_ibfk_1` FOREIGN KEY (`PaymentID`) REFERENCES `payment` (`PaymentID`) ON DELETE CASCADE;

--
-- Constraints for table `inspection`
--
ALTER TABLE `inspection`
  ADD CONSTRAINT `inspection_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`),
  ADD CONSTRAINT `inspection_ibfk_2` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`);

--
-- Constraints for table `monthlysalesrecord`
--
ALTER TABLE `monthlysalesrecord`
  ADD CONSTRAINT `monthlysalesrecord_ibfk_1` FOREIGN KEY (`CreatedBy`) REFERENCES `staff` (`StaffID`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `fk_booking` FOREIGN KEY (`BookingID`) REFERENCES `booking` (`BookingID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_creditcard_customer` FOREIGN KEY (`CustomerID`) REFERENCES `customer` (`CustomerID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
