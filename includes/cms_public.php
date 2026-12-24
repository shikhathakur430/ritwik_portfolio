<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/cms_seed.php';

function cmsEsc($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function cmsPublicPdo(): PDO
{
    static $ready = false;
    $pdo = getDbConnection();
    if (!$ready) {
        ensureCmsSchema($pdo);
        ensureInitialCmsData($pdo);
        // Auto-promote scheduled posts whose publish date & time have arrived
        $pdo->exec(
            "UPDATE `blogs`
             SET `status` = 'Published'
             WHERE `status` = 'Scheduled'
               AND `deleted_at` IS NULL
               AND `publish_date` IS NOT NULL
               AND TIMESTAMP(`publish_date`, COALESCE(`publish_time`, '00:00:00')) <= NOW()"
        );
        $pdo->exec(
            "UPDATE `case_studies`
             SET `status` = 'Published'
             WHERE `status` = 'Scheduled'
               AND `deleted_at` IS NULL
               AND `publish_date` IS NOT NULL
               AND TIMESTAMP(`publish_date`, COALESCE(`publish_time`, '00:00:00')) <= NOW()"
        );
        $ready = true;
    }
    return $pdo;
}

function cmsRenderNotFound(): void
{
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
}

function cmsBlogUrl(string $slug): string
{
    $clean = trim($slug);
    $staticFile = dirname(__DIR__) . '/' . $clean . '.php';
    if ($clean !== '' && preg_match('/^[a-z0-9-]+$/', $clean) && is_file($staticFile)) {
        return $clean . '.php';
    }
    return 'blog.php?slug=' . rawurlencode($clean);
}

function cmsCaseStudyUrl(string $slug): string
{
    $clean = trim($slug);
    $staticFile = dirname(__DIR__) . '/' . $clean . '.php';
    if ($clean !== '' && preg_match('/^[a-z0-9-]+$/', $clean) && is_file($staticFile)) {
        return $clean . '.php';
    }
    return 'case-study.php?slug=' . rawurlencode($clean);
}

function cmsGetPublishedBlogs(PDO $pdo): array
{
    $sql = "SELECT b.*, c.name AS category_name, c.slug AS category_slug
            FROM `blogs` b
            LEFT JOIN `blog_categories` c ON b.category_id = c.id
            WHERE b.status = 'Published'
              AND b.deleted_at IS NULL
            ORDER BY CASE WHEN b.id > 27 THEN 0 ELSE 1 END ASC,
                     CASE WHEN b.id > 27 THEN -b.id ELSE b.id END ASC";
    return $pdo->query($sql)->fetchAll();
}

function cmsFindPublishedBlogBySlug(PDO $pdo, string $slug): ?array
{
    $stmt = $pdo->prepare(
        "SELECT b.*, c.name AS category_name, c.slug AS category_slug
         FROM `blogs` b
         LEFT JOIN `blog_categories` c ON b.category_id = c.id
         WHERE b.slug = ?
           AND b.status = 'Published'
           AND b.deleted_at IS NULL
         LIMIT 1"
    );
    $stmt->execute([trim($slug)]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function cmsGetPublishedCaseStudies(PDO $pdo): array
{
    $sql = "SELECT *
            FROM `case_studies`
            WHERE status = 'Published'
              AND deleted_at IS NULL
            ORDER BY CASE WHEN id > 2 THEN 0 ELSE 1 END ASC,
                     CASE WHEN id > 2 THEN -id ELSE id END ASC";
    return $pdo->query($sql)->fetchAll();
}

function cmsFindPublishedCaseStudyBySlug(PDO $pdo, string $slug): ?array
{
    $stmt = $pdo->prepare(
        "SELECT *
         FROM `case_studies`
         WHERE slug = ?
           AND status = 'Published'
           AND deleted_at IS NULL
         LIMIT 1"
    );
    $stmt->execute([trim($slug)]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function cmsRenderFaqItems(array $faqs, string $prefix = 'faq-panel-'): void
{
    $filtered = [];
    foreach ($faqs as $faq) {
        if (!is_array($faq)) {
            continue;
        }
        $q = trim((string) ($faq['q'] ?? ($faq['question'] ?? '')));
        if ($q === '') {
            continue;
        }
        $filtered[] = [
            'q' => $q,
            'a' => (string) ($faq['a'] ?? ($faq['answer'] ?? '')),
            'spaced' => !empty($faq['spaced']),
        ];
    }

    if (!$filtered) {
        return;
    }

    echo '<div class="faq-list">' . "\n";
    foreach ($filtered as $idx => $item) {
        $num = $idx + 1;
        $panelId = $prefix . $num;
        $cls = 'faq-item reveal' . ($item['spaced'] ? ' faq-item-spaced' : '');
        ?>
              <div class="<?= cmsEsc($cls) ?>">
                <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="<?= cmsEsc($panelId) ?>">
                  <span class="faq-question"><?= cmsEsc($item['q']) ?></span>
                  <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div id="<?= cmsEsc($panelId) ?>" class="faq-panel" aria-hidden="true">
                  <div class="faq-panel-inner">
<?php if (trim($item['a']) !== ''): ?>
                    <p><?= cmsEsc($item['a']) ?></p>
<?php endif; ?>
                  </div>
                </div>
              </div>
<?php
    }
    echo '            </div>' . "\n";
}

function cmsRenderBlogDetailPage(array $blog): void
{
    $title = (string) ($blog['title'] ?? '');
    $seoTitle = trim((string) ($blog['seo_title'] ?? ''));
    $pageTitle = $seoTitle !== '' ? $seoTitle : ($title . ' | Ritwik Sachdeva');
    $metaDesc = trim((string) ($blog['meta_description'] ?? ''));
    if ($metaDesc === '') {
        $metaDesc = (string) ($blog['short_description'] ?? '');
    }
    $pageDescription = $metaDesc;
    $ogTitle = $pageTitle;
    $ogDescription = $metaDesc;
    $ogType = 'article';
    $featuredImage = trim((string) ($blog['featured_image'] ?? ''));
    $imageAlt = trim((string) ($blog['image_alt'] ?? ''));
    if ($imageAlt === '') {
        $imageAlt = $title;
    }
    $ogImage = $featuredImage !== '' ? $featuredImage : 'assets/images/project-creative.jpg';
    $activePage = 'blogs.php';
    $preloaderText = 'Blogs';

    $extraHead = <<<'HTML'
  <style>
    .blog-article-wrap {
      max-width: 860px;
      margin: 0 auto;
    }

    .blog-article-card {
      background-color: var(--bg-elevated);
      border: 1px solid rgba(49, 91, 85, 0.14);
      border-radius: var(--radius-lg);
      padding: clamp(24px, 4vw, 48px);
      box-shadow: var(--shadow-soft);
    }

    .blog-article-card h1 {
      font-size: clamp(1.8rem, 3.2vw, 2.55rem);
      line-height: 1.22;
      margin-bottom: 22px;
      color: var(--text-main);
    }

    .blog-article-card h2 {
      font-size: clamp(1.28rem, 2.2vw, 1.65rem);
      line-height: 1.3;
      margin: 34px 0 14px;
      color: var(--text-main);
    }

    .blog-article-card h3 {
      font-size: clamp(1.12rem, 1.8vw, 1.32rem);
      line-height: 1.35;
      margin: 24px 0 10px;
      color: var(--text-main);
    }

    .blog-article-card p {
      font-size: 1.02rem;
      line-height: 1.78;
      color: var(--text-muted);
      margin-bottom: 16px;
    }

    .blog-article-card a {
      color: var(--accent-primary);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .blog-article-card a:hover {
      color: var(--accent-primary-hover);
    }

    .blog-article-card ul,
    .blog-article-list {
      list-style: disc;
      padding-left: 24px;
      margin: 10px 0 20px;
      display: grid;
      gap: 9px;
      color: var(--text-muted);
      font-size: 1.01rem;
      line-height: 1.72;
    }

    .blog-article-card ol {
      padding-left: 24px;
      margin: 10px 0 20px;
      display: grid;
      gap: 9px;
      color: var(--text-muted);
      font-size: 1.01rem;
      line-height: 1.72;
    }

    .blog-featured-figure {
      margin: 26px 0 30px;
      border-radius: var(--radius-md);
      overflow: hidden;
      border: 1px solid rgba(49, 91, 85, 0.14);
      background-color: var(--bg-secondary);
    }

    .blog-featured-figure img {
      width: 100%;
      aspect-ratio: 16 / 9;
      object-fit: cover;
      display: block;
    }

    .blog-featured-figure figcaption {
      padding: 12px 18px;
      font-size: 0.92rem;
      line-height: 1.55;
      color: var(--text-muted);
      border-top: 1px solid rgba(49, 91, 85, 0.12);
    }

    .blog-table-wrap {
      margin: 22px 0 26px;
      overflow-x: auto;
      border: 1px solid rgba(49, 91, 85, 0.16);
      border-radius: var(--radius-md);
      background-color: var(--bg-secondary);
    }

    .blog-comparison-table,
    .blog-article-card table {
      width: 100%;
      border-collapse: collapse;
      min-width: 520px;
      text-align: left;
      font-size: 0.96rem;
      line-height: 1.55;
      margin: 18px 0;
    }

    .blog-comparison-table th,
    .blog-comparison-table td,
    .blog-article-card table th,
    .blog-article-card table td {
      padding: 13px 16px;
      border-bottom: 1px solid rgba(49, 91, 85, 0.12);
      color: var(--text-muted);
      vertical-align: top;
    }

    .blog-comparison-table thead th,
    .blog-article-card table thead th {
      background-color: rgba(49, 91, 85, 0.08);
      color: var(--text-main);
      font-weight: 600;
    }

    .blog-comparison-table tbody th {
      color: var(--text-main);
      font-weight: 600;
    }

    .blog-comparison-table tbody tr:last-child th,
    .blog-comparison-table tbody tr:last-child td {
      border-bottom: none;
    }

    .blog-article-card .faq-list {
      max-width: 100%;
      margin-top: 14px;
      margin-bottom: 28px;
      gap: 18px;
    }

    .faq-item-spaced {
      margin-top: 8px;
    }

    .faq-item.is-open .faq-panel {
      max-height: 600px;
    }

    .faq-panel-inner {
      padding: 16px 20px;
    }

    .faq-panel-inner p {
      margin: 0;
    }

    @media (max-width: 680px) {
      .blog-article-card {
        padding: 22px 18px;
        border-radius: var(--radius-md);
      }

      .blog-featured-figure figcaption {
        padding: 10px 14px;
        font-size: 0.88rem;
      }

      .faq-panel-inner {
        margin: 0 18px 18px;
        padding: 14px 16px;
      }
    }
  </style>
HTML;

    require dirname(__DIR__) . '/includes/header.php';

    $contentHtml = (string) ($blog['content_html'] ?? '');
    $faqHeading = trim((string) ($blog['faq_heading'] ?? ''));
    if ($faqHeading === '') {
        $faqHeading = 'FAQs';
    }
    $faqs = json_decode((string) ($blog['faqs_json'] ?? '[]'), true);
    if (!is_array($faqs)) {
        $faqs = [];
    }
    $afterFaqHtml = trim((string) ($blog['after_faq_html'] ?? ''));
    $hasEmbeddedImage = stripos($contentHtml, 'blog-featured-figure') !== false || stripos($contentHtml, '<img') !== false;
    ?>

  <main>
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="index.php">Home</a> <span>/</span> <a href="blogs.php">Blogs</a> <span>/</span> <span><?= cmsEsc($title) ?></span>
        </nav>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="blog-article-wrap">
          <article class="blog-article-card reveal">
            <h1><?= cmsEsc($title) ?></h1>
<?php if ($featuredImage !== '' && !$hasEmbeddedImage): ?>
            <figure class="blog-featured-figure">
              <img src="<?= cmsEsc($featuredImage) ?>" alt="<?= cmsEsc($imageAlt) ?>">
              <figcaption><?= cmsEsc($imageAlt) ?></figcaption>
            </figure>
<?php endif; ?>
<?= $contentHtml ?>
<?php if (count($faqs) > 0): ?>
            <h2><?= cmsEsc($faqHeading) ?></h2>
<?php cmsRenderFaqItems($faqs, 'faq-panel-'); ?>
<?php endif; ?>
<?php if ($afterFaqHtml !== ''): ?>
<?= $afterFaqHtml . "\n" ?>
<?php endif; ?>
          </article>
        </div>
      </div>
    </section>
  </main>

<?php
    require dirname(__DIR__) . '/includes/footer.php';
}

function cmsRenderCaseStudyDetailPage(array $cs): void
{
    $title = (string) ($cs['title'] ?? '');
    $seoTitle = trim((string) ($cs['seo_title'] ?? ''));
    $pageTitle = $seoTitle !== '' ? $seoTitle : ($title . ' | Ritwik Sachdeva');
    $metaDesc = trim((string) ($cs['meta_description'] ?? ''));
    if ($metaDesc === '') {
        $metaDesc = trim(strip_tags((string) ($cs['lead_intro_html'] ?? '')));
    }
    $pageDescription = $metaDesc;
    $ogTitle = $pageTitle;
    $ogDescription = $metaDesc;
    $ogType = 'article';
    $ogImage = trim((string) ($cs['featured_image'] ?? '')) ?: 'assets/images/project-ads.jpg';
    $activePage = 'case-studies.php';
    $preloaderText = 'Case Studies';

    $extraHead = <<<'HTML'
  <style>
    .case-studies-stack {
      max-width: 920px;
      margin: 0 auto;
      display: grid;
      gap: 48px;
    }

    .case-study-card {
      background-color: var(--bg-elevated);
      border: 1px solid rgba(49, 91, 85, 0.14);
      border-radius: var(--radius-lg);
      padding: clamp(24px, 4vw, 48px);
      box-shadow: var(--shadow-soft);
    }

    .case-study-meta {
      display: inline-block;
      padding: 6px 14px;
      border-radius: var(--radius-pill);
      background-color: rgba(49, 91, 85, 0.08);
      border: 1px solid rgba(49, 91, 85, 0.16);
      color: var(--accent-primary);
      font-family: var(--font-display);
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 18px;
    }

    .case-study-card h1,
    .case-study-card .case-study-title {
      font-size: clamp(1.8rem, 3.2vw, 2.55rem);
      line-height: 1.22;
      margin-bottom: 18px;
      color: var(--text-main);
    }

    .case-study-card h2 {
      font-size: clamp(1.28rem, 2.2vw, 1.65rem);
      line-height: 1.3;
      margin: 34px 0 14px;
      color: var(--text-main);
    }

    .case-study-card h3 {
      font-size: clamp(1.12rem, 1.8vw, 1.32rem);
      line-height: 1.35;
      margin: 24px 0 10px;
      color: var(--text-main);
    }

    .case-study-card p {
      font-size: 1.02rem;
      line-height: 1.78;
      color: var(--text-muted);
      margin-bottom: 16px;
    }

    .case-study-card a:not(.btn) {
      color: var(--accent-primary);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .case-study-card a:not(.btn):hover {
      color: var(--accent-primary-hover);
    }

    .case-study-top-action {
      margin-bottom: 24px;
    }

    .case-study-figure {
      margin: 26px 0 28px;
      border-radius: var(--radius-md);
      overflow: hidden;
      border: 1px solid rgba(49, 91, 85, 0.14);
      background-color: var(--bg-secondary);
    }

    .case-study-figure img {
      width: 100%;
      height: auto;
      display: block;
    }

    .case-study-caption {
      padding: 12px 16px;
      font-size: 0.92rem;
      line-height: 1.5;
      color: var(--text-muted);
      background-color: var(--bg-secondary);
      border-top: 1px solid rgba(49, 91, 85, 0.12);
    }

    .case-metrics-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      margin: 24px 0 28px;
    }

    .case-metric-card {
      background-color: var(--bg-secondary);
      border: 1px solid rgba(49, 91, 85, 0.16);
      border-radius: var(--radius-md);
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .case-metric-label {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--text-muted);
    }

    .case-metric-value {
      font-family: var(--font-display);
      font-size: clamp(1.5rem, 2.5vw, 1.95rem);
      font-weight: 700;
      color: var(--accent-primary);
      line-height: 1.2;
    }

    .case-overview-box {
      background-color: var(--bg-secondary);
      border: 1px solid rgba(49, 91, 85, 0.14);
      border-radius: var(--radius-md);
      padding: 18px 20px;
      margin-bottom: 18px;
      display: grid;
      gap: 8px;
    }

    .case-overview-box p {
      margin: 0;
    }

    .case-study-card ul,
    .case-study-list {
      list-style: disc;
      padding-left: 24px;
      margin: 10px 0 20px;
      display: grid;
      gap: 9px;
      color: var(--text-muted);
      font-size: 1.01rem;
      line-height: 1.72;
    }

    .case-study-card table {
      width: 100%;
      border-collapse: collapse;
      margin: 18px 0;
      font-size: 0.96rem;
    }

    .case-study-card table th,
    .case-study-card table td {
      padding: 12px 14px;
      border: 1px solid rgba(49, 91, 85, 0.14);
      text-align: left;
      color: var(--text-muted);
    }

    .case-study-card .faq-list {
      max-width: 100%;
      margin-top: 14px;
      margin-bottom: 28px;
      gap: 16px;
    }

    .faq-item.is-open .faq-panel {
      max-height: 600px;
    }

    .faq-panel-inner {
      padding: 16px 20px;
    }

    .faq-panel-inner p {
      margin: 0;
    }

    .case-cta-actions {
      margin-top: 18px;
    }

    @media (max-width: 760px) {
      .case-metrics-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }
    }

    @media (max-width: 680px) {
      .case-study-card {
        padding: 22px 18px;
        border-radius: var(--radius-md);
      }

      .faq-panel-inner {
        margin: 0 18px 18px;
        padding: 14px 16px;
      }
    }
  </style>
HTML;

    require dirname(__DIR__) . '/includes/header.php';

    $metaBadge = trim((string) ($cs['meta_badge'] ?? ''));
    $topActionText = trim((string) ($cs['top_action_text'] ?? ''));
    $topActionUrl = trim((string) ($cs['top_action_url'] ?? ''));
    $leadIntroHtml = trim((string) ($cs['lead_intro_html'] ?? ''));
    $featuredImage = trim((string) ($cs['featured_image'] ?? ''));
    $imageAlt = trim((string) ($cs['image_alt'] ?? ''));
    $overviewHtml = trim((string) ($cs['overview_html'] ?? ''));
    $challengeHtml = trim((string) ($cs['challenge_html'] ?? ''));
    $approachHtml = trim((string) ($cs['approach_html'] ?? ''));
    $implementedHtml = trim((string) ($cs['implemented_html'] ?? ''));
    $resultsHtml = trim((string) ($cs['results_html'] ?? ''));
    $takeawaysHtml = trim((string) ($cs['takeaways_html'] ?? ''));
    $faqs = json_decode((string) ($cs['faqs_json'] ?? '[]'), true);
    if (!is_array($faqs)) {
        $faqs = [];
    }
    $ctaHeading = trim((string) ($cs['cta_heading'] ?? ''));
    $ctaText = trim((string) ($cs['cta_text'] ?? ''));
    $ctaBtnText = trim((string) ($cs['cta_btn_text'] ?? 'Contact Us'));
    $ctaBtnUrl = trim((string) ($cs['cta_btn_url'] ?? 'https://ritwiksachdeva.in/contact-us/'));
    $hasLeadImage = stripos($leadIntroHtml, '<img') !== false;
    ?>

  <main>
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="index.php">Home</a> <span>/</span> <a href="case-studies.php">Case Studies</a> <span>/</span> <span><?= cmsEsc($title) ?></span>
        </nav>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="case-studies-stack">
          <section class="case-study-card reveal">
<?php if ($metaBadge !== ''): ?>
            <span class="case-study-meta"><?= cmsEsc($metaBadge) ?></span>
<?php endif; ?>
            <h1><?= cmsEsc($title) ?></h1>
<?php if ($topActionText !== '' && $topActionUrl !== ''): ?>
            <div class="case-study-top-action">
              <a href="<?= cmsEsc($topActionUrl) ?>" class="btn btn-outline btn-sm"><?= cmsEsc($topActionText) ?></a>
            </div>
<?php endif; ?>
<?php if ($featuredImage !== '' && !$hasLeadImage): ?>
            <figure class="case-study-figure">
              <img src="<?= cmsEsc($featuredImage) ?>" alt="<?= cmsEsc($imageAlt !== '' ? $imageAlt : $title) ?>">
            </figure>
<?php endif; ?>
<?php if ($leadIntroHtml !== ''): ?>
            <?= $leadIntroHtml . "\n" ?>
<?php endif; ?>
<?php if ($overviewHtml !== ''): ?>

            <h2>Project Overview</h2>
            <?= $overviewHtml . "\n" ?>
<?php endif; ?>
<?php if ($challengeHtml !== ''): ?>

            <h2>The Challenge</h2>
            <?= $challengeHtml . "\n" ?>
<?php endif; ?>
<?php if ($approachHtml !== ''): ?>

            <h2>Our Approach</h2>
            <?= $approachHtml . "\n" ?>
<?php endif; ?>
<?php if ($implementedHtml !== ''): ?>

            <h2>What We Implemented</h2>
            <?= $implementedHtml . "\n" ?>
<?php endif; ?>
<?php if ($resultsHtml !== ''): ?>

            <h2>Results</h2>
            <?= $resultsHtml . "\n" ?>
<?php endif; ?>
<?php if ($takeawaysHtml !== ''): ?>

            <h2>Key Takeaways</h2>
            <?= $takeawaysHtml . "\n" ?>
<?php endif; ?>
<?php if (count($faqs) > 0): ?>

            <h2>Frequently Asked Questions</h2>
<?php cmsRenderFaqItems($faqs, 'cs-faq-panel-'); ?>
<?php endif; ?>
<?php if ($ctaHeading !== '' || $ctaText !== ''): ?>

<?php if ($ctaHeading !== ''): ?>
            <h2><?= cmsEsc($ctaHeading) ?></h2>
<?php endif; ?>
<?php if ($ctaText !== ''): ?>
            <p><?= cmsEsc($ctaText) ?></p>
<?php endif; ?>
            <div class="case-cta-actions">
              <a href="<?= cmsEsc($ctaBtnUrl) ?>" target="_blank" rel="noopener noreferrer"
                class="btn btn-primary"><?= cmsEsc($ctaBtnText) ?></a>
            </div>
<?php endif; ?>
          </section>
        </div>
      </div>
    </section>
  </main>

<?php
    require dirname(__DIR__) . '/includes/footer.php';
}
