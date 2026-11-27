<?php
declare(strict_types=1);

require_once __DIR__ . '/school_data.php';
require_once __DIR__ . '/functions.php';

$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? $SCHOOL['name'] . ' — ' . $SCHOOL['foundation'];
$pageDescription = $pageDescription ?? $SCHOOL['tagline'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($pageDescription) ?>">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <!-- Top Institutional Ribbon -->
  <div class="top-ribbon">
    <div class="container top-ribbon-inner">
      <div class="ribbon-badges">
        <span class="ribbon-pill">★ Terakreditasi <?= e($SCHOOL['accreditation']) ?></span>
        <span>NPSN: <strong><?= e($SCHOOL['npsn']) ?></strong></span>
        <span>Berdiri Sejak <strong><?= e($SCHOOL['founded_year']) ?></strong></span>
        <span class="ribbon-pill">Sekolah Anti-Bullying</span>
      </div>
      <div class="ribbon-links">
        <span>Telp: <strong><?= e($SCHOOL['phone']) ?></strong></span>
        <a href="<?= e($SCHOOL['instagram_url']) ?>" target="_blank" rel="noopener noreferrer">Instagram: <strong><?= e($SCHOOL['instagram']) ?></strong></a>
      </div>
    </div>
  </div>

  <!-- Main Sticky Navigation -->
  <header class="site-header" id="siteHeader">
    <div class="container navbar">
      <a href="index.php" class="brand" aria-label="Beranda <?= e($SCHOOL['name']) ?>">
        <svg class="brand-crest" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path d="M32 4L56 13V31C56 46.2 45.4 56.8 32 60C18.6 56.8 8 46.2 8 31V13L32 4Z" fill="#0F4430" stroke="#C7A254" stroke-width="2.5"/>
          <path d="M32 10L50 17V31C50 42.6 41.9 51.1 32 54C22.1 51.1 14 42.6 14 31V17L32 10Z" fill="#181D1A" stroke="#229366" stroke-width="1.5"/>
          <path d="M22 25H42M22 32H42M26 39H38" stroke="#DCC07E" stroke-width="2.4" stroke-linecap="round"/>
          <circle cx="32" cy="18" r="3" fill="#DCC07E"/>
        </svg>
        <div class="brand-text">
          <span class="brand-foundation"><?= e($SCHOOL['foundation']) ?></span>
          <span class="brand-name"><?= e($SCHOOL['name']) ?></span>
        </div>
      </a>

      <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Buka Menu" aria-expanded="false">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>

      <div class="nav-collapse" id="navCollapse" style="display:flex;align-items:center;gap:1rem;">
        <ul class="nav-links">
          <li>
            <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Beranda</a>
          </li>
          <li>
            <a class="nav-link <?= $currentPage === 'informasi.php' ? 'active' : '' ?>" href="informasi.php">Informasi</a>
          </li>
          <li class="nav-dropdown">
            <a class="nav-link <?= $currentPage === 'jurusan.php' ? 'active' : '' ?>" href="jurusan.php">
              Jurusan
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </a>
            <div class="dropdown-menu">
              <a class="dropdown-item" href="jurusan.php?kode=akl">
                <strong>AKL — Akuntansi Keuangan Lembaga</strong>
                <span>Lab AKL &amp; Akuntansi Digital</span>
              </a>
              <a class="dropdown-item" href="jurusan.php?kode=tkj">
                <strong>TKJ — Teknik Komputer &amp; Jaringan</strong>
                <span>Lab TKJ, Server &amp; Infrastruktur IT</span>
              </a>
              <a class="dropdown-item" href="jurusan.php?kode=tkr">
                <strong>TKR — Teknik Kendaraan Ringan</strong>
                <span>Bengkel Otomotif &amp; Mesin Modern</span>
              </a>
            </div>
          </li>
          <li>
            <a class="nav-link <?= in_array($currentPage, ['portal.php', 'artikel.php'], true) ? 'active' : '' ?>" href="portal.php">Portal</a>
          </li>
        </ul>

        <div class="nav-actions">
          <a href="portal_admin.php" class="btn btn-gold btn-sm">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
            Kelola Artikel
          </a>
        </div>
      </div>
    </div>
  </header>
  <main>
