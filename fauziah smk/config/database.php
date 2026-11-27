<?php
declare(strict_types=1);

/**
 * Database configuration & automatic schema bootstrap for SMK Bangun Nusa Bangsa.
 */

require_once dirname(__DIR__) . '/includes/school_data.php';
require_once dirname(__DIR__) . '/includes/functions.php';

define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_NAME', 'db_smk_bnb');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Returns a singleton PDO connection and ensures schema + default data exist.
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $dsnNoDb = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', DB_HOST, DB_PORT);
        $bootstrapPdo = new PDO($dsnNoDb, DB_USER, DB_PASS, $options);
        $bootstrapPdo->exec(
            'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
        );

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

        ensureSchemaAndSeed($pdo);

        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        die(
            '<div style="font-family:sans-serif;max-width:640px;margin:48px auto;padding:28px;border:1px solid #cbd5e1;border-radius:16px;background:#f8fafc;color:#1e293b;">' .
            '<h2 style="margin-top:0;color:#14532d;">Koneksi Database MySQL Belum Aktif</h2>' .
            '<p>Pastikan layanan <strong>MySQL</strong> di XAMPP Control Panel sudah dijalankan (Start), lalu muat ulang halaman ini.</p>' .
            '<p style="font-size:13px;color:#64748b;">Detail teknis: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>' .
            '</div>'
        );
    }
}

/**
 * Creates required tables and seeds initial school content if empty.
 */
function ensureSchemaAndSeed(PDO $pdo): void
{
    $pdo->exec("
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `announcements` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `title` VARCHAR(200) NOT NULL,
            `category` VARCHAR(80) NOT NULL,
            `event_date` VARCHAR(80) NOT NULL,
            `description` TEXT NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `admins` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `username` VARCHAR(60) NOT NULL,
            `full_name` VARCHAR(120) NOT NULL,
            `password_hash` VARCHAR(255) NOT NULL,
            `role` VARCHAR(40) NOT NULL DEFAULT 'Administrator',
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_admins_username` (`username`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $adminCount = (int) $pdo->query("SELECT COUNT(*) FROM `admins`")->fetchColumn();
    if ($adminCount === 0) {
        $stmt = $pdo->prepare(
            "INSERT INTO `admins` (`username`, `full_name`, `password_hash`, `role`) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            'admin',
            'Administrator Portal SMK BNB',
            password_hash('smkbnb2013', PASSWORD_DEFAULT),
            'Super Admin'
        ]);
    }

    $articleCount = (int) $pdo->query("SELECT COUNT(*) FROM `articles`")->fetchColumn();
    if ($articleCount === 0) {
        $seedArticles = [
            [
                'title'       => 'SMK Bangun Nusa Bangsa Pertahankan Akreditasi A dan Perkuat Budaya Sekolah Anti-Bullying',
                'slug'        => 'smk-bangun-nusa-bangsa-pertahankan-akreditasi-a-dan-perkuat-budaya-anti-bullying',
                'category'    => 'Berita Sekolah',
                'excerpt'     => 'Sejak berdiri pada tahun 2013, SMK Bangun Nusa Bangsa terus menjaga mutu pendidikan terakreditasi A dengan mengedepankan kedisiplinan, karakter, dan lingkungan belajar yang aman bagi seluruh siswa.',
                'content'     => "SMK Bangun Nusa Bangsa yang berada di bawah naungan Yayasan Bangun Nusa Bangsa kembali menegaskan komitmennya sebagai institusi pendidikan kejuruan unggul di Kabupaten Bogor.\n\nKepala Sekolah SMK Bangun Nusa Bangsa, Bapak Muhammad Yunus, S.E., menyampaikan bahwa predikat Terakreditasi A merupakan hasil sinergi antara yayasan, tenaga pendidik, peserta didik, serta dukungan orang tua.\n\nDi samping capaian akademik dan kesiapan kerja pada tiga kompetensi keahlian unggulan—Akuntansi dan Keuangan Lembaga (AKL), Teknik Komputer dan Jaringan (TKJ), serta Teknik Kendaraan Ringan (TKR)—sekolah secara konsisten menerapkan kebijakan Sekolah Anti-Bullying.\n\n\"Kami menerima siswa dari berbagai latar belakang dengan penuh keterbukaan, namun tetap menjunjung tinggi kedisiplinan dan pembentukan karakter yang berintegritas,\" ujar beliau dalam apel pagi di Jl. SKB Raya No. 8, Karadenan, Cibinong.",
                'author'      => 'Tim Redaksi SMK BNB',
                'image'       => 'assets/images/gedung-smk-bnb.jpg',
                'is_featured' => 1,
                'status'      => 'published',
                'views'       => 248,
            ],
            [
                'title'       => 'Program Mingguan English Day & Math Day Tingkatkan Daya Saing Global Siswa SMK BNB',
                'slug'        => 'program-mingguan-english-day-math-day-tingkatkan-daya-saing-global-siswa',
                'category'    => 'Akademik',
                'excerpt'     => 'Setiap hari Selasa dan Kamis, seluruh warga sekolah mengikuti program pembiasaan English Day dan Math Day untuk mengasah komunikasi internasional dan ketajaman logika numerik.',
                'content'     => "Untuk menyiapkan lulusan yang adaptif di era industri modern, SMK Bangun Nusa Bangsa menjalankan program pembiasaan rutin setiap pekan.\n\nSetiap hari Selasa, lingkungan sekolah melaksanakan English Day. Seluruh siswa dan guru didorong berkomunikasi aktif menggunakan bahasa Inggris dalam sapaan, presentasi kelas, maupun pengumuman sekolah.\n\nSementara itu, setiap hari Kamis dikhususkan sebagai Math Day, di mana peserta didik diajak memecahkan studi kasus logika, perhitungan cepat, dan literasi numerasi terapan yang relevan dengan bidang AKL, TKJ, maupun TKR.\n\nSeluruh program ini dilengkapi pula dengan kegiatan keagamaan mingguan untuk menyeimbangkan kecerdasan intelektual, keterampilan vokasi, dan ketakwaan.",
                'author'      => 'Bidang Kurikulum SMK BNB',
                'image'       => 'assets/images/gedung-smk-bnb.jpg',
                'is_featured' => 0,
                'status'      => 'published',
                'views'       => 176,
            ],
            [
                'title'       => 'Workshop Praktik Industri Jurusan TKJ, TKR, dan AKL Bersama Mitra Dunia Kerja',
                'slug'        => 'workshop-praktik-industri-jurusan-tkj-tkr-dan-akl-bersama-mitra-dunia-kerja',
                'category'    => 'Kegiatan',
                'excerpt'     => 'Siswa kelas XI dari tiga jurusan andalan mengikuti uji praktik intensif di Lab TKJ, Lab AKL, dan Bengkel Otomotif guna mempersiapkan diri menghadapi Praktik Kerja Lapangan.',
                'content'     => "Dalam rangka menjembatani kurikulum sekolah dengan standar industri terkini, SMK Bangun Nusa Bangsa menggelar workshop praktik kejuruan terpadu di lingkungan kampus Karadenan.\n\nPeserta didik jurusan Teknik Komputer dan Jaringan (TKJ) mendalami konfigurasi jaringan enterprise dan manajemen server di Lab TKJ yang dilengkapi koneksi Free WiFi berkecepatan tinggi.\n\nDi Bengkel Otomotif, siswa Teknik Kendaraan Ringan (TKR) melakukan diagnosis sistem injeksi dan perawatan berkala kendaraan modern. Sementara siswa Akuntansi dan Keuangan Lembaga (AKL) menyusun simulasi laporan keuangan digital di Lab AKL.\n\nKegiatan ini memastikan setiap lulusan SMK BNB memiliki portofolio kompetensi siap kerja maupun berwirausaha.",
                'author'      => 'Humas & Hubin SMK BNB',
                'image'       => 'assets/images/gedung-smk-bnb.jpg',
                'is_featured' => 0,
                'status'      => 'published',
                'views'       => 192,
            ],
            [
                'title'       => '12 Ekstrakurikuler SMK BNB Wadahi Bakat Siswa dari Paskibra hingga Mengendarai Mobil',
                'slug'        => '12-ekstrakurikuler-smk-bnb-wadahi-bakat-siswa',
                'category'    => 'Prestasi',
                'excerpt'     => 'Dari kedisiplinan Paskibra dan Pramuka, seni Hadroh dan Tari, olahraga Futsal dan Basket, hingga keterampilan khusus Mengendarai Mobil tersedia untuk pengembangan diri siswa.',
                'content'     => "Pendidikan di SMK Bangun Nusa Bangsa tidak hanya berfokus pada ruang kelas dan laboratorium, tetapi juga pada pengembangan potensi non-akademik yang menyeluruh.\n\nSekolah menyediakan 12 pilihan ekstrakurikuler aktif: Paskibra, Band, Tari Tradisional, Tari Modern, Futsal, Hadroh, Karate, Silat, Pramuka, Basket, Paduan Suara, serta program unggulan Mengendarai Mobil.\n\nMelalui pembinaan rutin, para siswa belajar kepemimpinan, kerja tim, sportivitas, serta menumbuhkan rasa percaya diri dalam suasana yang suportif dan bebas perundungan.",
                'author'      => 'Kesiswaan SMK BNB',
                'image'       => 'assets/images/gedung-smk-bnb.jpg',
                'is_featured' => 0,
                'status'      => 'published',
                'views'       => 164,
            ],
        ];

        $insertArticle = $pdo->prepare("
            INSERT INTO `articles` (`title`, `slug`, `category`, `excerpt`, `content`, `author`, `image`, `is_featured`, `status`, `views`)
            VALUES (:title, :slug, :category, :excerpt, :content, :author, :image, :is_featured, :status, :views)
        ");

        foreach ($seedArticles as $row) {
            $insertArticle->execute($row);
        }
    }

    $annCount = (int) $pdo->query("SELECT COUNT(*) FROM `announcements`")->fetchColumn();
    if ($annCount === 0) {
        $seedAnnouncements = [
            [
                'title'       => 'English Day — Pembiasaan Bahasa Inggris',
                'category'    => 'Program Mingguan',
                'event_date'  => 'Setiap Hari Selasa',
                'description' => 'Seluruh siswa jurusan AKL, TKJ, dan TKR berinteraksi dalam Bahasa Inggris untuk meningkatkan kepercayaan diri komunikasi global.',
            ],
            [
                'title'       => 'Math Day — Penguatan Numerasi & Logika',
                'category'    => 'Program Mingguan',
                'event_date'  => 'Setiap Hari Kamis',
                'description' => 'Latihan logika terapan, analisis angka, dan problem solving untuk mendukung kompetensi akuntansi, jaringan, dan teknik.',
            ],
            [
                'title'       => 'Kegiatan Keagamaan & Pembinaan Karakter',
                'category'    => 'Program Mingguan',
                'event_date'  => 'Setiap Minggu',
                'description' => 'Pembinaan rohani di Musala sekolah serta penanaman nilai toleransi, kedisiplinan, dan komitmen Sekolah Anti-Bullying.',
            ],
            [
                'title'       => 'Penerimaan Peserta Didik Baru (PPDB) SMK BNB',
                'category'    => 'Informasi Akademik',
                'event_date'  => 'Tahun Ajaran Baru',
                'description' => 'Pendaftaran dibuka untuk jurusan unggulan AKL, TKJ, dan TKR. Hubungi narahubung resmi (0251) 7555982 atau kunjungi kampus Karadenan.',
            ],
        ];

        $insertAnn = $pdo->prepare("
            INSERT INTO `announcements` (`title`, `category`, `event_date`, `description`)
            VALUES (:title, :category, :event_date, :description)
        ");

        foreach ($seedAnnouncements as $ann) {
            $insertAnn->execute($ann);
        }
    }
}
