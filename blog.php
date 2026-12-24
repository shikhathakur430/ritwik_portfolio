<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
if ($slug === '') {
    cmsRenderNotFound();
}

$pdo = cmsPublicPdo();
$blog = cmsFindPublishedBlogBySlug($pdo, $slug);
if (!$blog) {
    cmsRenderNotFound();
}

cmsRenderBlogDetailPage($blog);
