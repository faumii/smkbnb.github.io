<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$currentPage = 'index.php';
$pageTitle = 'SMK Bangun Nusa Bangsa — Terakreditasi A | Yayasan Bangun Nusa Bangsa';
$pageDescription = 'Website Resmi SMK Bangun Nusa Bangsa (NPSN 69769379), Terakreditasi A sejak 2013 di Cibinong, Bogor. Jurusan AKL, TKJ, dan TKR.';

$pdo = getDB();

$stmtArticles = $pdo->query("
    SELECT id, title, slug, category, excerpt, author, image, views, created_at
    FROM articles
    WHERE status = 'published'
    ORDER BY is_featured DESC, created_at DESC
    LIMIT 3
");
$latestArticles = $stmtArticles->fetchAll();

$stmtAnnouncements = $pdo->query("
    SELECT id, title, category, event_date, description
    FROM announcements
    ORDER BY id ASC
    LIMIT 4
");
$announcements = $stmtAnnouncements->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero">
  <div class="container hero-grid">
    <div>
      <div class="hero-kicker">
        <span>★ Terakreditasi <?= e($SCHOOL['accreditation']) ?></span>
        <span>&bull;</span>
        <span>NPSN <?= e($SCHOOL['npsn']) ?></span>
        <span>&bull;</span>
        <span>Sejak <?= e($SCHOOL['founded_year']) ?></span>
      </div>

      <h1 class="hero-title">
        Membentuk Generasi Vokasi <span class="accent-gold">Unggul &amp; Berkarakter</span> di SMK Bangun Nusa Bangsa
      </h1>

      <p class="hero-desc">
        Di bawah naungan <strong><?= e($SCHOOL['foundation']) ?></strong>, kami menghadirkan pendidikan kejuruan berkualitas di bidang <strong>AKL</strong>, <strong>TKJ</strong>, dan <strong>TKR</strong> dalam lingkungan yang menekankan kedisiplinan, keberagaman, serta komitmen <strong>Sekolah Anti-Bullying</strong>.
      </p>

      <div class="hero-cta">
        <a href="jurusan.php" class="btn btn-gold">
          Jelajahi 3 Jurusan Andal
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
        </a>
        <a href="portal.php" class="btn btn-outline-light">Menu Portal &amp; Artikel</a>
        <a href="informasi.php" class="btn btn-outline-light">Informasi Sekolah</a>
      </div>

      <div class="hero-metrics">
        <div class="metric-box">
          <div class="metric-value">Akreditasi A</div>
          <div class="metric-label">Mutu Teruji Nasional</div>
        </div>
        <div class="metric-box">
          <div class="metric-value">3 Jurusan</div>
          <div class="metric-label">AKL &bull; TKJ &bull; TKR</div>
        </div>
        <div class="metric-box">
          <div class="metric-value">12 Ekskul</div>
          <div class="metric-label">Bakat &amp; Keterampilan</div>
        </div>
        <div class="metric-box">
          <div class="metric-value">Sejak 2013</div>
          <div class="metric-label">Karadenan, Cibinong</div>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="campus-frame">
        <img src="<?= e($SCHOOL['hero_photo']) ?>" alt="Gedung Kampus SMK Bangun Nusa Bangsa Karadenan Cibinong">
        <span class="campus-badge-float">★ Kampus Resmi SMK BNB &bull; Cibinong</span>
        <div class="campus-frame-overlay">
          <div style="font-size:0.76rem;text-transform:uppercase;letter-spacing:0.1em;color:#dcc07e;font-weight:700;">
            <?= e($SCHOOL['foundation']) ?>
          </div>
          <div style="font-size:1.05rem;font-weight:700;margin-top:0.2rem;">
            Jl. SKB Raya No. 8 RT06/07, Karadenan, Kab. Bogor
          </div>
        </div>
      </div>

      <div class="hero-floating-card">
        <small>Kepala Sekolah SMK BNB</small>
        <strong>Muhammad Yunus, S.E.</strong>
        <span style="font-size:0.8rem;color:#58645e;">Narahubung: <?= e($SCHOOL['phone']) ?></span>
      </div>
    </div>
  </div>
</section>

<!-- CORE VALUES & ANTI-BULLYING -->
<section class="section">
  <div class="container">
    <div class="section-header center reveal">
      <span class="eyebrow">Karakter &amp; Lingkungan Sekolah</span>
      <h2 class="section-title">Disiplin, Inklusif, dan Berkomitmen Anti-Bullying</h2>
      <p class="section-subtitle">
        Berdiri sejak tahun <?= e($SCHOOL['founded_year']) ?>, <?= e($SCHOOL['name']) ?> membangun suasana belajar yang aman, menghargai keberagaman latar belakang siswa, dan fokus pada pembentukan karakter unggul.
      </p>
    </div>

    <div class="grid-4">
      <?php foreach ($SCHOOL['values'] as $val): ?>
        <article class="card luxury-card reveal">
          <div class="icon-badge">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              <path d="m9 12 2 2 4-4"></path>
            </svg>
          </div>
          <h3 style="margin:0 0 0.5rem;font-size:1.08rem;"><?= e($val['title']) ?></h3>
          <p style="margin:0;font-size:0.9rem;color:var(--text-muted);"><?= e($val['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3 JURUSAN ANDAL -->
<section class="section section-muted">
  <div class="container">
    <div class="section-header reveal" style="display:flex;align-items:flex-end;justify-content:space-between;gap:1.5rem;max-width:none;flex-wrap:wrap;">
      <div style="max-width:650px;">
        <span class="eyebrow">Kompetensi Keahlian</span>
        <h2 class="section-title">3 Jurusan Andal Siap Kerja &amp; Wirausaha</h2>
        <p class="section-subtitle">
          Kurikulum berbasis praktik industri didukung fasilitas laboratorium komputer, laboratorium akuntansi, dan bengkel otomotif representatif.
        </p>
      </div>
      <a href="jurusan.php" class="btn btn-primary">Lihat Detail Semua Jurusan</a>
    </div>

    <div class="grid-3">
      <?php foreach ($MAJORS as $key => $major): ?>
        <article class="card luxury-card major-card reveal">
          <div>
            <span class="major-code"><?= e($major['code']) ?> &bull; <?= e($major['lab']) ?></span>
            <h3><?= e($major['name']) ?></h3>
            <p style="margin:0;font-size:0.92rem;color:var(--text-muted);"><?= e($major['tagline']) ?></p>
            <ul class="major-list">
              <?php foreach (array_slice($major['competencies'], 0, 3) as $comp): ?>
                <li>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><?= e($comp) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div style="padding-top:0.5rem;">
            <a href="jurusan.php?kode=<?= e($key) ?>" class="btn btn-outline btn-sm" style="width:100%;">
              Pelajari Jurusan <?= e($major['code']) ?> &rarr;
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PIMPINAN YAYASAN & KEPALA SEKOLAH -->
<section class="section section-dark">
  <div class="container">
    <div class="section-header center reveal">
      <span class="eyebrow">Tata Kelola &amp; Kepemimpinan</span>
      <h2 class="section-title font-serif">Pimpinan Yayasan &amp; Kepala Sekolah</h2>
      <p class="section-subtitle">
        Sinergi kepemimpinan <?= e($SCHOOL['foundation']) ?> bersama Kepala Sekolah <?= e($SCHOOL['name']) ?> dalam menjaga mutu pendidikan Terakreditasi A.
      </p>
    </div>

    <div class="grid-4">
      <?php foreach ($LEADERSHIP as $leader): ?>
        <article class="leader-card <?= !empty($leader['featured']) ? 'featured' : '' ?> reveal">
          <div class="leader-avatar"><?= e($leader['initials']) ?></div>
          <div class="leader-tier"><?= e($leader['tier']) ?></div>
          <h3 class="leader-name"><?= e($leader['name']) ?></h3>
          <div class="leader-role"><?= e($leader['role']) ?></div>
          <p class="leader-quote">&ldquo;<?= e($leader['quote']) ?>&rdquo;</p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PROGRAM MINGGUAN & FASILITAS -->
<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:start;">
      <div class="reveal">
        <span class="eyebrow">Pembiasaan Unggulan</span>
        <h2 class="section-title">Program Rutin Mingguan</h2>
        <p class="section-subtitle" style="margin-bottom:1.5rem;">
          Pembentukan kompetensi bahasa internasional, ketajaman logika numerik, dan penguatan spiritual yang terjadwal setiap pekan.
        </p>

        <div style="display:grid;gap:1rem;">
          <?php foreach ($WEEKLY_PROGRAMS as $prog): ?>
            <div class="card program-card">
              <span class="day-pill"><?= e($prog['day']) ?></span>
              <h3 style="margin:0;font-size:1.15rem;"><?= e($prog['title']) ?></h3>
              <p style="margin:0;font-size:0.9rem;color:var(--text-muted);"><?= e($prog['desc']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="reveal">
        <span class="eyebrow">Sarana &amp; Prasarana</span>
        <h2 class="section-title">Fasilitas Kampus Lengkap</h2>
        <p class="section-subtitle" style="margin-bottom:1.5rem;">
          Mendukung kenyamanan belajar akademik, praktik kejuruan, ibadah, hingga konektivitas digital.
        </p>

        <div style="display:grid;gap:0.85rem;">
          <?php foreach ($FACILITIES as $fac): ?>
            <div class="card" style="padding:1.1rem 1.3rem;display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;">
              <div>
                <strong style="font-size:1rem;color:var(--green-900);"><?= e($fac['name']) ?></strong>
                <p style="margin:0.25rem 0 0;font-size:0.86rem;color:var(--text-muted);"><?= e($fac['desc']) ?></p>
              </div>
              <span class="day-pill" style="flex-shrink:0;"><?= e($fac['tag']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 12 EKSTRAKURIKULER -->
<section class="section section-muted">
  <div class="container">
    <div class="section-header center reveal">
      <span class="eyebrow">Pengembangan Bakat Siswa</span>
      <h2 class="section-title">12 Pilihan Ekstrakurikuler Aktif</h2>
      <p class="section-subtitle">
        Menyalurkan minat seni, olahraga, bela diri, kepemimpinan, hingga keterampilan mengemudi mobil secara terarah.
      </p>
    </div>

    <div class="ekskul-grid reveal">
      <?php foreach ($EXTRACURRICULARS as $eks): ?>
        <div class="ekskul-pill">
          <strong><?= e($eks['name']) ?></strong>
          <span><?= e($eks['category']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PORTAL ARTIKEL TERKINI -->
<section class="section">
  <div class="container">
    <div class="section-header reveal" style="display:flex;align-items:flex-end;justify-content:space-between;gap:1.5rem;max-width:none;flex-wrap:wrap;">
      <div style="max-width:650px;">
        <span class="eyebrow">Menu Portal Berita &amp; Opini</span>
        <h2 class="section-title">Artikel &amp; Informasi Terbaru SMK BNB</h2>
        <p class="section-subtitle">
          Ikuti kabar prestasi, kegiatan akademik, dan pengumuman resmi melalui Portal Sekolah yang dapat dikelola secara dinamis.
        </p>
      </div>
      <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
        <a href="portal.php" class="btn btn-primary">Buka Menu Portal</a>
        <a href="portal_admin.php" class="btn btn-outline">Kelola Artikel</a>
      </div>
    </div>

    <div class="grid-3">
      <?php foreach ($latestArticles as $article): ?>
        <article class="article-card reveal">
          <div class="article-thumb">
            <img src="<?= e(articleImagePath($article['image'])) ?>" alt="<?= e($article['title']) ?>">
            <span class="article-category"><?= e($article['category']) ?></span>
          </div>
          <div class="article-body">
            <div class="article-meta">
              <span><?= e(formatDateIndo($article['created_at'])) ?></span>
              <span>&bull;</span>
              <span><?= e($article['author']) ?></span>
            </div>
            <h3 class="article-title">
              <a href="artikel.php?slug=<?= e($article['slug']) ?>"><?= e($article['title']) ?></a>
            </h3>
            <p class="article-excerpt"><?= e($article['excerpt']) ?></p>
            <a href="artikel.php?slug=<?= e($article['slug']) ?>" class="btn btn-outline btn-sm" style="align-self:flex-start;">
              Baca Selengkapnya &rarr;
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- BANNER KONTAK & KUNJUNGAN -->
<section class="section section-dark" style="padding:3.6rem 0;">
  <div class="container">
    <div class="grid-2" style="align-items:center;">
      <div>
        <span class="eyebrow">Kunjungi Kampus Kami</span>
        <h2 class="section-title" style="color:#ffffff;">Siap Bergabung Bersama <?= e($SCHOOL['name']) ?>?</h2>
        <p style="color:#ced8d2;margin:0 0 1.4rem;">
          Kunjungi kampus kami di <strong><?= e($SCHOOL['address']) ?></strong> atau hubungi narahubung resmi kami untuk informasi pendaftaran siswa baru jurusan AKL, TKJ, dan TKR.
        </p>
        <div style="display:flex;gap:0.85rem;flex-wrap:wrap;">
          <a href="informasi.php#kontak" class="btn btn-gold">Hubungi <?= e($SCHOOL['phone']) ?></a>
          <a href="<?= e($SCHOOL['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light">
            Instagram <?= e($SCHOOL['instagram']) ?>
          </a>
        </div>
      </div>

      <div class="card" style="background:rgba(255,255,255,0.06);border-color:rgba(199,162,84,0.35);color:#ffffff;">
        <h3 style="margin:0 0 1rem;color:#dcc07e;">Agenda &amp; Papan Informasi</h3>
        <div style="display:grid;gap:0.85rem;">
          <?php foreach ($announcements as $ann): ?>
            <div style="padding-bottom:0.8rem;border-bottom:1px solid rgba(255,255,255,0.1);">
              <div style="display:flex;justify-content:space-between;gap:0.75rem;font-size:0.78rem;color:#dcc07e;font-weight:700;">
                <span><?= e($ann['category']) ?></span>
                <span><?= e($ann['event_date']) ?></span>
              </div>
              <strong style="display:block;margin-top:0.2rem;font-size:0.95rem;"><?= e($ann['title']) ?></strong>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
