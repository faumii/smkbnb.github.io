<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * HTML-escape helper.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Generates URL-friendly slug from title and ensures uniqueness in articles table.
 */
function generateUniqueSlug(PDO $pdo, string $title, ?int $ignoreId = null): string
{
    $base = strtolower(trim($title));
    $base = preg_replace('/[^a-z0-9\s-]/', '', $base) ?? '';
    $base = preg_replace('/[\s-]+/', '-', $base) ?? '';
    $base = trim($base, '-');
    if ($base === '') {
        $base = 'artikel-smk-bnb';
    }

    $slug = $base;
    $counter = 2;

    while (true) {
        if ($ignoreId !== null) {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM articles WHERE slug = ? AND id != ?');
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM articles WHERE slug = ?');
            $stmt->execute([$slug]);
        }

        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }

        $slug = $base . '-' . $counter;
        $counter++;
    }
}

/**
 * Formats MySQL timestamp to readable Indonesian date.
 */
function formatDateIndo(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }

    $ts = strtotime($datetime);
    if ($ts === false) {
        return $datetime;
    }

    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $day = date('d', $ts);
    $month = $months[(int) date('n', $ts)] ?? date('M', $ts);
    $year = date('Y', $ts);

    return "{$day} {$month} {$year}";
}

/**
 * Generates and verifies CSRF token.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash message helpers.
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Checks whether portal admin session is authenticated.
 */
function isPortalAdmin(): bool
{
    return !empty($_SESSION['portal_admin_id']);
}

/**
 * Handles uploaded article image safely and returns relative path or null.
 */
function handleArticleImageUpload(array $file, ?string &$error = null): ?string
{
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Gagal mengunggah gambar (kode error: ' . $file['error'] . ').';
        return null;
    }

    if ($file['size'] > 3 * 1024 * 1024) {
        $error = 'Ukuran gambar maksimal 3 MB.';
        return null;
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($allowedMime[$mime])) {
        $error = 'Format gambar harus JPG, PNG, atau WEBP.';
        return null;
    }

    $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'articles';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'artikel-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedMime[$mime];
    $destination = $uploadDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $error = 'Gagal menyimpan file gambar ke server.';
        return null;
    }

    return 'uploads/articles/' . $filename;
}

/**
 * Returns safe article image path with school building photo fallback.
 */
function articleImagePath(?string $path): string
{
    if (!empty($path)) {
        $full = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
        if (is_file($full)) {
            return $path;
        }
    }
    return 'assets/images/gedung-smk-bnb.jpg';
}

/**
 * Estimates reading time in minutes.
 */
function readingMinutes(string $content): int
{
    $words = str_word_count(strip_tags($content));
    return max(1, (int) ceil($words / 180));
}
