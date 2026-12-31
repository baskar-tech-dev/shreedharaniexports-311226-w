<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/data.php';

$page_title = 'Capability Overview & Company Profile | Sree Dharani Exports';
$page_desc = 'Printable B2B manufacturing capability overview for Sree Dharani Exports, Tiruppur, India.';
$active_nav = 'about';
$canonical_path = 'company-profile.php';
$departments = get_departments();
$markets = get_markets();
include __DIR__ . '/inc/header.php';
?>

<section class="section-pad bg-white">
  <div class="container">
    <div class="section-head section-head-row">
      <div>
        <span class="eyebrow eyebrow-dark">B2B Capability Overview</span>
        <h1 class="display-lg">Sree Dharani Exports — Company Profile</h1>
        <p class="lead muted" style="margin-top:0.5rem;">Knitted Garment Manufacturer &amp; Exporter • Tiruppur, Tamil Nadu, India</p>
      </div>
      <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
        <button type="button" onclick="window.print()" class="btn btn-blue btn-sm">Print / Save as PDF</button>
        <a href="contact.php#rfq" class="btn btn-orange btn-sm">Start RFQ →</a>
      </div>
    </div>

    <div class="dept-meta-grid" style="margin-bottom:2rem;">
      <div class="dept-meta-box">
        <h4>Contact &amp; Factory Address</h4>
        <p style="margin:0; font-size:0.95rem;">
          <?= e(SITE_ADDRESS) ?><br>
          Phone: <?= e(SITE_PHONE_PRIMARY) ?> / <?= e(SITE_PHONE_SECONDARY) ?><br>
          Email: <?= e(SITE_EMAIL) ?><br>
          Website: https://shreedharaniexports.bizlinkmini.com/
        </p>
      </div>
      <div class="dept-meta-box">
        <h4>Published Manufacturing Snapshot</h4>
        <ul>
          <li>200 modern sewing machines (homepage)</li>
          <li>9 connected production departments</li>
          <li>100–400 GSM circular knitted fabrics</li>
          <li>AQL 2.5 final audit &amp; 100% checking (published)</li>
          <li>4 collections: Men's, Women's, Kids, Children's Wear</li>
        </ul>
      </div>
    </div>

    <h2 class="display-md" style="margin-bottom:1rem;">Nine Manufacturing Departments</h2>
    <div class="people-grid" style="margin-bottom:2rem;">
      <?php foreach ($departments as $d): ?>
        <div class="people-card" style="padding:1.25rem;">
          <span class="people-tag" style="background:var(--ink); color:var(--lime);">Dept <?= e($d['num']) ?></span>
          <h3 style="font-size:1.1rem;"><?= e($d['name']) ?></h3>
          <p style="font-size:0.86rem;"><?= e($d['summary']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <h2 class="display-md" style="margin-bottom:0.75rem;">Listed Export Markets</h2>
    <div class="chip-cloud" style="margin-bottom:2rem;">
      <?php foreach ($markets as $m): ?>
        <span class="garment-chip"><?= e($m['name']) ?></span>
      <?php endforeach; ?>
    </div>

    <div class="timeline-alert">
      <strong>Document Note:</strong> Official signed PDF brochure, audited capacity numbers, and active certification certificates are available directly from Sree Dharani Exports management upon inquiry.
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
