<?php
$pageTitle = 'Content Marketing | Ritwik Sachdeva';
$pageDescription = 'Audience-centered storytelling, landing copy direction, and editorial content calendars crafted to educate buyers and build lasting credibility.';
$ogTitle = 'Content Marketing | Ritwik Sachdeva';
$ogDescription = 'Audience-centered storytelling, landing copy direction, and editorial content calendars crafted to educate buyers and build lasting credibility.';
$ogImage = 'assets/images/about-developer.jpg';
$activePage = 'services.php';
$preloaderText = 'Content Marketing';
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section id="content-marketing" class="service-showcase-band bg-pink">
          <div class="container">
            <div class="service-row is-reversed reveal">
              <div class="service-visual">
                <span class="service-index">04 / Storytelling</span>
                <div class="service-visual-inner">
                  <img src="assets/images/service-landing.jpg"
                    alt="Focused brand offer and storytelling presentation on a modern laptop" loading="lazy">
                </div>
              </div>
              <div class="service-info">
                <span class="eyebrow">High Trust</span>
                <h2>Content Marketing</h2>
                <p style="margin-top:12px;">Audience-centered storytelling, landing copy direction, and editorial content
                  calendars crafted to educate buyers and build lasting credibility.</p>
                <ul class="service-features">
                  <li>Core content pillars tailored to customer questions</li>
                  <li>Clear offer messaging and persuasive brand narratives</li>
                  <li>Sustainable publishing rhythm and repurposing structure</li>
                </ul>
                <div id="extra-landing" class="service-extra-details">
                  <div class="service-extra-inner">
                    Perfect for brands looking to replace generic promotional posts with thoughtful content that genuinely
                    resonates.
                  </div>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:12px;">
                  <button type="button" class="btn btn-outline" data-service-toggle="extra-landing"
                    aria-expanded="false">Learn More</button>
                  <a href="contact.php?service=Content%20Marketing" class="btn btn-primary">Get This Service</a>
                </div>
              </div>
            </div>
          </div>
        </section>
  </main>

<?php
require __DIR__ . '/includes/footer.php';
?>
