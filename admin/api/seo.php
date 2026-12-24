<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $blogs = $pdo->query(
        'SELECT id, title, slug, featured_image, image_alt, short_description, seo_title, meta_description, focus_keyword, canonical_url, og_title, og_description, og_image
         FROM `blogs` WHERE `deleted_at` IS NULL ORDER BY `id` ASC'
    )->fetchAll();

    $cases = $pdo->query(
        'SELECT id, title, slug, featured_image, image_alt, seo_title, meta_description, focus_keyword, canonical_url, og_title, og_description, og_image
         FROM `case_studies` WHERE `deleted_at` IS NULL ORDER BY `id` ASC'
    )->fetchAll();

    adminJson(['ok' => true, 'blogs' => $blogs, 'case_studies' => $cases]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);

$kind      = (string) ($input['kind'] ?? 'blog');
$id        = (int) ($input['id'] ?? 0);
$table     = $kind === 'case-study' ? 'case_studies' : 'blogs';
$seoTitle  = adminCleanStr($input['seo_title'] ?? '', 255);
$metaDesc  = adminCleanStr($input['meta_description'] ?? '', 320);
$focusKw   = adminCleanStr($input['focus_keyword'] ?? '', 180);
$slug      = adminSlugify(adminCleanStr($input['slug'] ?? '', 255));
$canonical = adminCleanStr($input['canonical_url'] ?? '', 500);
$alt       = adminCleanStr($input['image_alt'] ?? '', 255);
$ogTitle   = adminCleanStr($input['og_title'] ?? '', 255);
$ogDesc    = adminCleanStr($input['og_description'] ?? '', 320);
$ogImage   = adminCleanStr($input['og_image'] ?? '', 500);

if ($id <= 0 || $slug === '') {
    adminJson(['ok' => false, 'message' => 'Valid item ID and URL slug are required.'], 422);
}

$dup = $pdo->prepare("SELECT id FROM `$table` WHERE `slug` = ? AND `id` <> ? LIMIT 1");
$dup->execute([$slug, $id]);
if ($dup->fetch()) {
    adminJson(['ok' => false, 'message' => 'That URL slug is already in use by another item.'], 422);
}

$stmt = $pdo->prepare(
    "UPDATE `$table`
     SET `seo_title` = ?, `meta_description` = ?, `focus_keyword` = ?, `slug` = ?, `canonical_url` = ?,
         `image_alt` = ?, `og_title` = ?, `og_description` = ?, `og_image` = ?
     WHERE `id` = ? AND `deleted_at` IS NULL"
);
$stmt->execute([$seoTitle, $metaDesc, $focusKw, $slug, $canonical, $alt, $ogTitle, $ogDesc, $ogImage, $id]);

adminJson(['ok' => true, 'message' => 'SEO metadata updated in MySQL.']);
