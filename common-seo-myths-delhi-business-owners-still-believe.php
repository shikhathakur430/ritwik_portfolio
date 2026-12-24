<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$blog = cmsFindPublishedBlogBySlug($pdo, 'common-seo-myths-delhi-business-owners-still-believe');
if (!$blog) {
    cmsRenderNotFound();
}

cmsRenderBlogDetailPage($blog);
