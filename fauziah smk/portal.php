<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$currentPage = 'portal.php';
$pageTitle = 'Portal Berita & Artikel — SMK Bangun Nusa Bangsa';
$pageDescription = 'Menu Portal berita sekolah, prestasi siswa, agenda akademik, dan informasi resmi SMK Bangun Nusa Bangsa.';

$pdo = getDB();

$categories = ['Semua', 'Berita Sekolah', 'Prestasi', 'Kegiatan', 'Akademik', 'Pengumuman'];
$selectedCategory = trim((string) ($_GET['kategori'] ?? 'Semua'));
if (!in_array($selectedCategory, $categories, true)) {
    $selectedCategory = 'Semua';
}
$searchQuery = trim((string) ($_GET['q'] ?? ''));

$where = ["status = 'published'"];
$params = [];

if ($selectedCategory !== 'Semua') {
    $where[] = 'category = :category';
    $params[':category'] = $selectedCategory;
}

if ($searchQuery !== '') {
    $where[] = '(title LIKE :q OR excerpt LIKE :q OR content LIKE :q OR author LIKE :q)';
    $params[':q'] = '%' . $searchQuery . '%';
}

$sql = 'SELECT * FROM articles WHERE ' . implode(' AND ', $where) . ' ORDER BY is_featured DESC, created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

$totalPublished = (int) $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'published'")->fetchColumn();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Beranda</a>
      <span>/</span>
      <span>Menu Portal</span>
    </div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:1.5rem;flex-wrap:wrap;">
      <div>
        <h1>Portal Artikel &amp; Kabar Sekolah</h1>
        <p>
          Pusat publikasi berita, prestasi siswa, program mingguan English Day &amp; Math Day, serta pengumuman resmi <?= e($SCHOOL['name']) ?>.
        </p>
      </div>
      <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
        <a href="portal_admin.php?action=create" class="btn btn-gold">
          + Tambah Artikel Baru
        </a>
        <a href="portal_admin.php" class="btn btn-outline-light">
          Kelola Artikel (Edit / Hapus)
        </a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <!-- Filter & Search Toolbar -->
    <div class="portal-toolbar">
      <div class="filter-pills">
        <?php foreach ($categories as $cat): ?>
          <?php
          $href = 'portal.php?kategori=' . urlencode($cat) . ($searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '');
          ?>
          <a href="<?= e($href) ?>" class="filter-pill <?= $selectedCategory === $cat ? 'active' : '' ?>">
            <?= e($cat) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form action="portal.php" method="GET" class="search-box">
        <?php if ($selectedCategory !== 'Semua'): ?>
          <input type="hidden" name="kategori" value="<?= e($selectedCategory) ?>">
        <?php endif; ?>
        <input
          type="text"
          name="q"
          class="form-control"
          style="min-width:230px;"
          placeholder="Cari judul atau topik artikel..."
          value="<?= e($searchQuery) ?>"
        >
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        <?php if ($searchQuery !== '' || $selectedCategory !== 'Semua'): ?>
          <a href="portal.php" class="btn btn-outline btn-sm">Reset</a>
        <?php endif; ?>
      </form>
    </div>

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.4rem;flex-wrap:wrap;gap:0.75rem;">
      <span style="font-size:0.92rem;color:var(--text-muted);">
        Menampilkan <strong><?= count($articles) ?></strong> artikel dari total <strong><?= $totalPublished ?></strong> publikasi aktif.
      </span>
      <a href="portal_admin.php" style="font-size:0.88rem;font-weight:700;color:var(--green-800);">
        Masuk Panel Tambah / Edit / Hapus Artikel &rarr;
      </a>
    </div>

    <?php if (empty($articles)): ?>
      <div class="card luxury-card" style="text-align:center;padding:3rem 1.5rem;">
        <h3 style="margin-top:0;">Artikel Tidak Ditemukan</h3>
        <p style="color:var(--text-muted);max-width:480px;margin:0 auto 1.4rem;">
          Belum ada artikel yang cocok dengan filter atau kata kunci pencarian Anda.
        </p>
        <div style="display:flex;justify-content:center;gap:0.75rem;flex-wrap:wrap;">
          <a href="portal.php" class="btn btn-outline">Tampilkan Semua Artikel</a>
          <a href="portal_admin.php?action=create" class="btn btn-primary">+ Tulis Artikel Baru</a>
        </div>
      </div>
    <?php else: ?>
      <?php
      $featured = $articles[0];
      $restArticles = array_slice($articles, 1);
      ?>

      <!-- Featured Spotlight Card -->
      <article class="card luxury-card" style="padding:0;overflow:hidden;margin-bottom:2.2rem;">
        <div class="grid-2" style="gap:0;align-items:stretch;">
          <div style="min-height:310px;background:var(--bg-charcoal);">
            <img
              src="<?= e(articleImagePath($featured['image'])) ?>"
              alt="<?= e($featured['title']) ?>"
              style="width:100%;height:100%;object-fit:cover;"
            >
          </div>
          <div style="padding:2rem 2.2rem;display:flex;flex-direction:column;justify-content:center;">
            <div style="display:flex;align-items:center;gap:0.65rem;flex-wrap:wrap;margin-bottom:0.8rem;">
              <span class="day-pill"><?= e($featured['category']) ?></span>
              <?php if ((int) $featured['is_featured'] === 1): ?>
                <span class="ribbon-pill" style="background:var(--gold-100);color:#6e5013;border-color:var(--gold-500);">★ Artikel Pilihan</span>
              <?php endif; ?>
            </div>
            <h2 style="margin:0 0 0.75rem;font-size:1.55rem;line-height:1.28;">
              <a href="artikel.php?slug=<?= e($featured['slug']) ?>"><?= e($featured['title']) ?></a>
            </h2>
            <p style="margin:0 0 1.25rem;color:var(--text-muted);"><?= e($featured['excerpt']) ?></p>
            <div class="article-meta" style="margin-bottom:1.35rem;">
              <span><?= e(formatDateIndo($featured['created_at'])) ?></span>
              <span>&bull;</span>
              <span><?= e($featured['author']) ?></span>
              <span>&bull;</span>
              <span><?= (int) $featured['views'] ?> kali dibaca</span>
            </div>
            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
              <a href="artikel.php?slug=<?= e($featured['slug']) ?>" class="btn btn-primary btn-sm">Baca Artikel Lengkap &rarr;</a>
              <a href="portal_admin.php?edit=<?= (int) $featured['id'] ?>" class="btn btn-outline btn-sm">Edit Artikel</a>
            </div>
          </div>
        </div>
      </article>

      <?php if (!empty($restArticles)): ?>
        <div class="grid-3">
          <?php foreach ($restArticles as $article): ?>
            <article class="article-card reveal">
              <div class="article-thumb">
                <img src="<?= e(articleImagePath($article['image'])) ?>" alt="<?= e($article['title']) ?>">
                <span class="article-category"><?= e($article['category']) ?></span>
              </div>
              <div class="article-body">
                <div class="article-meta">
                  <span><?= e(formatDateIndo($article['created_at'])) ?></span>
                  <span>&bull;</span>
                  <span><?= (int) $article['views'] ?> pembaca</span>
                </div>
                <h3 class="article-title">
                  <a href="artikel.php?slug=<?= e($article['slug']) ?>"><?= e($article['title']) ?></a>
                </h3>
                <p class="article-excerpt"><?= e($article['excerpt']) ?></p>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                  <a href="artikel.php?slug=<?= e($article['slug']) ?>" class="btn btn-outline btn-sm">Baca &rarr;</a>
                  <a href="portal_admin.php?edit=<?= (int) $article['id'] ?>" style="font-size:0.8rem;font-weight:700;color:var(--text-muted);">Edit</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
