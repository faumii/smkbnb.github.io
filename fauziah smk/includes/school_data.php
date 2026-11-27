<?php
declare(strict_types=1);

/**
 * Institutional data repository for SMK Bangun Nusa Bangsa.
 */

$SCHOOL = [
    'name'          => 'SMK Bangun Nusa Bangsa',
    'short_name'    => 'SMK BNB',
    'foundation'    => 'Yayasan Bangun Nusa Bangsa',
    'founded_year'  => '2013',
    'accreditation' => 'A',
    'npsn'          => '69769379',
    'address'       => 'Jl. SKB Raya No. 8 RT06/07, Kel. Karadenan, Kec. Cibinong, Kab. Bogor, Kode Pos 16913',
    'phone'         => '(0251) 7555982',
    'instagram'     => '@smk.bnb',
    'instagram_url' => 'https://instagram.com/smk.bnb',
    'tagline'       => 'Unggul dalam Prestasi Vokasi, Disiplin dalam Karakter, Inklusif Tanpa Perundungan.',
    'hero_photo'    => 'assets/images/gedung-smk-bnb.jpg',
    'values'        => [
        [
            'title' => 'Kedisiplinan Tinggi',
            'desc'  => 'Membiasakan ketepatan waktu, kerapihan tata tertib, dan etos kerja profesional sejak di bangku sekolah.',
            'icon'  => 'shield-check',
        ],
        [
            'title' => 'Pembentukan Karakter',
            'desc'  => 'Menyeimbangkan kompetensi kejuruan dengan akhlak mulia, integritas, dan tanggung jawab sosial.',
            'icon'  => 'award',
        ],
        [
            'title' => 'Keberagaman Inklusif',
            'desc'  => 'Merangkul siswa dari berbagai latar belakang sosial dan budaya dalam lingkungan belajar yang setara.',
            'icon'  => 'users',
        ],
        [
            'title' => 'Sekolah Anti-Bullying',
            'desc'  => 'Menjamin ekosistem pendidikan yang aman, saling menghormati, dan zero-tolerance terhadap perundungan.',
            'icon'  => 'heart-handshake',
        ],
    ],
];

$LEADERSHIP = [
    [
        'name'     => 'Ir. Nurdin Sitorus',
        'role'     => 'Pembina Yayasan',
        'org'      => 'Yayasan Bangun Nusa Bangsa',
        'tier'     => 'Dewan Pembina',
        'initials' => 'NS',
        'quote'    => 'Pendidikan vokasi yang bermutu harus berdiri di atas fondasi moral, visi jauh ke depan, dan kebermanfaatan bagi masyarakat.',
    ],
    [
        'name'     => 'Charles Sitorus, S.H.',
        'role'     => 'Ketua Yayasan',
        'org'      => 'Yayasan Bangun Nusa Bangsa',
        'tier'     => 'Pimpinan Yayasan',
        'initials' => 'CS',
        'quote'    => 'Yayasan Bangun Nusa Bangsa berkomitmen menghadirkan tata kelola pendidikan yang profesional, inklusif, dan berstandar nasional.',
    ],
    [
        'name'     => 'Rosma Juwita Butar-Butar, S.Pd.',
        'role'     => 'Bendahara Yayasan',
        'org'      => 'Yayasan Bangun Nusa Bangsa',
        'tier'     => 'Manajemen Yayasan',
        'initials' => 'RJ',
        'quote'    => 'Pengelolaan sumber daya yang akuntabel memastikan fasilitas belajar, laboratorium, dan bengkel praktik terus berkembang optimal.',
    ],
    [
        'name'     => 'Muhammad Yunus, S.E.',
        'role'     => 'Kepala Sekolah SMK',
        'org'      => 'SMK Bangun Nusa Bangsa',
        'tier'     => 'Pimpinan Sekolah',
        'initials' => 'MY',
        'quote'    => 'Kami membina setiap siswa agar siap bersaing di dunia kerja, berkarakter kuat, serta tumbuh dalam suasana sekolah yang aman dan anti-bullying.',
        'featured' => true,
    ],
];

$MAJORS = [
    'akl' => [
        'code'        => 'AKL',
        'name'        => 'Akuntansi dan Keuangan Lembaga',
        'short_title' => 'Akuntansi Keuangan Lembaga (AKL)',
        'tagline'     => 'Mencetak tenaga profesional akuntansi, perpajakan, dan manajemen keuangan digital yang teliti dan berintegritas.',
        'accent'      => 'emerald',
        'lab'         => 'Lab AKL Terpadu',
        'summary'     => 'Program keahlian AKL membekali peserta didik dengan penguasaan pembukuan perusahaan jasa, dagang, dan manufaktur, akuntansi lembaga pemerintah, perpajakan, serta pengoperasian perangkat lunak akuntansi modern.',
        'competencies' => [
            'Penyusunan Siklus Akuntansi Manual & Komputerisasi (MYOB / Accurate)',
            'Administrasi Perpajakan & Pelaporan SPT Elektronik',
            'Akuntansi Keuangan Lembaga / Instansi Pemerintah',
            'Pengelolaan Kas, Perbankan Dasar, dan Spreadsheet Bisnis',
            'Etika Profesi Keuangan & Audit Dasar',
        ],
        'careers' => [
            'Staf Akuntansi & Keuangan',
            'Tax Officer / Staf Perpajakan',
            'Teller & Customer Service Perbankan',
            'Junior Auditor',
            'Wirausaha Jasa Pembukuan',
        ],
        'highlights' => [
            'Praktik intensif di Lab AKL dengan simulasi perangkat lunak akuntansi industri.',
            'Didukung program Math Day setiap hari Kamis untuk ketajaman analisis finansial.',
            'Siap kerja di perusahaan swasta, BUMN, perbankan, maupun melanjutkan studi.',
        ],
    ],
    'tkj' => [
        'code'        => 'TKJ',
        'name'        => 'Teknik Komputer dan Jaringan',
        'short_title' => 'Teknik Komputer & Jaringan (TKJ)',
        'tagline'     => 'Menyiapkan teknisi infrastruktur IT, administrator jaringan, dan spesialis keamanan sistem berdaya saing global.',
        'accent'      => 'slate',
        'lab'         => 'Lab TKJ & Free WiFi Kampus',
        'summary'     => 'Program keahlian TKJ berfokus pada perakitan perangkat keras komputer, instalasi sistem operasi server, perancangan jaringan lokal maupun nirkabel (LAN/WAN), fiber optik, hingga administrasi server dan keamanan jaringan.',
        'competencies' => [
            'Perakitan, Diagnosa, dan Maintenance Perangkat Keras Komputer',
            'Konfigurasi Routing, Switching, Mikrotik & Cisco Dasar',
            'Administrasi Sistem Operasi Server (Linux & Windows Server)',
            'Instalasi Jaringan Fiber Optik & Infrastruktur Wireless',
            'Keamanan Jaringan Dasar & Manajemen Cloud',
        ],
        'careers' => [
            'Network Administrator',
            'IT Support & Helpdesk Specialist',
            'Teknisi Fiber Optik & ISP',
            'System & Server Operator',
            'Teknopreneur Layanan IT',
        ],
        'highlights' => [
            'Praktik langsung di Lab TKJ dengan perangkat router, switch, dan akses Free WiFi.',
            'Penguatan istilah teknis internasional melalui English Day setiap hari Selasa.',
            'Proyek simulasi jaringan kantor dan pemeliharaan infrastruktur digital sekolah.',
        ],
    ],
    'tkr' => [
        'code'        => 'TKR',
        'name'        => 'Teknik Kendaraan Ringan',
        'short_title' => 'Teknik Kendaraan Ringan (TKR)',
        'tagline'     => 'Membentuk mekanik otomotif handal dalam perawatan mesin, sistem kelistrikan, sasis, dan teknologi kendaraan modern.',
        'accent'      => 'gold',
        'lab'         => 'Bengkel Otomotif Standar Industri',
        'summary'     => 'Program keahlian TKR melatih peserta didik secara praktis dan terstruktur dalam pemeriksaan, perbaikan, dan perawatan kendaraan roda empat, meliputi sistem engine EFI, pemindah tenaga, sasis, rem ABS, serta kelistrikan bodi.',
        'competencies' => [
            'Perawatan & Overhaul Mesin Bensin dan Diesel Konvensional / EFI',
            'Sistem Pemindah Tenaga (Kopling, Transmisi Manual & Otomatis)',
            'Pemeliharaan Sasis, Sistem Kemudi, Suspensi, dan Pengereman',
            'Sistem Kelistrikan Otomotif & AC Kendaraan Ringan',
            'Diagnosa Kerusakan Menggunakan Scanner OBD-II & Keselamatan Kerja (K3)',
        ],
        'careers' => [
            'Teknisi Bengkel Resmi (ATPM)',
            'Service Advisor Otomotif',
            'Quality Control Industri Manufaktur',
            'Mekanik Spesialis Kelistrikan & AC',
            'Wirausaha Bengkel Mandiri',
        ],
        'highlights' => [
            'Pembelajaran praktik langsung di Bengkel Otomotif dengan unit kendaraan praktik.',
            'Sinergi dengan ekstrakurikuler Mengendarai Mobil untuk keterampilan berkendara aman.',
            'Menanamkan disiplin keselamatan kerja (K3) dan ketelitian standar bengkel profesional.',
        ],
    ],
];

$FACILITIES = [
    [
        'name' => 'Lab TKJ',
        'desc' => 'Laboratorium komputer dan jaringan lengkap dengan perangkat praktik konfigurasi router, server, dan perakitan PC.',
        'tag'  => 'Teknologi',
    ],
    [
        'name' => 'Lab AKL',
        'desc' => 'Ruang praktik akuntansi digital yang mendukung simulasi pembukuan perusahaan, perbankan, dan perpajakan.',
        'tag'  => 'Kompetensi',
    ],
    [
        'name' => 'Bengkel Otomotif',
        'desc' => 'Workshop praktik TKR yang representatif untuk servis mesin, kelistrikan kendaraan, sasis, dan diagnosa injeksi.',
        'tag'  => 'Workshop',
    ],
    [
        'name' => 'Musala',
        'desc' => 'Sarana ibadah yang tenang, bersih, dan nyaman untuk menunjang kegiatan keagamaan mingguan warga sekolah.',
        'tag'  => 'Spiritual',
    ],
    [
        'name' => 'Free WiFi',
        'desc' => 'Akses internet sekolah gratis untuk mendukung pembelajaran digital, riset siswa, dan literasi teknologi.',
        'tag'  => 'Konektivitas',
    ],
    [
        'name' => 'Toilet Nyaman & Bersih',
        'desc' => 'Sanitasi sekolah yang terawat rutin setiap hari demi menjaga kesehatan, kenyamanan, dan kebersihan lingkungan.',
        'tag'  => 'Higienitas',
    ],
    [
        'name' => 'Perpustakaan',
        'desc' => 'Koleksi buku pelajaran, referensi kejuruan, literatur umum, dan ruang baca kondusif untuk budaya literasi.',
        'tag'  => 'Literasi',
    ],
];

$WEEKLY_PROGRAMS = [
    [
        'day'   => 'Setiap Selasa',
        'title' => 'English Day',
        'desc'  => 'Pembiasaan komunikasi berbahasa Inggris di lingkungan sekolah untuk memperkuat kepercayaan diri dan kesiapan karier global.',
    ],
    [
        'day'   => 'Setiap Kamis',
        'title' => 'Math Day',
        'desc'  => 'Penguatan kemampuan numerasi, logika analitis, dan pemecahan masalah aplikatif bagi seluruh peserta didik.',
    ],
    [
        'day'   => 'Setiap Minggu',
        'title' => 'Kegiatan Keagamaan',
        'desc'  => 'Pembinaan iman, takwa, dan akhlak mulia secara rutin untuk membentuk karakter siswa yang beradab dan toleran.',
    ],
];

$EXTRACURRICULARS = [
    ['name' => 'Paskibra', 'category' => 'Kedisiplinan'],
    ['name' => 'Band', 'category' => 'Seni Musik'],
    ['name' => 'Tari Tradisional', 'category' => 'Seni Budaya'],
    ['name' => 'Tari Modern', 'category' => 'Seni Tari'],
    ['name' => 'Futsal', 'category' => 'Olahraga'],
    ['name' => 'Hadroh', 'category' => 'Religi & Seni'],
    ['name' => 'Karate', 'category' => 'Bela Diri'],
    ['name' => 'Silat', 'category' => 'Bela Diri'],
    ['name' => 'Pramuka', 'category' => 'Kepemimpinan'],
    ['name' => 'Basket', 'category' => 'Olahraga'],
    ['name' => 'Paduan Suara', 'category' => 'Vokal'],
    ['name' => 'Mengendarai Mobil', 'category' => 'Keterampilan Khusus'],
];
