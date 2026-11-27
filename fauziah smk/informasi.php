<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$currentPage = 'informasi.php';
$pageTitle = 'Informasi Sekolah — SMK Bangun Nusa Bangsa';
$pageDescription = 'Profil lengkap, pimpinan yayasan & kepala sekolah, fasilitas, program mingguan, 12 ekstrakurikuler, dan kontak resmi SMK Bangun Nusa Bangsa.';

$pdo = getDB();
$announcements = $pdo->query("SELECT * FROM announcements ORDER BY id ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Beranda</a>
      <span>/</span>
      <span>Informasi Sekolah</span>
    </div>
    <h1>Informasi Lengkap <?= e($SCHOOL['name']) ?></h1>
    <p>
      Mengenal lebih dekat identitas kelembagaan <?= e($SCHOOL['foundation']) ?>, struktur pimpinan, budaya anti-bullying, fasilitas unggulan, program mingguan, dan 12 ekstrakurikuler.
    </p>
  </div>
</section>

<!-- IDENTITAS & PROFIL RESMI -->
<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:center;">
      <div class="campus-frame reveal">
        <img src="<?= e($SCHOOL['hero_photo']) ?>" alt="Gedung <?= e($SCHOOL['name']) ?>">
        <span class="campus-badge-float">Berdiri <?= e($SCHOOL['founded_year']) ?> &bull; Akreditasi <?= e($SCHOOL['accreditation']) ?></span>
      </div>

      <div class="reveal">
        <span class="eyebrow">Profil Institusi</span>
        <h2 class="section-title">Sekolah Kejuruan Terakreditasi A di Kabupaten Bogor</h2>
        <p style="color:var(--text-muted);margin-bottom:1.25rem;">
          Didirikan pada tahun <strong><?= e($SCHOOL['founded_year']) ?></strong> di bawah naungan <strong><?= e($SCHOOL['foundation']) ?></strong>, <?= e($SCHOOL['name']) ?> hadir untuk mencetak lulusan siap kerja, berkarakter disiplin, dan mampu beradaptasi dengan perkembangan industri modern.
        </p>

        <div class="table-wrap">
          <table class="data-table">
            <tbody>
              <tr>
                <th style="width:38%;">Nama Sekolah</th>
                <td><strong><?= e($SCHOOL['name']) ?></strong></td>
              </tr>
              <tr>
                <th>Naungan Yayasan</th>
                <td><?= e($SCHOOL['foundation']) ?></td>
              </tr>
              <tr>
                <th>NPSN / Akreditasi</th>
                <td><strong><?= e($SCHOOL['npsn']) ?></strong> &bull; Terakreditasi <strong><?= e($SCHOOL['accreditation']) ?></strong></td>
              </tr>
              <tr>
                <th>Tahun Berdiri</th>
                <td><?= e($SCHOOL['founded_year']) ?></td>
              </tr>
              <tr>
                <th>Kepala Sekolah</th>
                <td><strong>Muhammad Yunus, S.E.</strong></td>
              </tr>
              <tr>
                <th>Kompetensi Keahlian</th>
                <td>AKL, TKJ, dan TKR</td>
              </tr>
              <tr>
                <th>Narahubung / IG</th>
                <td><?= e($SCHOOL['phone']) ?> &bull; <a href="<?= e($SCHOOL['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--green-800);font-weight:700;"><?= e($SCHOOL['instagram']) ?></a></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PIMPINAN YAYASAN & SEKOLAH -->
<section class="section section-dark">
  <div class="container">
    <div class="section-header center reveal">
      <span class="eyebrow">Struktur Kepemimpinan</span>
      <h2 class="section-title font-serif">Dewan Yayasan &amp; Kepala Sekolah</h2>
      <p class="section-subtitle">
        Komitmen bersama dalam menjaga mutu akademik, transparansi tata kelola, dan kenyamanan seluruh warga sekolah.
      </p>
    </div>

    <div class="grid-4">
      <?php foreach ($LEADERSHIP as $leader): ?>
        <article class="leader-card <?= !empty($leader['featured']) ? 'featured' : '' ?> reveal">
          <div class="leader-avatar"><?= e($leader['initials']) ?></div>
          <div class="leader-tier"><?= e($leader['tier']) ?></div>
          <h3 class="leader-name"><?= e($leader['name']) ?></h3>
          <div class="leader-role"><?= e($leader['role']) ?></div>
          <p style="margin:0.25rem 0 0;font-size:0.8rem;color:#9eb3a7;"><?= e($leader['org']) ?></p>
          <p class="leader-quote">&ldquo;<?= e($leader['quote']) ?>&rdquo;</p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PAPAN INFORMASI & PROGRAM MINGGUAN -->
<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:start;">
      <div class="reveal">
        <span class="eyebrow">Papan Informasi Sekolah</span>
        <h2 class="section-title">Agenda &amp; Pengumuman Terkini</h2>
        <div style="display:grid;gap:1rem;margin-top:1.25rem;">
          <?php foreach ($announcements as $ann): ?>
            <article class="card luxury-card">
              <div style="display:flex;justify-content:space-between;gap:0.75rem;flex-wrap:wrap;margin-bottom:0.45rem;">
                <span class="day-pill"><?= e($ann['category']) ?></span>
                <span style="font-size:0.82rem;font-weight:700;color:var(--green-800);"><?= e($ann['event_date']) ?></span>
              </div>
              <h3 style="margin:0.25rem 0 0.45rem;font-size:1.1rem;"><?= e($ann['title']) ?></h3>
              <p style="margin:0;font-size:0.9rem;color:var(--text-muted);"><?= e($ann['description']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="reveal">
        <span class="eyebrow">Budaya &amp; Nilai</span>
        <h2 class="section-title">Sekolah Anti-Bullying &amp; Karakter</h2>
        <div style="display:grid;gap:1rem;margin-top:1.25rem;">
          <?php foreach ($SCHOOL['values'] as $val): ?>
            <article class="card program-card">
              <h3 style="margin:0;font-size:1.1rem;color:var(--green-900);"><?= e($val['title']) ?></h3>
              <p style="margin:0;font-size:0.9rem;color:var(--text-muted);"><?= e($val['desc']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FASILITAS -->
<section class="section section-muted" id="fasilitas">
  <div class="container">
    <div class="section-header center reveal">
      <span class="eyebrow">Sarana Penunjang Belajar</span>
      <h2 class="section-title">Fasilitas <?= e($SCHOOL['name']) ?></h2>
      <p class="section-subtitle">
        Setiap fasilitas dirancang untuk menunjang pembelajaran praktik kejuruan, kenyamanan ibadah, kebersihan lingkungan, dan akses informasi digital.
      </p>
    </div>

    <div class="grid-3">
      <?php foreach ($FACILITIES as $fac): ?>
        <article class="card luxury-card reveal">
          <span class="day-pill"><?= e($fac['tag']) ?></span>
          <h3 style="margin:0.75rem 0 0.45rem;font-size:1.18rem;"><?= e($fac['name']) ?></h3>
          <p style="margin:0;font-size:0.92rem;color:var(--text-muted);"><?= e($fac['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- EKSTRAKURIKULER -->
<section class="section" id="ekstrakurikuler">
  <div class="container">
    <div class="section-header center reveal">
      <span class="eyebrow">Pengembangan Minat &amp; Bakat</span>
      <h2 class="section-title">12 Ekstrakurikuler Unggulan</h2>
      <p class="section-subtitle">
        Ruang aktualisasi positif untuk menumbuhkan prestasi non-akademik, solidaritas, dan keterampilan hidup siswa.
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

<!-- KONTAK & ALAMAT -->
<section class="section section-dark" id="kontak">
  <div class="container">
    <div class="grid-2" style="align-items:center;">
      <div>
        <span class="eyebrow">Kontak Resmi Sekolah</span>
        <h2 class="section-title" style="color:#ffffff;">Alamat &amp; Narahubung</h2>
        <p style="color:#cfd8d3;margin-bottom:1.5rem;">
          Untuk informasi PPDB, kunjungan industri, maupun layanan informasi sekolah, silakan hubungi kami melalui kontak resmi berikut:
        </p>

        <div style="display:grid;gap:1rem;">
          <div class="leader-card" style="padding:1.15rem 1.35rem;">
            <div class="leader-tier">Alamat Lengkap</div>
            <div style="color:#ffffff;font-weight:600;margin-top:0.25rem;"><?= e($SCHOOL['address']) ?></div>
          </div>
          <div class="leader-card" style="padding:1.15rem 1.35rem;">
            <div class="leader-tier">Narahubung Telepon</div>
            <div style="color:#ffffff;font-weight:700;font-size:1.1rem;margin-top:0.25rem;"><?= e($SCHOOL['phone']) ?></div>
          </div>
          <div class="leader-card" style="padding:1.15rem 1.35rem;">
            <div class="leader-tier">Instagram Resmi</div>
            <div style="margin-top:0.25rem;">
              <a href="<?= e($SCHOOL['instagram_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--gold-400);font-weight:700;font-size:1.08rem;">
                <?= e($SCHOOL['instagram']) ?> &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="campus-frame">
        <img src="<?= e($SCHOOL['hero_photo']) ?>" alt="Lokasi SMK Bangun Nusa Bangsa Karadenan Cibinong">
        <div class="campus-frame-overlay">
          <div style="font-size:0.78rem;color:var(--gold-400);font-weight:700;">KEL. KARADENAN &bull; KEC. CIBINONG &bull; KAB. BOGOR</div>
          <div style="font-size:1rem;font-weight:700;margin-top:0.25rem;">Kode Pos 16913 &bull; NPSN <?= e($SCHOOL['npsn']) ?></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
