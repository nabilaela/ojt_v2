-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for jdi_cms
CREATE DATABASE IF NOT EXISTS `jdi_cms` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `jdi_cms`;

-- Dumping structure for table jdi_cms.posts
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table jdi_cms.posts: ~1 rows (approximately)
DELETE FROM `posts`;
INSERT INTO `posts` (`id`, `title`, `content`, `image`, `created_at`) VALUES
	(7, 'Sertifikasi Barista Resmi BNSP: Langkah Profesional untuk Karier Cemerlang di Dunia Kopi', 'Di era di mana kopi bukan hanya minuman—tapi gaya hidup—profesi barista telah naik kelas menjadi bagian dari ekosistem pariwisata, kuliner, dan hospitality yang profesional. Namun, bagaimana Anda membuktikan bahwa keterampilan menyeduh kopi Anda benar-benar layak diakui secara nasional?\r\n\r\nJawabannya: Sertifikasi Barista resmi dari Lembaga Sertifikasi Profesi (LSP) Pariwisata Jana Dharma Indonesia, yang dikeluarkan di bawah naungan Badan Nasional Sertifikasi Profesi (BNSP).\r\n\r\nApa Itu Sertifikasi Barista BNSP?\r\n\r\nSertifikasi ini merupakan pengakuan resmi bahwa seorang barista telah memenuhi standar kompetensi nasional dalam bidang penyajian kopi dan pelayanan terkait. Skema sertifikasi menggunakan kode resmi:\r\nSKM/1602/00009/2/2022/34 dengan level Okupasi dan judul Barista.\r\n\r\nTidak hanya fokus pada teknik menyeduh kopi, sertifikasi ini mencakup 33 unit kompetensi yang sangat relevan dengan dunia kerja nyata—mulai dari pelayanan pelanggan, kebersihan, keselamatan kerja, hingga pengembangan produk minuman kopi.\r\n\r\nBeberapa Unit Kompetensi Utama:\r\n• Mengembangkan Produk Minuman Kopi\r\n• Menyediakan Layanan Makanan dan Minuman\r\n• Melaksanakan Prosedur Keselamatan Makanan\r\n• Menangani Keluhan dan Konflik Pelanggan\r\n• Berkomunikasi dalam Bahasa Inggris (Operasional Dasar & Lanjutan)\r\n• Mengoperasikan Peralatan Barista\r\n• Memproses Transaksi Keuangan\r\n\r\nDengan cakupan yang komprehensif, sertifikasi ini memastikan Anda tidak hanya jago seduh kopi—tapi juga siap menjadi profesional pariwisata dan hospitality yang utuh.\r\n\r\nMengapa Harus Mengambil Sertifikasi Ini?\r\n✓ Diakui Secara Nasional oleh Industri\r\n✓ Sertifikat BNSP berlaku seumur hidup dan diakui oleh hotel, kafe, restoran, hingga perusahaan ekspor  kopi di seluruh Indonesia—bahkan menjadi nilai tambah saat melamar kerja di luar negeri.\r\n✓ Proses Sertifikasi Transparan dan Profesional\r\n\r\nPenilaian dilakukan melalui:\r\n• Observasi langsung\r\n• Tanya jawab teknis\r\n• Studi kasus berbasis dunia nyata\r\n• Semua sesuai standar BNSP, dengan umpan balik konstruktif dari asesor berpengalaman.\r\n\r\nDidukung Panduan dan Pendampingan LSP menyediakan bimbingan lengkap untuk:\r\n✓ Menyusun dokumen administrasi\r\n✓ Memilih bukti kerja (portfolio)\r\n✓ Simulasi asesmen\r\nSehingga Anda datang ke sesi sertifikasi dalam kondisi siap 100%.\r\n\r\nJadwal Fleksibel & Fasilitas Nyaman\r\nDirancang untuk para profesional yang tetap bekerja, sertifikasi ini menawarkan jadwal yang bisa disesuaikan. Selama asesmen, peserta juga mendapatkan:\r\n\r\nCoffee break & snack\r\nPerlengkapan barista profesional\r\n\r\nSyarat Pendaftaran Sertifikasi Barista\r\nUntuk mendaftar, calon peserta harus memenuhi persyaratan dasar, administrasi, dan portofolio (jika sertifikasi ulang):\r\n\r\nA. Persyaratan Dasar\r\nMemiliki pengalaman kerja minimal 12 bulan di bidang terkait (dibuktikan dengan surat rekomendasi) atau\r\npernah mengikuti pelatihan relevan (sertifikat pendukung).\r\n\r\nB. Persyaratan Administrasi\r\n• Ijazah terakhir\r\n• Fotokopi KTP\r\n• Pas foto 3x4 (4 lembar, hardfile)\r\n• Curriculum Vitae (CV)\r\n• Portfolio (jika ada)\r\n\r\nC. Untuk Sertifikasi Ulang\r\n• Memiliki sertifikat BNSP sebelumnya\r\n• Pengalaman kerja berkelanjutan minimal 2 tahun\r\n\r\nCara Mendaftar\r\nPendaftaran bisa dilakukan secara online melalui website resmi lsppariwisata.com.\r\nJika membutuhkan bantuan, tim LSP siap membantu via:\r\n\r\nWhatsApp: +62 851 9163 0530 / +62 823 2279 5991 / +62 821 3723 1768\r\nTelepon: (0274) 543 761\r\nEmail: lspp.janadharmaindonesia@gmail.com\r\nInstagram: @jana_dharma_indonesia\r\nAlamat Kantor: Jl. Arimbi No. 01, Kragilan, Sinduadi, Kec. Mlati, Kab. Sleman, Yogyakarta', '1764308769_woman-barista-coffee-shop-preparing-coffee.jpg', '2025-11-28 12:46:09');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
