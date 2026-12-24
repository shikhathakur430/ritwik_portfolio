<?php
$pageTitle = 'Contact Ritwik Sachdeva | Let&rsquo;s Grow Your Brand';
$pageDescription = 'Contact Marketing Consultant Ritwik Sachdeva by phone, email, Instagram, or consulting inquiry form. Phone: 9289626986, Email: ritwiksachdeva47@gmail.com.';
$ogTitle = 'Contact Ritwik Sachdeva | Marketing Consultant';
$ogDescription = 'Get in touch with Ritwik Sachdeva to discuss brand strategy, digital marketing, or upcoming campaign goals.';
$ogImage = 'assets/images/about-developer.jpg';
$activePage = 'contact.php';
$preloaderText = 'Let&rsquo;s Connect';
require __DIR__ . '/includes/header.php';
?>

  <main>
    <!-- 1. Hero / Introduction Section -->
    <section class="page-banner contact-hero-section">
      <div class="container">
        <div class="contact-hero-inner reveal">
          <span class="eyebrow eyebrow-pink">Get In Touch</span>
          <h1>Let's Talk About Your Marketing</h1>
          <p class="contact-hero-desc">Have a question, a project in mind, or want a second opinion on your current
            strategy? Reach out directly or send a message below.</p>
        </div>
      </div>
    </section>

    <!-- 2. Contact Information Section -->
    <section class="section-pad">
      <div class="container">
        <div class="contact-cards-grid">
          <a href="tel:9289626986" class="contact-info-card contact-card-link reveal">
            <div class="contact-icon-wrap" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path
                  d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
              </svg>
            </div>
            <div class="contact-card-body">
              <h2 class="contact-card-title">Call</h2>
              <p class="contact-card-value">9289626986</p>
            </div>
          </a>

          <a href="https://wa.me/919289626986" target="_blank" rel="noopener noreferrer"
            class="contact-info-card contact-card-link reveal">
            <div class="contact-icon-wrap" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path
                  d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                <path
                  d="M9.5 8.8c.3-.3.7-.3 1 0l1 1.2c.2.2.2.6 0 .8l-.5.5c.4.8 1.1 1.5 1.9 1.9l.5-.5c.2-.2.6-.2.8 0l1.2 1c.3.3.3.7 0 1l-.6.6c-.5.5-1.3.7-2 .4-1.8-.6-3.4-2.2-4-4-.3-.7-.1-1.5.4-2l.3-.9z" />
              </svg>
            </div>
            <div class="contact-card-body">
              <h2 class="contact-card-title">WhatsApp</h2>
              <p class="contact-card-value">Message on WhatsApp</p>
            </div>
          </a>

          <a href="mailto:Info@ritwiksachdeva.in" class="contact-info-card contact-card-link reveal">
            <div class="contact-icon-wrap" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                <polyline points="22,6 12,13 2,6" />
              </svg>
            </div>
            <div class="contact-card-body">
              <h2 class="contact-card-title">Email</h2>
              <p class="contact-card-value contact-card-email">Info@ritwiksachdeva.in</p>
            </div>
          </a>

          <div class="contact-info-card reveal">
            <div class="contact-icon-wrap" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                <circle cx="12" cy="10" r="3" />
              </svg>
            </div>
            <div class="contact-card-body">
              <h2 class="contact-card-title">Location</h2>
              <p class="contact-card-value">Delhi, India</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Contact Form Section -->
    <section id="contact-form-section" class="section-pad contact-form-band">
      <div class="container">
        <div class="compact-form-card contact-form-wrapper reveal">
          <div class="contact-form-header">
            <h2>Send a Message</h2>
            <p class="contact-form-intro">Fill this in and Ritwik's team will get back to you shortly.</p>
            <p class="contact-form-note">Text Text Text</p>
          </div>

          <form id="main-contact-form" data-portfolio-form="main" novalidate>
            <div class="form-grid-2">
              <div class="form-group">
                <label class="form-label" for="contact-name">Name *</label>
                <input class="form-control" id="contact-name" name="name" type="text" required>
                <div class="field-error"></div>
              </div>
              <div class="form-group">
                <label class="form-label" for="contact-email">Email *</label>
                <input class="form-control" id="contact-email" name="email" type="email" required>
                <div class="field-error"></div>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="contact-phone">Phone</label>
              <input class="form-control" id="contact-phone" name="phone" type="tel">
              <div class="field-error"></div>
            </div>

            <div class="form-group">
              <label class="form-label" for="contact-message">Paragraph Text</label>
              <textarea class="form-control" id="contact-message" name="message" rows="5"></textarea>
              <div class="field-error"></div>
            </div>

            <button type="submit" class="btn btn-primary contact-submit-btn">Submit</button>
          </form>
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
