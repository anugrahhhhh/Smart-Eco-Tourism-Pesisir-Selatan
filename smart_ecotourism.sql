-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 08, 2026 at 04:09 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_ecotourism`
--

-- --------------------------------------------------------

--
-- Table structure for table `assets`
--

CREATE TABLE `assets` (
  `id` bigint UNSIGNED NOT NULL,
  `destination_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('model_3d','panorama_360','texture','audio') COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conservation_activities`
--

CREATE TABLE `conservation_activities` (
  `id` bigint UNSIGNED NOT NULL,
  `destination_id` bigint UNSIGNED NOT NULL,
  `stakeholder_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('wildlife','marine','forest','coastal','other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'other',
  `status` enum('planned','in_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planned',
  `start_date` datetime NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `volunteers_count` int NOT NULL DEFAULT '0',
  `max_volunteers` int DEFAULT NULL,
  `results` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conservation_activities`
--

INSERT INTO `conservation_activities` (`id`, `destination_id`, `stakeholder_id`, `title`, `description`, `category`, `status`, `start_date`, `end_date`, `volunteers_count`, `max_volunteers`, `results`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'Team Relawan Penghijauan dan Pembersihan Sampah', 'Mari bergabung', 'forest', 'planned', '2026-02-01 12:33:00', '2026-02-07 12:33:00', 100, NULL, 'ayo bersama', 'conservation-activities/Gu8HYcqut8SW73xqEudyk8bzfOxVWDTLuiLVjyxr.jpg', '2026-01-30 22:34:26', '2026-02-07 14:19:45');

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` bigint UNSIGNED NOT NULL,
  `stakeholder_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_description` text COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `view_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `stakeholder_id`, `name`, `slug`, `description`, `full_description`, `location`, `latitude`, `longitude`, `thumbnail`, `gallery`, `status`, `view_count`, `created_at`, `updated_at`) VALUES
(1, 3, 'Pantai Carocok Painan', 'pantai-carocok-painan', 'Pantai Carocok adalah destinasi wisata pantai yang terkenal di Painan, Pesisir Selatan. Pantai ini menawarkan pemandangan laut yang indah dengan pasir putih dan air laut yang jernih.', 'Pantai Carocok Painan merupakan salah satu destinasi wisata unggulan di Kabupaten Pesisir Selatan, Sumatera Barat. Pantai ini terletak di Kota Painan dan menawarkan pemandangan laut yang memukau dengan hamparan pasir putih yang bersih. \r\n\r\nPengunjung dapat menikmati berbagai aktivitas seperti berenang, bermain pasir, atau sekadar menikmati sunset yang menakjubkan. Pantai Carocok juga dilengkapi dengan fasilitas yang memadai seperti gazebo, area parkir yang luas, dan warung-warung makanan yang menyajikan kuliner khas Minangkabau.\r\n\r\nKeunikan Pantai Carocok terletak pada kombinasi antara keindahan alam dengan pelestarian lingkungan yang baik. Kawasan ini terus dikembangkan dengan konsep ekowisata berkelanjutan untuk menjaga kelestarian ekosistem pesisir.', 'Painan, Pesisir Selatan, Sumatera Barat', '-1.35208452', '100.56701594', 'destinations/1IXz7sJ61KuIj8SzygUIjtTdDf9g0CXIuZ0d0Rul.jpg', NULL, 'active', 148, '2026-01-29 08:50:46', '2026-02-07 23:19:50');

-- --------------------------------------------------------

--
-- Table structure for table `educational_contents`
--

CREATE TABLE `educational_contents` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `journal_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `media` json DEFAULT NULL,
  `status` enum('published','draft') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `view_count` int NOT NULL DEFAULT '0',
  `total_reading_time` int NOT NULL DEFAULT '0',
  `engagement_score` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `destination_id` bigint UNSIGNED DEFAULT NULL,
  `type` enum('article','video') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'article',
  `submitted_by_id` bigint UNSIGNED DEFAULT NULL,
  `validated_by_id` bigint UNSIGNED DEFAULT NULL,
  `validation_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `validation_notes` text COLLATE utf8mb4_unicode_ci,
  `validated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `educational_contents`
--

INSERT INTO `educational_contents` (`id`, `title`, `slug`, `content`, `video_url`, `journal_url`, `thumbnail`, `media`, `status`, `view_count`, `total_reading_time`, `engagement_score`, `created_at`, `updated_at`, `destination_id`, `type`, `submitted_by_id`, `validated_by_id`, `validation_status`, `validation_notes`, `validated_at`) VALUES
(1, 'Konservasi Terumbu Karang di Pesisir Selatan', 'konservasi-terumbu-karang-di-pesisir-selatan', 'Terumbu karang merupakan ekosistem laut yang sangat penting bagi kehidupan biota laut. Di kawasan Pesisir Selatan, terumbu karang memiliki peran vital dalam menjaga keseimbangan ekosistem pesisir.\r\n\r\nProgram konservasi terumbu karang di Pantai Carocok melibatkan berbagai pihak termasuk masyarakat lokal, pemerintah daerah, dan organisasi lingkungan. Upaya konservasi meliputi:\r\n\r\n1. Penanaman terumbu karang buatan\r\n2. Edukasi masyarakat tentang pentingnya terumbu karang\r\n3. Pengawasan ketat terhadap aktivitas yang merusak\r\n4. Penelitian berkala tentang kesehatan terumbu karang\r\n\r\nPartisipasi masyarakat sangat penting dalam menjaga kelestarian terumbu karang. Wisatawan diharapkan dapat ikut berkontribusi dengan tidak merusak terumbu karang saat beraktivitas di pantai.', NULL, 'https://journalpublicuho.uho.ac.id/index.php/journal/article/view/1087', 'educational-contents/b5XIePA55CAWt0T4QiUMbhL2kfDj8f08tqVmO4WP.jpg', NULL, 'published', 93, 0, 0, '2026-01-29 08:52:31', '2026-02-08 08:17:30', 1, 'article', NULL, NULL, 'approved', NULL, NULL),
(2, 'Budaya Maritim Masyarakat Painan', 'budaya-maritim-masyarakat-painan', 'Masyarakat Painan memiliki tradisi maritim yang kuat dan telah diwariskan turun-temurun. Kehidupan masyarakat sangat bergantung pada laut, baik sebagai sumber mata pencaharian maupun bagian dari identitas budaya mereka.\r\n\r\nTradisi melaut di Painan mencakup:\r\n\r\n1. Teknik penangkapan ikan tradisional\r\n2. Pembuatan perahu menggunakan metode tradisional\r\n3. Ritual-ritual adat terkait aktivitas melaut\r\n4. Kuliner khas berbahan dasar hasil laut\r\n\r\nPelestarian budaya maritim ini menjadi bagian penting dari pengembangan ekowisata di Pantai Carocok. Wisatawan dapat belajar langsung dari nelayan lokal tentang kehidupan maritim dan kearifan lokal dalam mengelola sumber daya laut.\r\n\r\nInteraksi antara wisatawan dengan masyarakat lokal tidak hanya memberikan pengalaman autentik, tetapi juga membantu meningkatkan perekonomian masyarakat setempat.', NULL, 'https://jurnal.unigal.ac.id/J-KIP/article/view/17085/0', 'educational-contents/eYZpTNfav2ViPK2FNlB4TrXzsjnHh0BC8G74ZQfi.jpg', NULL, 'published', 69, 0, 0, '2026-01-29 08:52:31', '2026-02-07 10:06:30', 1, 'article', NULL, NULL, 'approved', NULL, NULL),
(3, 'Prinsip Ekowisata Berkelanjutan', 'prinsip-ekowisata-berkelanjutan', 'Ekowisata berkelanjutan adalah konsep pariwisata yang meminimalkan dampak negatif terhadap lingkungan dan budaya lokal, sambil memberikan manfaat ekonomi bagi masyarakat setempat.\r\n\r\nPrinsip-prinsip ekowisata yang diterapkan di Pantai Carocok:\r\n\r\n1. Konservasi Lingkungan\r\n   - Menjaga kebersihan pantai\r\n   - Melindungi flora dan fauna lokal\r\n   - Mengelola sampah dengan baik\r\n\r\n2. Pemberdayaan Masyarakat\r\n   - Melibatkan masyarakat lokal dalam pengelolaan\r\n   - Menciptakan lapangan kerja\r\n   - Meningkatkan kesejahteraan ekonomi\r\n\r\n3. Edukasi Pengunjung\r\n   - Memberikan informasi tentang ekosistem pesisir\r\n   - Mengajarkan perilaku wisata yang bertanggung jawab\r\n   - Menumbuhkan kesadaran lingkungan\r\n\r\n4. Pelestarian Budaya\r\n   - Mempertahankan tradisi lokal\r\n   - Menghormati nilai-nilai budaya masyarakat\r\n   - Mempromosikan produk lokal\r\n\r\nDengan menerapkan prinsip-prinsip ini, Pantai Carocok dapat menjadi model ekowisata yang sukses dan berkelanjutan.', NULL, 'https://www.researchgate.net/publication/394506014_EKOWISATA_Konsep_Prinsip_dan_Praktik_Berkelanjutan_di_Era_Disrupsi', 'educational-contents/GfbiwxJ3nUiMQriQsTTOFVX9aickPKtT9V7ySHFS.jpg', NULL, 'published', 105, 0, 0, '2026-01-29 08:52:31', '2026-02-07 10:08:39', 1, 'article', NULL, NULL, 'approved', NULL, NULL),
(5, 'Pemanfaatan Ekowisata Pesisir sebagai Sarana Edukasi Lingkungan di Pantai Carocok Painan', 'pemanfaatan-ekowisata-pesisir-sebagai-sarana-edukasi-lingkungan-di-pantai-carocok-painan', 'Pantai Carocok Painan merupakan salah satu kawasan pesisir unggulan di Sumatera Barat yang memiliki potensi besar sebagai destinasi ekowisata berbasis edukasi lingkungan. Konsep ekowisata menekankan keseimbangan antara aktivitas wisata, pelestarian lingkungan, serta pemberdayaan masyarakat lokal. Dalam konteks ini, kawasan pesisir tidak hanya berfungsi sebagai objek rekreasi, tetapi juga sebagai media pembelajaran yang kontekstual dan berkelanjutan.\r\n\r\nPemanfaatan ekowisata pesisir sebagai sarana edukasi lingkungan bertujuan untuk meningkatkan kesadaran pengunjung terhadap pentingnya menjaga ekosistem laut, seperti terumbu karang, biota pesisir, dan kualitas perairan. Melalui penyajian informasi edukatif, wisatawan dapat memahami dampak aktivitas manusia terhadap lingkungan pesisir serta peran yang dapat mereka lakukan dalam mendukung konservasi.\r\n\r\nSelain itu, keterlibatan masyarakat lokal dalam pengelolaan ekowisata memberikan nilai tambah berupa transfer pengetahuan budaya dan kearifan lokal. Aktivitas seperti tur edukatif, papan informasi lingkungan, serta konten digital interaktif mampu memperkuat fungsi edukasi di kawasan wisata. Hal ini sejalan dengan prinsip pembangunan pariwisata berkelanjutan yang mengintegrasikan aspek lingkungan, sosial, dan ekonomi.\r\n\r\nDengan pengelolaan yang terencana dan berbasis sistem informasi, ekowisata di Pantai Carocok Painan dapat menjadi model pembelajaran lingkungan yang efektif. Pendekatan ini tidak hanya meningkatkan kualitas pengalaman wisata, tetapi juga berkontribusi terhadap pelestarian sumber daya pesisir untuk generasi mendatang.', NULL, 'https://www.researchgate.net/publication/325290749_Penilaian_Ekonomi_Wisata_Pesisir_Kawasan_Carocok_Painan_Kabupaten_Pesisir_Selatan_Sumatera_Barat', 'educational-contents/aKwwLh8RsvRR2svhaxHigmJWmsLD6n4bwWCiOO7N.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:31:14', '2026-02-08 08:47:33', NULL, 'article', NULL, 3, 'approved', NULL, '2026-02-08 15:47:33'),
(6, 'Peran Masyarakat Lokal dalam Pengelolaan Ekowisata Pesisir', 'peran-masyarakat-lokal-dalam-pengelolaan-ekowisata-pesisir', 'Keterlibatan masyarakat lokal merupakan faktor kunci dalam keberhasilan pengelolaan ekowisata pesisir. Partisipasi aktif masyarakat dalam perencanaan, pengelolaan, dan pengawasan wisata mampu meningkatkan rasa memiliki serta tanggung jawab terhadap lingkungan.\r\n\r\nModel pengelolaan berbasis komunitas di Pantai Carocok Painan menunjukkan bahwa kolaborasi antara pemerintah, masyarakat, dan wisatawan dapat menciptakan sistem wisata yang berkelanjutan dan inklusif.', NULL, 'https://www.researchgate.net/publication/374269410_Partisipasi_masyarakat_lokal_dalam_pengelolaan_ekowisata_mangrove_petengoran_di_desa_Gebang', 'educational-contents/V7IbvlDmUXcHEF6OVbmP26eJ8sxaXKbSWJ7YrZCa.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:33:13', '2026-02-08 08:47:31', NULL, 'article', NULL, 3, 'approved', NULL, '2026-02-08 15:47:31'),
(7, 'Edukasi Lingkungan Laut bagi Wisatawan di Kawasan Pesisir', 'edukasi-lingkungan-laut-bagi-wisatawan-di-kawasan-pesisir', 'Edukasi lingkungan laut bertujuan untuk meningkatkan kesadaran wisatawan terhadap pentingnya menjaga kelestarian ekosistem pesisir. Penyampaian informasi mengenai dampak sampah plastik, kerusakan terumbu karang, dan pencemaran laut menjadi bagian penting dalam aktivitas wisata edukatif.\r\n\r\nDengan pendekatan edukasi yang tepat, wisatawan tidak hanya berperan sebagai konsumen wisata, tetapi juga sebagai agen pelestarian lingkungan.', NULL, 'https://www.researchgate.net/publication/391475498_Edukasi_Dan_Aksi_Bersih_Pantai_Meningkatkan_Kesadaran_Masyarakat_Pesisir_Terhadap_Kebersihan_Laut', 'educational-contents/zxnEec3Lt1IN5ISHBxjZ1XpVsLS278HUCEWxmAB2.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:34:12', '2026-02-08 08:47:29', NULL, 'article', NULL, 3, 'approved', NULL, '2026-02-08 15:47:29'),
(8, 'Pengelolaan Sampah Wisata sebagai Indikator Pariwisata Berkelanjutan', 'pengelolaan-sampah-wisata-sebagai-indikator-pariwisata-berkelanjutan', 'Sampah wisata merupakan salah satu permasalahan utama di kawasan pesisir. Pengelolaan sampah yang efektif menjadi indikator penting dalam mewujudkan pariwisata berkelanjutan. Di Pantai Carocok Painan, pengelolaan sampah dilakukan melalui penyediaan fasilitas, edukasi pengunjung, dan keterlibatan masyarakat lokal.\r\n\r\nPendekatan ini bertujuan untuk mengurangi dampak negatif wisata terhadap lingkungan serta menjaga daya tarik destinasi wisata.', NULL, 'https://ejournal.stpmataram.ac.id/JRT/article/view/3767', 'educational-contents/HuGjDhKhYsviTftI1z06wDWq5n3rzjwffhdz3LDz.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:35:18', '2026-02-08 08:47:26', NULL, 'article', NULL, 3, 'approved', NULL, '2026-02-08 15:47:26'),
(9, 'Integrasi Sistem Informasi dalam Pengelolaan Wisata Edukatif', 'integrasi-sistem-informasi-dalam-pengelolaan-wisata-edukatif', 'Sistem informasi berperan dalam mendukung pengelolaan wisata edukatif secara terstruktur dan efisien. Penyajian data, konten edukasi, serta informasi destinasi melalui platform digital memudahkan pengunjung dalam mengakses pengetahuan terkait wisata dan lingkungan.\r\n\r\nIntegrasi sistem informasi juga membantu pengelola dalam melakukan monitoring dan evaluasi kegiatan wisata secara berkelanjutan.', NULL, 'https://ojs.cahayamandalika.com/index.php/jomla/article/view/4139', 'educational-contents/ZZfpQbK7R4yigZNUyl9P3vnctoaDlay9xT7RdTTB.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:36:09', '2026-02-08 08:47:23', NULL, 'article', NULL, 3, 'approved', NULL, '2026-02-08 15:47:23'),
(10, 'Wisata Edukasi sebagai Strategi Pelestarian Lingkungan Pesisir', 'wisata-edukasi-sebagai-strategi-pelestarian-lingkungan-pesisir', 'Wisata edukasi merupakan pendekatan strategis dalam pelestarian lingkungan pesisir. Dengan menggabungkan aktivitas wisata dan pembelajaran, pengunjung dapat memperoleh pengalaman yang informatif sekaligus menyenangkan.\r\n\r\nDi Pantai Carocok Painan, wisata edukasi berpotensi menjadi sarana efektif untuk menanamkan nilai-nilai konservasi, meningkatkan kesadaran lingkungan, serta mendukung pembangunan pariwisata yang berkelanjutan.', NULL, 'https://ojs.unida.info/QH/article/view/15087', 'educational-contents/GwepR8BQjsQHIw3IvZPZ5pbU2snFcKkfp8befTJ5.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:37:00', '2026-02-08 08:47:11', NULL, 'article', NULL, 3, 'approved', NULL, '2026-02-08 15:47:11'),
(11, 'Dasar Ekosistem Laut & Pesisir', 'dasar-ekosistem-laut-pesisir', 'Struktur ekosistem pesisir\r\nHubungan laut, pantai, dan manusia\r\nDampak aktivitas wisata\r\nCocok untuk: Konten pengantar edukasi pesisir', 'https://www.youtube.com/live/O_IxP6vEpoo?si=y1Mi8J9Vr8T0OD6i', NULL, 'educational-contents/ozGUQAJFacRApVtQ7lt7s1x1aKOtJVF3keqgHEKt.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:38:39', '2026-02-08 08:47:20', NULL, 'video', NULL, 3, 'approved', NULL, '2026-02-08 15:47:20'),
(12, 'Terumbu Karang dan Fungsinya', 'terumbu-karang-dan-fungsinya', 'Jenis terumbu karang\r\nFungsi ekologis dan ekonomis\r\nAncaman kerusakan karang\r\nCocok untuk: Konservasi terumbu karang', 'https://www.instagram.com/reel/DFeeqNEPP2b/?hl=id', NULL, 'educational-contents/UDnB9AYxxSEgVI7TX2oKTnJt6CTKevdyuoKf9R5n.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:40:42', '2026-02-08 08:47:17', NULL, 'video', NULL, 3, 'approved', NULL, '2026-02-08 15:47:17'),
(13, 'Upaya Konservasi Terumbu Karang', 'upaya-konservasi-terumbu-karang', 'Upaya konservasi terumbu karang meliputi rehabilitasi fisik seperti transplantasi karang dan pemasangan terumbu buatan (artifisial), penetapan kawasan konservasi perairan, serta pengendalian polusi dan metode penangkapan ikan. Langkah ini bertujuan memperbaiki ekosistem yang rusak, meningkatkan keanekaragaman hayati, dan menjaga keberlanjutan ekonomi pesisir. Berikut adalah rincian upaya konservasi terumbu karang: Rehabilitasi dan Restorasi:Transplantasi Karang: Metode memotong karang sehat untuk ditanam kembali di area terdegradasi.Terumbu Karang Buatan (Artificial Reef): Pemasangan struktur seperti reefstar atau fishdom untuk memberikan tempat melekatnya polip karang baru.Restocking Karang: Menambahkan stok karang hasil transplantasi kembali ke laut untuk mempercepat pemulihan.Perlindungan Kawasan dan Regulasi:Kawasan Konservasi Perairan (MPA): Pembentukan zona lindung (seperti Koralestari oleh YKAN) untuk melindungi habitat.Pengawasan Penangkapan Ikan: Melarang penggunaan bahan peledak, racun, dan alat pukat yang merusak terumbu karang.Edukasi dan Kesadaran Masyarakat: Melibatkan komunitas lokal dan wisatawan untuk tidak merusak karang saat beraktivitas.Pengurangan Dampak Lingkungan:Mengurangi Polusi Laut: Mengurangi penggunaan plastik sekali pakai dan limbah industri yang dapat menutupi dan meracuni karang.Manajemen Limpasan: Menanam pohon dan mengurangi penggunaan pupuk kimia untuk mencegah sedimen berbahaya masuk ke laut.Mengurangi Jejak Karbon: Menurunkan emisi \\(CO_{2}\\) untuk mengurangi pemanasan global dan pengasaman laut. Upaya bersama yang berkelanjutan sangat diperlukan untuk menjaga ekosistem terumbu karang agar tetap lestari. \r\nTransplantasi karang\r\nPeran wisatawan dalam konservasi\r\nStudi kasus kawasan pesisir\r\nCocok untuk: Edukasi konservasi berbasis aksi', 'https://www.youtube.com/watch?v=7YcC6ksw3o8', NULL, 'educational-contents/l6ImHIR3jnNKSTqAfzieVGLcjYkIycayNqdYp4xN.jpg', NULL, 'published', 0, 0, 0, '2026-02-08 08:43:13', '2026-02-08 08:47:15', NULL, 'video', NULL, 3, 'approved', NULL, '2026-02-08 15:47:15'),
(14, 'Kearifan Lokal dalam Pengelolaan Laut', 'kearifan-lokal-dalam-pengelolaan-laut', 'Kearifan lokal dalam pengelolaan laut di Indonesia merupakan praktik turun-temurun yang berbasis pada aturan adat, nilai sosial, dan pelestarian ekosistem. Contoh utamanya meliputi tradisi Sasi (larangan panen sementara) di Maluku/Papua, Panglima Laot (Aceh), Lilifuk (Kupang), dan Awig-awig (NTB), yang efektif mencegah eksploitasi berlebihan dan menjaga keberlanjutan sumber daya laut. \r\nBerikut adalah beberapa contoh kearifan lokal pengelolaan laut di Indonesia:\r\nSasi (Maluku dan Papua): Sistem larangan adat yang mengatur waktu untuk menutup (tidak mengambil hasil laut) dan membuka (memanen) sumber daya laut tertentu (udang, lola, teripang) agar terjadi regenerasi. Pengawasannya dilakukan oleh lembaga adat atau disebut Kewang.\r\nPanglima Laot (Aceh): Lembaga pemimpin adat nelayan yang mengatur tata cara penangkapan ikan, penyelesaian sengketa, dan larangan melaut pada hari-hari tertentu (hari Jumat, hari besar Islam, atau saat terjadi kecelakaan laut).\r\nMane\'e / Seke-Maneke (Sulawesi Utara): Tradisi menangkap ikan secara bersama-sama menggunakan alat tradisional (bambu/sampan) yang memastikan penangkapan terorganisir dan tidak merusak lingkungan.\r\nAwig-awig (Nusa Tenggara Barat): Aturan adat yang tegas melarang penggunaan bahan peledak, racun, atau alat tangkap merusak (trawl) di kawasan terumbu karang.\r\nLilifuk (Kupang): Pengelolaan kawasan kolam laut alami yang dipergunakan saat surut, didampingi ritual adat \"Tasaeb Talas\" untuk memperkuat nilai konservasi dan solidaritas sosial.\r\nSedekah Laut (Jawa/Tuban): Tradisi tahunan sebagai bentuk rasa syukur dan penyatuan manusia dengan alam agar laut tetap memberikan hasil yang melimpah. \r\nKearifan lokal ini terbukti berkelanjutan, mampu menjaga ekosistem pesisir, dan melibatkan masyarakat adat secara langsung dalam pengawasan, sehingga pengelolaan sumber daya laut tidak hanya untuk saat ini, tapi juga generasi mendatang.', 'https://www.instagram.com/reel/DQ-7CxGEzpx/', NULL, 'educational-contents/2Ajqhdkn8FEsehVfxzF0dfcGzFYL9bzrpghusoKd.jpg', NULL, 'draft', 0, 0, 0, '2026-02-08 08:44:32', '2026-02-08 08:47:08', NULL, 'video', NULL, 3, 'approved', NULL, '2026-02-08 15:47:08'),
(15, 'Dampak Sampah Plastik di Laut', 'dampak-sampah-plastik-di-laut', 'Sampah plastik di laut menyebabkan kerusakan ekosistem masif, mengancam kehidupan biota laut melalui keterjeratan dan konsumsi plastik, serta melepaskan mikroplastik yang merusak kesehatan laut dan manusia. Dampaknya meliputi kematian hewan laut, rusaknya terumbu karang, penurunan kualitas air, hingga kerugian ekonomi di sektor pariwisata dan perikanan. \r\nBerikut adalah beberapa dampak utama sampah plastik di laut:\r\nAncaman terhadap Biota Laut: Hewan laut seperti penyu, ikan, dan mamalia laut sering mengira plastik sebagai makanan, yang menyebabkan masalah pencernaan, kelaparan, dan kematian. Plastik juga menjerat dan melukai hewan, membatasi pergerakan mereka.\r\nMikroplastik dan Rantai Makanan: Plastik terurai menjadi mikroplastik yang tertelan oleh plankton hingga ikan. Ini bioakumulasi dalam tubuh hewan dan akhirnya berisiko masuk ke dalam rantai makanan manusia saat ikan tersebut dikonsumsi, membawa risiko kesehatan seperti gangguan hormon.\r\nKerusakan Habitat: Sampah plastik merusak ekosistem penting seperti terumbu karang dan mangrove, mengurangi keanekaragaman hayati dan kualitas habitat.\r\nPencemaran Kimiawi: Sampah plastik melepaskan zat kimia berbahaya seperti BPA dan ftalat ke air, yang berpotensi beracun bagi organisme laut.\r\nDampak Ekonomi dan Pariwisata: Sampah laut menurunkan daya tarik pantai dan merusak alat tangkap nelayan, menyebabkan kerugian ekonomi yang signifikan. \r\nDiperkirakan pada tahun 2040, sampah plastik di laut dapat mencapai 600 juta metrik ton jika tidak ada penanganan serius, mengancam keberlanjutan ekosistem laut.', 'https://www.instagram.com/reel/DMWkkTJhaM0/', NULL, 'educational-contents/RWL9pBRYIlJL2NETNMSda554fqsnhvwe0NZNbwF2.jpg', NULL, 'draft', 0, 0, 0, '2026-02-08 08:45:30', '2026-02-08 08:47:05', NULL, 'video', NULL, 3, 'approved', NULL, '2026-02-08 15:47:05'),
(16, 'Pariwisata Berkelanjutan dan Masa Depan Pesisir', 'pariwisata-berkelanjutan-dan-masa-depan-pesisir', 'Pariwisata berkelanjutan di wilayah pesisir bertujuan menyeimbangkan pertumbuhan ekonomi, pelestarian ekosistem laut, dan kesejahteraan masyarakat lokal untuk jangka panjang. Langkah ini krusial untuk mengatasi tantangan seperti sampah plastik, degradasi habitat, dan perubahan iklim yang mengancam destinasi bahari. Masa depan pesisir bergantung pada penerapan prinsip ekonomi biru dan keterlibatan aktif semua pihak dalam menjaga lingkungan. \r\nPentingnya Pariwisata Berkelanjutan di Pesisir\r\nMelindungi Ekosistem Laut: Fokus utama meliputi mengatasi sampah laut, perlindungan keanekaragaman hayati, dan memulihkan lingkungan yang rusak.\r\nDampak Ekonomi dan Sosial: Memberdayakan masyarakat pesisir, meningkatkan kualitas hidup, dan mengembangkan UMKM lokal.\r\nKeberlanjutan Jangka Panjang: Memastikan bahwa aktivitas pariwisata tidak merusak sumber daya yang menjadi daya tarik utama destinasi tersebut. \r\nStrategi Masa Depan Pesisir\r\nPengelolaan Berbasis Teknologi: Mengatasi masalah sampah dan memantau dampak lingkungan melalui teknologi baru.\r\nImplementasi Ekonomi Biru: Mengembangkan pariwisata yang ramah lingkungan, termasuk konsep green marketing dan pengembangan energi terbarukan.\r\nKolaborasi Pemangku Kepentingan: Melibatkan pemerintah, akademisi, peneliti, dan masyarakat dalam perencanaan dan pengelolaan yang terintegrasi.\r\nPariwisata Berbasis Alam (Ekowisata): Mendorong wisatawan untuk lebih menghargai alam, seperti contoh di Taman Nasional Baluran dan Ujung Kulon. \r\nDengan mengintegrasikan dimensi lingkungan, ekonomi, dan sosial-budaya secara simultan, pariwisata pesisir dapat menjadi sektor yang tangguh dan memberikan manfaat berkelanjutan bagi generasi mendatang.', 'https://www.instagram.com/reel/DUVWL90Epgt/', NULL, 'educational-contents/GTio10zFy01OMtT7YRir3SXkjrezSMR36ztylKSI.jpg', NULL, 'published', 1, 0, 0, '2026-02-08 08:46:53', '2026-02-08 08:47:59', NULL, 'video', NULL, 3, 'approved', NULL, '2026-02-08 15:47:02');

-- --------------------------------------------------------

--
-- Table structure for table `environmental_reports`
--

CREATE TABLE `environmental_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `destination_id` bigint UNSIGNED NOT NULL,
  `stakeholder_id` bigint UNSIGNED NOT NULL,
  `report_type` enum('damage','trash','pollution','wildlife','visitor_hotspot','other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'other',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `impact` text COLLATE utf8mb4_unicode_ci,
  `severity` enum('low','medium','high','critical') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `status` enum('reported','investigating','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'reported',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reported_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `resolved_at` datetime DEFAULT NULL,
  `action_taken` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `environmental_reports`
--

INSERT INTO `environmental_reports` (`id`, `destination_id`, `stakeholder_id`, `report_type`, `description`, `impact`, `severity`, `status`, `image`, `reported_at`, `resolved_at`, `action_taken`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'trash', 'Melakukan Pembersihan Sampah dan Penghijauan Kembali Pantai Carocok Painan', 'Membuat Area Pantai Bersih dan Nyaman', 'medium', 'reported', 'environmental-reports/owoye3iK5vsR8f8DO9dRVmr85PxfgpoFGUtBjcaW.jpg', '2026-01-31 12:36:25', NULL, NULL, '2026-01-30 22:36:25', '2026-01-30 22:36:25');

-- --------------------------------------------------------

--
-- Table structure for table `event_participants`
--

CREATE TABLE `event_participants` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `tourism_event_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','confirmed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_23_185935_add_role_to_users_table', 1),
(5, '2025_11_23_185935_create_destinations_table', 1),
(6, '2025_11_23_185936_create_assets_table', 1),
(7, '2025_11_23_185936_create_educational_contents_table', 1),
(8, '2025_11_23_185937_create_virtual_tours_table', 1),
(9, '2025_11_23_185938_create_tour_spots_table', 1),
(10, '2025_11_23_192351_create_personal_access_tokens_table', 1),
(11, '2025_11_27_154637_add_google_id_to_users_table', 1),
(12, '2025_11_27_155119_create_user_virtual_tour_table', 1),
(13, '2025_11_27_172804_add_type_to_educational_contents_table', 1),
(14, '2025_11_27_174451_add_video_url_to_educational_contents_table', 1),
(15, '2025_12_01_031026_modify_users_role_to_json', 1),
(16, '2025_12_01_080948_add_journal_url_to_educational_contents_table', 1),
(17, '2025_12_01_082526_create_tourism_events_table', 1),
(18, '2025_12_01_082527_create_conservation_activities_table', 1),
(19, '2025_12_01_082527_create_environmental_reports_table', 1),
(20, '2025_12_01_082528_add_content_validation_to_educational_contents_table', 1),
(21, '2025_12_02_074900_make_location_nullable_in_destinations', 1),
(22, '2025_12_06_081438_create_volunteers_table', 1),
(23, '2025_12_06_125200_create_event_participants_table', 1),
(24, '2026_01_31_094308_add_max_volunteers_to_conservation_activities_table', 2),
(25, '2026_01_31_100926_add_bio_to_users_table', 3),
(26, '2026_01_31_104426_add_stakeholder_id_to_destinations_table', 4),
(27, '2026_01_31_105116_add_score_to_user_virtual_tour_table', 5),
(28, '2026_01_31_111211_add_engagement_metrics_to_educational_contents_table', 6),
(29, '2026_01_31_113051_add_details_to_volunteers_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tourism_events`
--

CREATE TABLE `tourism_events` (
  `id` bigint UNSIGNED NOT NULL,
  `destination_id` bigint UNSIGNED NOT NULL,
  `stakeholder_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('planning','ongoing','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planning',
  `expected_participants` int DEFAULT NULL,
  `actual_participants` int NOT NULL DEFAULT '0',
  `outcomes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tourism_events`
--

INSERT INTO `tourism_events` (`id`, `destination_id`, `stakeholder_id`, `title`, `description`, `start_date`, `end_date`, `location`, `status`, `expected_participants`, `actual_participants`, `outcomes`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'Penghijauan dan Pembersihan Pantai Carocok Painan, Sumatera Barat', 'Ayo Bersama sama sama', '2026-02-02 12:31:00', '2026-02-07 12:31:00', 'Painan, Pesisir Selatan, Sumatera Barat', 'ongoing', 100, 1, NULL, '2026-01-30 22:32:29', '2026-02-07 09:42:16');

-- --------------------------------------------------------

--
-- Table structure for table `tour_spots`
--

CREATE TABLE `tour_spots` (
  `id` bigint UNSIGNED NOT NULL,
  `virtual_tour_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `panorama_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position_x` decimal(10,2) DEFAULT NULL,
  `position_y` decimal(10,2) DEFAULT NULL,
  `position_z` decimal(10,2) DEFAULT NULL,
  `hotspots` json DEFAULT NULL,
  `audio_guide` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tour_spots`
--

INSERT INTO `tour_spots` (`id`, `virtual_tour_id`, `name`, `order`, `description`, `panorama_image`, `position_x`, `position_y`, `position_z`, `hotspots`, `audio_guide`, `created_at`, `updated_at`) VALUES
(1, 1, 'Pintu Masuk Pantai', 1, 'Selamat datang di Pantai Carocok Painan. Dari sini Anda dapat melihat gerbang masuk yang menuju ke area pantai.', 'tour-spots/Zxh0ozqNoO25ez8IxqaCmlJoWFBTeAdBslf6epLC.jpg', NULL, '0.00', NULL, NULL, NULL, '2026-01-29 08:50:46', '2026-02-07 11:32:19'),
(2, 1, 'Area Pantai Utama', 2, 'Area pantai utama dengan hamparan pasir putih dan pemandangan laut yang indah. Tempat favorit untuk bersantai dan menikmati suasana.', 'tour-spots/cA1OS5T6Hxjz6qNyBz3liEkejSpR9jJihMKseLIH.jpg', NULL, '0.00', NULL, NULL, NULL, '2026-01-29 08:50:46', '2026-02-07 11:33:01'),
(3, 1, 'Spot Sunset', 3, 'Lokasi terbaik untuk menikmati matahari terbenam. Pemandangan sunset di sini sangat memukau dan instagramable.', 'tour-spots/2XReD3Hs5OM4jxkHH1V57AMwoWt5Uu1ghDygmKaQ.jpg', NULL, '0.00', NULL, NULL, NULL, '2026-01-29 08:50:46', '2026-02-07 11:33:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roles` json DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `google_id`, `name`, `email`, `roles`, `phone`, `address`, `avatar`, `bio`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Administrator', 'admin@smartecotourism.com', '[\"admin\"]', '081234567890', 'Painan, Pesisir Selatan, Sumatera Barat', NULL, NULL, NULL, '$2y$12$MAu.fP7vsGVDdq3vP.tppeVxDE9TS4QtyGHaAc0JtVO2KwMHbAI.y', NULL, '2026-01-29 08:50:46', '2026-02-07 23:16:26'),
(3, NULL, 'Stakeholder Demo', 'stakeholder@example.com', '[\"stakeholder\"]', '081234567892', NULL, NULL, NULL, NULL, '$2y$12$x22T6AvLdZ2zhYGzDmpXxelMgICYj0sss1DeXNudPL3Qo.2LtXrS.', NULL, '2026-01-29 08:50:46', '2026-02-07 23:16:40'),
(7, NULL, 'Anugrah Putra Al Fatih', 'anugrahputra270@gmail.com', '[\"tourist\"]', NULL, 'jl.sersan m.taha', 'avatars/bUkijjfZaTLAfJYtTGuwA7aMhZI4vbeKnBp72hN9.jpg', NULL, NULL, '$2y$12$5EHAs7TrKyPWq0/jgop.CutOGD94PDBFe.07GZdTZBe9HuaQdxe5.', NULL, '2026-02-07 09:50:29', '2026-02-07 10:01:47'),
(8, '103690306904596727178', 'Putra 27', 'anugrahhputraa27@gmail.com', '[\"tourist\"]', NULL, NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIaPOYNWIUoYDH44ISTeVH8ds07sf4lS6xlXov85NVDcXJ2=s96-c', NULL, NULL, NULL, '23gk1G8Uq42XVVDMzs6pCW19TrNRONxNXfdAoa2MX0f8JIeWWUAUf86BtUMp', '2026-02-07 23:19:08', '2026-02-07 23:19:08'),
(9, '114138566112050384458', 'Alfatih 27', 'alfatih270604@gmail.com', '[\"tourist\"]', NULL, NULL, 'https://lh3.googleusercontent.com/a/ACg8ocIgMWzQwf0OewUwm_KNEicbxTuHMG7oQXaCTpxsxwQypLzMZg=s96-c', NULL, NULL, NULL, 'y0KnneGtAH246T7MmjWAziUibGQOXJpq7brEYak2wvTw7uwf2059HYqvW6GT', '2026-02-07 23:19:45', '2026-02-07 23:19:45');

-- --------------------------------------------------------

--
-- Table structure for table `user_virtual_tour`
--

CREATE TABLE `user_virtual_tour` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `score` int NOT NULL DEFAULT '0',
  `certificate_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `virtual_tour_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_virtual_tour`
--

INSERT INTO `user_virtual_tour` (`id`, `user_id`, `score`, `certificate_path`, `virtual_tour_id`, `created_at`, `updated_at`) VALUES
(1, 7, 0, 'certificates/cert_698775ec06de5.pdf', 1, '2026-02-07 10:27:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `virtual_tours`
--

CREATE TABLE `virtual_tours` (
  `id` bigint UNSIGNED NOT NULL,
  `destination_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` int NOT NULL COMMENT 'Duration in minutes',
  `difficulty` enum('easy','moderate','hard') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'easy',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `completion_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `virtual_tours`
--

INSERT INTO `virtual_tours` (`id`, `destination_id`, `name`, `slug`, `description`, `thumbnail`, `duration`, `difficulty`, `status`, `completion_count`, `created_at`, `updated_at`) VALUES
(1, 1, 'Explore Pantai Carocok 360°', 'explore-pantai-carocok-360', 'Jelajahi keindahan Pantai Carocok dengan tur virtual 360 derajat yang immersive. Rasakan sensasi berada di pantai dari kenyamanan rumah Anda.', 'virtual-tours/QY7cDpjsu6uMLogQoRUekz9FLT1DKut41bZIgwMF.jpg', 15, 'easy', 'active', 51, '2026-01-29 08:50:46', '2026-02-07 14:14:43');

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `conservation_activity_id` bigint UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `motivation` text COLLATE utf8mb4_unicode_ci,
  `skills` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `availability` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hours_contributed` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assets_destination_id_foreign` (`destination_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `conservation_activities`
--
ALTER TABLE `conservation_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conservation_activities_destination_id_foreign` (`destination_id`),
  ADD KEY `conservation_activities_stakeholder_id_foreign` (`stakeholder_id`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `destinations_slug_unique` (`slug`),
  ADD KEY `destinations_stakeholder_id_foreign` (`stakeholder_id`);

--
-- Indexes for table `educational_contents`
--
ALTER TABLE `educational_contents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `educational_contents_slug_unique` (`slug`),
  ADD KEY `educational_contents_destination_id_foreign` (`destination_id`),
  ADD KEY `educational_contents_submitted_by_id_foreign` (`submitted_by_id`),
  ADD KEY `educational_contents_validated_by_id_foreign` (`validated_by_id`);

--
-- Indexes for table `environmental_reports`
--
ALTER TABLE `environmental_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `environmental_reports_destination_id_foreign` (`destination_id`),
  ADD KEY `environmental_reports_stakeholder_id_foreign` (`stakeholder_id`);

--
-- Indexes for table `event_participants`
--
ALTER TABLE `event_participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_participants_user_id_tourism_event_id_unique` (`user_id`,`tourism_event_id`),
  ADD KEY `event_participants_tourism_event_id_foreign` (`tourism_event_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tourism_events`
--
ALTER TABLE `tourism_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tourism_events_destination_id_foreign` (`destination_id`),
  ADD KEY `tourism_events_stakeholder_id_foreign` (`stakeholder_id`);

--
-- Indexes for table `tour_spots`
--
ALTER TABLE `tour_spots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tour_spots_virtual_tour_id_foreign` (`virtual_tour_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_google_id_unique` (`google_id`);

--
-- Indexes for table `user_virtual_tour`
--
ALTER TABLE `user_virtual_tour`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_virtual_tour_user_id_virtual_tour_id_unique` (`user_id`,`virtual_tour_id`),
  ADD KEY `user_virtual_tour_virtual_tour_id_foreign` (`virtual_tour_id`);

--
-- Indexes for table `virtual_tours`
--
ALTER TABLE `virtual_tours`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `virtual_tours_slug_unique` (`slug`),
  ADD KEY `virtual_tours_destination_id_foreign` (`destination_id`);

--
-- Indexes for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `volunteers_user_id_conservation_activity_id_unique` (`user_id`,`conservation_activity_id`),
  ADD KEY `volunteers_conservation_activity_id_foreign` (`conservation_activity_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assets`
--
ALTER TABLE `assets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conservation_activities`
--
ALTER TABLE `conservation_activities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `educational_contents`
--
ALTER TABLE `educational_contents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `environmental_reports`
--
ALTER TABLE `environmental_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event_participants`
--
ALTER TABLE `event_participants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tourism_events`
--
ALTER TABLE `tourism_events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tour_spots`
--
ALTER TABLE `tour_spots`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_virtual_tour`
--
ALTER TABLE `user_virtual_tour`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `virtual_tours`
--
ALTER TABLE `virtual_tours`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `volunteers`
--
ALTER TABLE `volunteers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assets`
--
ALTER TABLE `assets`
  ADD CONSTRAINT `assets_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `conservation_activities`
--
ALTER TABLE `conservation_activities`
  ADD CONSTRAINT `conservation_activities_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conservation_activities_stakeholder_id_foreign` FOREIGN KEY (`stakeholder_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `destinations`
--
ALTER TABLE `destinations`
  ADD CONSTRAINT `destinations_stakeholder_id_foreign` FOREIGN KEY (`stakeholder_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `educational_contents`
--
ALTER TABLE `educational_contents`
  ADD CONSTRAINT `educational_contents_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `educational_contents_submitted_by_id_foreign` FOREIGN KEY (`submitted_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `educational_contents_validated_by_id_foreign` FOREIGN KEY (`validated_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `environmental_reports`
--
ALTER TABLE `environmental_reports`
  ADD CONSTRAINT `environmental_reports_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `environmental_reports_stakeholder_id_foreign` FOREIGN KEY (`stakeholder_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_participants`
--
ALTER TABLE `event_participants`
  ADD CONSTRAINT `event_participants_tourism_event_id_foreign` FOREIGN KEY (`tourism_event_id`) REFERENCES `tourism_events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_participants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tourism_events`
--
ALTER TABLE `tourism_events`
  ADD CONSTRAINT `tourism_events_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tourism_events_stakeholder_id_foreign` FOREIGN KEY (`stakeholder_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tour_spots`
--
ALTER TABLE `tour_spots`
  ADD CONSTRAINT `tour_spots_virtual_tour_id_foreign` FOREIGN KEY (`virtual_tour_id`) REFERENCES `virtual_tours` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_virtual_tour`
--
ALTER TABLE `user_virtual_tour`
  ADD CONSTRAINT `user_virtual_tour_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_virtual_tour_virtual_tour_id_foreign` FOREIGN KEY (`virtual_tour_id`) REFERENCES `virtual_tours` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `virtual_tours`
--
ALTER TABLE `virtual_tours`
  ADD CONSTRAINT `virtual_tours_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD CONSTRAINT `volunteers_conservation_activity_id_foreign` FOREIGN KEY (`conservation_activity_id`) REFERENCES `conservation_activities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `volunteers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
