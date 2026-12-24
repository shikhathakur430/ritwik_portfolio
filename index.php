<?php
$pageTitle = 'Best Digital Marketing Consultant in Delhi - Ritwik Sachdeva';
$pageDescription = 'Ritwik Sachdeva is a digital marketing consultant in Delhi working with startups, D2C brands, SMEs, and B2B companies across Delhi to plan and run digital marketing that\'s built around measurable results - not just channel activity.';
$ogTitle = 'Best Digital Marketing Consultant in Delhi - Ritwik Sachdeva';
$ogDescription = 'Ritwik Sachdeva is a digital marketing consultant in Delhi working with startups, D2C brands, SMEs, and B2B companies across Delhi to plan and run digital marketing that\'s built around measurable results - not just channel activity.';
$ogImage = 'assets/images/about-developer.jpg';
$fontsHref = 'https://fonts.googleapis.com/css2?family=Caveat:wght@500;600;700&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap';
$activePage = 'index.php';
$extraFooterHtml = <<<'HTML'
  <!-- Project Preview Modal (Reusable across Home & Projects) -->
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
    <!-- HERO SECTION (Creative Scrapbook Layout with Large Cutout Portrait) -->
    <section class="hero-section">
      <div class="container">
        <div class="hero-showcase">
          <!-- Warm Scrapbook Background Shapes & Hand-Drawn Doodles -->
          <span class="hero-deco-circle hero-deco-circle-1" aria-hidden="true"></span>
          <span class="hero-deco-circle hero-deco-circle-2" aria-hidden="true"></span>
          <span class="hero-deco-blob" aria-hidden="true"></span>

          <svg class="hero-deco-curve" viewBox="0 0 140 44" fill="none" stroke="#5B342D" stroke-width="1.8"
            stroke-linecap="round" aria-hidden="true">
            <path d="M4 32C28 10 56 40 84 18C102 4 120 14 136 8" />
          </svg>

          <!-- Hand-drawn growth analytics chart & sparkle doodle illustration -->
          <svg class="hero-doodle-code" width="76" height="58" viewBox="0 0 76 58" fill="none" stroke="#315B55"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="6" y="10" width="46" height="32" rx="7" fill="#FFF9F3" />
            <line x1="16" y1="34" x2="16" y2="28" />
            <line x1="25" y1="34" x2="25" y2="23" />
            <line x1="34" y1="34" x2="34" y2="18" />
            <path d="M14 27 L24 21 L32 23 L42 15" />
            <path d="M38 15 L43 15 L42 20" />
            <path d="M62 8 L64 13 L69 15 L64 17 L62 22 L60 17 L55 15 L60 13 Z" fill="#C5A77D" />
          </svg>

          <!-- Left Hero Copy & Consultation CTA -->
          <div class="hero-content">
            <h1 class="home-hero-title">
              Best Digital Marketing Consultant in Delhi - Ritwik Sachdeva
            </h1>
            <p class="home-hero-intro">
              Ritwik Sachdeva is a digital marketing consultant in Delhi working with startups, D2C brands, SMEs, and
              B2B companies across Delhi to plan and run digital marketing that's built around measurable results - not
              just channel activity. If you're comparing options for a digital marketing strategist in Delhi, here's a
              direct look at what the work actually involves.
            </p>

            <div class="hero-actions">
              <a href="contact.php" class="btn btn-primary">
                Book a Consultation
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14" />
                  <path d="m12 5 7 7-7 7" />
                </svg>
              </a>
              <!-- Hand-drawn looped arrow doodle -->
              <svg class="hero-arrow-doodle" viewBox="0 0 64 40" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 28 C18 8 34 34 46 16 C49 11 54 11 58 14" />
                <path d="M51 9 L59 14 L53 22" />
              </svg>
            </div>
          </div>

          <!-- Center/Right Cutout-Style Scrapbook Portrait -->
          <div class="hero-portrait-col">
            <div class="hero-cutout-stage">
              <span class="scrapbook-layer-choco" aria-hidden="true"></span>
              <span class="scrapbook-layer-pink" aria-hidden="true"></span>
              <span class="scrapbook-tape scrapbook-tape-top" aria-hidden="true"></span>
              <span class="scrapbook-tape scrapbook-tape-bottom" aria-hidden="true"></span>

              <svg class="hero-sparkle hero-sparkle-top" width="30" height="30" viewBox="0 0 24 24" fill="#C5A77D"
                stroke="#315B55" stroke-width="1.5" aria-hidden="true">
                <path d="M12 2l2.4 6.6L21 11l-6.6 2.4L12 20l-2.4-6.6L3 11l6.6-2.4L12 2z" />
              </svg>
              <svg class="hero-sparkle hero-sparkle-bottom" width="24" height="24" viewBox="0 0 24 24" fill="#EAE6DF"
                stroke="#315B55" stroke-width="1.6" aria-hidden="true">
                <path d="M12 2l2.4 6.6L21 11l-6.6 2.4L12 20l-2.4-6.6L3 11l6.6-2.4L12 2z" />
              </svg>

              <div class="hero-portrait-frame">
                <div class="hero-portrait-inner">
                  <img src="assets/images/about-developer.jpg"
                    alt="Best Digital Marketing Consultant in Delhi - Ritwik Sachdeva" class="hero-portrait-img"
                    fetchpriority="high">
                </div>
              </div>

              <div class="hero-handwritten-note">Best Digital Marketing Consultant in Delhi - Ritwik Sachdeva</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. WHAT A DIGITAL MARKETING CONSULTANT ACTUALLY DOES -->
    <section class="section-pad home-band-alt">
      <div class="container">
        <div class="home-role-grid">
          <div class="reveal">
            <h2 class="home-role-heading">What a Digital Marketing Consultant Actually Does</h2>
          </div>

          <div class="home-role-body">
            <div class="home-role-card reveal">
              <p>A lot of businesses hire "digital marketing help" and end up with someone running ads or posting
                content in isolation, with no connective strategy behind either. A digital marketing consultant's job is
                different: full-funnel digital marketing advisory that connects digital media planning &amp; buying,
                inbound and outbound marketing strategy, and execution into one plan that's accountable to a number -
                leads, sales, or revenue - rather than impressions.</p>
            </div>
            <div class="home-role-card reveal">
              <p>As a digital marketing strategist in Delhi, Ritwik works across strategy and execution together, which
                matters because a channel plan that ignores strategy usually burns budget, and a strategy that never
                gets executed properly never shows results either.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. DIGITAL MARKETING SERVICES IN DELHI -->
    <section class="section-pad">
      <div class="container">
        <div class="section-header reveal">
          <h2>Digital Marketing Services in Delhi</h2>
        </div>

        <div class="home-services-grid">
          <article class="home-service-card reveal">
            <div class="home-service-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
              </svg>
            </div>
            <h3>SEO &amp; PPC Consultant Delhi</h3>
            <p>Search engine optimization (technical SEO, content structure, on-page fixes) combined with pay-per-click
              (PPC) and Google Ads management, so organic and paid channels are working from the same keyword and intent
              strategy instead of competing with each other.</p>
          </article>

          <article class="home-service-card reveal">
            <div class="home-service-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 17l6-6 4 4 8-8" />
                <polyline points="17 7 21 7 21 11" />
              </svg>
            </div>
            <h3>Performance Marketing Consultant Delhi</h3>
            <p>Search engine marketing (SEM) and paid social campaigns built around customer acquisition cost (CAC) and
              ROAS optimization - tracked and adjusted against actual numbers, not just spend.</p>
          </article>

          <article class="home-service-card reveal">
            <div class="home-service-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path
                  d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
              </svg>
            </div>
            <h3>Social Media Marketing Consultant Delhi</h3>
            <p>Social media marketing (SMM) and Meta Ads strategy focused on the platforms your actual customers use,
              with messaging tied back to the brand's positioning rather than generic content calendars.</p>
          </article>

          <article class="home-service-card reveal">
            <div class="home-service-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="20" x2="18" y2="10" />
                <line x1="12" y1="20" x2="12" y2="4" />
                <line x1="6" y1="20" x2="6" y2="14" />
              </svg>
            </div>
            <h3>Growth Marketing Consultant in Delhi</h3>
            <p>Conversion rate optimization (CRO) and A/B testing and performance tracking analytics applied across
              landing pages and funnels, so traffic that's already being paid for converts at a higher rate before spend
              increases further.</p>
          </article>

          <article class="home-service-card reveal">
            <div class="home-service-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="7" width="20" height="14" rx="2" />
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
              </svg>
            </div>
            <h3>B2B Digital Marketing Consultant Delhi</h3>
            <p>Lead generation &amp; sales funnel optimization for longer B2B buying cycles, including marketing
              automation &amp; CRM integration so leads don't fall through the cracks between marketing and sales.</p>
          </article>

          <article class="home-service-card reveal">
            <div class="home-service-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="21" r="1" />
                <circle cx="20" cy="21" r="1" />
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
              </svg>
            </div>
            <h3>E-commerce Digital Marketing Consultant Delhi</h3>
            <p>Full-funnel digital campaigns for D2C and e-commerce brands - SEO, paid acquisition, and CRO working
              together to move CAC down and repeat purchase rate up.</p>
          </article>

          <article class="home-service-card reveal">
            <div class="home-service-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10" />
                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
              </svg>
            </div>
            <h3>Digital Marketing Advisory Services Delhi</h3>
            <p>For businesses that need a strategist to guide an in-house team or existing agency rather than run every
              channel personally - content marketing &amp; semantic strategy, channel prioritization, and campaign
              review.</p>
          </article>

          <article class="home-service-card reveal">
            <div class="home-service-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
              </svg>
            </div>
            <h3>Lead Generation Strategist Delhi</h3>
            <p>Structured lead generation systems where funnel design, ad targeting, and automation work together
              instead of leads landing in a spreadsheet nobody follows up on.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- 4. WHO THIS IS FOR -->
    <section class="section-pad home-band-alt">
      <div class="container">
        <div class="section-header reveal">
          <h2>Who This Is For</h2>
        </div>

        <div class="home-audience-grid">
          <div class="home-audience-card reveal">
            <span class="home-audience-num" aria-hidden="true">01</span>
            <p>Startups, D2C brands &amp; e-commerce stores looking for a repeatable, trackable acquisition channel</p>
          </div>

          <div class="home-audience-card reveal">
            <span class="home-audience-num" aria-hidden="true">02</span>
            <p>Small and medium enterprises (SMEs/MSMEs in Delhi) that need strategic direction without hiring a full
              in-house digital team</p>
          </div>

          <div class="home-audience-card reveal">
            <span class="home-audience-num" aria-hidden="true">03</span>
            <p>B2B companies &amp; corporate enterprises running longer sales cycles that need structured lead
              generation, not just top-of-funnel awareness</p>
          </div>

          <div class="home-audience-card reveal">
            <span class="home-audience-num" aria-hidden="true">04</span>
            <p>Businesses based in South Delhi, West Delhi, Gurgaon, Noida, and Faridabad - digital marketing strategy
              doesn't change much across Delhi, but local market context does, and that's factored into the plan</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. CHOOSING A DIGITAL MARKETING CONSULTANT IN DELHI -->
    <section class="section-pad">
      <div class="container">
        <div class="section-header reveal">
          <h2>Choosing a Digital Marketing Consultant in Delhi</h2>
        </div>

        <div class="home-choosing-grid">
          <article class="home-choosing-card reveal">
            <p>For small businesses and startups, the right digital marketing consultant in Delhi is usually the one
              willing to start with your numbers - current CAC, conversion rate, average order value - rather than a
              generic package. A freelance digital marketing consultant working directly with you (as opposed to being
              routed through account managers at a large agency) tends to move faster on strategy changes, since there's
              no internal hand-off between the person deciding the strategy and the person adjusting the campaign.</p>
          </article>

          <article class="home-choosing-card reveal">
            <p>On cost: digital marketing consultancy pricing in Delhi varies a lot depending on scope - a one-time
              strategy audit is priced very differently from ongoing full-funnel management across SEO, PPC, and social.
              Rather than quote a number that wouldn't apply to your specific situation, the more useful first step is
              usually a conversation about what you actually need done.</p>
          </article>

          <article class="home-choosing-card reveal">
            <p>For startups specifically looking for an affordable digital marketing consultant, the practical approach
              is often to start with a focused engagement - one channel or one funnel stage - and expand once that's
              showing results, instead of committing to a full retainer upfront.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- 6. RESULTS-FOCUSED DIGITAL MARKETING -->
    <section class="section-pad home-band-alt">
      <div class="container">
        <div class="reveal">
          <h2>Results-Focused Digital Marketing</h2>
          <p class="home-results-intro">An ROI-driven digital marketing consultant in Delhi should be able to explain,
            for any recommendation, what number it's meant to move and how that'll be tracked. That applies whether the
            goal is:</p>
        </div>

        <div class="home-results-grid">
          <article class="home-result-card reveal">
            <h3>Lead generation and sales</h3>
            <p>where the metric that matters is qualified leads and close rate, not just form fills</p>
          </article>

          <article class="home-result-card reveal">
            <h3>Brand visibility for a D2C launch</h3>
            <p>where early-stage tracking looks more like engagement and repeat traffic before it becomes hard sales
              numbers</p>
          </article>

          <article class="home-result-card reveal">
            <h3>Performance-based scaling</h3>
            <p>where an existing channel already works and the job is optimizing CAC and ROAS at higher spend without
              breaking what's working</p>
          </article>
        </div>
      </div>
    </section>

    <!-- 7. TRUSTED BY BUSINESSES SEARCHING FOR -->
    <section class="section-pad">
      <div class="container">
        <div class="home-search-panel reveal">
          <h2>Trusted by Businesses Searching For</h2>
          <p>People evaluating a digital marketing consultant in Delhi are often comparing across a few different
            searches - best digital marketing consultant in Delhi for small business, freelance digital marketing
            consultant in Delhi, B2B digital marketing consultant in Delhi, digital marketing consultant in South Delhi,
            top performance marketing consultant in Delhi, and startup digital marketing consultant Delhi. The common
            thread across all of them is the same: someone who understands both the strategy and the execution well
            enough to be accountable for the outcome, not just the activity.</p>
          <div class="home-related-searches">
            Related searches: Top digital marketing consultants in Delhi &middot; SEO and PPC consultant in Delhi
            &middot; Growth marketing consultant Delhi &middot; Social media marketing expert in Delhi &middot; Digital
            marketing advisory services Delhi &middot; E-commerce digital marketing consultant Delhi &middot; Lead
            generation consultant Delhi
          </div>
        </div>
      </div>
    </section>

    <!-- 8. FREQUENTLY ASKED QUESTIONS (Interactive Accordion with Empty Answer Areas) -->
    <section class="section-pad home-band-alt">
      <div class="container">
        <div class="section-header reveal">
          <h2>Frequently Asked Questions</h2>
        </div>

        <div class="
        -list">
          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-1">
              <span>Who is the best digital marketing consultant in Delhi?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div id="faq-panel-1" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>If you're looking for a digital marketing consultant focused on measurable business results, Ritwik
                  Sachdeva works across strategy, SEO, PPC, social media, performance marketing, and lead generation.
                </p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-2">
              <span>How much does a digital marketing consultant charge in Delhi / India?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div id="faq-panel-2" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Pricing depends on the scope of work, channels involved, campaign complexity, and whether the
                  engagement is strategy-only or ongoing execution.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-3">
              <span>What is the difference between a digital marketing consultant and a digital agency?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div id="faq-panel-3" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>A consultant focuses on strategy, direction, and performance while an agency typically provides a
                  broader team and execution across multiple marketing channels.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-4">
              <span>How can a digital marketing consultant help grow my business in Delhi?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div id="faq-panel-4" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>By connecting digital strategy with execution across SEO, paid acquisition, social media, conversion
                  optimization, and lead generation around measurable business goals.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-5">
              <span>What services do digital marketing consultants in Delhi provide?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div id="faq-panel-5" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Services can include SEO, PPC, performance marketing, social media marketing, growth marketing, B2B
                  lead generation, e-commerce marketing, and digital marketing advisory.</p>
              </div>
            </div>
          </div>

          <div class="faq-item reveal">
            <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="faq-panel-6">
              <span>How do I choose the right digital marketing strategist for a small business?</span>
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <polyline points="6 9 12 15 18 9" />
              </svg>
            </button>
            <div id="faq-panel-6" class="faq-panel" aria-hidden="true">
              <div class="faq-panel-inner">
                <p>Look for someone who understands your business model, focuses on measurable outcomes, and can connect
                  strategy with the actual execution required to achieve those outcomes.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Final CTA Section -->
    <section class="section-pad">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-banner-content">
            <h2>Work With a Digital Marketing Consultant in Delhi</h2>
            <p class="cta-banner-desc">If your current digital marketing feels like a lot of activity without a clear number attached to it, that's usually the first thing worth fixing. Get in touch with Ritwik Sachdeva to talk through where your digital marketing stands today.</p>
          </div>
          <div class="cta-banner-actions">
            <a href="https://ritwiksachdeva.in/contact-us/" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
              Book a Consultation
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
