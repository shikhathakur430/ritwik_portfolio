<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$blog = cmsFindPublishedBlogBySlug($pdo, 'signs-your-brand-identity-needs-a-redesign');
if (!$blog) {
    cmsRenderNotFound();
}

cmsRenderBlogDetailPage($blog);
