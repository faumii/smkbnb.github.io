<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$currentPage = 'jurusan.php';
$selectedCode = strtolower(trim((string) ($_GET['kode'] ?? 'akl')));
if (!isset($MAJORS[$selectedCode])) {
    $selectedCode = 'akl';
}
$activeMajor = $MAJORS[$selectedCode];

$pageTitle = 'Jurusan ' . $activeMajor['code'] . ' — ' . $activeMajor['name'] . ' | SMK Bangun Nusa Bangsa';
$pageDescription = $activeMajor['tagline'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Beranda</a>
      <span>/</span>
      <span>Kompetensi Keahlian</span>
    </div>
    <h1>3 Jurusan Andal <?= e($SCHOOL['name']) ?></h1>
    <p>
      Pilihan kompetensi keahlian unggulan berbasis praktik nyata: Akuntansi dan Keuangan Lembaga (AKL), Teknik Komputer dan Jaringan (TKJ), serta Teknik Kendaraan Ringan (TKR).
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <!-- Major Selector Tabs -->
    <div class="portal-toolbar" style="margin-bottom:2.2rem;">
      <div class="filter-pills">
        <?php foreach ($MAJORS as $key => $m): ?>
          <a href="jurusan.php?kode=<?= e($key) ?>" class="filter-pill <?= $selectedCode === $key ? 'active' : '' ?>">
            <?= e($m['code']) ?> &mdash; <?= e($m['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <a href="informasi.php#fasilitas" class="btn btn-outline btn-sm">Lihat Fasilitas Lab &amp; Bengkel</a>
    </div>

    <!-- Active Major Hero Detail -->
    <div class="card luxury-card" style="padding:2.2rem;margin-bottom:2.8rem;">
      <div class="grid-2" style="align-items:start;gap:2.2rem;">
        <div>
          <span class="major-code"><?= e($activeMajor['code']) ?> &bull; TERAKREDITASI <?= e($SCHOOL['accreditation']) ?></span>
          <h2 class="section-title" style="margin-top:0.9rem;"><?= e($activeMajor['name']) ?></h2>
          <p style="font-size:1.02rem;color:var(--green-800);font-weight:600;margin-bottom:1rem;">
            <?= e($activeMajor['tagline']) ?>
          </p>
          <p style="color:var(--text-muted);margin-bottom:1.4rem;">
            <?= e($activeMajor['summary']) ?>
          </p>

          <div style="background:var(--green-50);border:1px solid var(--border-strong);border-radius:var(--radius-md);padding:1.15rem 1.3rem;">
            <strong style="color:var(--green-900);display:block;margin-bottom:0.45rem;">
              Keunggulan Pembelajaran <?= e($activeMajor['code']) ?>:
            </strong>
            <ul class="major-list" style="margin-top:0;">
              <?php foreach ($activeMajor['highlights'] as $hl): ?>
                <li>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><?= e($hl) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>

        <div style="display:grid;gap:1.25rem;">
          <div class="card" style="background:var(--bg-soft);">
            <span class="eyebrow">Kompetensi Inti Lulusan</span>
            <ul class="major-list">
              <?php foreach ($activeMajor['competencies'] as $comp): ?>
                <li>
                  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                  <span style="color:var(--text-main);font-weight:500;"><?= e($comp) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="card" style="background:linear-gradient(135deg, var(--bg-charcoal), var(--green-950));color:#ffffff;border-color:rgba(199,162,84,0.4);">
            <span class="eyebrow" style="color:var(--gold-400);">Prospek Karier &amp; Industri</span>
            <div style="display:flex;flex-wrap:wrap;gap:0.55rem;margin-top:0.4rem;">
              <?php foreach ($activeMajor['careers'] as $career): ?>
                <span class="ribbon-pill" style="font-size:0.8rem;padding:0.35rem 0.8rem;"><?= e($career) ?></span>
              <?php endforeach; ?>
            </div>
            <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid rgba(255,255,255,0.12);font-size:0.86rem;color:#cfd8d3;">
              Fasilitas Pendukung Utama: <strong style="color:#ffffff;"><?= e($activeMajor['lab']) ?></strong>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- All 3 Majors Quick Overview -->
    <div class="section-header center">
      <span class="eyebrow">Perbandingan Program</span>
      <h2 class="section-title">Semua Jurusan di <?= e($SCHOOL['short_name']) ?></h2>
    </div>

    <div class="grid-3">
      <?php foreach ($MAJORS as $key => $major): ?>
        <article class="card major-card <?= $selectedCode === $key ? 'luxury-card' : '' ?>">
          <div>
            <span class="major-code"><?= e($major['code']) ?></span>
            <h3><?= e($major['name']) ?></h3>
            <p style="margin:0;font-size:0.9rem;color:var(--text-muted);"><?= e($major['tagline']) ?></p>
          </div>
          <a href="jurusan.php?kode=<?= e($key) ?>" class="btn <?= $selectedCode === $key ? 'btn-primary' : 'btn-outline' ?> btn-sm">
            <?= $selectedCode === $key ? 'Sedang Ditampilkan' : 'Buka Detail ' . e($major['code']) ?>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
