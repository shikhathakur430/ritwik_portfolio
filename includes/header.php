<?php
/**
 * Shared Site Header & Mobile Navigation Drawer
 *
 * Expected optional variables defined by the calling page:
 * - $pageTitle       (string) Document <title>
 * - $pageDescription (string) Meta description
 * - $ogTitle         (string) Open Graph title
 * - $ogDescription   (string) Open Graph description
 * - $ogType          (string) Open Graph type (default: 'website')
 * - $ogImage         (string) Open Graph image path
 * - $fontsHref       (string) Google Fonts stylesheet URL
 * - $extraHead       (string) Page-specific inline <style> or extra <head> markup
 * - $showPreloader   (bool)   Whether to render preloader (default: true)
 * - $preloaderText   (string) Optional preloader label text
 * - $activePage      (string) Active nav link filename, e.g. 'index.php', 'blogs.php'
 */

$esc = static function ($val) {
  return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8', false);
};

$pageTitle = $pageTitle ?? 'Ritwik Sachdeva | Digital Marketing Consultant in Delhi';
$pageDescription = $pageDescription ?? '';
$ogTitle = $ogTitle ?? '';
$ogDescription = $ogDescription ?? '';
$ogType = $ogType ?? 'website';
$ogImage = $ogImage ?? '';
$fontsHref = $fontsHref ?? 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap';
$extraHead = $extraHead ?? '';
$showPreloader = isset($showPreloader) ? (bool) $showPreloader : true;
$preloaderText = $preloaderText ?? '';
$activePage = $activePage ?? basename($_SERVER['PHP_SELF'] ?? '');

$isNavActive = static function ($target) use ($activePage) {
  return $activePage === $target ? ' active' : '';
};
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $esc($pageTitle) ?></title>
<?php if ($pageDescription !== ''): ?>
  <meta name="description"
    content="<?= $esc($pageDescription) ?>">
<?php endif; ?>
<?php if ($ogTitle !== ''): ?>
  <meta property="og:title" content="<?= $esc($ogTitle) ?>">
<?php endif; ?>
<?php if ($ogDescription !== ''): ?>
  <meta property="og:description"
    content="<?= $esc($ogDescription) ?>">
<?php endif; ?>
<?php if ($ogTitle !== '' || $ogDescription !== ''): ?>
  <meta property="og:type" content="<?= $esc($ogType) ?>">
<?php endif; ?>
<?php if ($ogImage !== ''): ?>
  <meta property="og:image" content="<?= $esc($ogImage) ?>">
<?php endif; ?>
  <link rel="icon" type="image/svg+xml" href="assets/icons/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="<?= $esc($fontsHref) ?>"
    rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
<?php if ($extraHead !== ''): ?>
<?= $extraHead ?>
<?php endif; ?>
</head>

<body>
<?php if ($showPreloader): ?>
  <div id="site-preloader" class="preloader" aria-hidden="true">
    <div class="preloader-mark">
      <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 17l6-6 4 4 8-8" />
        <polyline points="17 7 21 7 21 11" />
      </svg>
    </div>
<?php if ($preloaderText !== ''): ?>
    <span class="preloader-text"><?= $esc($preloaderText) ?></span>
<?php endif; ?>
  </div>
<?php endif; ?>

  <!-- Fixed Header -->
  <header id="site-header" class="site-header">
    <div class="header-topbar">
      <div class="header-topbar-inner">
        <div class="topbar-contacts">
          <a href="tel:9289626986" class="topbar-link" aria-label="Call Ritwik Sachdeva at 9289626986">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
            <span>9289626986</span>
          </a>
          <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
            class="topbar-link" aria-label="Instagram profile ritwik_sachdeva_official">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
            </svg>
            <span>@ritwik_sachdeva_official</span>
          </a>
        </div>
      </div>
    </div>

    <div class="header-main">
      <a href="index.php" class="brand-logo" aria-label="Ritwik Sachdeva Home">
        <span class="brand-mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFF9F3" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 19V5h6a4 4 0 0 1 0 8H6" />
            <path d="M12 13l5 6" />
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-name">Ritwik Sachdeva</span>
          <span class="brand-sub">THE BEST MARKETING CONSULTANT IN DELHI</span>
        </span>
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <div class="nav-item"><a href="index.php" class="nav-link<?= $isNavActive('index.php') ?>" data-page="index.php">Home</a></div>
        <div class="nav-item"><a href="about.php" class="nav-link<?= $isNavActive('about.php') ?>" data-page="about.php">About</a></div>
        <div class="nav-item has-dropdown">
          <a href="services.php" class="nav-link<?= $isNavActive('services.php') ?>" data-page="services.php" aria-haspopup="true">
            Services
            <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              aria-hidden="true">
              <polyline points="6 9 12 15 18 9" />
            </svg>
          </a>
          <div class="dropdown-menu dropdown-menu-wide" role="menu">
            <a href="e-commerce-management-services-in-delhi.php" class="dropdown-link" role="menuitem">E-Commerce</a>
            <a href="freelance-graphic-designer-in-delhi.php" class="dropdown-link" role="menuitem">Graphic Designer</a>
            <a href="performance-marketing-consultant-in-delhi.php" class="dropdown-link" role="menuitem">Performance Marketing Consultant in Delhi</a>
            <a href="ppc-expert-in-delhi.php" class="dropdown-link" role="menuitem">PPC Expert in Delhi</a>
            <a href="product-photography-and-product-shoot-services-in-delhi.php" class="dropdown-link" role="menuitem">Product Shoot Service in Delhi</a>
            <a href="seo-expert-in-delhi.php" class="dropdown-link" role="menuitem">SEO Expert in Delhi</a>
            <a href="smo-services-in-delhi.php" class="dropdown-link" role="menuitem">SMO Service in Delhi</a>
            <a href="social-media-strategy.php" class="dropdown-link" role="menuitem">Social Media Marketing Agency in Delhi</a>
            <a href="video-editing-services-in-delhi.php" class="dropdown-link" role="menuitem">Video Editing Service in Delhi</a>
            <a href="brand-strategy.php" class="dropdown-link" role="menuitem">Best Marketing Consultant</a>
            <a href="website-designer-in-delhi.php" class="dropdown-link" role="menuitem">Website Designer in Delhi</a>
          </div>
        </div>
        <div class="nav-item"><a href="blogs.php" class="nav-link<?= $isNavActive('blogs.php') ?>" data-page="blogs.php">Blogs</a></div>
        <div class="nav-item"><a href="case-studies.php" class="nav-link<?= $isNavActive('case-studies.php') ?>" data-page="case-studies.php">Case Studies</a></div>
        <div class="nav-item"><a href="contact.php" class="nav-link<?= $isNavActive('contact.php') ?>" data-page="contact.php">Contact</a></div>
      </nav>

      <div class="header-actions">
        <div class="header-cta">
          <a href="contact.php" class="btn btn-primary btn-sm">Let's Talk</a>
        </div>
        <button type="button" id="mobile-menu-toggle" class="mobile-toggle" aria-label="Open menu" aria-expanded="false"
          aria-controls="mobile-nav-drawer">
          <span class="hamburger-lines" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer -->
  <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
    <div class="mobile-nav-item"><a href="index.php" class="mobile-nav-link<?= $isNavActive('index.php') ?>" data-page="index.php">Home</a></div>
    <div class="mobile-nav-item"><a href="about.php" class="mobile-nav-link<?= $isNavActive('about.php') ?>" data-page="about.php">About</a></div>
    <div class="mobile-nav-item">
      <div class="mobile-nav-row">
        <a href="services.php" class="mobile-nav-link<?= $isNavActive('services.php') ?>" data-page="services.php">Services</a>
        <button type="button" class="mobile-dropdown-btn" aria-expanded="false" aria-controls="mobile-services-sub"
          aria-label="Toggle services list">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9" />
          </svg>
        </button>
      </div>
      <div id="mobile-services-sub" class="mobile-submenu">
        <a href="e-commerce-management-services-in-delhi.php">E-Commerce</a>
        <a href="freelance-graphic-designer-in-delhi.php">Graphic Designer</a>
        <a href="performance-marketing-consultant-in-delhi.php">Performance Marketing Consultant in Delhi</a>
        <a href="ppc-expert-in-delhi.php">PPC Expert in Delhi</a>
        <a href="product-photography-and-product-shoot-services-in-delhi.php">Product Shoot Service in Delhi</a>
        <a href="seo-expert-in-delhi.php">SEO Expert in Delhi</a>
        <a href="smo-services-in-delhi.php">SMO Service in Delhi</a>
        <a href="social-media-strategy.php">Social Media Marketing Agency in Delhi</a>
        <a href="video-editing-services-in-delhi.php">Video Editing Service in Delhi</a>
        <a href="brand-strategy.php">Best Marketing Consultant</a>
        <a href="website-designer-in-delhi.php">Website Designer in Delhi</a>
      </div>
    </div>
    <div class="mobile-nav-item"><a href="blogs.php" class="mobile-nav-link<?= $isNavActive('blogs.php') ?>" data-page="blogs.php">Blogs</a></div>
    <div class="mobile-nav-item"><a href="case-studies.php" class="mobile-nav-link<?= $isNavActive('case-studies.php') ?>" data-page="case-studies.php">Case Studies</a></div>
    <div class="mobile-nav-item"><a href="contact.php" class="mobile-nav-link<?= $isNavActive('contact.php') ?>" data-page="contact.php">Contact</a></div>
    <div class="mobile-contact-box">
      <a href="tel:9289626986" class="topbar-link">Phone: 9289626986</a>
      <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
        class="topbar-link">Instagram: @ritwik_sachdeva_official</a>
      <a href="contact.php" class="btn btn-primary" style="margin-top:6px;">Book a Consultation</a>
    </div>
  </div>
