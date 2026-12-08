-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gostitelj: 127.0.0.1
-- Čas nastanka: 08. dec 2026 ob 22.28
-- Različica strežnika: 10.4.32-MariaDB
-- Različica PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Zbirka podatkov: `atletika`
--

-- --------------------------------------------------------

--
-- Struktura tabele `discipline`
--

CREATE TABLE `discipline` (
  `id` int(11) NOT NULL,
  `uporabnik_id` int(11) NOT NULL,
  `ime` varchar(100) NOT NULL,
  `opis` text NOT NULL,
  `slika` varchar(255) DEFAULT NULL,
  `datum_dodajanja` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_slovenian_ci;

--
-- Odloži podatke za tabelo `discipline`
--

INSERT INTO `discipline` (`id`, `uporabnik_id`, `ime`, `opis`, `slika`, `datum_dodajanja`) VALUES
(1, 1, '100m', 'Šprint na kratki razdalji, pri katerem tekmovalci poskušajo čim hitreje preteči 100 metrov.', NULL, '2026-12-08 17:12:37'),
(2, 1, '400m', 'The 400 metres at the Summer Olympics has been contested since the first edition of the multi-sport event. The men\'s 400 m has been present on the Olympic athletics programme since 1896 but nearly seventy years passed before the introduction of the women\'s 400 m, which has been held continuously since the 1964 Games. It is the most prestigious 400 m race at elite level. The competition format typically has two qualifying rounds leading to a final race between eight athletes.\r\n\r\nThe Olympic record for the men\'s race was set in 2016, and the record for the women\'s race was set in 2024. Wayde van Niekerk holds the men\'s record of 43.03 seconds, breaking world and Olympic records that had been held by Michael Johnson since 1999 and 1996 respectively. Marileidy Paulino is the women\'s record holder at 48.17 seconds. The men\'s world record has been broken several times at the Olympics: in 1912, 1932, 1960, 1968, and 2', 'slike/978a34ec380286a6e4228b3248b53958.jpg', '2026-12-08 18:27:06'),
(3, 2, '10000m', 'blaafafaifi', 'slike/43bbe42b885d377770f4736b8506d63e.png', '2026-12-08 18:36:57'),
(4, 1, '100m', 'r6ru7ikt6r8lor68to', 'slike/a45add2ced0de2d9e4083d4e50c4b450.jpg', '2026-12-08 20:41:40'),
(5, 1, '200m', 'tgnuniodsvijpmsvijmspvfmspjmvfsijkpmspvkmsvcmsv', 'slike/c6b3c21bc2ae27671e27bfb7bc480129.jpg', '2026-12-08 21:00:20');

-- --------------------------------------------------------

--
-- Struktura tabele `uporabniki`
--

CREATE TABLE `uporabniki` (
  `id` int(11) NOT NULL,
  `ime` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `geslo` varchar(255) NOT NULL,
  `datum_registracije` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_slovenian_ci;

--
-- Odloži podatke za tabelo `uporabniki`
--

INSERT INTO `uporabniki` (`id`, `ime`, `email`, `geslo`, `datum_registracije`) VALUES
(1, 'ŽIGA MIRT', 'mirtziga@gmail.com', '$2y$10$2rbNssU0wFbmVFJ0UNy4d.6SxQ5Q4lygla5n2M7AVQgTwrhY2mH06', '2026-12-08 16:58:41'),
(2, 'melita zaksek', 'melitazaksek@gmail.com', '$2y$10$lEhmuiezf6ITjINMiocyQuR/v7cRxRc7DQO5cgCwmRTQ0qcne61nu', '2026-12-08 18:35:16');

--
-- Indeksi zavrženih tabel
--

--
-- Indeksi tabele `discipline`
--
ALTER TABLE `discipline`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uporabnik_id` (`uporabnik_id`);

--
-- Indeksi tabele `uporabniki`
--
ALTER TABLE `uporabniki`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT zavrženih tabel
--

--
-- AUTO_INCREMENT tabele `discipline`
--
ALTER TABLE `discipline`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT tabele `uporabniki`
--
ALTER TABLE `uporabniki`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Omejitve tabel za povzetek stanja
--

--
-- Omejitve za tabelo `discipline`
--
ALTER TABLE `discipline`
  ADD CONSTRAINT `discipline_ibfk_1` FOREIGN KEY (`uporabnik_id`) REFERENCES `uporabniki` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
