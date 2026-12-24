<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $q          = trim((string) ($_GET['q'] ?? ''));
    $sourceType = trim((string) ($_GET['source_type'] ?? 'All'));

    $where = ['1=1'];
    $params = [];
    if ($q !== '') {
        $where[] = '(`source_page` LIKE ? OR `target_page` LIKE ? OR `anchor_text` LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
    if ($sourceType !== '' && $sourceType !== 'All') {
        $where[] = '`source_type` = ?';
        $params[] = $sourceType;
    }

    $stmt = $pdo->prepare('SELECT * FROM `internal_links` WHERE ' . implode(' AND ', $where) . ' ORDER BY `id` DESC');
    $stmt->execute($params);
    adminJson(['ok' => true, 'items' => $stmt->fetchAll()]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);
$action = (string) ($input['action'] ?? 'save');

if ($action === 'delete') {
    $pdo->prepare('DELETE FROM `internal_links` WHERE `id` = ?')->execute([(int) ($input['id'] ?? 0)]);
    adminJson(['ok' => true, 'message' => 'Internal link removed.']);
}

$id         = (int) ($input['id'] ?? 0);
$sourceType = adminCleanStr($input['source_type'] ?? 'Blog', 60);
$sourcePage = adminCleanStr($input['source_page'] ?? '', 255);
$targetType = adminCleanStr($input['target_type'] ?? 'Service Page', 60);
$targetPage = adminCleanStr($input['target_page'] ?? '', 255);
$anchorText = adminCleanStr($input['anchor_text'] ?? '', 255);
$status     = ($input['status'] ?? 'Active') === 'Suggested' ? 'Suggested' : 'Active';

if ($sourcePage === '' || $targetPage === '' || $anchorText === '') {
    adminJson(['ok' => false, 'message' => 'Source, Target, and Anchor text are required.'], 422);
}

if ($id > 0) {
    $pdo->prepare(
        'UPDATE `internal_links` SET `source_type` = ?, `source_page` = ?, `target_type` = ?, `target_page` = ?, `anchor_text` = ?, `status` = ? WHERE `id` = ?'
    )->execute([$sourceType, $sourcePage, $targetType, $targetPage, $anchorText, $status, $id]);
    adminJson(['ok' => true, 'id' => $id, 'message' => 'Internal link updated.']);
}

$pdo->prepare(
    'INSERT INTO `internal_links` (`source_type`, `source_page`, `target_type`, `target_page`, `anchor_text`, `status`) VALUES (?, ?, ?, ?, ?, ?)'
)->execute([$sourceType, $sourcePage, $targetType, $targetPage, $anchorText, $status]);

adminJson(['ok' => true, 'id' => (int) $pdo->lastInsertId(), 'message' => 'Internal link saved.']);
