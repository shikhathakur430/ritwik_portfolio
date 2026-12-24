<?php
$pageTitle = '404 — Page Not Found | Ritwik Sachdeva';
$pageDescription = 'The page you are looking for could not be found on Ritwik Sachdeva\'s Marketing Consultant Portfolio.';
$fontsHref = 'https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap';
$activePage = '';
$showPreloader = false;
$loadSiteFormsAndWidgets = false;
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="section-pad">
      <div class="container">
        <div class="cta-banner" style="flex-direction:column;text-align:center;padding:72px 32px;">
          <span class="eyebrow">404 Error</span>
          <h1 style="font-size:clamp(3rem, 8vw, 5.5rem);line-height:1;">404</h1>
          <h2 style="font-size:clamp(1.4rem, 3vw, 2rem);">Oops! This page wandered off our roadmap.</h2>
          <p style="max-width:500px;margin:6px auto 12px;">The link may have moved or the URL might have a typo. Let&rsquo;s get you back to exploring case studies and marketing services.</p>
          <div style="display:flex;flex-wrap:wrap;gap:14px;justify-content:center;">
            <a href="index.php" class="btn btn-primary">Back to Home</a>
            <a href="services.php" class="btn btn-outline">View Services</a>
            <a href="contact.php" class="btn btn-secondary">Contact Ritwik</a>
          </div>
        </div>
      </div>
    </section>
    <!-- Final CTA Section -->
    <section class="section-pad">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-banner-content">
            <h2>Want to Talk About Your Marketing?</h2>
            <p class="cta-banner-desc">Start with a short conversation about where things stand today.</p>
          </div>
          <div class="cta-banner-actions">
            <a href="https://wa.me/919289626986" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
              Book a Call
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php
require __DIR__ . '/includes/footer.php';
?>
