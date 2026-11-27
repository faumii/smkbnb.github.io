<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$currentPage = 'artikel.php';
$pdo = getDB();

$slug = trim((string) ($_GET['slug'] ?? ''));
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Artikel Tidak Ditemukan — SMK Bangun Nusa Bangsa';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="section">
      <div class="container">
        <div class="card luxury-card" style="text-align:center;padding:3rem;">
          <h2>Artikel Tidak Ditemukan</h2>
          <p style="color:var(--text-muted);">Artikel yang Anda cari mungkin telah dihapus atau dipindahkan.</p>
          <a href="portal.php" class="btn btn-primary">Kembali ke Menu Portal</a>
        </div>
      </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Increment view counter
$pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?")->execute([$article['id']]);
$article['views'] = (int) $article['views'] + 1;

// Fetch related articles
$relStmt = $pdo->prepare("
    SELECT id, title, slug, category, image, created_at
    FROM articles
    WHERE status = 'published' AND id != ?
    ORDER BY created_at DESC
    LIMIT 3
");
$relStmt->execute([$article['id']]);
$relatedArticles = $relStmt->fetchAll();

$pageTitle = $article['title'] . ' — Portal SMK Bangun Nusa Bangsa';
$pageDescription = $article['excerpt'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner" style="padding:2.3rem 0;">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Beranda</a>
      <span>/</span>
      <a href="portal.php">Portal</a>
      <span>/</span>
      <span><?= e($article['category']) ?></span>
    </div>
    <h1 style="font-size:clamp(1.6rem, 2.8vw, 2.35rem);"><?= e($article['title']) ?></h1>
  </div>
</section>

<section class="section" style="padding-top:2.8rem;">
  <div class="container">
    <div style="max-width:900px;margin-inline:auto;">
      <article class="article-detail-card">
        <div class="article-detail-hero">
          <img src="<?= e(articleImagePath($article['image'])) ?>" alt="<?= e($article['title']) ?>">
        </div>

        <div class="article-detail-body">
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.85rem;margin-bottom:1.4rem;padding-bottom:1.1rem;border-bottom:1px solid var(--border-subtle);">
            <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
              <span class="day-pill"><?= e($article['category']) ?></span>
              <span style="font-size:0.85rem;color:var(--text-muted);">Ditulis oleh <strong><?= e($article['author']) ?></strong></span>
              <span style="font-size:0.85rem;color:var(--text-muted);">&bull; <?= e(formatDateIndo($article['created_at'])) ?></span>
              <span style="font-size:0.85rem;color:var(--text-muted);">&bull; <?= readingMinutes($article['content']) ?> menit baca</span>
              <span style="font-size:0.85rem;color:var(--text-muted);">&bull; <?= (int) $article['views'] ?> pembaca</span>
            </div>

            <a href="portal_admin.php?edit=<?= (int) $article['id'] ?>" class="btn btn-outline btn-sm">Edit Artikel Ini</a>
          </div>

          <p style="font-size:1.1rem;font-weight:600;color:var(--green-900);margin-bottom:1.4rem;">
            <?= e($article['excerpt']) ?>
          </p>

          <div class="article-prose">
            <?php
            $paragraphs = preg_split('/\R{2,}/', trim((string) $article['content'])) ?: [$article['content']];
            foreach ($paragraphs as $para):
                $para = trim($para);
                if ($para === '') {
                    continue;
                }
            ?>
              <p><?= nl2br(e($para)) ?></p>
            <?php endforeach; ?>
          </div>

          <div style="margin-top:2.2rem;padding-top:1.4rem;border-top:1px solid var(--border-subtle);display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
            <a href="portal.php" class="btn btn-outline">&larr; Kembali ke Menu Portal</a>
            <a href="portal_admin.php" class="btn btn-primary">Kelola Artikel Portal</a>
          </div>
        </div>
      </article>

      <?php if (!empty($relatedArticles)): ?>
        <div style="margin-top:3rem;">
          <h3 style="margin-bottom:1.25rem;">Artikel Lainnya di Portal <?= e($SCHOOL['short_name']) ?></h3>
          <div class="grid-3">
            <?php foreach ($relatedArticles as $rel): ?>
              <article class="article-card">
                <div class="article-thumb" style="height:155px;">
                  <img src="<?= e(articleImagePath($rel['image'])) ?>" alt="<?= e($rel['title']) ?>">
                  <span class="article-category"><?= e($rel['category']) ?></span>
                </div>
                <div class="article-body" style="padding:1.05rem;">
                  <div class="article-meta" style="margin-bottom:0.4rem;">
                    <span><?= e(formatDateIndo($rel['created_at'])) ?></span>
                  </div>
                  <h4 class="article-title" style="font-size:0.98rem;margin-bottom:0.8rem;">
                    <a href="artikel.php?slug=<?= e($rel['slug']) ?>"><?= e($rel['title']) ?></a>
                  </h4>
                  <a href="artikel.php?slug=<?= e($rel['slug']) ?>" class="btn btn-outline btn-sm">Baca &rarr;</a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
