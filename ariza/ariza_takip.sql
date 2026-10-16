-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 19 Ağu 2026, 22:54:34
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `ariza_takip`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `arizalar`
--

CREATE TABLE `arizalar` (
  `id` int(11) NOT NULL,
  `cihaz_adi` varchar(255) NOT NULL,
  `ariza_detay` text NOT NULL,
  `oncelik` enum('Normal','Acil') DEFAULT 'Normal',
  `personel` varchar(100) DEFAULT NULL,
  `departman` varchar(50) DEFAULT NULL,
  `durum` enum('Beklemede','Arıza Giderildi') DEFAULT 'Beklemede',
  `cozum_notu` text DEFAULT NULL,
  `tarih` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `arizalar`
--

INSERT INTO `arizalar` (`id`, `cihaz_adi`, `ariza_detay`, `oncelik`, `personel`, `departman`, `durum`, `cozum_notu`, `tarih`) VALUES
(55, 'Yazıcı ', 'Kağıt sıkışması', 'Acil', 'Dilara Nemli', 'Planlama', 'Arıza Giderildi', 'Giderildi', '2026-04-16 08:41:55'),
(56, 'Projeksiyon', 'Görüntü vermiyor', 'Acil', 'Ayşe Akdağ', 'Muhasebe-Finans', 'Arıza Giderildi', 'Hdmı için doğru port ayarlandı', '2026-04-16 08:42:27'),
(57, 'Bilgisayar', 'Outlook', 'Normal', 'Elif Başarır', 'Muhasebe-Finans', 'Arıza Giderildi', 'Mertcan beye devredildi', '2026-04-16 08:43:34'),
(58, 'Telsiz Telefon', 'Meşgul çalıyor', 'Normal', 'Güvenlik 2', 'Genel', 'Arıza Giderildi', 'Santraldeki sorun çözüldü', '2026-04-16 08:44:18'),
(59, 'Bilgisayar', 'Google', 'Normal', 'Nigar Şen', 'İnsan Kaynakları', 'Arıza Giderildi', 'Giderildi', '2026-04-16 08:44:59'),
(60, 'Kamera', 'Görüntü yok', 'Normal', 'Gözde Yıldıran', 'Planlama', 'Arıza Giderildi', 'Kayıt cihazı yeniden başlatıldı ', '2026-04-16 08:45:52'),
(61, 'Mouse', 'Yok', 'Acil', 'Enis Kahya', 'Yönetim', 'Arıza Giderildi', 'Temin edildi', '2026-04-16 08:46:38'),
(62, 'Yazıcı', 'Değişecek', 'Normal', 'Esra Kolgu', 'Satış-Pazarlama', 'Arıza Giderildi', 'Yazıcı değiştirildi', '2026-04-16 08:47:26'),
(63, 'Bilgisayar', 'Excel ', 'Normal', 'Sadullah İşcan', 'Üretim', 'Arıza Giderildi', 'Yazı boyutu düzenlendi', '2026-04-16 08:48:52'),
(64, 'Yazıcı', 'Kartuş değiştirme', 'Normal', 'Koray Öztürk', 'Üretim', 'Arıza Giderildi', 'Kartuş değiştirildi', '2026-04-16 08:49:28'),
(65, 'Yazıcı ', 'Mürekkep dolumu', 'Normal', 'Sevilay Saygı', 'Planlama', 'Arıza Giderildi', 'Dolum yapıldı', '2026-04-16 08:50:16'),
(66, 'Bilgisayar', 'Arama çubuğu ', 'Normal', 'Dilara Nemli', 'Planlama', 'Arıza Giderildi', 'Aktifleştirildi', '2026-04-16 08:52:14'),
(67, 'Bilgisayar', 'Wi-Fi\r\n', 'Normal', 'Nigar Şen', 'İnsan Kaynakları', 'Arıza Giderildi', 'Şifre ile giriş yapıldı', '2026-04-16 08:52:46'),
(68, 'Kantar', 'Kantar etiketi dil çevirisi', 'Normal', 'Mücahit Kahya', 'Sevkiyat', 'Arıza Giderildi', 'Yasin beye devredildi', '2026-04-16 08:56:45'),
(69, 'Bilgisayar', 'Mail', 'Normal', 'Dilara Nemli', 'Planlama', 'Arıza Giderildi', 'Outlook ile giriş yapıldı', '2026-04-16 08:57:17'),
(71, 'Klavye ', 'Yok', 'Normal', 'Gözde Yıldıran', 'Planlama', 'Arıza Giderildi', 'Temin edildi', '2026-04-16 08:59:35'),
(93, 'Yazıcı ', 'Turuncu rengi pembe çıkarıyor, usb bağlantısı çalışmıyor', 'Acil', 'Sevilay Saygı', 'İnsan Kaynakları', 'Arıza Giderildi', '', '2026-04-30 08:04:03'),
(94, 'Bilgisayar', 'Adobe güncelleme', 'Normal', 'Sevilay Saygı', 'Planlama', 'Arıza Giderildi', 'Güncellendi', '2026-04-30 08:04:31'),
(95, 'Ribon yazıcı', 'Dongle ve usb flash ', 'Normal', 'Erdoğan Arduç', 'Genel', 'Arıza Giderildi', 'Teslim edildi', '2026-04-30 08:06:27'),
(96, 'Vetbil Mobil', 'Kurulum', 'Normal', 'İsmail Kahya ', 'Sevkiyat', 'Arıza Giderildi', '', '2026-04-30 08:07:03'),
(97, 'Plc', 'Silo takibi', 'Acil', 'Ekstruder', 'Üretim', 'Arıza Giderildi', '', '2026-04-30 08:11:30'),
(98, 'Telefon', 'Wp web açılmıyor', 'Normal', 'Vetaş 2 Güvenlik', 'Genel', 'Arıza Giderildi', '', '2026-04-30 08:14:17'),
(100, 'Yazıcı', 'Kurulum', 'Normal', 'Nigar Şen', 'Kalite Kontrol', 'Arıza Giderildi', '', '2026-04-30 08:15:36'),
(101, 'Telsiz telefon', 'Arama kaydına ulaşılamıyor', 'Normal', 'Sedat Çelik', 'Kalite Kontrol', 'Arıza Giderildi', '', '2026-04-30 08:16:39'),
(102, 'El terminali', 'Kurulum ve yetkilendirme', 'Normal', 'Dilara Nemli', 'Planlama', 'Arıza Giderildi', 'Üretimdeki tüm bölümler için yetki verildi. Terminal teslim edildi', '2026-04-30 08:17:09'),
(104, 'Telefon', 'VPN kurulum', 'Acil', 'Harun Gümüş', 'Sevkiyat', 'Arıza Giderildi', '', '2026-04-30 10:38:51'),
(108, 'Deneme', 'Test', 'Normal', 'Deneme ', 'Genel', 'Beklemede', NULL, '2026-05-07 07:06:06'),
(109, 'yazıcı', 'mürekkep\r\n', 'Acil', 'seda', 'Genel', 'Beklemede', NULL, '2026-05-09 20:43:59');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `arizalar`
--
ALTER TABLE `arizalar`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `arizalar`
--
ALTER TABLE `arizalar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
