<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare('SELECT * FROM `case_studies` WHERE `id` = ? AND `deleted_at` IS NULL LIMIT 1');
        $stmt->execute([(int) $_GET['id']]);
        $cs = $stmt->fetch();
        if (!$cs) {
            adminJson(['ok' => false, 'message' => 'Case study not found.'], 404);
        }
        $cs['faqs'] = json_decode((string) ($cs['faqs_json'] ?? '[]'), true) ?: [];
        adminJson(['ok' => true, 'case_study' => $cs]);
    }

    $q        = trim((string) ($_GET['q'] ?? ''));
    $industry = trim((string) ($_GET['industry'] ?? 'All'));
    $status   = trim((string) ($_GET['status'] ?? 'All'));

    $where = ['`deleted_at` IS NULL'];
    $params = [];
    if ($q !== '') {
        $where[] = '(`title` LIKE ? OR `service` LIKE ? OR `key_results` LIKE ?)';
        $like = '%' . $q . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
    if ($industry !== '' && $industry !== 'All') {
        $where[] = '`industry` = ?';
        $params[] = $industry;
    }
    if ($status !== '' && $status !== 'All') {
        $where[] = '`status` = ?';
        $params[] = $status;
    }

    $stmt = $pdo->prepare(
        'SELECT id, title, slug, industry, service, key_results, featured_image, image_alt, status, publish_date,
                TIME_FORMAT(publish_time, "%H:%i") AS publish_time, DATE(updated_at) AS last_updated
         FROM `case_studies`
         WHERE ' . implode(' AND ', $where) . '
         ORDER BY publish_date DESC, id DESC'
    );
    $stmt->execute($params);
    $items = $stmt->fetchAll();

    $industries = $pdo->query("SELECT DISTINCT `industry` FROM `case_studies` WHERE `deleted_at` IS NULL AND `industry` IS NOT NULL AND `industry` <> '' ORDER BY `industry` ASC")->fetchAll(PDO::FETCH_COLUMN);

    adminJson(['ok' => true, 'items' => $items, 'industries' => $industries]);
}

$input = adminReadJsonInput();
adminRequirePostWithCsrf($input);
$action = (string) ($input['action'] ?? 'save');

if ($action === 'soft_delete') {
    $pdo->prepare('UPDATE `case_studies` SET `deleted_at` = NOW() WHERE `id` = ? AND `deleted_at` IS NULL')
        ->execute([(int) ($input['id'] ?? 0)]);
    adminJson(['ok' => true, 'message' => 'Case study moved to Trash.']);
}

if ($action === 'duplicate') {
    $id = (int) ($input['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT * FROM `case_studies` WHERE `id` = ? AND `deleted_at` IS NULL LIMIT 1');
    $stmt->execute([$id]);
    $orig = $stmt->fetch();
    if (!$orig) {
        adminJson(['ok' => false, 'message' => 'Case study not found.'], 404);
    }
    $newSlug = $orig['slug'] . '-copy-' . substr(bin2hex(random_bytes(2)), 0, 4);
    $ins = $pdo->prepare(
        'INSERT INTO `case_studies`
         (`title`, `slug`, `industry`, `service`, `key_results`, `meta_badge`, `featured_image`, `image_alt`, `top_action_text`, `top_action_url`, `lead_intro_html`, `overview_html`, `challenge_html`, `approach_html`, `implemented_html`, `results_html`, `takeaways_html`, `faqs_json`, `cta_heading`, `cta_text`, `cta_btn_text`, `cta_btn_url`, `seo_title`, `meta_description`, `status`, `publish_date`, `publish_time`)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $ins->execute([
        $orig['title'] . ' (Copy)',
        $newSlug,
        $orig['industry'],
        $orig['service'],
        $orig['key_results'],
        $orig['meta_badge'],
        $orig['featured_image'],
        $orig['image_alt'],
        $orig['top_action_text'],
        $orig['top_action_url'],
        $orig['lead_intro_html'],
        $orig['overview_html'],
        $orig['challenge_html'],
        $orig['approach_html'],
        $orig['implemented_html'],
        $orig['results_html'],
        $orig['takeaways_html'],
        $orig['faqs_json'],
        $orig['cta_heading'],
        $orig['cta_text'],
        $orig['cta_btn_text'],
        $orig['cta_btn_url'],
        $orig['seo_title'],
        $orig['meta_description'],
        'Draft',
        date('Y-m-d'),
        '10:00:00',
    ]);
    adminJson(['ok' => true, 'id' => (int) $pdo->lastInsertId(), 'message' => 'Case study duplicated as Draft.']);
}

$id              = (int) ($input['id'] ?? 0);
$title           = adminCleanStr($input['title'] ?? '', 255);
$slugInput       = adminCleanStr($input['slug'] ?? '', 255);
$slug            = adminSlugify($slugInput !== '' ? $slugInput : $title);
$industry        = adminCleanStr($input['industry'] ?? '', 150);
$service         = adminCleanStr($input['service'] ?? '', 150);
$keyResults      = adminCleanStr($input['key_results'] ?? '', 255);
$metaBadge       = adminCleanStr($input['meta_badge'] ?? '', 255);
$featuredImg     = adminCleanStr($input['featured_image'] ?? '', 500);
$imageAlt        = adminCleanStr($input['image_alt'] ?? '', 255);
$leadIntro       = adminSanitizeHtml((string) ($input['lead_intro_html'] ?? ''));
$overviewHtml    = adminSanitizeHtml((string) ($input['overview_html'] ?? ''));
$challengeHtml   = adminSanitizeHtml((string) ($input['challenge_html'] ?? ''));
$approachHtml    = adminSanitizeHtml((string) ($input['approach_html'] ?? ''));
$implementedHtml = adminSanitizeHtml((string) ($input['implemented_html'] ?? ''));
$resultsHtml     = adminSanitizeHtml((string) ($input['results_html'] ?? ''));
$takeawaysHtml   = adminSanitizeHtml((string) ($input['takeaways_html'] ?? ''));

$faqsRaw = is_array($input['faqs'] ?? null) ? $input['faqs'] : [];
$faqs = [];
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
$faqsJson = json_encode($faqs, JSON_UNESCAPED_UNICODE);

$ctaHeading = adminCleanStr($input['cta_heading'] ?? '', 255);
$ctaText    = trim((string) ($input['cta_text'] ?? ''));
$ctaBtnText = adminCleanStr($input['cta_btn_text'] ?? '', 150);
$ctaBtnUrl  = adminCleanStr($input['cta_btn_url'] ?? '', 500);
$seoTitle   = adminCleanStr($input['seo_title'] ?? '', 255);
$metaDesc   = adminCleanStr($input['meta_description'] ?? '', 320);
$status     = in_array($input['status'] ?? '', ['Draft', 'Published', 'Scheduled'], true) ? $input['status'] : 'Draft';
$pubDate    = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($input['publish_date'] ?? '')) ? $input['publish_date'] : date('Y-m-d');
$pubTime    = preg_match('/^\d{2}:\d{2}(:\d{2})?$/', (string) ($input['publish_time'] ?? '')) ? substr((string) $input['publish_time'], 0, 5) . ':00' : '10:00:00';

if ($title === '' || $slug === '') {
    adminJson(['ok' => false, 'message' => 'Case study title and URL slug are required.'], 422);
}

$dup = $pdo->prepare('SELECT id FROM `case_studies` WHERE `slug` = ? AND `id` <> ? LIMIT 1');
$dup->execute([$slug, $id]);
if ($dup->fetch()) {
    adminJson(['ok' => false, 'message' => 'Another case study already uses that URL slug.'], 422);
}

if ($id > 0) {
    $stmt = $pdo->prepare(
        'UPDATE `case_studies`
         SET `title` = ?, `slug` = ?, `industry` = ?, `service` = ?, `key_results` = ?, `meta_badge` = ?,
             `featured_image` = ?, `image_alt` = ?, `lead_intro_html` = ?, `overview_html` = ?, `challenge_html` = ?,
             `approach_html` = ?, `implemented_html` = ?, `results_html` = ?, `takeaways_html` = ?, `faqs_json` = ?,
             `cta_heading` = ?, `cta_text` = ?, `cta_btn_text` = ?, `cta_btn_url` = ?,
             `seo_title` = ?, `meta_description` = ?, `status` = ?, `publish_date` = ?, `publish_time` = ?
         WHERE `id` = ? AND `deleted_at` IS NULL'
    );
    $stmt->execute([
        $title, $slug, $industry, $service, $keyResults,
        $metaBadge !== '' ? $metaBadge : ("Case Study • $industry • By Ritwik Sachdeva"),
        $featuredImg, $imageAlt, $leadIntro, $overviewHtml, $challengeHtml,
        $approachHtml, $implementedHtml, $resultsHtml, $takeawaysHtml, $faqsJson,
        $ctaHeading, $ctaText, $ctaBtnText, $ctaBtnUrl,
        $seoTitle !== '' ? $seoTitle : $title, $metaDesc, $status, $pubDate, $pubTime, $id,
    ]);
    adminJson(['ok' => true, 'id' => $id, 'slug' => $slug, 'message' => 'Case study updated successfully.']);
}

$stmt = $pdo->prepare(
    'INSERT INTO `case_studies`
     (`title`, `slug`, `industry`, `service`, `key_results`, `meta_badge`, `featured_image`, `image_alt`, `lead_intro_html`, `overview_html`, `challenge_html`, `approach_html`, `implemented_html`, `results_html`, `takeaways_html`, `faqs_json`, `cta_heading`, `cta_text`, `cta_btn_text`, `cta_btn_url`, `seo_title`, `meta_description`, `status`, `publish_date`, `publish_time`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $title, $slug, $industry, $service, $keyResults,
    $metaBadge !== '' ? $metaBadge : ("Case Study • $industry • By Ritwik Sachdeva"),
    $featuredImg, $imageAlt, $leadIntro, $overviewHtml, $challengeHtml,
    $approachHtml, $implementedHtml, $resultsHtml, $takeawaysHtml, $faqsJson,
    $ctaHeading, $ctaText, $ctaBtnText, $ctaBtnUrl,
    $seoTitle !== '' ? $seoTitle : $title, $metaDesc, $status, $pubDate, $pubTime,
]);
adminJson(['ok' => true, 'id' => (int) $pdo->lastInsertId(), 'slug' => $slug, 'message' => 'Case study created successfully.']);
