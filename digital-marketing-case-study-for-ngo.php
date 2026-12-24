<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$cs = cmsFindPublishedCaseStudyBySlug($pdo, 'digital-marketing-case-study-for-ngo');
if (!$cs) {
    cmsRenderNotFound();
}

cmsRenderCaseStudyDetailPage($cs);
