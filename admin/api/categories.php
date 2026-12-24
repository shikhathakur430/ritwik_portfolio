<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = $pdo->query(
        'SELECT c.*, COUNT(b.id) AS blog_count
         FROM `blog_categories` c
         LEFT JOIN `blogs` b ON b.category_id = c.id AND b.deleted_at IS NULL
         GROUP BY c.id
         ORDER BY c.name ASC'
    )->fetchAll();
    adminJson(['ok' => true, 'items' => $rows]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);
$action = (string) ($input['action'] ?? 'save');

if ($action === 'delete') {
    $id = (int) ($input['id'] ?? 0);
    $pdo->prepare('DELETE FROM `blog_categories` WHERE `id` = ?')->execute([$id]);
    adminJson(['ok' => true, 'message' => 'Category deleted.']);
}

$id   = (int) ($input['id'] ?? 0);
$name = adminCleanStr($input['name'] ?? '', 120);
$slug = adminSlugify(adminCleanStr($input['slug'] ?? '', 140) ?: $name);
$desc = trim((string) ($input['description'] ?? ''));

if ($name === '' || $slug === '') {
    adminJson(['ok' => false, 'message' => 'Category name and slug are required.'], 422);
}

$dup = $pdo->prepare('SELECT id FROM `blog_categories` WHERE `slug` = ? AND `id` <> ? LIMIT 1');
$dup->execute([$slug, $id]);
if ($dup->fetch()) {
    adminJson(['ok' => false, 'message' => 'A category with that slug already exists.'], 422);
}

if ($id > 0) {
    $pdo->prepare('UPDATE `blog_categories` SET `name` = ?, `slug` = ?, `description` = ? WHERE `id` = ?')
        ->execute([$name, $slug, $desc, $id]);
    adminJson(['ok' => true, 'id' => $id, 'message' => 'Category updated.']);
}

$pdo->prepare('INSERT INTO `blog_categories` (`name`, `slug`, `description`) VALUES (?, ?, ?)')
    ->execute([$name, $slug, $desc]);
adminJson(['ok' => true, 'id' => (int) $pdo->lastInsertId(), 'message' => 'Category created.']);
