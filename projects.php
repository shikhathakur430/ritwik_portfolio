<?php
$pageTitle = 'Case Studies | Ritwik Sachdeva &mdash; Marketing Consultant Portfolio';
$pageDescription = 'Explore marketing consulting case studies by Ritwik Sachdeva across Launch Campaigns, Brand Strategy, E-commerce Growth, and Creative Strategy.';
$ogTitle = 'Case Studies | Ritwik Sachdeva &mdash; Marketing Consultant';
$ogDescription = 'Interactive marketing portfolio featuring Launch Campaigns, Brand Strategy, E-commerce Growth, and Creative Strategy.';
$ogImage = 'assets/images/project-creative.jpg';
$activePage = 'projects.php';
$preloaderText = 'Loading Case Studies';
$extraFooterHtml = <<<'HTML'
  <!-- Project Preview Modal -->
  <div id="project-preview-modal" class="modal-backdrop" role="dialog" aria-modal="true"
    aria-labelledby="modal-project-title" aria-hidden="true">
    <div class="project-modal-card">
      <button type="button" class="popup-close" id="project-modal-close"
        aria-label="Close project preview">&times;</button>
      <div class="project-modal-media">
        <img id="modal-project-img" src="" alt="">
      </div>
      <div class="project-modal-body">
        <span id="modal-project-category" class="eyebrow eyebrow-pink">Category</span>
        <h2 id="modal-project-title" style="font-size:1.7rem;margin-bottom:8px;">Project Title</h2>
        <p id="modal-project-role"
          style="font-size:0.88rem;color:var(--color-chocolate);font-weight:500;margin-bottom:12px;"></p>
        <p id="modal-project-summary" style="margin-bottom:16px;"></p>
        <ul id="modal-project-deliverables" class="service-features" style="margin:14px 0 18px;"></ul>
        <div id="modal-project-tech" class="tech-tags" style="margin-bottom:18px;"></div>
        <p id="modal-project-link-note"
          style="font-size:0.84rem;background:var(--color-peach);padding:10px 14px;border-radius:10px;margin-bottom:18px;display:none;">
        </p>
        <div style="display:flex;flex-wrap:wrap;gap:12px;">
          <a id="modal-live-demo" href="contact.php" class="btn btn-primary btn-sm">Request Similar Strategy</a>
          <a id="modal-github-link" href="#" class="btn btn-outline btn-sm" style="display:none;">View Deck</a>
        </div>
      </div>
    </div>
  </div>
HTML;
$extraScripts = ['js/projects.js'];
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="page-banner">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="index.php">Home</a> <span>/</span> <span>Projects</span>
        </nav>
        <div class="page-banner-inner">
          <div>
            <span class="eyebrow eyebrow-pink">Marketing Showcase</span>
            <h1>Selected Case Studies</h1>
          </div>
          <p style="max-width:460px;">Filter by category and open any case brief to explore positioning strategy,
            deliverables, and campaign concepts.</p>
        </div>
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <!-- Category Filters -->
        <div class="filter-bar" role="group" aria-label="Filter case studies by category">
          <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">All Case
            Studies</button>
          <button type="button" class="filter-btn" data-filter="Launch Campaigns" aria-pressed="false">Launch
            Campaigns</button>
          <button type="button" class="filter-btn" data-filter="Brand Strategy" aria-pressed="false">Brand
            Strategy</button>
          <button type="button" class="filter-btn" data-filter="E-commerce Growth" aria-pressed="false">E-commerce
            Growth</button>
          <button type="button" class="filter-btn" data-filter="Creative Strategy" aria-pressed="false">Creative
            Strategy</button>
        </div>

        <div class="projects-grid">
          <!-- Card 1 -->
          <article class="project-card reveal" data-category="Launch Campaigns">
            <div class="project-media">
              <span class="project-category-pill">Launch Campaigns</span>
              <img src="assets/images/project-landing.jpg" alt="Velvet Crumb Artisan Bakery brand launch showcase">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="velvet-crumb"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Velvet Crumb &mdash; Artisan Bakery Launch</h3>
              <p>A warm seasonal product launch strategy with clear offer positioning, customer storytelling, and
                pre-order touchpoints.</p>
              <div class="tech-tags">
                <span class="tech-tag">Launch Strategy</span>
                <span class="tech-tag">Messaging</span>
                <span class="tech-tag">Customer Funnel</span>
                <span class="tech-tag">Brand Voice</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="velvet-crumb"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="velvet-crumb"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 2 -->
          <article class="project-card reveal" data-category="Brand Strategy">
            <div class="project-media">
              <span class="project-category-pill">Brand Strategy</span>
              <img src="assets/images/project-business.jpg"
                alt="Atelier Monolith Architecture brand positioning showcase">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="atelier-monolith"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Atelier Monolith &mdash; Brand Positioning</h3>
              <p>A refined positioning and B2B advisory framework built for an architectural practice with clear service
                clarity.</p>
              <div class="tech-tags">
                <span class="tech-tag">Brand Positioning</span>
                <span class="tech-tag">B2B Advisory</span>
                <span class="tech-tag">Content Architecture</span>
                <span class="tech-tag">SEO Brief</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="atelier-monolith"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="atelier-monolith"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 3 -->
          <article class="project-card reveal" data-category="E-commerce Growth">
            <div class="project-media">
              <span class="project-category-pill">E-commerce Growth</span>
              <img src="assets/images/project-ecommerce.jpg"
                alt="Bloom Botanicals skincare merchandising and digital campaign visual">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="bloom-botanicals"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Bloom Botanicals &mdash; Skincare Growth</h3>
              <p>Customer journey and e-commerce merchandising blueprint featuring collection storytelling and retention
                campaigns.</p>
              <div class="tech-tags">
                <span class="tech-tag">E-commerce Growth</span>
                <span class="tech-tag">Retention</span>
                <span class="tech-tag">Merchandising</span>
                <span class="tech-tag">Paid Social</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="bloom-botanicals"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="bloom-botanicals"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 4 -->
          <article class="project-card reveal" data-category="Creative Strategy">
            <div class="project-media">
              <span class="project-category-pill">Creative Strategy</span>
              <img src="assets/images/project-creative.jpg"
                alt="Prism Creative digital studio campaign direction visual">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="prism-atelier"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Prism Creative &mdash; Campaign Direction</h3>
              <p>A vibrant brand voice and creative marketing playbook aligning messaging pillars, visual identity, and
                social direction.</p>
              <div class="tech-tags">
                <span class="tech-tag">Creative Direction</span>
                <span class="tech-tag">Brand Identity</span>
                <span class="tech-tag">Content Pillars</span>
                <span class="tech-tag">Positioning</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="prism-atelier"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="prism-atelier"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 5 -->
          <article class="project-card reveal" data-category="Launch Campaigns">
            <div class="project-media">
              <span class="project-category-pill">Launch Campaigns</span>
              <img src="assets/images/service-landing.jpg" alt="Aura Desk product go-to-market launch page"
                loading="lazy">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="aura-launch"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Aura Desk &mdash; Product Go-To-Market Plan</h3>
              <p>A focused launch messaging strategy crafted to frame clear product benefits and build early prospect
                demand.</p>
              <div class="tech-tags">
                <span class="tech-tag">Go-To-Market</span>
                <span class="tech-tag">Value Framing</span>
                <span class="tech-tag">Waitlist Funnel</span>
                <span class="tech-tag">Copy Direction</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="aura-launch"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="aura-launch"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>

          <!-- Card 6 -->
          <article class="project-card reveal" data-category="Brand Strategy">
            <div class="project-media">
              <span class="project-category-pill">Brand Strategy</span>
              <img src="assets/images/service-responsive.jpg"
                alt="Katha Advisory consultancy positioning across screens" loading="lazy">
              <div class="project-hover-overlay">
                <button type="button" class="btn btn-pink btn-sm" data-project-open="katha-digital"
                  data-action-type="preview">View Case Brief</button>
              </div>
            </div>
            <div class="project-body">
              <h3>Katha Advisory &mdash; Consultancy Growth</h3>
              <p>A structured brand narrative and thought-leadership roadmap built for high-trust advisory positioning.
              </p>
              <div class="tech-tags">
                <span class="tech-tag">Consultancy Brand</span>
                <span class="tech-tag">Thought Leadership</span>
                <span class="tech-tag">Audience Mapping</span>
                <span class="tech-tag">Journey Audit</span>
              </div>
              <div class="project-actions">
                <a href="#" class="btn btn-primary btn-sm" data-project-open="katha-digital"
                  data-action-type="preview">View Case Brief</a>
                <a href="#" class="btn btn-outline btn-sm" data-project-open="katha-digital"
                  data-action-type="demo">Strategy Scope</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Marquee -->
    <div class="marquee-band marquee-pink" aria-hidden="true">
      <div class="marquee-track">
        <div class="marquee-group">
          <span>LAUNCH CAMPAIGNS</span><span class="marquee-dot"></span>
          <span>BRAND STRATEGY</span><span class="marquee-dot"></span>
          <span>E-COMMERCE GROWTH</span><span class="marquee-dot"></span>
          <span>CREATIVE DIRECTION</span><span class="marquee-dot"></span>
          <span>YOUR VISION, MY STRATEGY</span><span class="marquee-dot"></span>
        </div>
        <div class="marquee-group">
          <span>LAUNCH CAMPAIGNS</span><span class="marquee-dot"></span>
          <span>BRAND STRATEGY</span><span class="marquee-dot"></span>
          <span>E-COMMERCE GROWTH</span><span class="marquee-dot"></span>
          <span>CREATIVE DIRECTION</span><span class="marquee-dot"></span>
          <span>YOUR VISION, MY STRATEGY</span><span class="marquee-dot"></span>
        </div>
      </div>
    </div>

    <!-- Pre-Footer Compact Contact Form -->
    <section class="prefooter-contact" aria-labelledby="prefooter-contact-heading">
      <div class="container">
        <div class="prefooter-grid">
          <div class="reveal">
            <span class="eyebrow eyebrow-pink">Quick Message</span>
            <h2 id="prefooter-contact-heading">Like This Approach?</h2>
            <p style="margin-top:12px;">Tell me about the brand or campaign goals you want to achieve and I&rsquo;ll
              reply with a clear strategic plan.</p>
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
                  <label class="form-label" for="compact-name-projects">Name *</label>
                  <input class="form-control" id="compact-name-projects" name="name" type="text" placeholder="Your name"
                    required>
                  <div class="field-error"></div>
                </div>
                <div class="form-group">
                  <label class="form-label" for="compact-email-projects">Email *</label>
                  <input class="form-control" id="compact-email-projects" name="email" type="email"
                    placeholder="you@example.com" required>
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="form-group">
                <label class="form-label" for="compact-message-projects">Message *</label>
                <textarea class="form-control" id="compact-message-projects" name="message" rows="3"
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
