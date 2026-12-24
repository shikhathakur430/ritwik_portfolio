<?php
$pageTitle = 'Services | Ritwik Sachdeva &mdash; Marketing Consulting Services';
$pageDescription = 'Explore 11 dedicated marketing consulting service pages by Ritwik Sachdeva.';
$ogTitle = 'Services | Ritwik Sachdeva &mdash; Marketing Consultant';
$ogDescription = 'Dedicated marketing consulting services tailored to help brands clarify positioning and build sustainable growth.';
$ogImage = 'assets/images/about-developer.jpg';
$activePage = 'services.php';
$preloaderText = 'Consulting Services';
require __DIR__ . '/includes/header.php';
?>

  <main>
    <!-- Page Banner -->
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="index.php">Home</a> <span>/</span> <span>Services</span>
        </nav>
        <div class="page-banner-inner">
          <div>
            <span class="eyebrow eyebrow-pink">11 Dedicated Offerings</span>
            <h1>Marketing Consulting Services</h1>
          </div>
          <p style="max-width:460px;">Each service has its own dedicated scope and strategic roadmap. Choose what fits
            your goals to pre-select it on the Contact page.</p>
        </div>
      </div>
    </section>

    <section class="section-pad service-showcase-band">
      <div class="container">
        <div class="home-services-grid">
          <a class="home-service-card reveal" href="brand-strategy.php">
            <h3>Brand Strategy</h3>
          </a>
          <a class="home-service-card reveal" href="performance-marketing-consultant-in-delhi.php">
            <h3>Performance Marketing Consultant &amp; Agency in Delhi — Ritwik Sachdeva</h3>
          </a>
          <a class="home-service-card reveal" href="ppc-expert-in-delhi.php">
            <h3>PPC Expert in Delhi | Google Ads Consultant Delhi — Ritwik Sachdeva</h3>
          </a>
          <a class="home-service-card reveal" href="content-marketing.php">
            <h3>Content Marketing</h3>
          </a>
          <a class="home-service-card reveal" href="social-media-strategy.php">
            <h3>Social Media Strategy</h3>
          </a>
          <a class="home-service-card reveal" href="conversion-funnel-audits.php">
            <h3>Conversion &amp; Funnel Audits</h3>
          </a>
          <a class="home-service-card reveal" href="market-audience-research.php">
            <h3>Market &amp; Audience Research</h3>
          </a>
          <a class="home-service-card reveal" href="retainer-advisory.php">
            <h3>Retainer Advisory</h3>
          </a>
          <a class="home-service-card reveal" href="e-commerce-management-services-in-delhi.php">
            <h3>E-Commerce Management Services in Delhi &mdash; Amazon, Flipkart &amp; Shopify</h3>
          </a>
          <a class="home-service-card reveal" href="freelance-graphic-designer-in-delhi.php">
            <h3>Freelance Graphic Designer &amp; Branding Design Consultant in Delhi</h3>
          </a>
          <a class="home-service-card reveal" href="product-photography-and-product-shoot-services-in-delhi.php">
            <h3>Product Photography &amp; Product Shoot Services in Delhi</h3>
          </a>
        </div>
      </div>
    </section>

    <!-- Pre-Footer Compact Contact Form -->
    <section class="prefooter-contact" aria-labelledby="prefooter-contact-heading">
      <div class="container">
        <div class="prefooter-grid">
          <div class="reveal">
            <span class="eyebrow eyebrow-pink">Quick Message</span>
            <h2 id="prefooter-contact-heading">Not Sure Which Service Fits?</h2>
            <p style="margin-top:12px;">Describe your brand goals in plain words and I&rsquo;ll help you select the
              right consulting scope and timeline.</p>
            <div style="margin-top:22px;display:grid;gap:8px;font-size:0.94rem;color:var(--color-chocolate);">
              <span><strong>Phone:</strong> <a href="tel:9289626986">9289626986</a></span>
              <span><strong>Email:</strong> <a
                  href="mailto:ritwiksachdeva47@gmail.com">ritwiksachdeva47@gmail.com</a></span>
              <span><strong>Instagram:</strong> <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank"
                  rel="noopener noreferrer">@ritwik_sachdeva_official</a></span>
            </div>
          </div>

          <div class="compact-form-card reveal">
            <form data-portfolio-form="compact" novalidate>
              <div class="form-grid-2">
                <div class="form-group">
                  <label class="form-label" for="compact-name-services">Name *</label>
                  <input class="form-control" id="compact-name-services" name="name" type="text" placeholder="Your name"
                    required>
                  <div class="field-error"></div>
                </div>
                <div class="form-group">
                  <label class="form-label" for="compact-email-services">Email *</label>
                  <input class="form-control" id="compact-email-services" name="email" type="email"
                    placeholder="you@example.com" required>
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label" for="compact-message-services">Message *</label>
                <textarea class="form-control" id="compact-message-services" name="message" rows="3"
                  placeholder="Tell me about your brand goals..." required></textarea>
                <div class="field-error"></div>
              </div>
              <button type="submit" class="btn btn-primary" style="width:100%;">Send Message</button>
              <div class="form-feedback" aria-live="polite"></div>
            </form>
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
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php
require __DIR__ . '/includes/footer.php';
?>
