-- phpMyAdmin SQL Dump
-- version 3.2.3
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Sep 06, 2016 at 06:59 PM
-- Server version: 5.0.88
-- PHP Version: 5.3.29

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `RecceInc`
--

-- --------------------------------------------------------

--
-- Table structure for table `XS_Admin`
--

CREATE TABLE IF NOT EXISTS `XS_Admin` (
  `id` bigint(20) NOT NULL auto_increment,
  `ref_req_Name_Surname` varchar(255) NOT NULL,
  `req_Email_Address` varchar(255) NOT NULL,
  `req_Password` varchar(255) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

-- Create administrator accounts during deployment. Never store plaintext
-- passwords or production account details in this schema file.
