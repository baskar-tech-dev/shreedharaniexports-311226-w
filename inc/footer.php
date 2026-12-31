  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand-col">
          <a href="index.php" class="footer-logo-wrap" aria-label="Shree Dharani Exports Home">
            <span class="brand-wordmark is-light is-footer">
              <strong class="bw-main">Shree Dharani Exports</strong>
              <span class="bw-sub">Global Apparels Manufacturing</span>
            </span>
          </a>
          <p class="footer-lead">Engineered for fashion. Built for the world. Integrated knitted garment manufacturing from Tiruppur, India.</p>
          <a href="contact.php#rfq" class="btn btn-lime btn-sm">Request a Quote</a>
        </div>

        <div>
          <h3 class="footer-heading">Collections</h3>
          <ul class="footer-links">
            <li><a href="mens-wear.php">Men's Wear</a></li>
            <li><a href="womens-wear.php">Women's Wear</a></li>
            <li><a href="kids-wear.php">Kids Wear</a></li>
            <li><a href="childrens-wear.php">Children's Wear</a></li>
          </ul>
        </div>

        <div>
          <h3 class="footer-heading">Manufacturing</h3>
          <ul class="footer-links">
            <li><a href="infrastructure.php">9 Departments</a></li>
            <li><a href="quality.php">Quality Assurance</a></li>
            <li><a href="csr.php">Sustainability &amp; CSR</a></li>
            <li><a href="markets.php">Global Markets</a></li>
            <li><a href="about.php">About Sree Dharani Exports</a></li>
            <li><a href="company-profile.php">Capability Overview</a></li>
          </ul>
        </div>

        <div>
          <h3 class="footer-heading">Factory Contact</h3>
          <address class="footer-address">
            <?= e(SITE_ADDRESS) ?><br><br>
            <a href="tel:<?= e(SITE_PHONE_PRIMARY_TEL) ?>"><?= e(SITE_PHONE_PRIMARY) ?></a><br>
            <a href="tel:<?= e(SITE_PHONE_SECONDARY_TEL) ?>"><?= e(SITE_PHONE_SECONDARY) ?></a><br>
            <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
          </address>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Sree Dharani Exports. All rights reserved.</p>
        <p class="footer-bottom-links">
          <span>Designed &amp; Developed By <a href="https://futuremindstudio.com" target="_blank" rel="noopener noreferrer">Future Mind Studio</a></span>
          <span>•</span>
          <a href="tel:+918056506777">8056506777</a>
        </p>
        <p class="footer-bottom-links">
          <a href="contact.php#rfq">Start Inquiry</a>
          <span>•</span>
          <a href="contact.php?type=visit#rfq">Factory Visit</a>
          <span>•</span>
          <a href="sitemap.xml">Sitemap</a>
        </p>
      </div>
    </div>
  </footer>

  <!-- Mobile Sticky Inquiry Bar -->
  <div class="mobile-sticky-cta" aria-label="Quick inquiry actions">
    <a href="tel:<?= e(SITE_PHONE_PRIMARY_TEL) ?>" class="sticky-call">Call Us</a>
    <a href="contact.php#rfq" class="sticky-rfq">Start Inquiry →</a>
  </div>

  <!-- Lightbox Modal -->
  <div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-label="Image preview">
    <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close preview">&times;</button>
    <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous image">&#8249;</button>
    <div class="lightbox-frame">
      <img src="" alt="" id="lightboxImg">
      <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>
    <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next image">&#8250;</button>
  </div>

  <script src="assets/js/vendor/gsap.min.js" defer></script>
  <script src="assets/js/vendor/ScrollTrigger.min.js" defer></script>
  <script src="assets/js/main.js?v=4.0" defer></script>
  <script src="assets/js/motion.js?v=2.8" defer></script>
</body>
</html>
