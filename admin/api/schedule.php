<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $blogs = $pdo->query(
        "SELECT 'blog' AS kind, id, title, slug, status, publish_date, TIME_FORMAT(publish_time, '%H:%i') AS publish_time
         FROM `blogs` WHERE `deleted_at` IS NULL ORDER BY `publish_date` ASC, `id` DESC"
    )->fetchAll();

    $cases = $pdo->query(
        "SELECT 'case-study' AS kind, id, title, slug, status, publish_date, TIME_FORMAT(publish_time, '%H:%i') AS publish_time
         FROM `case_studies` WHERE `deleted_at` IS NULL ORDER BY `publish_date` ASC, `id` DESC"
    )->fetchAll();

    adminJson(['ok' => true, 'items' => array_merge($blogs, $cases)]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);

$kind   = (string) ($input['kind'] ?? 'blog');
$id     = (int) ($input['id'] ?? 0);
$table  = $kind === 'case-study' ? 'case_studies' : 'blogs';
$date   = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($input['publish_date'] ?? '')) ? $input['publish_date'] : date('Y-m-d');
$time   = preg_match('/^\d{2}:\d{2}(:\d{2})?$/', (string) ($input['publish_time'] ?? '')) ? substr((string) $input['publish_time'], 0, 5) . ':00' : '10:00:00';
$status = in_array($input['status'] ?? '', ['Draft', 'Published', 'Scheduled'], true) ? $input['status'] : 'Scheduled';

if ($id <= 0) {
    adminJson(['ok' => false, 'message' => 'Select a blog or case study first.'], 422);
}

$pdo->prepare("UPDATE `$table` SET `publish_date` = ?, `publish_time` = ?, `status` = ? WHERE `id` = ? AND `deleted_at` IS NULL")
    ->execute([$date, $time, $status, $id]);

adminJson(['ok' => true, 'message' => "Schedule saved ($status for $date " . substr($time, 0, 5) . ').']);
