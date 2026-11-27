-- Database: db_smk_bnb
-- Website Resmi SMK Bangun Nusa Bangsa (Yayasan Bangun Nusa Bangsa)

CREATE DATABASE IF NOT EXISTS `db_smk_bnb`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_smk_bnb`;

CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(240) NOT NULL,
  `category` ENUM('Berita Sekolah', 'Prestasi', 'Kegiatan', 'Akademik', 'Pengumuman') NOT NULL DEFAULT 'Berita Sekolah',
  `excerpt` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `author` VARCHAR(120) NOT NULL DEFAULT 'Tim Redaksi SMK BNB',
  `image` VARCHAR(255) DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_articles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `announcements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `event_date` VARCHAR(80) NOT NULL,
  `description` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(40) NOT NULL DEFAULT 'Administrator',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admins_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `articles` (`id`, `title`, `slug`, `category`, `excerpt`, `content`, `author`, `image`, `is_featured`, `status`, `views`) VALUES
(1,
 'SMK Bangun Nusa Bangsa Pertahankan Akreditasi A dan Perkuat Budaya Sekolah Anti-Bullying',
 'smk-bangun-nusa-bangsa-pertahankan-akreditasi-a-dan-perkuat-budaya-anti-bullying',
 'Berita Sekolah',
 'Sejak berdiri pada tahun 2013, SMK Bangun Nusa Bangsa terus menjaga mutu pendidikan terakreditasi A dengan mengedepankan kedisiplinan, karakter, dan lingkungan belajar yang aman bagi seluruh siswa.',
 'SMK Bangun Nusa Bangsa yang berada di bawah naungan Yayasan Bangun Nusa Bangsa kembali menegaskan komitmennya sebagai institusi pendidikan kejuruan unggul di Kabupaten Bogor.\n\nKepala Sekolah SMK Bangun Nusa Bangsa, Bapak Muhammad Yunus, S.E., menyampaikan bahwa predikat Terakreditasi A merupakan hasil sinergi antara yayasan, tenaga pendidik, peserta didik, serta dukungan orang tua.\n\nDi samping capaian akademik dan kesiapan kerja pada tiga kompetensi keahlian unggulan—Akuntansi dan Keuangan Lembaga (AKL), Teknik Komputer dan Jaringan (TKJ), serta Teknik Kendaraan Ringan (TKR)—sekolah secara konsisten menerapkan kebijakan Sekolah Anti-Bullying.\n\n"Kami menerima siswa dari berbagai latar belakang dengan penuh keterbukaan, namun tetap menjunjung tinggi kedisiplinan dan pembentukan karakter yang berintegritas," ujar beliau dalam apel pagi di Jl. SKB Raya No. 8, Karadenan, Cibinong.',
 'Tim Redaksi SMK BNB',
 'assets/images/gedung-smk-bnb.jpg',
 1,
 'published',
 248),
(2,
 'Program Mingguan English Day & Math Day Tingkatkan Daya Saing Global Siswa SMK BNB',
 'program-mingguan-english-day-math-day-tingkatkan-daya-saing-global-siswa',
 'Akademik',
 'Setiap hari Selasa dan Kamis, seluruh warga sekolah mengikuti program pembiasaan English Day dan Math Day untuk mengasah komunikasi internasional dan ketajaman logika numerik.',
 'Untuk menyiapkan lulusan yang adaptif di era industri modern, SMK Bangun Nusa Bangsa menjalankan program pembiasaan rutin setiap pekan.\n\nSetiap hari Selasa, lingkungan sekolah melaksanakan English Day. Seluruh siswa dan guru didorong berkomunikasi aktif menggunakan bahasa Inggris dalam sapaan, presentasi kelas, maupun pengumuman sekolah.\n\nSementara itu, setiap hari Kamis dikhususkan sebagai Math Day, di mana peserta didik diajak memecahkan studi kasus logika, perhitungan cepat, dan literasi numerasi terapan yang relevan dengan bidang AKL, TKJ, maupun TKR.\n\nSeluruh program ini dilengkapi pula dengan kegiatan keagamaan mingguan untuk menyeimbangkan kecerdasan intelektual, keterampilan vokasi, dan ketakwaan.',
 'Bidang Kurikulum SMK BNB',
 'assets/images/gedung-smk-bnb.jpg',
 0,
 'published',
 176),
(3,
 'Workshop Praktik Industri Jurusan TKJ, TKR, dan AKL Bersama Mitra Dunia Kerja',
 'workshop-praktik-industri-jurusan-tkj-tkr-dan-akl-bersama-mitra-dunia-kerja',
 'Kegiatan',
 'Siswa kelas XI dari tiga jurusan andalan mengikuti uji praktik intensif di Lab TKJ, Lab AKL, dan Bengkel Otomotif guna mempersiapkan diri menghadapi Praktik Kerja Lapangan.',
 'Dalam rangka menjembatani kurikulum sekolah dengan standar industri terkini, SMK Bangun Nusa Bangsa menggelar workshop praktik kejuruan terpadu di lingkungan kampus Karadenan.\n\nPeserta didik jurusan Teknik Komputer dan Jaringan (TKJ) mendalami konfigurasi jaringan enterprise dan manajemen server di Lab TKJ yang dilengkapi koneksi Free WiFi berkecepatan tinggi.\n\nDi Bengkel Otomotif, siswa Teknik Kendaraan Ringan (TKR) melakukan diagnosis sistem injeksi dan perawatan berkala kendaraan modern. Sementara siswa Akuntansi dan Keuangan Lembaga (AKL) menyusun simulasi laporan keuangan digital di Lab AKL.\n\nKegiatan ini memastikan setiap lulusan SMK BNB memiliki portofolio kompetensi siap kerja maupun berwirausaha.',
 'Humas & Hubin SMK BNB',
 'assets/images/gedung-smk-bnb.jpg',
 0,
 'published',
 192),
(4,
 '12 Ekstrakurikuler SMK BNB Wadahi Bakat Siswa dari Paskibra hingga Mengendarai Mobil',
 '12-ekstrakurikuler-smk-bnb-wadahi-bakat-siswa',
 'Prestasi',
 'Dari kedisiplinan Paskibra dan Pramuka, seni Hadroh dan Tari, olahraga Futsal dan Basket, hingga keterampilan khusus Mengendarai Mobil tersedia untuk pengembangan diri siswa.',
 'Pendidikan di SMK Bangun Nusa Bangsa tidak hanya berfokus pada ruang kelas dan laboratorium, tetapi juga pada pengembangan potensi non-akademik yang menyeluruh.\n\nSekolah menyediakan 12 pilihan ekstrakurikuler aktif: Paskibra, Band, Tari Tradisional, Tari Modern, Futsal, Hadroh, Karate, Silat, Pramuka, Basket, Paduan Suara, serta program unggulan Mengendarai Mobil.\n\nMelalui pembinaan rutin, para siswa belajar kepemimpinan, kerja tim, sportivitas, serta menumbuhkan rasa percaya diri dalam suasana yang suportif dan bebas perundungan.',
 'Kesiswaan SMK BNB',
 'assets/images/gedung-smk-bnb.jpg',
 0,
 'published',
 164);

INSERT IGNORE INTO `announcements` (`id`, `title`, `category`, `event_date`, `description`) VALUES
(1, 'English Day — Pembiasaan Bahasa Inggris', 'Program Mingguan', 'Setiap Hari Selasa', 'Seluruh siswa jurusan AKL, TKJ, dan TKR berinteraksi dalam Bahasa Inggris untuk meningkatkan kepercayaan diri komunikasi global.'),
(2, 'Math Day — Penguatan Numerasi & Logika', 'Program Mingguan', 'Setiap Hari Kamis', 'Latihan logika terapan, analisis angka, dan problem solving untuk mendukung kompetensi akuntansi, jaringan, dan teknik.'),
(3, 'Kegiatan Keagamaan & Pembinaan Karakter', 'Program Mingguan', 'Setiap Minggu', 'Pembinaan rohani di Musala sekolah serta penanaman nilai toleransi, kedisiplinan, dan komitmen Sekolah Anti-Bullying.'),
(4, 'Penerimaan Peserta Didik Baru (PPDB) SMK BNB', 'Informasi Akademik', 'Tahun Ajaran Baru', 'Pendaftaran dibuka untuk jurusan unggulan AKL, TKJ, dan TKR. Hubungi narahubung resmi (0251) 7555982 atau kunjungi kampus Karadenan.');
