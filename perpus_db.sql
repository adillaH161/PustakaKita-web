-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 21, 2026 at 08:09 AM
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
-- Database: `perpus_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(255) NOT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `story_content` longtext DEFAULT NULL,
  `story_pages` int(11) NOT NULL DEFAULT 0,
  `cover` varchar(255) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `file_pdf` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `kategori_id`, `judul`, `pengarang`, `penerbit`, `deskripsi`, `story_content`, `story_pages`, `cover`, `tahun_terbit`, `stok`, `file_pdf`, `created_at`, `updated_at`) VALUES
(1, 1, 'Lovers by the Sea', 'Adillazhi', 'adasa', NULL, NULL, 0, '1770172306_6982af92f231a.jpeg', '2024', 10, NULL, '2026-01-25 13:24:49', '2026-02-04 10:31:46'),
(2, 4, 'Last Trip', 'Anthony', 'adasa', NULL, NULL, 0, '1770185736_6982e408437a6.jpeg', '2027', 10, NULL, '2026-01-25 13:24:49', '2026-02-04 14:15:36'),
(3, 5, 'UTBK SNBT 2028 - Paket Lengkap', 'Tim Bimbel Terbaik', 'jyubi', NULL, NULL, 0, '1771648641_69993681aa7c7.jpeg', NULL, 6, NULL, '2026-01-25 13:24:49', '2026-02-21 12:37:21'),
(4, 3, 'Sapiens', 'Yuval Noah Harari', 'xuinjai', NULL, NULL, 0, 'buku4.jpeg', NULL, 11, NULL, '2026-01-25 13:24:49', '2026-02-03 20:43:18'),
(5, 4, 'Strategi Jitu UTBK SNBT Tes Skolastik', 'Dr. Ahmad Hidayat', 'Erlangga', 'Strategi andal untuk menghadapi Tes Skolastik UTBK SNBT dengan tips, trik, dan ratusan soal latihan yang sudah direvisi untuk tahun 2028.', NULL, 0, 'buku2.jpeg', '2027', 12, NULL, '2026-01-29 08:42:44', '2026-02-04 00:54:49'),
(6, 4, 'Master UTBK SNBT - Matematika & Sains', 'Prof. Siti Nurhaliza', 'lianna', 'Modul pembelajaran lengkap untuk Matematika dan Sains dalam UTBK SNBT. Dilengkapi dengan pembahasan detail dan strategi penyelesaian cepat.', NULL, 0, 'buku3.jpeg', '2027', 10, NULL, '2026-01-29 08:42:44', '2026-02-04 00:54:49'),
(7, 4, 'Pembahasan Soal UTBK SNBT Literasi Indonesia', 'Team Pendidikan Nasional', 'Erlangga', 'Kumpulan soal UTBK SNBT bidang Literasi Indonesia dengan pembahasan mendalam, analisis jawaban, dan tips meningkatkan skor.', NULL, 0, 'buku4.jpeg', '2027', 10, NULL, '2026-01-29 08:42:44', '2026-02-04 00:54:49'),
(8, 4, 'Panduan Sukses Masuk PTN - Strategi Holistik', 'Dr. Budi Santoso', 'Gramedia Pustaka Utama', 'Panduan komprehensif untuk meraih kesuksesan masuk Perguruan Tinggi Negeri. Membahas strategi akademik, mental, dan teknis mengerjakan soal UTBK.', NULL, 0, 'buku1.jpeg', '2027', 11, NULL, '2026-01-29 08:42:44', '2026-02-04 00:54:49'),
(9, 3, 'Killua suami imajinasi', 'adilazzhi', 'adasa', NULL, NULL, 0, '1770254476_6983f08c789e9.jpg', '2008', 18, NULL, '2026-01-29 08:42:44', '2026-02-05 09:33:30'),
(10, 2, 'Laskar Pelangi', 'Andrea Hirata', 'adasa', NULL, NULL, 0, '1770259266_69840342e0927.jpeg', '2005', 11, NULL, '2026-01-29 08:42:44', '2026-02-05 10:41:06'),
(11, 4, 'Berpikir Cepat dan Lambat - Versi Belajar', 'Daniel Kahneman (Adaptasi)', 'prof. D.r sucipto', 'Adaptasi buku terkenal tentang kognitif untuk siswa. Membahas bagaimana otak bekerja dalam pengambilan keputusan dan pemecahan masalah.', NULL, 0, 'buku2.jpeg', '2013', 5, NULL, '2026-01-29 08:42:44', '2026-02-04 00:54:49'),
(12, 4, 'Sejarah Indonesia Modern - Panduan Pelajar', 'Prof. Asvi Warman Adam', 'Gramedia Pustaka Utama', 'Ringkasan komprehensif sejarah Indonesia modern dari masa kolonial hingga kontemporer. Dilengkapi dengan garis waktu dan peta historis.', NULL, 0, 'buku3.jpeg', '2012', 10, NULL, '2026-01-29 08:42:44', '2026-02-04 00:54:49'),
(13, 4, 'Kimia Dasar untuk Pemula - Konsep hingga Soal', 'Dr. Farida Arti', 'Gramedia Pustaka Utama', 'Panduan lengkap kimia dasar untuk pemula dengan penjelasan konsep yang mudah dipahami dan contoh soal aplikatif.', NULL, 0, 'buku4.jpeg', '2015', 7, NULL, '2026-01-29 08:42:44', '2026-02-04 00:54:49'),
(14, 7, 'Biologi Sel dan Genetika', 'Dr. Endang Widjaja', NULL, NULL, NULL, 0, NULL, '2016', 0, NULL, '2026-01-29 08:42:44', '2026-01-31 14:41:58'),
(15, 3, 'giok', 'dilalulu', 'adasa', NULL, NULL, 0, NULL, NULL, 11, NULL, '2026-01-29 11:15:53', '2026-02-03 20:51:39'),
(17, 2, 'ceo muda adilla', 'adilazzhi', 'adasa', NULL, NULL, 0, NULL, NULL, 11, NULL, '2026-01-29 11:22:38', '2026-02-03 20:51:02'),
(19, 1, 'mahill paramahill', 'dilalulu', 'adasa', NULL, NULL, 0, NULL, NULL, 7, NULL, '2026-01-29 12:08:07', '2026-02-03 20:55:09'),
(21, 2, 'ridhoo gantengg', 'adilazzhi', 'adasa', NULL, NULL, 0, NULL, NULL, 35, NULL, '2026-01-29 16:01:35', '2026-02-02 16:50:46'),
(23, 1, 'matahari terbit', 'adilazzhi', 'adasa', NULL, NULL, 0, NULL, NULL, 7, NULL, '2026-01-31 10:15:21', '2026-02-03 20:56:17'),
(24, 3, 'Golden Snail', 'adilazzhi', 'adasa', NULL, NULL, 0, NULL, NULL, 12, NULL, '2026-01-31 14:44:44', '2026-02-03 20:55:40'),
(25, 4, 'Fisika Terapan - Dari Teori ke Praktik', 'Ir. Muhammad Azis', NULL, 'Pengenalan fisika terapan dengan fokus pada aplikasi praktis dalam kehidupan sehari-hari dan teknologi modern.', NULL, 0, 'buku1.jpeg', NULL, 0, NULL, '2026-01-31 16:34:30', '2026-02-04 00:54:49'),
(26, 1, 'bunga matahariku', 'adilazzhi', 'adasa', NULL, NULL, 0, NULL, NULL, 8, NULL, '2026-01-31 17:05:35', '2026-02-03 20:56:51'),
(30, 1, 'Cinta Kita Sejati', 'adilazzhi', 'adasa', NULL, NULL, 0, NULL, NULL, 7, NULL, '2026-02-04 08:45:41', '2026-02-04 08:45:41'),
(31, 1, 'Jakarta', 'adilazzhi', 'adasa', NULL, NULL, 0, NULL, NULL, 9, NULL, '2026-02-04 08:54:49', '2026-02-04 08:54:49'),
(32, 3, 'Sang dewi langit', 'Adillaa', 'Ridhop', 'seorang dewi yang bernama adagaki turun dari langit karena di bumi sangat banyak monsters sang dewi turun dari langit untuk menyelamatkan umat manusia, penasaran lanjutan ceritanya, mari baca buku sang dewi langit', NULL, 0, '1770258072_6983fe9803faa.jpeg', NULL, 2, NULL, '2026-02-04 11:51:56', '2026-02-05 10:21:12'),
(35, 6, 'Still With You', 'adilazzhi', 'adasa', '...', NULL, 0, '1770458313_69870cc92c87d.jpeg', NULL, 10, NULL, '2026-02-07 17:58:33', '2026-02-07 17:58:33');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chapters`
--

CREATE TABLE `chapters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `page_number` int(11) NOT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chapters`
--

INSERT INTO `chapters` (`id`, `buku_id`, `page_number`, `content`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Dulu, sebelum semuanya terasa rumit, Amuu dan Eja hanyalah dua anak kecil yang berlarian di tepi pantai setiap sore. Mereka membangun istana pasir, berlomba mengejar ombak, dan tertawa tanpa memikirkan waktu. Pantai itu bukan hanya tempat bermain, tetapi ruang kecil tempat persahabatan mereka tumbuh dengan polos dan tulus.\r\nNamun waktu tidak pernah benar-benar tinggal. Saat Amuu lulus SD dan masuk SMP, keluarganya pindah ke kota lain. Perpisahan itu terjadi begitu saja—tanpa janji yang jelas, tanpa kepastian kapan akan bertemu lagi. Pantai yang dulu ramai oleh tawa mereka mendadak terasa lebih sunyi bagi Eja.\r\nBertahun-tahun berlalu. Kenangan tentang Amuu perlahan menjadi bagian dari masa kecil yang indah namun jauh. Hingga suatu pagi di awal tahun ajaran SMA, Eja melihat nama yang terasa sangat familiar di daftar siswa baru. Ia sempat mengira dirinya salah membaca.', '2026-02-21 12:05:28', '2026-02-21 13:10:03'),
(2, 1, 2, 'Seminggu telah berlalu sejak aku bertemu Sinta di pantai. Aku terus mencari alasan untuk kembali, berharap bisa bertemu lagi dengan gadis yang telah mengubah hidupku selamanya. Setiap malam aku datang lebih awal ke pantai, menunggu dengan gelisah sambil memandangi horizon yang biru. Pekerjaan di kantor menjadi membosankan, pikiran aku selalu terbang ke pantai itu. Rekan kerjaku mulai menyadari perubahan dalam diriku, namun aku tidak peduli. Yang terpenting hanya satu: apakah aku akan melihatnya lagi? Hari ketujuh tiba dengan gelisah yang tak terbendung. Aku berlari ke pantai ketika matahari mulai tenggelam, denyut jantung berdegup kencang di dalam dada. Dan maka kulihat sosok yang familiar, berdiri sendirian di tepi pantai dengan pakaian putih yang bergerak tertiup angin. Matanya bertemu dengan mataku, dan dalam sekejap kami memahami semuanya tanpa perlu bicara.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(3, 1, 3, 'Bulan demi bulan berlalu dalam keindahan yang sempurna. Kami merancang masa depan bersama, bermimpi tentang rumah kecil di tepi pantai yang tenang. Setiap hari adalah petualangan baru bersama orang yang aku cintai. Sinta mengajarkan aku untuk tersenyum lebih, melihat dunia dengan mata yang penuh harapan. Namun kebahagiaan tidak pernah datang tanpa harga. Keluarganya datang suatu hari dengan wajah masam dan niat yang jelas. Mereka tidak menyetujui hubungan kami karena latar belakang yang berbeda. Orang tua Sinta adalah pengusaha kaya yang mengharapkan putri mereka menikah dengan pria dari kalangan yang sama. Sementara aku hanya seorang guru biasa dengan gaji pas-pasan.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(4, 1, 4, 'Akhirnya Sinta membuat pilihan yang berani, sebuah keputusan yang akan mengubah hidupnya selamanya. Dia memilih cinta kami daripada kemewahan dan status sosial. Dengan surat terakhir kepada orang tuanya, kami meninggalkan kota bersama dan memulai hidup baru yang sederhana namun penuh makna dan kebahagiaan. Kami pindah ke sebuah desa kecil di tepi pantai, tempat kami pertama kali bertemu. \r\n\r\n\r\n-Tamat', '2026-02-21 12:05:28', '2026-02-21 12:30:22'),
(5, 2, 1, 'Pesawat telah mendarat di bandara yang sama dua puluh tahun yang lalu. Semua kenangan kembali saat aku melangkah keluar dari pintu pesawat. Udara yang aku hirup terasa sama seperti dulu, meski sudah dua dekade berlalu. Bandara ini telah berubah banyak, namun suasana yang kutangkap tetap familiar. Aku mengambil tas kecilku dan berjalan menuju area kedatangan dengan langkah yang berat. Hati aku berdenyut cemas, penuh dengan emosi yang campur aduk. Ini adalah perjalanan terakhir sebelum aku menutup halaman lama kehidupanku dan memulai yang baru di negara yang jauh.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(6, 2, 2, 'Rumah tua tempat aku tumbuh besar masih berdiri dengan keindahan yang sama di jalan Merdeka. Cat putihnya mulai pudar, namun desainnya tetap elegan seperti yang aku ingat. Aku berdiri di depan gerbang besi tua, tangan gemetar saat aku menyentuh gagang pintu. Tidak ada yang seperti dulu, namun semuanya masih terasa seperti kemarin. Pohon mangga besar di halaman depan masih tetap kokoh, memberikan keteduhan yang sama. Aku duduk di bawah pohon itu, teringat saat-saat aku bermain sepak bola dengan ayah di halaman ini.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(7, 2, 3, 'Aku bertemu dengan teman-teman lama di kafe tempat kami sering berkumpul dulu. Mereka masih mengenalku meski wajah mereka sudah berubah, dibentuk oleh garis-garis kehidupan yang telah berlalu. Rino kini memiliki tiga anak dan menjalankan bisnis konstruksi yang sukses. Sinta sudah menikah dengan seorang dokter dan memiliki dua anak. Budi menjadi manager di perusahaan multinasional. Mereka semua telah memilih jalan mereka, membangun kehidupan mereka sendiri di kota ini.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(8, 2, 4, 'Ketika pesawat lepas landas, aku meninggalkan masa lalu dan siap untuk kehidupan yang baru. Aku duduk di kursi kelas bisnis, memandangi tanah kelahiranku yang semakin mengecil di bawah. Hati aku terasa lega dan sedih secara bersamaan. Lega karena aku akhirnya melangkah maju, meninggalkan kenangan yang telah lama membelit hati. Sedih karena aku meninggalkan orang-orang yang aku cintai, rumah yang penuh dengan cerita, dan pohon mangga yang telah melihat aku tumbuh besar.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(9, 3, 1, 'UTBK (Ujian Tulis Berbasis Komputer) adalah ujian standar yang menentukan masa depan calon mahasiswa di Indonesia. Ujian ini dirancang untuk mengukur kemampuan akademik dan potensi mahasiswa dalam menjalani pendidikan tinggi. Memahami struktur dan format UTBK adalah langkah pertama menuju kesuksesan. UTBK terdiri dari beberapa tes: Tes Potensi Skolastik (TPS), Literasi Indonesia, Literasi Inggris, dan Penalaran Matematika. Setiap tes memiliki karakteristik unik dan memerlukan strategi khusus. Dengan pemahaman yang mendalam tentang format ujian, kamu dapat merencanakan persiapan yang lebih efektif dan terarah.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(10, 3, 2, 'Persiapan UTBK yang baik memerlukan perencanaan matang dan disiplin tinggi dalam mengeksekusinya. Langkah pertama adalah membuat jadwal belajar yang realistis dan konsisten. Jangan mencoba mempelajari semua materi dalam waktu singkat; sebaliknya, bagi materi menjadi bagian-bagian kecil yang dapat dipelajari secara bertahap. Tentukan target skor harian atau mingguan dan pantau perkembanganmu secara rutin. Manfaatkan berbagai sumber belajar: buku, video tutorial, aplikasi pembelajaran, dan bimbingan dari guru atau tutor.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(11, 3, 3, 'Setiap tipe soal dalam UTBK memiliki strategi berbeda untuk penyelesaiannya. Untuk soal Tes Potensi Skolastik, fokus pada membaca soal dengan cermat dan mengidentifikasi pola yang ada. Jangan terburu-buru dalam menjawab; kelak kecepatan akan datang dengan praktik. Untuk soal Literasi Indonesia dan Inggris, pembacaan pemahaman yang mendalam sangat penting. Pelajari teknik skimming dan scanning untuk membaca cepat namun tetap mengerti isi teks. Untuk Penalaran Matematika, pahami konsep dasar dan jangan hanya mengandalkan rumus.', '2026-02-21 12:05:28', '2026-02-21 12:05:28'),
(12, 3, 4, 'Kesiapan mental sama pentingnya dengan kesiapan akademik saat menghadapi UTBK. Beberapa hari sebelum ujian, sudah jangan lagi mempelajari materi baru; sebaiknya review materi yang sudah dikuasai dan rest yang cukup. Di hari ujian, bangun lebih awal, sarapan bergizi, dan tiba di lokasi ujian lebih awal. Tetap tenang dan ikuti instruksi pengawas dengan baik. Ingatlah bahwa kegugupan adalah normal dan semua peserta ujian merasakan hal yang sama.', '2026-02-21 12:05:28', '2026-02-21 12:05:28');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorit`
--

CREATE TABLE `favorit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Fiksi', NULL, '2026-02-02 06:46:08', '2026-02-02 06:46:08'),
(2, 'Non Fiksi', NULL, '2026-02-02 06:46:08', '2026-02-02 06:46:08'),
(3, 'Fantasi', NULL, '2026-02-02 06:46:08', '2026-02-02 06:46:08'),
(4, 'Edukasi', NULL, '2026-02-02 06:46:08', '2026-02-02 06:46:08'),
(5, 'Horror', NULL, '2026-02-02 06:47:42', '2026-02-02 06:47:42'),
(6, 'Romance', NULL, '2026-02-04 09:39:46', '2026-02-04 09:39:46'),
(7, 'Action', NULL, '2026-02-07 13:41:21', '2026-02-07 13:41:21'),
(8, 'Comedy', NULL, '2026-02-07 13:41:39', '2026-02-07 13:41:39');

-- --------------------------------------------------------

--
-- Table structure for table `like_ulasan`
--

CREATE TABLE `like_ulasan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `ulasan_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `like_ulasan`
--

INSERT INTO `like_ulasan` (`id`, `user_id`, `ulasan_id`, `created_at`) VALUES
(1, 9, 3, '2026-02-02 07:11:33'),
(2, 33, 13, '2026-02-03 14:30:32'),
(3, 32, 2, '2026-02-03 18:34:16'),
(4, 32, 18, '2026-02-04 00:53:39'),
(5, 40, 18, '2026-02-05 02:35:59'),
(7, 39, 20, '2026-02-09 01:32:08');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(7, '0001_01_01_000000_create_users_table', 1),
(13, '0001_01_01_000001_create_cache_table', 2),
(14, '0001_01_01_000002_create_jobs_table', 2),
(15, '2026_01_19_000300_create_peminjaman_table', 3),
(16, '2026_01_19_043646_create_buku_table', 4),
(36, '2026_01_19_050000_create_kategori_table', 5),
(37, '2026_01_24_000000_add_role_to_users_table', 5),
(38, '2026_01_24_000000_create_ulasan_table', 5),
(39, '2026_01_24_100000_add_parent_id_to_ulasan_table', 5),
(40, '2026_01_25_052349_add_columns_to_buku', 5),
(41, '2026_01_28_000000_add_fields_to_peminjaman_table', 5),
(42, '2026_01_28_000001_add_denda_to_peminjaman_table', 5),
(43, '2026_01_28_000002_add_phone_to_users_table', 5),
(44, '2026_01_29_004623_add_cover_to_buku_table', 6),
(45, '2026_01_29_174805_create_riwayat_bacas_table', 6),
(46, '2026_02_02_054744_add_kode_denda_to_peminjaman_table', 6),
(47, '2026_02_06_000000_add_story_content_to_buku_table', 7),
(49, '2026_02_06_create_chapters_table', 8),
(50, '2026_02_14_080313_update_peminjaman_for_hour_duration', 9);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `peminjaman_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'denda',
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `denda_amount` int(11) DEFAULT 0,
  `is_read` tinyint(1) DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pinjam` timestamp NULL DEFAULT NULL,
  `tanggal_harus_kembali` date DEFAULT NULL,
  `tanggal_peminjaman` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_kembali` timestamp NULL DEFAULT NULL,
  `status` varchar(50) DEFAULT 'dipinjam' COMMENT 'dipinjam, dikembalikan',
  `denda` int(11) DEFAULT 0,
  `denda_notified` tinyint(1) DEFAULT 0,
  `kode_peminjaman` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tanggal_kembali_aktual` date DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `durasi_jam` int(11) NOT NULL DEFAULT 72 COMMENT 'Durasi peminjaman dalam jam, minimal 3 jam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `user_id`, `buku_id`, `tanggal_pinjam`, `tanggal_harus_kembali`, `tanggal_peminjaman`, `tanggal_kembali`, `status`, `denda`, `denda_notified`, `kode_peminjaman`, `created_at`, `updated_at`, `tanggal_kembali_aktual`, `catatan_admin`, `durasi_jam`) VALUES
(1, 9, 2, NULL, NULL, '2026-01-25 15:57:57', NULL, 'dipinjam', 0, 0, NULL, '2026-01-25 23:57:57', '2026-02-02 10:43:55', NULL, NULL, 72),
(2, 9, 1, NULL, NULL, '2026-01-26 01:09:20', NULL, 'dipinjam', 0, 0, NULL, '2026-01-26 09:09:20', '2026-02-02 10:43:55', NULL, NULL, 72),
(3, 21, 1, NULL, NULL, '2026-01-28 00:41:27', NULL, 'dipinjam', 0, 0, NULL, '2026-01-28 08:41:27', '2026-02-02 10:43:55', NULL, NULL, 72),
(4, 17, 1, NULL, NULL, '2026-01-28 05:00:53', '2026-02-11 13:00:53', 'ditolak', 0, 0, NULL, '2026-01-28 13:00:53', '2026-01-28 13:01:22', NULL, NULL, 72),
(5, 22, 1, NULL, NULL, '2026-01-28 05:03:48', '2026-02-04 13:03:48', 'dipinjam', 0, 0, NULL, '2026-01-28 13:03:48', '2026-01-28 13:35:18', NULL, NULL, 72),
(6, 21, 4, NULL, NULL, '2026-01-29 00:25:39', '2026-02-05 00:25:39', 'dipinjam', 0, 0, NULL, '2026-01-29 00:25:39', '2026-01-29 00:26:12', NULL, NULL, 72),
(7, 21, 3, NULL, NULL, '2026-01-29 00:31:32', '2026-02-05 00:31:32', 'menunggu', 0, 0, NULL, '2026-01-29 00:31:32', '2026-01-29 00:31:32', NULL, NULL, 72),
(10, 21, 3, NULL, NULL, '2026-01-29 00:40:33', '2026-02-05 00:40:33', 'ditolak', 0, 0, NULL, '2026-01-29 00:40:33', '2026-01-29 00:41:08', NULL, NULL, 72),
(11, 9, 3, NULL, NULL, '2026-01-29 08:15:45', '2026-02-05 08:15:45', 'menunggu', 0, 0, NULL, '2026-01-29 08:15:45', '2026-01-29 08:15:45', NULL, NULL, 72),
(12, 18, 1, NULL, NULL, '2026-01-29 08:26:51', '2026-02-05 08:26:51', 'ditolak', 0, 0, NULL, '2026-01-29 08:26:51', '2026-01-29 08:28:43', NULL, NULL, 72),
(13, 18, 2, NULL, NULL, '2026-01-29 08:27:09', '2026-02-12 08:27:09', 'menunggu', 0, 0, NULL, '2026-01-29 08:27:09', '2026-01-29 08:27:09', NULL, NULL, 72),
(14, 18, 2, NULL, NULL, '2026-01-29 08:27:10', '2026-02-12 08:27:10', 'dipinjam', 0, 0, NULL, '2026-01-29 08:27:10', '2026-01-29 08:28:32', NULL, NULL, 72),
(15, 18, 3, NULL, NULL, '2026-01-29 08:34:47', '2026-02-05 08:34:47', 'ditolak', 0, 0, NULL, '2026-01-29 08:34:47', '2026-01-29 12:10:39', NULL, NULL, 72),
(16, 18, 1, NULL, NULL, '2026-01-29 12:09:42', '2026-02-19 12:09:42', 'dipinjam', 0, 0, NULL, '2026-01-29 12:09:42', '2026-01-29 12:10:20', NULL, NULL, 72),
(17, 18, 1, NULL, NULL, '2026-01-29 12:09:43', '2026-02-19 12:09:43', 'dipinjam', 0, 0, NULL, '2026-01-29 12:09:43', '2026-01-29 12:10:16', NULL, NULL, 72),
(18, 21, 11, NULL, NULL, '2026-01-30 01:25:26', '2026-02-06 01:25:26', 'dipinjam', 0, 0, NULL, '2026-01-30 01:25:26', '2026-01-30 01:54:31', NULL, NULL, 72),
(19, 29, 1, NULL, NULL, '2026-01-31 13:31:35', '2026-02-07 13:31:35', 'dipinjam', 0, 0, NULL, '2026-01-31 13:31:35', '2026-01-31 15:49:11', NULL, NULL, 72),
(20, 29, 19, NULL, NULL, '2026-01-31 14:11:34', '2026-02-14 14:11:34', 'menunggu', 0, 0, NULL, '2026-01-31 14:11:34', '2026-01-31 14:11:34', NULL, NULL, 72),
(21, 29, 2, NULL, NULL, '2026-01-31 14:14:00', '2026-02-07 14:14:00', 'dipinjam', 0, 0, NULL, '2026-01-31 14:14:00', '2026-01-31 15:49:20', NULL, NULL, 72),
(22, 29, 17, NULL, NULL, '2026-01-31 14:16:19', '2026-02-07 14:16:19', 'dipinjam', 0, 0, NULL, '2026-01-31 14:16:19', '2026-01-31 14:19:40', NULL, NULL, 72),
(23, 29, 21, NULL, NULL, '2026-01-31 14:30:31', '2026-02-07 14:30:31', 'menunggu', 0, 0, NULL, '2026-01-31 14:30:31', '2026-01-31 14:30:31', NULL, NULL, 72),
(24, 29, 13, NULL, NULL, '2026-01-31 14:34:07', '2026-02-07 14:34:07', 'menunggu', 0, 0, NULL, '2026-01-31 14:34:07', '2026-01-31 14:34:07', NULL, NULL, 72),
(25, 29, 21, NULL, NULL, '2026-01-31 14:51:47', '2026-02-07 14:51:47', 'menunggu', 0, 0, NULL, '2026-01-31 14:51:47', '2026-01-31 14:51:47', NULL, NULL, 72),
(26, 29, 24, NULL, NULL, '2026-01-31 14:59:13', '2026-02-07 14:59:13', 'dipinjam', 0, 0, NULL, '2026-01-31 14:59:13', '2026-01-31 15:49:27', NULL, NULL, 72),
(27, 29, 4, '2026-01-31 16:15:34', NULL, '2026-01-31 08:15:34', '2026-02-14 16:15:34', 'menunggu', 0, 0, NULL, '2026-01-31 16:15:34', '2026-01-31 16:15:34', NULL, NULL, 72),
(28, 29, 15, '2026-01-31 16:18:52', NULL, '2026-01-31 08:18:52', '2026-02-07 16:18:52', 'ditolak', 0, 0, NULL, '2026-01-31 16:18:52', '2026-01-31 16:51:23', NULL, NULL, 72),
(31, 29, 25, '2026-01-31 16:35:39', NULL, '2026-01-31 08:35:39', '2026-02-21 16:35:39', 'ditolak', 0, 0, NULL, '2026-01-31 16:35:39', '2026-01-31 16:51:12', NULL, NULL, 72),
(32, 29, 26, '2026-01-31 17:06:28', NULL, '2026-01-31 09:06:28', '2026-02-07 17:06:28', 'menunggu', 0, 0, NULL, '2026-01-31 17:06:28', '2026-01-31 17:06:28', NULL, NULL, 72),
(33, 30, 1, '2026-01-31 17:17:57', NULL, '2026-01-31 09:17:57', '2026-02-07 17:17:57', 'ditolak', 0, 0, NULL, '2026-01-31 17:17:57', '2026-02-14 16:05:30', NULL, NULL, 72),
(34, 30, 23, '2026-01-31 17:18:42', NULL, '2026-01-31 09:18:42', '2026-02-14 17:18:42', 'dipinjam', 0, 0, NULL, '2026-01-31 17:18:42', '2026-01-31 18:03:49', NULL, NULL, 72),
(35, 30, 25, '2026-01-31 17:21:57', NULL, '2026-01-31 09:21:57', '2026-02-14 17:21:57', 'dipinjam', 0, 0, NULL, '2026-01-31 17:21:57', '2026-01-31 17:22:27', NULL, NULL, 72),
(42, 16, 1, '2026-02-02 08:26:59', NULL, '2026-02-02 00:26:59', '2026-03-04 08:26:59', 'menunggu', 0, 0, NULL, '2026-02-02 08:26:59', '2026-02-02 08:26:59', NULL, NULL, 72),
(43, 16, 26, '2026-02-02 08:27:33', NULL, '2026-02-02 00:27:33', '2026-02-23 08:27:33', 'dipinjam', 0, 0, 'PJ-698870D1D2F04', '2026-02-02 08:27:33', '2026-02-08 19:17:37', NULL, NULL, 72),
(44, 21, 25, '2026-02-02 10:35:57', NULL, '2026-02-02 02:35:57', '2026-02-23 10:35:57', 'dipinjam', 0, 0, NULL, '2026-02-02 10:35:57', '2026-02-02 10:36:24', NULL, NULL, 72),
(45, 21, 19, '2026-02-02 10:39:08', NULL, '2026-02-02 02:39:08', '2026-02-09 10:39:08', 'dipinjam', 0, 0, NULL, '2026-02-02 10:39:08', '2026-02-02 14:07:43', NULL, NULL, 72),
(46, 32, 1, NULL, NULL, '2026-02-02 13:13:09', '2026-02-23 21:13:09', 'dikembalikan', 0, 0, 'PJ-6982985F737F4', '2026-02-02 21:13:09', '2026-02-04 12:35:49', NULL, NULL, 72),
(47, 32, 1, NULL, NULL, '2026-02-02 13:13:13', '2026-02-23 21:13:13', 'ditolak', 0, 0, NULL, '2026-02-02 21:13:13', '2026-02-04 08:52:32', NULL, NULL, 72),
(48, 32, 1, NULL, NULL, '2026-02-02 13:13:14', '2026-02-23 21:13:14', 'ditolak', 0, 0, NULL, '2026-02-02 21:13:14', '2026-02-04 08:52:25', NULL, NULL, 72),
(49, 32, 1, NULL, NULL, '2026-02-02 14:16:07', '2026-02-09 22:16:07', 'ditolak', 0, 0, NULL, '2026-02-02 22:16:07', '2026-02-04 08:52:17', NULL, NULL, 72),
(50, 32, 2, NULL, NULL, '2026-02-02 14:19:06', '2026-02-09 22:19:06', 'selesai', 0, 0, 'PJ-6982E3AF17734', '2026-02-02 22:19:06', '2026-02-05 09:29:07', NULL, NULL, 72),
(51, 32, 2, NULL, NULL, '2026-02-02 14:19:07', '2026-02-09 22:19:07', 'selesai', 0, 0, 'PJ-6982E3A7777DE', '2026-02-02 22:19:07', '2026-02-05 09:29:01', NULL, NULL, 72),
(52, 33, 3, '2026-02-03 23:52:57', NULL, '2026-02-03 15:52:57', '2026-02-10 23:52:57', 'ditolak', 0, 0, NULL, '2026-02-03 23:52:57', '2026-02-04 00:40:53', NULL, NULL, 72),
(53, 33, 17, '2026-02-03 23:53:56', NULL, '2026-02-03 15:53:56', '2026-02-10 23:53:56', 'selesai', 0, 0, 'PJ-698224C9BB7A7', '2026-02-03 23:53:56', '2026-02-04 02:25:12', NULL, NULL, 72),
(54, 33, 4, '2026-02-03 23:59:08', NULL, '2026-02-03 15:59:08', '2026-02-10 23:59:08', 'selesai', 0, 0, 'PJ-69821D84D4444', '2026-02-03 23:59:08', '2026-02-04 02:25:07', NULL, NULL, 72),
(55, 33, 24, '2026-02-04 02:12:11', NULL, '2026-02-03 18:12:11', '2026-02-18 02:12:11', 'selesai', 0, 0, 'PJ-69823AA773820', '2026-02-04 02:12:11', '2026-02-04 02:25:01', NULL, NULL, 72),
(56, 38, 1, '2026-02-04 08:29:56', NULL, '2026-02-04 00:29:56', '2026-02-11 08:29:56', 'ditolak', 0, 0, NULL, '2026-02-04 08:29:56', '2026-02-08 19:23:14', NULL, NULL, 72),
(58, 32, 1, '2026-02-04 12:36:45', NULL, '2026-02-04 04:36:45', '2026-02-25 12:36:45', 'selesai', 0, 0, 'PJ-6982CCFEDC1EA', '2026-02-04 12:36:45', '2026-02-04 14:12:47', NULL, NULL, 72),
(59, 33, 10, '2026-02-05 09:08:49', NULL, '2026-02-05 01:08:49', '2026-02-12 09:08:49', 'selesai', 0, 0, 'PJ-69880DB5C1697', '2026-02-05 09:08:49', '2026-02-14 15:57:42', NULL, NULL, 72),
(60, 33, 5, '2026-02-05 09:12:34', NULL, '2026-02-05 01:12:34', '2026-02-12 09:12:34', 'ditolak', 0, 0, NULL, '2026-02-05 09:12:34', '2026-02-05 09:55:21', NULL, NULL, 72),
(61, 33, 32, '2026-02-05 09:16:27', NULL, '2026-02-05 01:16:27', '2026-02-12 09:16:27', 'ditolak', 0, 0, NULL, '2026-02-05 09:16:27', '2026-02-05 09:55:28', NULL, NULL, 72),
(62, 33, 12, '2026-02-05 09:55:51', NULL, '2026-02-05 01:55:51', '2026-02-12 09:55:51', 'dikembalikan', 0, 0, 'PJ-6983F90490975', '2026-02-05 09:55:51', '2026-02-05 09:57:49', NULL, NULL, 72),
(63, 40, 9, '2026-02-05 10:37:55', NULL, '2026-02-05 02:37:55', '2026-02-12 10:37:55', 'selesai', 0, 0, 'PJ-69842DC4A28B5', '2026-02-05 10:37:55', '2026-02-07 13:42:26', NULL, NULL, 72),
(64, 40, 10, '2026-02-05 10:41:35', NULL, '2026-02-05 02:41:35', '2026-02-12 10:41:35', 'selesai', 0, 0, 'PJ-69842DB79C87D', '2026-02-05 10:41:35', '2026-02-05 13:47:07', NULL, NULL, 72),
(65, 40, 26, '2026-02-05 13:43:46', NULL, '2026-02-05 05:43:46', '2026-02-26 13:43:46', 'ditolak', 0, 0, NULL, '2026-02-05 13:43:46', '2026-02-05 13:46:32', NULL, NULL, 72),
(66, 41, 8, '2026-02-07 13:16:24', NULL, '2026-02-07 05:16:24', '2026-02-14 13:16:24', 'selesai', 0, 0, 'PJ-6986D09F63F7E', '2026-02-07 13:16:24', '2026-02-07 13:42:19', NULL, NULL, 72),
(67, 33, 31, '2026-02-08 11:32:38', NULL, '2026-02-08 03:32:38', '2026-03-01 11:32:38', 'selesai', 0, 0, 'PJ-698804D1B4CCD', '2026-02-08 11:32:38', '2026-02-08 17:19:07', NULL, NULL, 72),
(68, 40, 2, '2026-02-08 19:20:44', NULL, '2026-02-08 11:20:44', '2026-02-15 19:20:44', 'selesai', 0, 0, 'PJ-698871D9DFBA5', '2026-02-08 19:20:44', '2026-02-14 15:47:07', NULL, NULL, 72),
(69, 39, 35, '2026-02-09 09:41:08', NULL, '2026-02-09 01:41:08', '2026-02-23 09:41:08', 'selesai', 0, 0, 'PJ-69893FB1BEDCC', '2026-02-09 09:41:08', '2026-02-14 15:47:01', NULL, NULL, 72),
(70, 42, 2, '2026-02-14 15:26:52', NULL, '2026-02-14 07:26:52', '2026-02-17 15:26:52', 'selesai', 0, 0, 'PJ-69902AB27085C', '2026-02-14 15:26:52', '2026-02-14 15:57:34', NULL, NULL, 72),
(71, 41, 2, '2026-02-14 16:01:59', NULL, '2026-02-14 08:01:59', '2026-02-15 16:01:59', 'dikembalikan', 0, 0, 'PJ-69902C0D43EEA', '2026-02-14 16:01:59', '2026-02-14 16:06:45', NULL, NULL, 72),
(72, 41, 1, '2026-02-14 16:24:58', NULL, '2026-02-14 08:24:58', '2026-02-21 16:24:58', 'menunggu', 0, 0, NULL, '2026-02-14 16:24:58', '2026-02-14 16:24:58', NULL, NULL, 72),
(73, 41, 32, '2026-02-14 16:52:01', NULL, '2026-02-14 08:52:01', '2026-02-28 16:52:01', 'menunggu', 0, 0, NULL, '2026-02-14 16:52:01', '2026-02-14 16:52:01', NULL, NULL, 72),
(74, 41, 5, '2026-02-14 17:23:29', NULL, '2026-02-14 09:23:29', '2026-03-07 17:23:29', 'menunggu', 0, 0, NULL, '2026-02-14 17:23:29', '2026-02-14 17:23:29', NULL, NULL, 72);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_baca`
--

CREATE TABLE `riwayat_baca` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `last_read_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_bacas`
--

CREATE TABLE `riwayat_bacas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `page` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_bacas`
--

INSERT INTO `riwayat_bacas` (`id`, `user_id`, `buku_id`, `page`, `created_at`, `updated_at`) VALUES
(2, 33, 19, 1, '2026-02-03 23:51:25', '2026-02-03 23:51:25'),
(4, 33, 1, 1, '2026-02-04 00:43:44', '2026-02-04 00:43:44'),
(5, 33, 2, 1, '2026-02-04 00:44:25', '2026-02-04 00:44:25'),
(6, 33, 6, 1, '2026-02-04 00:57:34', '2026-02-04 00:57:34'),
(7, 33, 24, 1, '2026-02-04 02:11:51', '2026-02-04 02:11:51'),
(9, 38, 1, 1, '2026-02-04 08:30:06', '2026-02-04 08:30:06'),
(10, 32, 19, 1, '2026-02-04 08:49:29', '2026-02-04 08:49:29'),
(11, 32, 31, 1, '2026-02-04 08:55:34', '2026-02-04 08:55:34'),
(12, 32, 1, 1, '2026-02-04 08:55:46', '2026-02-04 08:55:46'),
(14, 40, 2, 1, '2026-02-05 10:43:05', '2026-02-05 10:43:05'),
(15, 40, 1, 1, '2026-02-05 13:43:01', '2026-02-05 13:43:01'),
(16, 41, 33, 1, '2026-02-07 13:54:08', '2026-02-07 13:54:08'),
(17, 39, 1, 1, '2026-02-07 16:37:25', '2026-02-07 16:37:25'),
(18, 39, 33, 1, '2026-02-07 17:18:19', '2026-02-07 17:18:19'),
(19, 39, 35, 1, '2026-02-07 17:58:55', '2026-02-07 17:58:55'),
(20, 42, 1, 1, '2026-02-09 20:57:00', '2026-02-09 20:57:00'),
(21, 41, 32, 1, '2026-02-14 16:55:44', '2026-02-14 16:55:44'),
(22, 41, 35, 4, '2026-02-14 18:32:36', '2026-02-14 18:42:06'),
(23, 42, 3, 1, '2026-02-18 11:11:30', '2026-02-18 11:11:30'),
(24, 42, 2, 1, '2026-02-18 11:11:56', '2026-02-18 11:11:56'),
(25, 32, 3, 1, '2026-02-21 11:47:58', '2026-02-21 11:47:58'),
(26, 32, 2, 1, '2026-02-21 11:48:39', '2026-02-21 11:48:39'),
(27, 32, 35, 1, '2026-02-21 12:20:46', '2026-02-21 12:20:46'),
(28, 32, 32, 1, '2026-02-21 12:21:43', '2026-02-21 12:21:43');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('RPc8AHogQ0eA3UsEGg5kypLBIMw9hfBBLMhAN5Lb', 32, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:147.0) Gecko/20100101 Firefox/147.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiN1NMN0FqRDZIc0l3VEQxTXVHRmJRZWIzOU5ENTJyQkRGdldUbkhRbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idWt1LzEvYmFjYSI7czo1OiJyb3V0ZSI7czo5OiJidWt1LnJlYWQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozMjtzOjE0OiJmYXZvcml0ZV9ib29rcyI7YTowOnt9fQ==', 1771650612),
('siy9tu6xlB34s9JfiPqbrI1SLPcTlitPvMRw05DI', 48, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicFVxeU1wUm5LSEFPNTVRQXp3ckQzNzYyVXFsRFFackdjTldmZlVuMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9idWt1LzEvY2hhcHRlcnMvZWRpdCI7czo1OiJyb3V0ZSI7czoxODoiYWRtaW4uY2hhcHRlci5lZGl0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDg7fQ==', 1771650605);

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) DEFAULT 0,
  `teks` text DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id`, `user_id`, `buku_id`, `rating`, `teks`, `parent_id`, `created_at`, `updated_at`) VALUES
(2, 30, 1, 5, 'Buku yang sangat menyentuh hati! Cerita cinta yang autentik dan karakter yang mendalam. Saya menangis di akhir cerita.', NULL, '2026-02-02 07:07:19', '2026-02-02 07:07:19'),
(3, 16, 1, 4, 'Romantis banget! Hanya saja ending-nya agak terburu-buru. Tapi overall worth reading!', NULL, '2026-02-02 07:07:19', '2026-02-02 07:07:19'),
(5, 17, 1, 3, 'Cerita yang indah tapi beberapa bagian terasa repetitif. Masih layak dibaca sih.', NULL, '2026-02-02 07:07:19', '2026-02-02 07:07:19'),
(7, 30, 2, 5, 'Perjalanan yang menginspirasi! Membaca buku ini membuat saya merenungkan banyak hal tentang kehidupan.', NULL, '2026-02-02 07:07:19', '2026-02-02 07:07:19'),
(9, 17, 2, 5, 'Novel yang powerful! Ceritanya membuat saya tersenyum dan sedih di waktu yang bersamaan.', NULL, '2026-02-02 07:07:19', '2026-02-02 07:07:19'),
(10, 16, 3, 5, 'Panduan terbaik untuk UTBK! Soal-soalnya sangat relevan dengan ujian sebenarnya.', NULL, '2026-02-02 07:07:19', '2026-02-02 07:07:19'),
(12, 30, 3, 5, 'Buku yang sangat membantu! Dengan panduan ini, saya jadi lebih percaya diri menghadapi UTBK.', NULL, '2026-02-02 07:07:19', '2026-02-02 07:07:19'),
(13, 33, 19, 5, 'Waww...', NULL, '2026-02-03 21:03:19', '2026-02-03 21:03:19'),
(16, 33, 19, 5, 'tes ke 3 harusnya berhasill', NULL, '2026-02-03 22:51:29', '2026-02-03 22:51:29'),
(18, 32, 1, 5, 'sajkjnds', NULL, '2026-02-04 02:34:36', '2026-02-04 02:34:36'),
(19, 32, 32, 5, 'kwrwn banget omg', NULL, '2026-02-04 11:53:58', '2026-02-04 11:53:58'),
(20, 40, 1, 4, 'apaja', NULL, '2026-02-05 10:36:10', '2026-02-05 10:36:10'),
(21, 40, 2, 5, 'SAKITTT PERUTT', NULL, '2026-02-05 12:24:51', '2026-02-05 12:24:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(9, 'szzezch', 'Szza988@gmail.com', NULL, NULL, '$2y$12$P40OH2geDvb0NvEKNzS2q.n1hnf5.hVgqDGmUeYjGxiF/2safhhvS', 'user', 'b8y28PDpOwAF9QpNzjmsyA2HXIoedT9XTenbNTwpGmTkzkJVlMPQZvoEiQqu', '2026-01-25 13:32:32', '2026-02-02 12:52:58'),
(11, 'toi', 'budi@example.com', NULL, NULL, '$2y$12$VdUQlxOsADz5ntMx.tCHTOXa3h/3oSQBLzE1..wvUKg2xH8ijG0uK', 'user', NULL, '2026-01-25 14:23:50', '2026-02-02 10:21:46'),
(12, 'Siti Nurhaliza', 'siti@example.com', NULL, NULL, '$2y$12$EVpksspPSitpPd3qgFbjbeU8SYcoxgdIPjrbiP1Uk9lVPoROdrIey', 'user', NULL, '2026-01-25 14:23:50', '2026-01-25 14:23:50'),
(15, 'Raka Wijaya', 'raka@example.com', NULL, NULL, '$2y$12$mxX/gubhJC2k1czMJJoKp.E7wQhvO5fkN1BsNg8odn2hRQHgRn2Gq', 'petugas', NULL, '2026-01-25 14:23:52', '2026-02-02 16:53:16'),
(16, 'Adilla ketche', 'adilla989@gmail.com', NULL, NULL, '$2y$12$H/i4queOBwnaQuoXWuz6geQLQ8jHrHFOctKwt3WPt0DLJKku61q8m', 'petugas', NULL, '2026-01-26 09:03:36', '2026-02-04 02:10:41'),
(17, 'isaa', 'isa@gmail.com', NULL, NULL, '$2y$12$TueUiXDLWWgaeC7dIp9EsOzMjgFFtysJLNz9iSRDzSi7sdKlKsQ76', 'admin', NULL, '2026-01-26 16:02:39', '2026-02-09 21:35:11'),
(18, 'sopii', 'ssopai@gmail.com', NULL, NULL, '$2y$12$gB1B9AjM3qLaP1HmizH/tuzo3EWwcDQ24y.6UqKBYy4UKKFlnrJZG', 'user', NULL, '2026-01-27 10:31:45', '2026-01-29 15:30:54'),
(19, 'belybel', 'beybel@gmail.com', NULL, NULL, '$2y$12$fu6v4qKFTW6Wl6C/DGZ.su/YSIWD5KCJtFcmhuB1WkJKAyyWYAinO', 'user', NULL, '2026-01-27 10:43:32', '2026-01-27 10:43:32'),
(20, 'abel', 'bella@gmail.com', NULL, NULL, '$2y$12$KyNK3teTdnzA5ebKiRCDU.QFJs0KC6ON5kFOAHZGgDggu7wr6ZgQi', 'user', NULL, '2026-01-27 10:56:29', '2026-01-27 10:56:29'),
(21, 'Acelll', 'sasa@gmail.com', NULL, NULL, '$2y$12$hYfLgc7bkjJ9K5UAJuMF5ufOIYBRF1gpLcmpd0M.pk.U36C5F5Ifa', 'user', NULL, '2026-01-28 08:40:47', '2026-02-02 11:49:16'),
(22, 'SYUCI', 'suci@gmail.com', NULL, NULL, '$2y$12$4pUIfF3Tp9WNHFn.BbWOTeUSByddCYH3aQo8FBCih3EOM.R3lKSt2', 'user', NULL, '2026-01-28 13:03:38', '2026-01-28 13:03:38'),
(29, 'jyassey', 'jya@gmail.com', NULL, NULL, '$2y$12$dkk.Qz2P8GbIWiieYhE2bOIobKHQbU190Ytdp8ZDpoc6OB.Niagdy', 'user', NULL, '2026-01-31 10:35:44', '2026-01-31 10:35:44'),
(30, 'adiillaacchantik', 'adilla@gmail.com', NULL, NULL, '$2y$12$XMzmTeb7RB4DO0aW/mGyIOANikKUBs9C2ghfSKHhtkxed17GYv9ki', 'user', NULL, '2026-01-31 17:16:48', '2026-01-31 17:16:48'),
(31, 'Petugas', 'petugas@pustaka.com', NULL, NULL, '$2y$12$UoTZafzfO8HBC/GSB6MHCOXcMFH/GwyPJpu0EERj9mC1iKo7Xl5pO', 'petugas', NULL, '2026-02-02 16:59:22', '2026-02-02 16:59:22'),
(32, 'JYUNBI', 'jyunbiu@gmail.com', NULL, NULL, '$2y$12$OU/J8euERJtRYEBJyEmnD.PzgOuIPdI0rE7D4wb6Z29/0CRBFr1l.', 'user', NULL, '2026-02-02 20:17:59', '2026-02-02 20:17:59'),
(33, 'Leya', 'Leyachau@gmail.com', '089679240449', NULL, '$2y$12$ACgs2Xp0sYJX7Y/L5hqjceBDajvtzNqwnOUvVwlLOhDsiHKVswG26', 'user', NULL, '2026-02-03 20:11:26', '2026-02-04 00:45:51'),
(38, 'Ridhooooooo', 'ridho123@gmail.com', NULL, NULL, '$2y$12$fPrSDAaZ.pV8DXjxwOAKsOGHAMxT22fnzJ72CQ/FbQ9tXIuN2h.AG', 'user', NULL, '2026-02-04 08:27:28', '2026-02-04 08:27:28'),
(39, 'dimsamm', 'dimsam@gmail.com', NULL, NULL, '$2y$12$I027A9w9/AGwRN3LlduGW.MZS9rEDGYGJtAaTNoF1CPDIz6.OtNju', 'user', NULL, '2026-02-04 14:19:45', '2026-02-04 14:19:45'),
(40, 'okta', 'okta@gmail.com', NULL, NULL, '$2y$12$WyXBZ8CzMVO1x/WYoDEfAeyFiZhPh1g6ZjWV02OmyFMkOu86SOXaO', 'user', NULL, '2026-02-05 10:35:44', '2026-02-05 10:35:44'),
(41, 'jeano', 'jeanno@gmail.com', NULL, NULL, '$2y$12$VqZJb36tOyP8FYLOLwvSWuvASgokyPQ8MT856ez50BP6Jdj2KUK2a', 'user', NULL, '2026-02-07 13:07:04', '2026-02-07 13:07:04'),
(42, 'isa089', 'isha@gmail.com', NULL, NULL, '$2y$12$xQJCL4r9RWQ7Tc.IjnSSg.t3mAX5pLyFi/.llMOWRiwNEVIQ0NOqC', 'user', NULL, '2026-02-09 20:56:47', '2026-02-09 20:56:47'),
(48, 'Admin', 'admin@pustaka.com', NULL, NULL, '$2y$12$i5rjAEnt9oiGbvBiOl/XWes26FMKE/sPDwjrTUL1Zgoe9psNG2K.u', 'admin', NULL, '2026-02-14 15:43:37', '2026-02-14 15:43:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `chapters`
--
ALTER TABLE `chapters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chapters_buku_id_page_number_index` (`buku_id`,`page_number`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `favorit`
--
ALTER TABLE `favorit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorit` (`user_id`,`buku_id`),
  ADD KEY `buku_id` (`buku_id`);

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
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `like_ulasan`
--
ALTER TABLE `like_ulasan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_like` (`user_id`,`ulasan_id`),
  ADD KEY `ulasan_id` (`ulasan_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_id` (`peminjaman_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_peminjaman` (`kode_peminjaman`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- Indexes for table `riwayat_baca`
--
ALTER TABLE `riwayat_baca`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_read` (`user_id`,`buku_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- Indexes for table `riwayat_bacas`
--
ALTER TABLE `riwayat_bacas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayat_bacas_user_id_created_at_index` (`user_id`,`created_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buku_id` (`buku_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `chapters`
--
ALTER TABLE `chapters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favorit`
--
ALTER TABLE `favorit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `like_ulasan`
--
ALTER TABLE `like_ulasan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `riwayat_baca`
--
ALTER TABLE `riwayat_baca`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_bacas`
--
ALTER TABLE `riwayat_bacas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chapters`
--
ALTER TABLE `chapters`
  ADD CONSTRAINT `chapters_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorit`
--
ALTER TABLE `favorit`
  ADD CONSTRAINT `favorit_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorit_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `like_ulasan`
--
ALTER TABLE `like_ulasan`
  ADD CONSTRAINT `like_ulasan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `like_ulasan_ibfk_2` FOREIGN KEY (`ulasan_id`) REFERENCES `ulasan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `riwayat_baca`
--
ALTER TABLE `riwayat_baca`
  ADD CONSTRAINT `riwayat_baca_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_baca_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `riwayat_bacas`
--
ALTER TABLE `riwayat_bacas`
  ADD CONSTRAINT `riwayat_bacas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_ibfk_3` FOREIGN KEY (`parent_id`) REFERENCES `ulasan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
