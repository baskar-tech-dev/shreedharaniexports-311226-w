<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/data.php';

$page_title = 'Sustainability & CSR | People. Planet. Progress. | Sree Dharani Exports';
$page_desc = 'Explore Sree Dharani Exports sustainability and CSR commitments across employee welfare, ZLD water recycling, renewable energy, and community initiatives in Tiruppur.';
$active_nav = 'csr';
$canonical_path = 'csr.php';
include __DIR__ . '/inc/header.php';
?>

<section class="page-hero bg-lime">
  <div class="container page-hero-grid">
    <div class="reveal">
      <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Sustainability &amp; CSR</span></div>
      <span class="eyebrow eyebrow-dark">Triple Bottom Line</span>
      <h1 class="display-xl" style="margin-bottom:1rem;">People. Planet. Progress.</h1>
      <p class="lead" style="color:var(--ink-soft);">Responsible manufacturing is central to how Sree Dharani Exports grows alongside its workforce, environment, and Tiruppur community.</p>
    </div>
    <div class="page-hero-media reveal">
      <img src="assets/images/RENEWBLE-ENERGY.jpg" alt="Renewable energy initiative at Sree Dharani Exports">
    </div>
  </div>
</section>

<section class="section-pad bg-white">
  <div class="container">
    <div class="timeline-alert reveal" style="margin-bottom:2.5rem;">
      <strong>CSR Verification Notice:</strong> Legacy figures including <em>80% Green Energy</em>, <em>5,000+ Trees Planted</em>, <em>1,500+ Employees</em>, <em>98% water recycling in dyeing</em>, and <em>70%+ female workforce</em> are reproduced transparently as published claims pending updated client audit confirmation.
    </div>

    <div class="dept-detail-row accent-blue reveal">
      <div class="dept-detail-media"><img src="assets/images/LIQUID---ZLD.jpg" alt="Zero Liquid Discharge plant"></div>
      <div>
        <span class="eyebrow">Planet • Water</span>
        <h2 class="display-md" style="margin-bottom:0.75rem;">Zero Liquid Discharge (ZLD)</h2>
        <p class="muted">As published on the legacy CSR page, our effluent treatment approach combines biological treatment, reverse osmosis (RO) recovery, and salt recovery/reuse — claiming up to 98% water recycling in dyeing.</p>
      </div>
    </div>

    <div class="dept-detail-row is-reverse accent-lime reveal">
      <div class="dept-detail-media"><img src="assets/images/RENEWBLE-ENERGY.jpg" alt="Solar and wind renewable energy"></div>
      <div>
        <span class="eyebrow eyebrow-dark">Planet • Energy</span>
        <h2 class="display-md" style="margin-bottom:0.75rem;">Windmill &amp; Solar Power</h2>
        <p class="muted">Renewable power generation initiatives include solar rooftop installations, captive wind energy across Tamil Nadu, and energy-efficient LED lighting across the factory floor.</p>
      </div>
    </div>
  </div>
</section>

<section class="section-pad bg-cool">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow eyebrow-orange">People</span>
      <h2 class="display-lg">Empowering Our Workforce.</h2>
    </div>
    <div class="qa-grid">
      <div class="people-card accent-pink reveal">
        <span class="people-tag">Women's Participation</span>
        <h3>70%+ Female Workforce</h3>
        <p>Published legacy CSR figure highlighting leadership training, financial literacy, and a safe workplace.</p>
      </div>
      <div class="people-card accent-blue reveal">
        <span class="people-tag">Childcare</span>
        <h3>Creche Facilities</h3>
        <p>On-site creche and childcare facilities supporting working mothers.</p>
      </div>
      <div class="people-card accent-orange reveal">
        <span class="people-tag">Nutrition</span>
        <h3>Subsidized Canteen</h3>
        <p>Hygienic, balanced, and subsidized meals provided to employees.</p>
      </div>
      <div class="people-card accent-lime reveal">
        <span class="people-tag">Workplace Health</span>
        <h3>On-Site Medical Clinic</h3>
        <p>Medical clinic access and regular employee health check-ups.</p>
      </div>
    </div>
  </div>
</section>

<section class="section-pad bg-white">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">Community</span>
      <h2 class="display-lg">Giving Back Around Tiruppur.</h2>
    </div>
    <div class="csr-trio">
      <div class="csr-pillar bg-white reveal">
        <div class="csr-pillar-img"><img src="assets/images/CSR-EDUCATIONAL.jpg" alt="Education support"></div>
        <div class="csr-pillar-body">
          <h3>Education Support</h3>
          <p class="muted" style="margin:0;">Supporting education and school supplies for underprivileged children in surrounding villages.</p>
        </div>
      </div>
      <div class="csr-pillar bg-white reveal">
        <div class="csr-pillar-img"><img src="assets/images/CSR-TREE-PLANTAION.jpg" alt="Tree plantation drives"></div>
        <div class="csr-pillar-body">
          <h3>Tree Plantation</h3>
          <p class="muted" style="margin:0;">Regular plantation drives aimed at expanding local green cover in and around Tiruppur.</p>
        </div>
      </div>
      <div class="csr-pillar bg-white reveal">
        <div class="csr-pillar-img"><img src="assets/images/CSR-MEDICAL.jpg" alt="Free medical camps"></div>
        <div class="csr-pillar-body">
          <h3>Medical Camps</h3>
          <p class="muted" style="margin:0;">Free eye and general health camps supporting rural communities near the factory.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
