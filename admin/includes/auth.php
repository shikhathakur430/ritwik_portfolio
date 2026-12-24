<?php
declare(strict_types=1);

/**
 * Admin Session, Authentication, CSRF & Sanitization Helpers
 */

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/schema.php';
require_once dirname(__DIR__, 2) . '/includes/cms_seed.php';

function adminPdo(): PDO
{
    static $ready = false;
    $pdo = getDbConnection();
    if (!$ready) {
        ensureCmsSchema($pdo);
        ensureInitialCmsData($pdo);
        $ready = true;
    }
    return $pdo;
}

function adminHasAnyUser(PDO $pdo): bool
{
    return (int) $pdo->query('SELECT COUNT(*) FROM `admin_users`')->fetchColumn() > 0;
}

function getCsrfToken(): string
{
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function verifyCsrfToken(?string $token): bool
{
    if (!is_string($token) || $token === '' || empty($_SESSION['admin_csrf'])) {
        return false;
    }
    return hash_equals($_SESSION['admin_csrf'], $token);
}

function extractRequestCsrf(): ?string
{
    if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        return (string) $_SERVER['HTTP_X_CSRF_TOKEN'];
    }
    if (isset($_POST['csrf_token'])) {
        return (string) $_POST['csrf_token'];
    }
    return null;
}

function adminJson(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function requireAdminAuth(bool $isApi = false): array
{
    try {
        $pdo = adminPdo();
    } catch (Throwable $e) {
        if ($isApi) {
            adminJson(['ok' => false, 'message' => 'Database connection failed. Check XAMPP MySQL and database ritwik_porfolio.'], 500);
        }
        http_response_code(500);
        echo '<!DOCTYPE html><html lang="en"><body style="font-family:sans-serif;padding:32px;background:#F7F5F0;color:#252B2A;"><h2>Database Connection Error</h2><p>Unable to connect to local MySQL database <code>ritwik_porfolio</code>. Start MySQL in XAMPP and verify <code>includes/db.php</code>.</p></body></html>';
        exit;
    }

    if (!adminHasAnyUser($pdo)) {
        if ($isApi) {
            adminJson(['ok' => false, 'message' => 'Initial admin setup required.'], 403);
        }
        header('Location: setup.php');
        exit;
    }

    $uid = isset($_SESSION['admin_user_id']) ? (int) $_SESSION['admin_user_id'] : 0;
    if ($uid <= 0) {
        if ($isApi) {
            adminJson(['ok' => false, 'message' => 'Authentication required.'], 401);
        }
        $next = basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
        header('Location: login.php?next=' . urlencode($next));
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, username, email, full_name, role_title, bio, avatar_path, rows_per_page, last_login_at FROM `admin_users` WHERE `id` = ? LIMIT 1');
    $stmt->execute([$uid]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION = [];
        if ($isApi) {
            adminJson(['ok' => false, 'message' => 'Session expired. Please sign in again.'], 401);
        }
        header('Location: login.php');
        exit;
    }

    return $user;
}

function adminReadJsonInput(): array
{
    if (!empty($_POST)) {
        return $_POST;
    }
    $raw = file_get_contents('php://input');
    if (!$raw) {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function adminRequirePostWithCsrf(array $input): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        adminJson(['ok' => false, 'message' => 'Method not allowed.'], 405);
    }
    $token = extractRequestCsrf() ?? ($input['csrf_token'] ?? null);
    if (!verifyCsrfToken($token)) {
        adminJson(['ok' => false, 'message' => 'Invalid or expired security token (CSRF). Refresh and retry.'], 403);
    }
}

function adminCleanStr($val, int $maxLen = 255): string
{
    $s = trim((string) ($val ?? ''));
    return function_exists('mb_substr') ? mb_substr($s, 0, $maxLen, 'UTF-8') : substr($s, 0, $maxLen);
}

function adminSlugify(string $val): string
{
    $s = strtolower(trim($val));
    $s = preg_replace('/[^a-z0-9\s-]/', '', $s) ?? '';
    $s = preg_replace('/[\s-]+/', '-', $s) ?? '';
    return trim($s, '-');
}

function adminSanitizeHtml(string $html): string
{
    // Strip dangerous executable tags and inline event handlers while preserving editor markup
    $clean = preg_replace('/<(script|iframe|object|embed|form|style)\b[^>]*>.*?<\/\1>/is', '', $html) ?? '';
    $clean = preg_replace('/<(script|iframe|object|embed)\b[^>]*\/?>/is', '', $clean) ?? '';
    $clean = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
    $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1=$2#$2', $clean) ?? '';
    return trim($clean);
}

function adminEsc($val): string
{
    return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
}
