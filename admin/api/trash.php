<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();
$rootDir = dirname(__DIR__, 2);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $blogs = $pdo->query(
        "SELECT id, 'Blog' AS item_type, title, DATE(deleted_at) AS deleted_at FROM `blogs` WHERE `deleted_at` IS NOT NULL ORDER BY `deleted_at` DESC"
    )->fetchAll();

    $cases = $pdo->query(
        "SELECT id, 'Case Study' AS item_type, title, DATE(deleted_at) AS deleted_at FROM `case_studies` WHERE `deleted_at` IS NOT NULL ORDER BY `deleted_at` DESC"
    )->fetchAll();

    $media = $pdo->query(
        "SELECT id, 'Media' AS item_type, filename AS title, DATE(deleted_at) AS deleted_at FROM `media_files` WHERE `deleted_at` IS NOT NULL ORDER BY `deleted_at` DESC"
    )->fetchAll();

    adminJson(['ok' => true, 'items' => array_merge($blogs, $cases, $media)]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);
$action   = (string) ($input['action'] ?? '');
$itemType = (string) ($input['item_type'] ?? '');
$id       = (int) ($input['id'] ?? 0);

$tableMap = [
    'Blog'       => 'blogs',
    'Case Study' => 'case_studies',
    'Media'      => 'media_files',
];

if ($action === 'empty') {
    // Delete uploaded files in media trash that belong to uploads/media/
    $mRows = $pdo->query('SELECT `file_path` FROM `media_files` WHERE `deleted_at` IS NOT NULL')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($mRows as $p) {
        if (strpos($p, 'uploads/media/') === 0 && is_file($rootDir . '/' . $p)) {
            @unlink($rootDir . '/' . $p);
        }
    }
    $pdo->exec('DELETE FROM `blogs` WHERE `deleted_at` IS NOT NULL');
    $pdo->exec('DELETE FROM `case_studies` WHERE `deleted_at` IS NOT NULL');
    $pdo->exec('DELETE FROM `media_files` WHERE `deleted_at` IS NOT NULL');
    adminJson(['ok' => true, 'message' => 'Trash emptied permanently.']);
}

if (!isset($tableMap[$itemType]) || $id <= 0) {
    adminJson(['ok' => false, 'message' => 'Invalid trash item.'], 422);
}
$table = $tableMap[$itemType];

if ($action === 'restore') {
    $pdo->prepare("UPDATE `$table` SET `deleted_at` = NULL WHERE `id` = ?")->execute([$id]);
    adminJson(['ok' => true, 'message' => "$itemType restored successfully."]);
}

if ($action === 'permanent_delete') {
    if ($itemType === 'Media') {
        $stmt = $pdo->prepare('SELECT `file_path` FROM `media_files` WHERE `id` = ? AND `deleted_at` IS NOT NULL LIMIT 1');
        $stmt->execute([$id]);
        $path = (string) $stmt->fetchColumn();
        if ($path !== '' && strpos($path, 'uploads/media/') === 0 && is_file($rootDir . '/' . $path)) {
            @unlink($rootDir . '/' . $path);
        }
    }
    $pdo->prepare("DELETE FROM `$table` WHERE `id` = ? AND `deleted_at` IS NOT NULL")->execute([$id]);
    adminJson(['ok' => true, 'message' => "$itemType permanently deleted."]);
}

adminJson(['ok' => false, 'message' => 'Invalid trash action.'], 400);
