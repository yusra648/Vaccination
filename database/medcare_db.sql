-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 19, 2022 at 05:13 AM
-- Server version: 5.7.31
-- PHP Version: 7.4.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medcare_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_appointment`
--

DROP TABLE IF EXISTS `tbl_appointment`;
CREATE TABLE IF NOT EXISTS `tbl_appointment` (
  `parentid` int(11) NOT NULL,
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `child_name` varchar(255) NOT NULL,
  `date_time` varchar(255) NOT NULL,
  `mobile` varchar(35) NOT NULL,
  `hospital_name` varchar(255) NOT NULL,
  `doctor_name` varchar(255) DEFAULT NULL,
  `vaccine_name` varchar(255) NOT NULL,
  `status` varchar(35) NOT NULL DEFAULT 'Requested',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_appointment`
--

INSERT INTO `tbl_appointment` (`parentid`, `id`, `child_name`, `date_time`, `mobile`, `hospital_name`, `doctor_name`, `vaccine_name`, `status`) VALUES
(107, 42, '', '2022-09-16T15:50', '0337-3166016', 'Mri', '', '', 'In Progress'),
(107, 44, 'ali', '2022-09-16T09:11', '03373166016', 'Mri', '', '', 'Rejected'),
(110, 47, '', '2022-09-19T10:05', '03132701320', '', '', 'ipv', 'Vaccinated');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_child`
--

DROP TABLE IF EXISTS `tbl_child`;
CREATE TABLE IF NOT EXISTS `tbl_child` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `bloodgroup` varchar(255) NOT NULL,
  `weight` int(11) NOT NULL,
  `parentid` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_child`
--

INSERT INTO `tbl_child` (`id`, `name`, `age`, `gender`, `dob`, `bloodgroup`, `weight`, `parentid`) VALUES
(25, 'alii', 2, 'Male', '2022-09-16', 'A+ve', 2, 107);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_request`
--

DROP TABLE IF EXISTS `tbl_request`;
CREATE TABLE IF NOT EXISTS `tbl_request` (
  `parentid` int(11) NOT NULL,
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `doses` int(11) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `status` varchar(50) NOT NULL,
  `requestedfor` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_request`
--

INSERT INTO `tbl_request` (`parentid`, `id`, `name`, `doses`, `purpose`, `location`, `phone`, `status`, `requestedfor`) VALUES
(110, 11, 'omijhfgg', NULL, NULL, 'karachi', '', 'Approved', 'Hospital'),
(110, 13, 'ipvsss', 2, '', NULL, NULL, 'Rejected', 'Vaccine');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vaccine`
--

DROP TABLE IF EXISTS `tbl_vaccine`;
CREATE TABLE IF NOT EXISTS `tbl_vaccine` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `Recommendation` int(11) NOT NULL DEFAULT '1',
  `purpose` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_vaccine`
--

INSERT INTO `tbl_vaccine` (`id`, `name`, `Recommendation`, `purpose`) VALUES
(6, 'ipv', 2, 'polio'),
(8, 'ipva', 2, 'polio');

-- --------------------------------------------------------

--
-- Table structure for table `user_form`
--

DROP TABLE IF EXISTS `user_form`;
CREATE TABLE IF NOT EXISTS `user_form` (
  `id` int(255) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `passwordd` varchar(255) NOT NULL,
  `user_type` varchar(255) NOT NULL DEFAULT 'Parent',
  `resettoken` varchar(255) DEFAULT NULL,
  `tokenexpire` date DEFAULT NULL,
  `verificationcode` varchar(255) DEFAULT NULL,
  `isverified` int(10) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=113 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_form`
--

INSERT INTO `user_form` (`id`, `name`, `email`, `passwordd`, `user_type`, `resettoken`, `tokenexpire`, `verificationcode`, `isverified`) VALUES
(107, 'ali', 'ali2109a@aptechgdn.net', '88fd15b38461c36b4275687cef0a748d', 'Parent', NULL, NULL, '7a77dcf8de3d73818e991672f4980684', 1),
(108, 'Mri', 'mri@gmail.com', '88fd15b38461c36b4275687cef0a748d', 'Hospital', NULL, NULL, '7651654a9ec251f91782a5f4c730e519', 1),
(109, 'admin', 'admin@gmail.com', '88fd15b38461c36b4275687cef0a748d', 'Admin', NULL, NULL, '', 1),
(110, 'Taha', 'muhammadtaha2107a@aptechgdn.net', '4d5a6bb36900a0a6ed6e8ae5682fb5ef', 'Parent', NULL, NULL, '2aade686566a88a3dc4241e01c31c978', 1),
(112, 'ghsomi', 'ghs123@gmail.com', '88fd15b38461c36b4275687cef0a748d', 'Hospital', NULL, NULL, NULL, 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
