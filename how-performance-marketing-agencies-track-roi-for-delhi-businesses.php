<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$blog = cmsFindPublishedBlogBySlug($pdo, 'how-performance-marketing-agencies-track-roi-for-delhi-businesses');
if (!$blog) {
    cmsRenderNotFound();
}

cmsRenderBlogDetailPage($blog);
