<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$blog = cmsFindPublishedBlogBySlug($pdo, 'google-ads-vs-meta-ads-which-works-better-for-delhi-businesses');
if (!$blog) {
    cmsRenderNotFound();
}

cmsRenderBlogDetailPage($blog);
