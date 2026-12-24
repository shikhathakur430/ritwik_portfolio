<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$caseStudies = cmsGetPublishedCaseStudies($pdo);
$firstCs = $caseStudies[0] ?? null;

$pageTitle = 'Case Studies | Ritwik Sachdeva';
$pageDescription = $firstCs ? trim(strip_tags((string) ($firstCs['lead_intro_html'] ?? ''))) : 'Real digital marketing and paid ads case studies by Ritwik Sachdeva.';
$ogTitle = 'Case Studies | Ritwik Sachdeva';
$ogDescription = $pageDescription;
$ogImage = ($firstCs && trim((string) ($firstCs['featured_image'] ?? '')) !== '')
    ? (string) $firstCs['featured_image']
    : 'https://ritwiksachdeva.in/wp-content/uploads/2026/09/meta-ads-performance-dashboard-338-messaging-conversations.png.webp';
$activePage = 'case-studies.php';
$preloaderText = 'Case Studies';
$extraHead = <<<'HTML'
  <style>
    .blogs-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 30px;
    }

    .blog-card {
      display: flex;
      flex-direction: column;
    }

    .blog-card .project-media a {
      display: block;
      width: 100%;
      height: 100%;
    }

    .blog-card .project-body {
      flex: 1;
    }

    .blog-card .project-body h2 {
      font-size: clamp(1.25rem, 2vw, 1.5rem);
      line-height: 1.32;
      margin-bottom: 12px;
    }

    .blog-card .project-body h2 a:hover {
      color: var(--accent-primary);
    }

    .blog-card .project-actions {
      margin-top: auto;
    }

    @media (max-width: 960px) {
      .blogs-grid {
        grid-template-columns: 1fr;
        gap: 22px;
      }
    }
  </style>
HTML;
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="index.php">Home</a> <span>/</span> <span>Case Studies</span>
        </nav>
        <div class="page-banner-inner">
          <div>
            <h1>Case Studies</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="blogs-grid">
<?php if (count($caseStudies) === 0): ?>
          <p style="grid-column: 1 / -1; color: var(--text-muted);">No published case studies available yet.</p>
<?php else: ?>
<?php foreach ($caseStudies as $cs):
    $cSlug = (string) $cs['slug'];
    $cTitle = (string) $cs['title'];
    $cImg = trim((string) ($cs['featured_image'] ?? '')) ?: 'assets/images/project-ads.jpg';
    $cAlt = trim((string) ($cs['image_alt'] ?? '')) ?: $cTitle;
    $cDesc = '';
    if (preg_match('/<p>(.*?)<\/p>/s', (string) ($cs['lead_intro_html'] ?? ''), $pm)) {
        $cDesc = trim(html_entity_decode(strip_tags($pm[1]), ENT_QUOTES, 'UTF-8'));
    }
    if ($cDesc === '') {
        $cDesc = trim((string) ($cs['meta_description'] ?? '')) ?: trim((string) ($cs['key_results'] ?? ''));
    }
    $cUrl = cmsCaseStudyUrl($cSlug);
?>
          <article class="project-card blog-card reveal">
            <div class="project-media">
              <a href="<?= cmsEsc($cUrl) ?>" aria-label="<?= cmsEsc($cTitle) ?>">
                <img src="<?= cmsEsc($cImg) ?>" alt="<?= cmsEsc($cAlt) ?>">
              </a>
            </div>
            <div class="project-body">
              <h2>
                <a href="<?= cmsEsc($cUrl) ?>"><?= cmsEsc($cTitle) ?></a>
              </h2>
              <p><?= cmsEsc($cDesc) ?></p>
              <div class="project-actions">
                <a href="<?= cmsEsc($cUrl) ?>" class="btn btn-primary btn-sm">Read More</a>
              </div>
            </div>
          </article>

<?php endforeach; ?>
<?php endif; ?>
        </div>
      </div>
    </section>
  </main>

<?php
require __DIR__ . '/includes/footer.php';
?>
