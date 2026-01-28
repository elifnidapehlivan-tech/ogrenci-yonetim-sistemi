-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 28 Oca 2026, 20:19:25
-- Sunucu sürümü: 10.4.10-MariaDB
-- PHP Sürümü: 7.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `ogrenci_sistemi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ogrenciler`
--

DROP TABLE IF EXISTS `ogrenciler`;
CREATE TABLE IF NOT EXISTS `ogrenciler` (
  `ogrenciler_id` int(11) NOT NULL AUTO_INCREMENT,
  `ogrenciler_ad_soyad` varchar(100) COLLATE utf8mb4_turkish_ci NOT NULL,
  `ogrenciler_no` varchar(50) COLLATE utf8mb4_turkish_ci NOT NULL,
  `ogrenciler_bolum` varchar(100) COLLATE utf8mb4_turkish_ci NOT NULL,
  `ogrenciler_kayıt_tarihi` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ogrenciler_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

--
-- Tablo döküm verisi `ogrenciler`
--

INSERT INTO `ogrenciler` (`ogrenciler_id`, `ogrenciler_ad_soyad`, `ogrenciler_no`, `ogrenciler_bolum`, `ogrenciler_kayıt_tarihi`) VALUES
(1, 'Sude Doğru', '245312014', 'Çocuk Gelişimi', '2025-12-30 11:33:20'),
(2, 'Rümeysa Aksoy', '24531426', 'Laborant ve Veteriner Sağlık', '2025-12-30 11:52:14');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
