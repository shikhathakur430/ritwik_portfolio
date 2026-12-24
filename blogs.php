<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/cms_public.php';

$pdo = cmsPublicPdo();
$blogs = cmsGetPublishedBlogs($pdo);

$pageTitle = 'Blogs | Ritwik Sachdeva';
$pageDescription = 'Digital marketing insights on video editing, reels, social media strategy, SMO, SEO, PPC, product photography, performance marketing, and brand growth.';
$ogTitle = 'Blogs | Ritwik Sachdeva';
$ogDescription = 'Digital marketing insights on video editing, reels, social media strategy, SMO, SEO, PPC, product photography, performance marketing, and brand growth.';
$activePage = 'blogs.php';
$preloaderText = 'Blogs';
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
          <a href="index.php">Home</a> <span>/</span> <span>Blogs</span>
        </nav>
        <div class="page-banner-inner">
          <div>
            <h1>Blogs</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="blogs-grid">
<?php if (count($blogs) === 0): ?>
          <p style="grid-column: 1 / -1; color: var(--text-muted);">No published blog posts available yet.</p>
<?php else: ?>
<?php foreach ($blogs as $blog):
    $bSlug = (string) $blog['slug'];
    $bTitle = (string) $blog['title'];
    $bImg = trim((string) ($blog['featured_image'] ?? '')) ?: 'assets/images/project-creative.jpg';
    $bAlt = trim((string) ($blog['image_alt'] ?? '')) ?: $bTitle;
    $bDesc = trim((string) ($blog['short_description'] ?? ''));
    if ($bDesc === '') {
        $bDesc = mb_substr(trim(strip_tags((string) ($blog['content_html'] ?? ''))), 0, 220);
    }
    $bUrl = cmsBlogUrl($bSlug);
?>
          <article class="project-card blog-card reveal">
            <div class="project-media">
              <a href="<?= cmsEsc($bUrl) ?>" aria-label="<?= cmsEsc($bTitle) ?>">
                <img src="<?= cmsEsc($bImg) ?>" alt="<?= cmsEsc($bAlt) ?>">
              </a>
            </div>
            <div class="project-body">
              <h2>
                <a href="<?= cmsEsc($bUrl) ?>"><?= cmsEsc($bTitle) ?></a>
              </h2>
              <p><?= cmsEsc($bDesc) ?></p>
              <div class="project-actions">
                <a href="<?= cmsEsc($bUrl) ?>" class="btn btn-primary btn-sm">Read More</a>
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
