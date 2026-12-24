<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
if ($slug === '') {
    cmsRenderNotFound();
}

$pdo = cmsPublicPdo();
$cs = cmsFindPublishedCaseStudyBySlug($pdo, $slug);
if (!$cs) {
    cmsRenderNotFound();
}

cmsRenderCaseStudyDetailPage($cs);
