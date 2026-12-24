<?php
/**
 * Shared Site Footer, Floating Quick Actions & Scripts
 *
 * Optional variables defined by the calling page:
 * - $extraFooterHtml        (string) Optional modal or page-specific markup before scripts
 * - $extraScripts           (array)  Optional extra JS file paths before forms/popup/chatbot
 * - $loadSiteFormsAndWidgets (bool)  Load forms.js, popup.js, chatbot.js (default: true)
 */

$extraFooterHtml = $extraFooterHtml ?? '';
$extraScripts = isset($extraScripts) && is_array($extraScripts) ? $extraScripts : [];
$loadSiteFormsAndWidgets = isset($loadSiteFormsAndWidgets) ? (bool) $loadSiteFormsAndWidgets : true;
?>
  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand-name">Ritwik Sachdeva</div>
          <p class="footer-desc">Digital Marketing Strategist &amp; Consultant helping businesses grow through SEO,
            Social Media and Digital Marketing.</p>
          <div class="footer-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/profile.php?id=61571461323750" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
              </svg>
            </a>
            <a href="https://www.linkedin.com/in/ritwik-sachdeva-3595081ba/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" aria-label="LinkedIn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                <rect x="2" y="9" width="4" height="12" />
                <circle cx="4" cy="4" r="2" />
              </svg>
            </a>
          </div>
        </div>
        <div>
          <h3 class="footer-heading">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="blogs.php">Blogs</a></li>
            <li><a href="case-studies.php">Case Studies</a></li>
            <li><a href="contact.php">Contact Us</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="brand-strategy.php">Marketing Consultant</a></li>
            <li><a href="e-commerce-management-services-in-delhi.php">E-Commerce</a></li>
            <li><a href="freelance-graphic-designer-in-delhi.php">Graphic Designer</a></li>
            <li><a href="performance-marketing-consultant-in-delhi.php">Performance Marketing</a></li>
            <li><a href="ppc-expert-in-delhi.php">PPC</a></li>
            <li><a href="content-marketing.php">Content Marketing</a></li>
            <li><a href="conversion-funnel-audits.php">Conversion &amp; Funnel Audits</a></li>
            <li><a href="market-audience-research.php">Market &amp; Audience Research</a></li>
            <li><a href="retainer-advisory.php">Retainer Advisory</a></li>
            <li><a href="product-photography-and-product-shoot-services-in-delhi.php">Product Shoot</a></li>
            <li><a href="seo-expert-in-delhi.php">SEO</a></li>
            <li><a href="smo-services-in-delhi.php">SMO</a></li>
            <li><a href="social-media-strategy.php">Social Media Marketing</a></li>
            <li><a href="video-editing-services-in-delhi.php">Video Editor</a></li>
            <li><a href="website-designer-in-delhi.php">Website Designer</a></li>
          </ul>
        </div>
        <div>
          <h3 class="footer-heading">Let's Connect</h3>
          <ul class="footer-links">
            <li><a href="mailto:Info@ritwiksachdeva.in">Info@ritwiksachdeva.in</a></li>
            <li><a href="tel:9289626986">9289626986</a></li>
            <li><span class="footer-connect-text">Delhi, India</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; 2026 Ritwik Sachdeva. Social Media Marketing Strategist &amp; Consultant, Delhi, India.</span>
      </div>
    </div>
  </footer>

  <aside class="floating-dock" aria-label="Quick Contact and Scroll Actions">
    <a href="https://wa.me/919289626986" target="_blank" rel="noopener noreferrer" class="dock-btn dock-whatsapp"
      data-tooltip="WhatsApp Chat" aria-label="Chat on WhatsApp">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
        stroke-linejoin="round">
        <path
          d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
        <path
          d="M9.5 8.8c.3-.3.7-.3 1 0l1 1.2c.2.2.2.6 0 .8l-.5.5c.4.8 1.1 1.5 1.9 1.9l.5-.5c.2-.2.6-.2.8 0l1.2 1c.3.3.3.7 0 1l-.6.6c-.5.5-1.3.7-2 .4-1.8-.6-3.4-2.2-4-4-.3-.7-.1-1.5.4-2l.3-.9z" />
      </svg>
    </a>
    <a href="https://www.instagram.com/ritwik_sachdeva_official/" target="_blank" rel="noopener noreferrer"
      class="dock-btn dock-instagram" data-tooltip="Instagram" aria-label="Open Instagram Profile">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round">
        <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
      </svg>
    </a>
    <a href="contact.php" class="dock-btn" data-tooltip="Contact Page" aria-label="Go to Contact Page">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round">
        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
        <polyline points="22,6 12,13 2,6" />
      </svg>
    </a>
    <button type="button" id="dock-go-up" class="dock-btn" data-tooltip="Go Up" aria-label="Scroll to top">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round">
        <line x1="12" y1="19" x2="12" y2="5" />
        <polyline points="5 12 12 5 19 12" />
      </svg>
    </button>
  </aside>
<?php if ($extraFooterHtml !== ''): ?>

<?= $extraFooterHtml ?>
<?php endif; ?>

  <script src="js/main.js"></script>
<?php foreach ($extraScripts as $scriptPath): ?>
  <script src="<?= htmlspecialchars($scriptPath, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
<?php if ($loadSiteFormsAndWidgets): ?>
  <script src="js/forms.js"></script>
  <script src="js/popup.js"></script>
  <script src="js/chatbot.js"></script>
<?php endif; ?>
</body>

</html>
