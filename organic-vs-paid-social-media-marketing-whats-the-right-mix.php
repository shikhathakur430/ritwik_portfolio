<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$blog = cmsFindPublishedBlogBySlug($pdo, 'organic-vs-paid-social-media-marketing-whats-the-right-mix');
if (!$blog) {
    cmsRenderNotFound();
}

cmsRenderBlogDetailPage($blog);
