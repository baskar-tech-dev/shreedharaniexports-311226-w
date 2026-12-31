<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/data.php';

$page_title = 'About Sree Dharani Exports | Knitted Garment Manufacturer in Tiruppur, India';
$page_desc = 'Learn about Sree Dharani Exports, our Tiruppur garment manufacturing unit, vision, mission, core values, and manufacturing philosophy.';
$active_nav = 'about';
$canonical_path = 'about.php';
include __DIR__ . '/inc/header.php';
?>

<section class="page-hero bg-blue">
  <div class="container page-hero-grid">
    <div class="reveal">
      <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>About Sree Dharani Exports</span></div>
      <span class="eyebrow">Tiruppur, Tamil Nadu, India</span>
      <h1 class="display-xl" style="margin-bottom:1rem;">Built on Craft. Driven by Consistency.</h1>
      <p class="lead" style="color:rgba(255,255,255,0.9);">Sree Dharani Exports is a knitted garment manufacturer and exporter focused on quality, ethical production, and dependable delivery for international fashion requirements.</p>
    </div>
    <div class="page-hero-media reveal">
      <img src="assets/images/about1.jpg" alt="Sree Dharani Exports manufacturing team">
    </div>
  </div>
</section>

<section class="section-pad bg-white">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow eyebrow-orange">Company History &amp; Timeline Note</span>
      <h2 class="display-lg">Transparent Brand History.</h2>
    </div>

    <div class="timeline-alert reveal" style="margin-bottom:2rem; border-left-width:6px;">
      <strong>Client Clarification Pending:</strong> The legacy Sree Dharani Exports website publishes three different history statements across its pages. Rather than inventing a merged timeline, all three published statements are documented separately below until confirmed by Sree Dharani Exports management:
      <ul style="margin:0.75rem 0 0; padding-left:1.2rem; display:grid; gap:0.4rem;">
        <li><strong>Legacy Homepage:</strong> States Sree Dharani Exports was <em>"Established in 2009"</em>.</li>
        <li><strong>Legacy Homepage Factory Note:</strong> States <em>"we established our own factory in 2002, beginning operations with 30 sewing machines"</em> and now operates <strong>200 modern sewing machines</strong>.</li>
        <li><strong>Legacy About Page:</strong> References <em>"over three decades"</em> of garment industry experience.</li>
      </ul>
    </div>

    <div class="people-grid">
      <div class="people-card accent-blue reveal">
        <span class="people-tag">Vision</span>
        <h3>Globally Preferred Partner</h3>
        <p>To be the globally preferred manufacturing partner for fashion brands, recognized for quality, innovation, and social responsibility.</p>
      </div>
      <div class="people-card accent-orange reveal">
        <span class="people-tag">Mission</span>
        <h3>Ethical Excellence</h3>
        <p>To provide dependable garment manufacturing solutions while maintaining a sustainable, transparent, and ethical production environment.</p>
      </div>
      <div class="people-card accent-lime reveal">
        <span class="people-tag">Core Values</span>
        <h3>Integrity First</h3>
        <p>Integrity in every deal, quality without compromise, sustainable practices, and continuous innovation in garment construction.</p>
      </div>
    </div>
  </div>
</section>

<section class="section-pad bg-cool">
  <div class="container">
    <div class="dept-detail-row accent-blue reveal">
      <div class="dept-detail-media"><img src="assets/images/about2.jpg" alt="Sree Dharani Exports Vision"></div>
      <div>
        <span class="eyebrow eyebrow-dark">Factory Foundation</span>
        <h2 class="display-md" style="margin-bottom:0.75rem;">From 30 Machines to a 200-Machine Production Floor</h2>
        <p class="muted">As published on the legacy Sree Dharani Exports homepage, operations grew from an initial 30-machine setup to a modern garment unit equipped with 200 sewing machines across 9 connected manufacturing departments.</p>
        <div class="hero-actions" style="margin-top:1.25rem; margin-bottom:0;">
          <a href="infrastructure.php" class="btn btn-blue btn-sm">Explore Infrastructure</a>
          <a href="contact.php?type=visit#rfq" class="btn btn-outline-ink btn-sm">Schedule a Factory Visit</a>
        </div>
      </div>
    </div>

    <div class="dept-detail-row is-reverse accent-pink reveal">
      <div class="dept-detail-media"><img src="assets/images/about3.jpg" alt="Sree Dharani Exports Mission"></div>
      <div>
        <span class="eyebrow eyebrow-orange">People &amp; Leadership</span>
        <h2 class="display-md" style="margin-bottom:0.75rem;">Experienced Teams Behind Every Order</h2>
        <p class="muted">Leadership, merchandising, technical CAD, quality assurance, and floor supervision teams coordinate every stage from product inquiry through shipment. Verified leadership portraits and biographies will be added once supplied and approved by Sree Dharani Exports.</p>
        <a href="company-profile.php" class="btn btn-ink btn-sm" style="margin-top:1rem;">View Printable Capability Overview →</a>
      </div>
    </div>
  </div>
</section>

<section class="conversion-band">
  <div class="container conversion-grid">
    <div class="reveal">
      <h2 class="display-lg" style="margin-bottom:1rem;">Visit Our Tiruppur Facility.</h2>
      <p class="lead" style="color:rgba(255,255,255,0.92); margin-bottom:1.5rem;"><?= e(SITE_ADDRESS) ?></p>
      <a href="contact.php?type=visit#rfq" class="btn btn-lime">Request a Factory Visit →</a>
    </div>
    <div class="conversion-img reveal">
      <img src="assets/images/banner/home-ban1.jpg" alt="Sree Dharani Exports Tiruppur factory exterior">
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
