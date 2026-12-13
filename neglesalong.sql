-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 13. Des, 2026 10:38 AM
-- Tjener-versjon: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `neglesalong`
--

-- --------------------------------------------------------

--
-- Tabellstruktur for tabell `ansatt`
--

CREATE TABLE `ansatt` (
  `ansattID` int(10) UNSIGNED NOT NULL,
  `bilde` varchar(255) DEFAULT NULL,
  `fornavn` varchar(100) NOT NULL,
  `etternavn` varchar(100) NOT NULL,
  `mail` varchar(255) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `rolle` enum('ansatt','admin') NOT NULL DEFAULT 'ansatt'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dataark for tabell `ansatt`
--

INSERT INTO `ansatt` (`ansattID`, `bilde`, `fornavn`, `etternavn`, `mail`, `username`, `password`, `rolle`) VALUES
(1, 'kari.jpg', 'Kari', 'Eksempel', 'kari@example.com', NULL, NULL, 'ansatt'),
(2, NULL, 'Frida', 'Berge', NULL, 'fridatberge@gmail.com', '$2y$12$2qzxB9gTxhYJz56zX1Dsn.tNGufjYIT62VbAqo4Igbo7E5XMtNoi.', 'admin');

-- --------------------------------------------------------

--
-- Tabellstruktur for tabell `behandling`
--

CREATE TABLE `behandling` (
  `behandlingskode` int(10) UNSIGNED NOT NULL,
  `behandlingsnavn` varchar(150) NOT NULL,
  `beskrivelse` text DEFAULT NULL,
  `pris` decimal(10,2) DEFAULT NULL,
  `tid` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dataark for tabell `behandling`
--

INSERT INTO `behandling` (`behandlingskode`, `behandlingsnavn`, `beskrivelse`, `pris`, `tid`) VALUES
(1, 'Manikyr – eksempel', 'Eksempelbehandling for å teste nettsiden.', 450.00, '45 minutter');

-- --------------------------------------------------------

--
-- Tabellstruktur for tabell `kunde`
--

CREATE TABLE `kunde` (
  `kunde_id` int(10) UNSIGNED NOT NULL,
  `fornavn` varchar(100) NOT NULL,
  `etternavn` varchar(100) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `mobil` varchar(30) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dataark for tabell `kunde`
--

INSERT INTO `kunde` (`kunde_id`, `fornavn`, `etternavn`, `mail`, `mobil`, `username`, `password`) VALUES
(1, 'Frida', 'Berge', 'fr@gmail.com', '+47 95441616', 'fridatberge', '1234'),
(2, 'Jeffrey', 'Wong', 'jeffkk@gmail.com', '9014777', 'jeff', '12'),
(3, 'Jen', 'Law', 'jenlaw@gmail.com', '999', 'jen', '$2y$12$kT4MN3mCp26xF2eSblOe8eh3VHDQzfmWJUZkOc589D5gOlMz9rwTy');

-- --------------------------------------------------------

--
-- Tabellstruktur for tabell `timebestilling`
--

CREATE TABLE `timebestilling` (
  `bestillingsnummer` int(10) UNSIGNED NOT NULL,
  `kundenummer` int(10) UNSIGNED NOT NULL,
  `behandlingskode` int(10) UNSIGNED NOT NULL,
  `tid_fra` datetime NOT NULL,
  `tid_til` datetime NOT NULL,
  `ansattID` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dataark for tabell `timebestilling`
--

INSERT INTO `timebestilling` (`bestillingsnummer`, `kundenummer`, `behandlingskode`, `tid_fra`, `tid_til`, `ansattID`) VALUES
(1, 3, 1, '2026-12-18 10:30:00', '2026-12-18 11:30:00', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ansatt`
--
ALTER TABLE `ansatt`
  ADD PRIMARY KEY (`ansattID`),
  ADD UNIQUE KEY `uq_ansatt_username` (`username`);

--
-- Indexes for table `behandling`
--
ALTER TABLE `behandling`
  ADD PRIMARY KEY (`behandlingskode`);

--
-- Indexes for table `kunde`
--
ALTER TABLE `kunde`
  ADD PRIMARY KEY (`kunde_id`),
  ADD UNIQUE KEY `unik_username` (`username`);

--
-- Indexes for table `timebestilling`
--
ALTER TABLE `timebestilling`
  ADD PRIMARY KEY (`bestillingsnummer`),
  ADD KEY `kundenummer` (`kundenummer`),
  ADD KEY `behandlingskode` (`behandlingskode`),
  ADD KEY `ansattID` (`ansattID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ansatt`
--
ALTER TABLE `ansatt`
  MODIFY `ansattID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `behandling`
--
ALTER TABLE `behandling`
  MODIFY `behandlingskode` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kunde`
--
ALTER TABLE `kunde`
  MODIFY `kunde_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `timebestilling`
--
ALTER TABLE `timebestilling`
  MODIFY `bestillingsnummer` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Begrensninger for dumpede tabeller
--

--
-- Begrensninger for tabell `timebestilling`
--
ALTER TABLE `timebestilling`
  ADD CONSTRAINT `fk_timebestilling_ansatt` FOREIGN KEY (`ansattID`) REFERENCES `ansatt` (`ansattID`),
  ADD CONSTRAINT `fk_timebestilling_behandling` FOREIGN KEY (`behandlingskode`) REFERENCES `behandling` (`behandlingskode`),
  ADD CONSTRAINT `fk_timebestilling_kunde` FOREIGN KEY (`kundenummer`) REFERENCES `kunde` (`kunde_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
