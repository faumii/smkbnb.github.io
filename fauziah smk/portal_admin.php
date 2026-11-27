<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$currentPage = 'portal.php';
$pageTitle = 'Kelola Artikel Portal — SMK Bangun Nusa Bangsa';
$pageDescription = 'Panel Manajemen Artikel (Tambah, Edit, Hapus) Portal Resmi SMK Bangun Nusa Bangsa.';

$pdo = getDB();
require_once __DIR__ . '/includes/functions.php';

$categories = ['Berita Sekolah', 'Prestasi', 'Kegiatan', 'Akademik', 'Pengumuman'];

// Handle authentication actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['auth_action'])) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Token keamanan tidak valid. Silakan muat ulang halaman.');
        header('Location: portal_admin.php');
        exit;
    }

    $authAction = $_POST['auth_action'];

    if ($authAction === 'logout') {
        unset($_SESSION['portal_admin_id'], $_SESSION['portal_admin_name']);
        setFlash('success', 'Anda telah keluar dari Panel Admin Portal.');
        header('Location: portal_admin.php');
        exit;
    }

    if ($authAction === 'demo_login') {
        $stmt = $pdo->prepare("SELECT id, full_name FROM admins WHERE username = 'admin' LIMIT 1");
        $stmt->execute();
        $admin = $stmt->fetch();
        if ($admin) {
            $_SESSION['portal_admin_id'] = (int) $admin['id'];
            $_SESSION['portal_admin_name'] = $admin['full_name'];
            setFlash('success', 'Berhasil masuk ke Portal Manajemen Artikel.');
            header('Location: portal_admin.php');
            exit;
        }
    }

    if ($authAction === 'login') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['portal_admin_id'] = (int) $admin['id'];
            $_SESSION['portal_admin_name'] = $admin['full_name'];
            setFlash('success', 'Selamat datang kembali, ' . $admin['full_name'] . '.');
            header('Location: portal_admin.php');
            exit;
        }

        setFlash('error', 'Username atau kata sandi salah.');
        header('Location: portal_admin.php');
        exit;
    }
}

// Handle CRUD actions when authenticated
if (isPortalAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crud_action'])) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
        header('Location: portal_admin.php');
        exit;
    }

    $crudAction = $_POST['crud_action'];

    if ($crudAction === 'delete') {
        $deleteId = (int) ($_POST['article_id'] ?? 0);
        if ($deleteId > 0) {
            $find = $pdo->prepare("SELECT image, title FROM articles WHERE id = ?");
            $find->execute([$deleteId]);
            $target = $find->fetch();

            if ($target) {
                $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$deleteId]);

                // Remove uploaded file if it lives inside uploads/articles/
                if (!empty($target['image']) && str_starts_with($target['image'], 'uploads/articles/')) {
                    $filePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $target['image']);
                    if (is_file($filePath)) {
                        @unlink($filePath);
                    }
                }
                setFlash('success', 'Artikel "' . $target['title'] . '" berhasil dihapus.');
            }
        }
        header('Location: portal_admin.php');
        exit;
    }

    if ($crudAction === 'save') {
        $editId     = (int) ($_POST['article_id'] ?? 0);
        $title      = trim((string) ($_POST['title'] ?? ''));
        $category   = trim((string) ($_POST['category'] ?? 'Berita Sekolah'));
        $author     = trim((string) ($_POST['author'] ?? 'Tim Redaksi SMK BNB'));
        $excerpt    = trim((string) ($_POST['excerpt'] ?? ''));
        $content    = trim((string) ($_POST['content'] ?? ''));
        $status     = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

        if (!in_array($category, $categories, true)) {
            $category = 'Berita Sekolah';
        }
        if ($author === '') {
            $author = 'Tim Redaksi SMK BNB';
        }

        if ($title === '' || $content === '') {
            setFlash('error', 'Judul dan isi artikel wajib diisi.');
            $redirect = $editId > 0 ? 'portal_admin.php?edit=' . $editId : 'portal_admin.php?action=create';
            header('Location: ' . $redirect);
            exit;
        }

        if ($excerpt === '') {
            $plain = trim(preg_replace('/\s+/', ' ', strip_tags($content)) ?? '');
            $excerpt = mb_substr($plain, 0, 175) . (mb_strlen($plain) > 175 ? '...' : '');
        }

        $uploadError = null;
        $uploadedImage = handleArticleImageUpload($_FILES['image'] ?? [], $uploadError);
        if ($uploadError !== null) {
            setFlash('error', $uploadError);
            $redirect = $editId > 0 ? 'portal_admin.php?edit=' . $editId : 'portal_admin.php?action=create';
            header('Location: ' . $redirect);
            exit;
        }

        if ($editId > 0) {
            $existingStmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
            $existingStmt->execute([$editId]);
            $existing = $existingStmt->fetch();

            if (!$existing) {
                setFlash('error', 'Artikel yang akan diubah tidak ditemukan.');
                header('Location: portal_admin.php');
                exit;
            }

            $finalImage = $uploadedImage ?? $existing['image'];
            if ($uploadedImage !== null && !empty($existing['image']) && str_starts_with($existing['image'], 'uploads/articles/')) {
                $oldPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $existing['image']);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $slug = generateUniqueSlug($pdo, $title, $editId);

            $update = $pdo->prepare("
                UPDATE articles
                SET title = ?, slug = ?, category = ?, excerpt = ?, content = ?, author = ?, image = ?, is_featured = ?, status = ?
                WHERE id = ?
            ");
            $update->execute([$title, $slug, $category, $excerpt, $content, $author, $finalImage, $isFeatured, $status, $editId]);

            setFlash('success', 'Perubahan artikel "' . $title . '" berhasil disimpan.');
            header('Location: portal_admin.php');
            exit;
        }

        // Create new article
        $slug = generateUniqueSlug($pdo, $title);
        $finalImage = $uploadedImage ?? 'assets/images/gedung-smk-bnb.jpg';

        $insert = $pdo->prepare("
            INSERT INTO articles (title, slug, category, excerpt, content, author, image, is_featured, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $insert->execute([$title, $slug, $category, $excerpt, $content, $author, $finalImage, $isFeatured, $status]);

        setFlash('success', 'Artikel baru "' . $title . '" berhasil ditambahkan ke Portal.');
        header('Location: portal_admin.php');
        exit;
    }
}

$flash = getFlash();
$editingArticle = null;
if (isPortalAdmin() && isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$editId]);
    $editingArticle = $stmt->fetch() ?: null;
}

$allArticles = [];
$stats = ['total' => 0, 'published' => 0, 'draft' => 0, 'views' => 0];
if (isPortalAdmin()) {
    $allArticles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll();
    foreach ($allArticles as $row) {
        $stats['total']++;
        if ($row['status'] === 'published') {
            $stats['published']++;
        } else {
            $stats['draft']++;
        }
        $stats['views'] += (int) $row['views'];
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner" style="padding:2.6rem 0;">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Beranda</a>
      <span>/</span>
      <a href="portal.php">Menu Portal</a>
      <span>/</span>
      <span>Manajemen Artikel</span>
    </div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:1.25rem;flex-wrap:wrap;">
      <div>
        <h1>Manajemen Artikel Portal</h1>
        <p>Tambah, edit, dan hapus artikel resmi <?= e($SCHOOL['name']) ?> yang terhubung langsung ke database MySQL.</p>
      </div>
      <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
        <a href="portal.php" class="btn btn-outline-light">&larr; Lihat Portal Publik</a>
        <?php if (isPortalAdmin()): ?>
          <form method="POST" action="portal_admin.php" style="margin:0;">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="auth_action" value="logout">
            <button type="submit" class="btn btn-gold btn-sm">Keluar Admin</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
        <span><?= e($flash['message']) ?></span>
      </div>
    <?php endif; ?>

    <?php if (!isPortalAdmin()): ?>
      <div style="max-width:520px;margin:0 auto;">
        <div class="card luxury-card" style="padding:2.2rem;">
          <span class="eyebrow">Akses Redaksi Portal</span>
          <h2 style="margin:0 0 0.5rem;">Masuk Admin Portal</h2>
          <p style="margin:0 0 1.4rem;color:var(--text-muted);font-size:0.92rem;">
            Silakan masuk untuk menambah, mengedit, atau menghapus artikel di Menu Portal <?= e($SCHOOL['short_name']) ?>.
          </p>

          <form method="POST" action="portal_admin.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="auth_action" value="login">

            <div class="form-group">
              <label class="form-label" for="username">Username</label>
              <input class="form-control" id="username" name="username" type="text" value="admin" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="password">Kata Sandi</label>
              <input class="form-control" id="password" name="password" type="password" value="smkbnb2013" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Masuk ke Panel Artikel</button>
          </form>

          <div style="margin-top:1.25rem;padding-top:1.15rem;border-top:1px solid var(--border-subtle);">
            <div style="font-size:0.82rem;color:var(--text-muted);margin-bottom:0.75rem;">
              Kredensial default: <code>admin</code> / <code>smkbnb2013</code>
            </div>
            <form method="POST" action="portal_admin.php" style="margin:0;">
              <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="auth_action" value="demo_login">
              <button type="submit" class="btn btn-gold" style="width:100%;">Masuk Cepat (1-Klik Admin)</button>
            </form>
          </div>
        </div>
      </div>
    <?php else: ?>
      <!-- Admin Summary Metrics -->
      <div class="grid-4" style="margin-bottom:2rem;">
        <div class="card luxury-card" style="padding:1.25rem;">
          <div style="font-size:0.78rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;">Total Artikel</div>
          <div style="font-size:1.8rem;font-weight:800;color:var(--green-900);"><?= $stats['total'] ?></div>
        </div>
        <div class="card luxury-card" style="padding:1.25rem;">
          <div style="font-size:0.78rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;">Tayang (Published)</div>
          <div style="font-size:1.8rem;font-weight:800;color:var(--green-700);"><?= $stats['published'] ?></div>
        </div>
        <div class="card luxury-card" style="padding:1.25rem;">
          <div style="font-size:0.78rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;">Konsep (Draft)</div>
          <div style="font-size:1.8rem;font-weight:800;color:var(--bg-slate);"><?= $stats['draft'] ?></div>
        </div>
        <div class="card luxury-card" style="padding:1.25rem;">
          <div style="font-size:0.78rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;">Total Pembaca</div>
          <div style="font-size:1.8rem;font-weight:800;color:#9d792c;"><?= $stats['views'] ?></div>
        </div>
      </div>

      <!-- Form Tambah / Edit Artikel -->
      <div class="card luxury-card" style="margin-bottom:2.4rem;" id="formArtikel">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:1.3rem;">
          <div>
            <span class="eyebrow"><?= $editingArticle ? 'Mode Edit Artikel' : 'Publikasi Baru' ?></span>
            <h2 style="margin:0;font-size:1.45rem;">
              <?= $editingArticle ? 'Edit Artikel #' . (int) $editingArticle['id'] : 'Tambah Artikel Baru ke Portal' ?>
            </h2>
          </div>
          <?php if ($editingArticle): ?>
            <a href="portal_admin.php" class="btn btn-outline btn-sm">Batal Edit / Buat Baru</a>
          <?php endif; ?>
        </div>

        <form method="POST" action="portal_admin.php" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="crud_action" value="save">
          <input type="hidden" name="article_id" value="<?= $editingArticle ? (int) $editingArticle['id'] : 0 ?>">

          <div class="grid-2">
            <div>
              <div class="form-group">
                <label class="form-label" for="title">Judul Artikel *</label>
                <input
                  class="form-control"
                  id="title"
                  name="title"
                  type="text"
                  placeholder="Contoh: Prestasi Siswa TKJ SMK BNB di Lomba Jaringan Kabupaten Bogor"
                  value="<?= e($editingArticle['title'] ?? '') ?>"
                  required
                >
              </div>

              <div class="grid-2" style="gap:1rem;">
                <div class="form-group">
                  <label class="form-label" for="category">Kategori</label>
                  <select class="form-control" id="category" name="category">
                    <?php foreach ($categories as $cat): ?>
                      <option value="<?= e($cat) ?>" <?= ($editingArticle['category'] ?? 'Berita Sekolah') === $cat ? 'selected' : '' ?>>
                        <?= e($cat) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label" for="author">Penulis</label>
                  <input
                    class="form-control"
                    id="author"
                    name="author"
                    type="text"
                    value="<?= e($editingArticle['author'] ?? 'Tim Redaksi SMK BNB') ?>"
                  >
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="excerpt">Ringkasan Singkat (Excerpt)</label>
                <textarea
                  class="form-control"
                  id="excerpt"
                  name="excerpt"
                  rows="3"
                  placeholder="Ringkasan singkat yang tampil di kartu portal (opsional, otomatis dibuat jika dikosongkan)."
                ><?= e($editingArticle['excerpt'] ?? '') ?></textarea>
              </div>
            </div>

            <div>
              <div class="form-group">
                <label class="form-label" for="articleImageInput">Foto Sampul Artikel (JPG / PNG / WEBP, maks 3MB)</label>
                <input class="form-control" id="articleImageInput" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                <div style="margin-top:0.75rem;border-radius:12px;overflow:hidden;border:1px solid var(--border-subtle);height:165px;background:var(--bg-soft);">
                  <img
                    id="articleImagePreview"
                    src="<?= e(articleImagePath($editingArticle['image'] ?? null)) ?>"
                    alt="Pratinjau gambar artikel"
                    style="width:100%;height:100%;object-fit:cover;"
                  >
                </div>
              </div>

              <div class="grid-2" style="gap:1rem;align-items:center;">
                <div class="form-group" style="margin-bottom:0;">
                  <label class="form-label" for="status">Status Publikasi</label>
                  <select class="form-control" id="status" name="status">
                    <option value="published" <?= ($editingArticle['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Published (Tampil di Portal)</option>
                    <option value="draft" <?= ($editingArticle['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Disimpan Sementara)</option>
                  </select>
                </div>

                <label style="display:flex;align-items:center;gap:0.55rem;font-weight:700;font-size:0.88rem;padding-top:1.35rem;cursor:pointer;">
                  <input type="checkbox" name="is_featured" value="1" <?= !empty($editingArticle['is_featured']) ? 'checked' : '' ?>>
                  Jadikan Artikel Pilihan
                </label>
              </div>
            </div>
          </div>

          <div class="form-group" style="margin-top:0.5rem;">
            <label class="form-label" for="content">Isi Lengkap Artikel *</label>
            <textarea
              class="form-control"
              id="content"
              name="content"
              rows="7"
              placeholder="Tulis isi lengkap artikel di sini. Pisahkan paragraf dengan baris kosong."
              required
            ><?= e($editingArticle['content'] ?? '') ?></textarea>
          </div>

          <div style="display:flex;gap:0.85rem;flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">
              <?= $editingArticle ? 'Simpan Perubahan Artikel' : 'Terbitkan Artikel Sekarang' ?>
            </button>
            <?php if ($editingArticle): ?>
              <a href="portal_admin.php" class="btn btn-outline">Batal</a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- Tabel Daftar Artikel (Edit & Hapus) -->
      <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;flex-wrap:wrap;gap:0.75rem;">
          <h2 style="margin:0;font-size:1.35rem;">Daftar Semua Artikel Portal</h2>
          <a href="#formArtikel" class="btn btn-gold btn-sm">+ Tambah Artikel</a>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Artikel</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th style="width:220px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($allArticles)): ?>
                <tr>
                  <td colspan="6" style="text-align:center;padding:2rem;color:var(--text-muted);">Belum ada artikel tersimpan.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($allArticles as $row): ?>
                  <tr>
                    <td>
                      <div style="display:flex;align-items:center;gap:0.8rem;">
                        <img
                          src="<?= e(articleImagePath($row['image'])) ?>"
                          alt="<?= e($row['title']) ?>"
                          style="width:58px;height:44px;object-fit:cover;border-radius:8px;flex-shrink:0;"
                        >
                        <div>
                          <strong style="display:block;font-size:0.93rem;line-height:1.3;"><?= e($row['title']) ?></strong>
                          <span style="font-size:0.76rem;color:var(--text-muted);"><?= (int) $row['views'] ?> pembaca<?= (int) $row['is_featured'] === 1 ? ' • ★ Pilihan' : '' ?></span>
                        </div>
                      </div>
                    </td>
                    <td><span class="day-pill"><?= e($row['category']) ?></span></td>
                    <td><?= e($row['author']) ?></td>
                    <td>
                      <span class="status-badge <?= $row['status'] === 'published' ? 'status-published' : 'status-draft' ?>">
                        <?= $row['status'] === 'published' ? 'Published' : 'Draft' ?>
                      </span>
                    </td>
                    <td style="white-space:nowrap;"><?= e(formatDateIndo($row['created_at'])) ?></td>
                    <td>
                      <div style="display:flex;gap:0.45rem;flex-wrap:wrap;">
                        <a href="artikel.php?slug=<?= e($row['slug']) ?>" class="btn btn-outline btn-sm" target="_blank">Lihat</a>
                        <a href="portal_admin.php?edit=<?= (int) $row['id'] ?>#formArtikel" class="btn btn-primary btn-sm">Edit</a>
                        <form
                          method="POST"
                          action="portal_admin.php"
                          style="margin:0;"
                          onsubmit="return confirm('Yakin ingin menghapus artikel ini secara permanen?');"
                        >
                          <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                          <input type="hidden" name="crud_action" value="delete">
                          <input type="hidden" name="article_id" value="<?= (int) $row['id'] ?>">
                          <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
