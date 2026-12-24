<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $stmt = $pdo->prepare(
            'SELECT b.*, c.name AS category_name
             FROM `blogs` b
             LEFT JOIN `blog_categories` c ON c.id = b.category_id
             WHERE b.id = ? AND b.deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute([$id]);
        $blog = $stmt->fetch();
        if (!$blog) {
            adminJson(['ok' => false, 'message' => 'Blog not found.'], 404);
        }
        $blog['faqs'] = json_decode((string) ($blog['faqs_json'] ?? '[]'), true) ?: [];
        adminJson(['ok' => true, 'blog' => $blog]);
    }

    $q        = trim((string) ($_GET['q'] ?? ''));
    $category = trim((string) ($_GET['category'] ?? 'All'));
    $status   = trim((string) ($_GET['status'] ?? 'All'));
    $sort     = trim((string) ($_GET['sort'] ?? 'date-desc'));
    $page     = max(1, (int) ($_GET['page'] ?? 1));
    $perPage  = max(1, min(50, (int) ($_GET['per_page'] ?? ($user['rows_per_page'] ?: 10))));

    $where = ['b.deleted_at IS NULL'];
    $params = [];

    if ($q !== '') {
        $where[] = '(b.title LIKE ? OR b.slug LIKE ? OR b.focus_keyword LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
    if ($category !== '' && $category !== 'All') {
        $where[] = 'c.name = ?';
        $params[] = $category;
    }
    if ($status !== '' && $status !== 'All') {
        $where[] = 'b.status = ?';
        $params[] = $status;
    }

    $orderSql = match ($sort) {
        'date-asc'     => 'b.publish_date ASC, b.id ASC',
        'updated-desc' => 'b.updated_at DESC, b.id DESC',
        'title-asc'    => 'b.title ASC',
        default        => 'b.publish_date DESC, b.id DESC',
    };

    $whereSql = implode(' AND ', $where);
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM `blogs` b LEFT JOIN `blog_categories` c ON c.id = b.category_id WHERE $whereSql");
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();

    $totalPages = max(1, (int) ceil($total / $perPage));
    if ($page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $listStmt = $pdo->prepare(
        "SELECT b.id, b.title, b.slug, b.category_id, c.name AS category, b.featured_image, b.image_alt,
                b.short_description, b.seo_title, b.meta_description, b.focus_keyword,
                b.status, b.publish_date, TIME_FORMAT(b.publish_time, '%H:%i') AS publish_time,
                DATE(b.updated_at) AS last_updated
         FROM `blogs` b
         LEFT JOIN `blog_categories` c ON c.id = b.category_id
         WHERE $whereSql
         ORDER BY $orderSql
         LIMIT $perPage OFFSET $offset"
    );
    $listStmt->execute($params);

    adminJson([
        'ok'          => true,
        'items'       => $listStmt->fetchAll(),
        'total'       => $total,
        'page'        => $page,
        'per_page'    => $perPage,
        'total_pages' => $totalPages,
    ]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);
$action = (string) ($input['action'] ?? 'save');

if ($action === 'soft_delete') {
    $id = (int) ($input['id'] ?? 0);
    $stmt = $pdo->prepare('UPDATE `blogs` SET `deleted_at` = NOW() WHERE `id` = ? AND `deleted_at` IS NULL');
    $stmt->execute([$id]);
    adminJson(['ok' => true, 'message' => 'Blog moved to Trash.']);
}

if ($action === 'bulk') {
    $bulkType = (string) ($input['bulk_action'] ?? '');
    $ids = array_values(array_filter(array_map('intval', (array) ($input['ids'] ?? []))));
    if (!$ids) {
        adminJson(['ok' => false, 'message' => 'No blogs selected.'], 422);
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    if ($bulkType === 'publish' || $bulkType === 'draft') {
        $next = $bulkType === 'publish' ? 'Published' : 'Draft';
        $stmt = $pdo->prepare("UPDATE `blogs` SET `status` = ? WHERE `id` IN ($placeholders) AND `deleted_at` IS NULL");
        $stmt->execute(array_merge([$next], $ids));
        adminJson(['ok' => true, 'message' => count($ids) . " blog(s) updated to $next."]);
    } elseif ($bulkType === 'trash') {
        $stmt = $pdo->prepare("UPDATE `blogs` SET `deleted_at` = NOW() WHERE `id` IN ($placeholders)");
        $stmt->execute($ids);
        adminJson(['ok' => true, 'message' => count($ids) . ' blog(s) moved to Trash.']);
    }
    adminJson(['ok' => false, 'message' => 'Unsupported bulk action.'], 422);
}

// Save (insert or update)
$id          = isset($input['id']) ? (int) $input['id'] : 0;
$title       = adminCleanStr($input['title'] ?? '', 255);
$slugInput   = adminCleanStr($input['slug'] ?? '', 255);
$slug        = adminSlugify($slugInput !== '' ? $slugInput : $title);
$categoryId  = !empty($input['category_id']) ? (int) $input['category_id'] : null;
$featuredImg = adminCleanStr($input['featured_image'] ?? '', 500);
$imageAlt    = adminCleanStr($input['image_alt'] ?? '', 255);
$shortDesc   = trim((string) ($input['short_description'] ?? ''));
$contentHtml = adminSanitizeHtml((string) ($input['content_html'] ?? ''));
$faqHeading  = adminCleanStr($input['faq_heading'] ?? 'FAQs', 180) ?: 'FAQs';
$faqsRaw     = is_array($input['faqs'] ?? null) ? $input['faqs'] : [];
$faqs        = [];
foreach ($faqsRaw as $f) {
    if (!is_array($f)) {
        continue;
    }
    $q = trim((string) ($f['q'] ?? ''));
    $a = trim((string) ($f['a'] ?? ''));
    if ($q !== '' || $a !== '') {
        $faqs[] = ['q' => $q, 'a' => $a];
    }
}
$afterFaqHtml = adminSanitizeHtml((string) ($input['after_faq_html'] ?? ''));
$seoTitle     = adminCleanStr($input['seo_title'] ?? '', 255);
$metaDesc     = adminCleanStr($input['meta_description'] ?? '', 320);
$focusKw      = adminCleanStr($input['focus_keyword'] ?? '', 180);
$status       = in_array($input['status'] ?? '', ['Draft', 'Published', 'Scheduled'], true) ? $input['status'] : 'Draft';
$pubDate      = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($input['publish_date'] ?? '')) ? $input['publish_date'] : date('Y-m-d');
$pubTime      = preg_match('/^\d{2}:\d{2}(:\d{2})?$/', (string) ($input['publish_time'] ?? '')) ? substr((string) $input['publish_time'], 0, 5) . ':00' : '10:00:00';

if ($title === '' || $slug === '') {
    adminJson(['ok' => false, 'message' => 'Blog title and URL slug are required.'], 422);
}

// Resolve category_id by name if needed
if ($categoryId === null && !empty($input['category'])) {
    $cStmt = $pdo->prepare('SELECT id FROM `blog_categories` WHERE `name` = ? LIMIT 1');
    $cStmt->execute([trim((string) $input['category'])]);
    $foundCat = $cStmt->fetchColumn();
    if ($foundCat) {
        $categoryId = (int) $foundCat;
    }
}

// Ensure unique slug
$dupStmt = $pdo->prepare('SELECT id FROM `blogs` WHERE `slug` = ? AND `id` <> ? LIMIT 1');
$dupStmt->execute([$slug, $id]);
if ($dupStmt->fetch()) {
    adminJson(['ok' => false, 'message' => 'Another blog already uses that URL slug. Please choose a unique slug.'], 422);
}

$faqsJson = json_encode($faqs, JSON_UNESCAPED_UNICODE);

if ($id > 0) {
    $stmt = $pdo->prepare(
        'UPDATE `blogs`
         SET `title` = ?, `slug` = ?, `category_id` = ?, `featured_image` = ?, `image_alt` = ?,
             `short_description` = ?, `content_html` = ?, `faq_heading` = ?, `faqs_json` = ?,
             `after_faq_html` = ?, `seo_title` = ?, `meta_description` = ?, `focus_keyword` = ?,
             `status` = ?, `publish_date` = ?, `publish_time` = ?
         WHERE `id` = ? AND `deleted_at` IS NULL'
    );
    $stmt->execute([
        $title, $slug, $categoryId, $featuredImg, $imageAlt,
        $shortDesc, $contentHtml, $faqHeading, $faqsJson,
        $afterFaqHtml !== '' ? $afterFaqHtml : null,
        $seoTitle !== '' ? $seoTitle : $title, $metaDesc, $focusKw,
        $status, $pubDate, $pubTime, $id,
    ]);
    adminJson(['ok' => true, 'id' => $id, 'slug' => $slug, 'message' => 'Blog updated successfully.']);
}

$stmt = $pdo->prepare(
    'INSERT INTO `blogs`
     (`title`, `slug`, `category_id`, `featured_image`, `image_alt`, `short_description`, `content_html`, `faq_heading`, `faqs_json`, `after_faq_html`, `seo_title`, `meta_description`, `focus_keyword`, `status`, `publish_date`, `publish_time`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $title, $slug, $categoryId, $featuredImg, $imageAlt,
    $shortDesc, $contentHtml, $faqHeading, $faqsJson,
    $afterFaqHtml !== '' ? $afterFaqHtml : null,
    $seoTitle !== '' ? $seoTitle : $title, $metaDesc, $focusKw,
    $status, $pubDate, $pubTime,
]);
$newId = (int) $pdo->lastInsertId();

adminJson(['ok' => true, 'id' => $newId, 'slug' => $slug, 'message' => 'Blog created successfully.']);
