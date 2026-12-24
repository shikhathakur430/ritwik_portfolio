<?php
require_once dirname(__DIR__) . '/includes/auth.php';
$user = requireAdminAuth(true);
$pdo = adminPdo();

$blogsTotal     = (int) $pdo->query('SELECT COUNT(*) FROM `blogs` WHERE `deleted_at` IS NULL')->fetchColumn();
$blogsPublished = (int) $pdo->query("SELECT COUNT(*) FROM `blogs` WHERE `deleted_at` IS NULL AND `status` = 'Published'")->fetchColumn();
$blogsDraft     = (int) $pdo->query("SELECT COUNT(*) FROM `blogs` WHERE `deleted_at` IS NULL AND `status` = 'Draft'")->fetchColumn();

$csTotal        = (int) $pdo->query('SELECT COUNT(*) FROM `case_studies` WHERE `deleted_at` IS NULL')->fetchColumn();
$csPublished    = (int) $pdo->query("SELECT COUNT(*) FROM `case_studies` WHERE `deleted_at` IS NULL AND `status` = 'Published'")->fetchColumn();
$csDraft        = (int) $pdo->query("SELECT COUNT(*) FROM `case_studies` WHERE `deleted_at` IS NULL AND `status` = 'Draft'")->fetchColumn();

$enqTotal       = (int) $pdo->query('SELECT COUNT(*) FROM `enquiries`')->fetchColumn();
$enqNew         = (int) $pdo->query("SELECT COUNT(*) FROM `enquiries` WHERE `status` = 'New'")->fetchColumn();
$mediaTotal     = (int) $pdo->query('SELECT COUNT(*) FROM `media_files` WHERE `deleted_at` IS NULL')->fetchColumn();
$trashTotal     = (int) $pdo->query('SELECT COUNT(*) FROM `blogs` WHERE `deleted_at` IS NOT NULL')->fetchColumn()
                + (int) $pdo->query('SELECT COUNT(*) FROM `case_studies` WHERE `deleted_at` IS NOT NULL')->fetchColumn()
                + (int) $pdo->query('SELECT COUNT(*) FROM `media_files` WHERE `deleted_at` IS NOT NULL')->fetchColumn();

$recentBlogs = $pdo->query(
    'SELECT b.id, b.title, b.slug, b.status, b.publish_date, DATE(b.updated_at) AS last_updated, c.name AS category
     FROM `blogs` b
     LEFT JOIN `blog_categories` c ON c.id = b.category_id
     WHERE b.deleted_at IS NULL
     ORDER BY b.updated_at DESC, b.id DESC
     LIMIT 5'
)->fetchAll();

$recentCases = $pdo->query(
    'SELECT id, title, slug, industry, key_results, status, publish_date, DATE(updated_at) AS last_updated
     FROM `case_studies`
     WHERE deleted_at IS NULL
     ORDER BY updated_at DESC, id DESC
     LIMIT 5'
)->fetchAll();

$recentEnquiries = $pdo->query(
    'SELECT id, name, email, phone, source_form, status, created_at
     FROM `enquiries`
     ORDER BY created_at DESC, id DESC
     LIMIT 5'
)->fetchAll();

$recentUpdated = $pdo->query(
    "SELECT 'Blog' AS type, id, title, DATE(updated_at) AS last_updated, status, CONCAT('edit-blog.php?id=', id) AS href
     FROM `blogs` WHERE deleted_at IS NULL
     UNION ALL
     SELECT 'Case Study' AS type, id, title, DATE(updated_at) AS last_updated, status, CONCAT('edit-case-study.php?id=', id) AS href
     FROM `case_studies` WHERE deleted_at IS NULL
     ORDER BY last_updated DESC, id DESC
     LIMIT 6"
)->fetchAll();

adminJson([
    'ok' => true,
    'stats' => [
        'blogs_total'     => $blogsTotal,
        'blogs_published' => $blogsPublished,
        'blogs_draft'     => $blogsDraft,
        'cs_total'        => $csTotal,
        'cs_published'    => $csPublished,
        'cs_draft'        => $csDraft,
        'enquiries_total' => $enqTotal,
        'enquiries_new'   => $enqNew,
        'media_total'     => $mediaTotal,
        'trash_total'     => $trashTotal,
    ],
    'recent_blogs'     => $recentBlogs,
    'recent_cases'     => $recentCases,
    'recent_enquiries' => $recentEnquiries,
    'recent_updated'   => $recentUpdated,
]);
