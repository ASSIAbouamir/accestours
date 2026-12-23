-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2022 at 08:40 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trp`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `day` varchar(250) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `place` varchar(255) NOT NULL,
  `progId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `name`, `day`, `date`, `place`, `progId`) VALUES
(2, 'sport', 'monday', '2022-09-24 23:44:16', 'plage sidi bouzid', 3),
(5, 'lecture', 'tuesday', '2022-09-25 00:36:54', 'zagoura', 3),
(6, 'others', 'Wednesday ', '2022-09-25 00:36:54', 'Casablanca', 3),
(7, 'voiyage ', 'monday', '2022-09-25 00:39:18', 'Tanjer', 3);

-- --------------------------------------------------------

--
-- Table structure for table `childs`
--

CREATE TABLE `childs` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `bruyant` decimal(10,0) NOT NULL DEFAULT 0,
  `curieux` int(11) NOT NULL,
  `créativité` int(11) NOT NULL,
  `L’égocentrisme` int(11) NOT NULL,
  `concentration` int(11) NOT NULL,
  `Leader` int(11) NOT NULL,
  `Esprit d’équipe` int(11) NOT NULL,
  `Capable` int(11) NOT NULL,
  `Actif` int(11) NOT NULL,
  `Aidant` int(11) NOT NULL,
  `parentID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `childs`
--

INSERT INTO `childs` (`id`, `nom`, `bruyant`, `curieux`, `créativité`, `L’égocentrisme`, `concentration`, `Leader`, `Esprit d’équipe`, `Capable`, `Actif`, `Aidant`, `parentID`) VALUES
(3, 'anass azeroual', '100', 100, 100, 0, 100, 100, 100, 100, 100, 100, 1),
(4, 'Assia bouamir', '10', 20, 30, 40, 50, 60, 70, 80, 90, 100, 2),
(5, 'Ahmed Salma', '10', 20, 10, 20, 10, 20, 10, 30, 10, 20, 2);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `password`, `email`) VALUES
(1, '$2y$10$kT/y9keEtuA8h8ezfuwJf.xKFJsneAc.rFBiSgAxKH405p0BIqWUm', 'demo@example.com'),
(2, '$2y$10$kT/y9keEtuA8h8ezfuwJf.xKFJsneAc.rFBiSgAxKH405p0BIqWUm', 'demo2@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `id` int(11) NOT NULL,
  `progId` int(11) NOT NULL,
  `childId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `program`
--

CREATE TABLE `program` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `program`
--

INSERT INTO `program` (`id`, `name`, `date`) VALUES
(3, 'programme mars', '2022-09-24 23:17:40'),
(4, 'programme nipton', '2022-09-24 23:17:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `job` varchar(255) NOT NULL,
  `photo` varchar(88) NOT NULL,
  `paragraphe` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `nom`, `prenom`, `job`, `photo`, `paragraphe`) VALUES
(1, 'demo@example.com', '$2y$10$kT/y9keEtuA8h8ezfuwJf.xKFJsneAc.rFBiSgAxKH405p0BIqWUm', 'BOUAMIR', 'ASSIA', 'Archetecte', '1.jpg', 'je suis Asssia 19 un archetecte et devlopeur en meme temp j\'ai fait plusieur projet'),
(2, 'demo2@example.com', '$2y$10$kT/y9keEtuA8h8ezfuwJf.xKFJsneAc.rFBiSgAxKH405p0BIqWUm', 'Bouamir', 'maryeme', 'proffesseure', '2.jpg', ' Alhamdulilah, I have completed level two requirements on Fiverr :), Thanks to my Allah and thanks to all clieAlhamdulilah, I have completed level two requirements on Fiverr :), Thanks to my Allah and');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `Activities_fk0` (`progId`);

--
-- Indexes for table `childs`
--
ALTER TABLE `childs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `Childs_fk0` (`parentID`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `Participants_fk0` (`progId`),
  ADD KEY `Participants_fk1` (`childId`);

--
-- Indexes for table `program`
--
ALTER TABLE `program`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `childs`
--
ALTER TABLE `childs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `program`
--
ALTER TABLE `program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `Activities_fk0` FOREIGN KEY (`progId`) REFERENCES `program` (`id`);

--
-- Constraints for table `childs`
--
ALTER TABLE `childs`
  ADD CONSTRAINT `Childs_fk0` FOREIGN KEY (`parentID`) REFERENCES `users` (`id`);

--
-- Constraints for table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `Participants_fk0` FOREIGN KEY (`progId`) REFERENCES `program` (`id`),
  ADD CONSTRAINT `Participants_fk1` FOREIGN KEY (`childId`) REFERENCES `childs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
