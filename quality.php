<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/data.php';

$page_title = 'Quality Assurance & Lab Validation | Sree Dharani Exports Tiruppur';
$page_desc = 'Four-stage quality control process, AQL 2.5 final audit, 100% garment checking, and physical/chemical testing overview at Sree Dharani Exports.';
$active_nav = 'quality';
$canonical_path = 'quality.php';
$stages = get_quality_stages();
$certs = get_certifications();
include __DIR__ . '/inc/header.php';
?>

<section class="page-hero bg-violet">
  <div class="container page-hero-grid">
    <div class="reveal">
      <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Quality Assurance</span></div>
      <span class="eyebrow">4-Stage Quality System</span>
      <h1 class="display-xl" style="margin-bottom:1rem;">Quality Is Not the Final Step. It's Built Into Every Step.</h1>
      <p class="lead" style="color:rgba(255,255,255,0.9);">From raw yarn and fabric inspection to AQL 2.5 final audit before packing, quality checkpoints run throughout the Sree Dharani Exports production flow.</p>
    </div>
    <div class="page-hero-media reveal">
      <img src="assets/images/quali1.jpg" alt="Quality inspection at Sree Dharani Exports">
    </div>
  </div>
</section>

<section class="section-pad bg-white">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow eyebrow-dark">Published Quality Pillars</span>
      <h2 class="display-lg">Four Connected Stages.</h2>
      <p class="lead muted">Legacy external placeholder images from the old site have been removed and replaced with genuine Sree Dharani Exports floor photography. Dedicated lab equipment photography is scheduled for addition.</p>
    </div>

    <div class="qa-grid">
      <?php foreach ($stages as $q): ?>
        <div class="qa-card accent-<?= e($q['accent']) ?> reveal">
          <div class="qa-card-img">
            <img src="<?= e($q['image']) ?>" alt="<?= e($q['title']) ?>" loading="lazy">
            <span class="qa-step-pill">Stage <?= e($q['step']) ?></span>
          </div>
          <div class="qa-card-body">
            <h3><?= e($q['title']) ?></h3>
            <p><?= e($q['summary']) ?></p>
            <div class="qa-tags">
              <?php foreach ($q['tests'] as $t): ?><span class="qa-tag"><?= e($t) ?></span><?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="timeline-alert reveal" style="margin-top:2rem;">
      <strong>Laboratory Verification Note:</strong> The legacy website references an <em>"in-house physical &amp; chemical lab"</em>. Individual tests listed (GSM, shrinkage, color fastness, spirality, dimensional stability, print durability, chemical safety) should be confirmed by Sree Dharani Exports QA management regarding which tests are performed in-house vs. via accredited third-party labs.
    </div>
  </div>
</section>

<section class="section-pad bg-cool">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow eyebrow-orange">Certification Documentation</span>
      <h2 class="display-lg">Compliance &amp; Standards Overview</h2>
      <p class="lead muted">Certificate numbers, issuing bodies, facility scope, validity dates, and downloadable PDFs will be linked here once supplied by the client.</p>
    </div>

    <div class="cert-grid">
      <?php foreach ($certs as $c): ?>
        <div class="cert-card reveal">
          <img src="<?= e($c['logo']) ?>" alt="<?= e($c['name']) ?> logo" loading="lazy">
          <h3><?= e($c['name']) ?></h3>
          <p style="font-size:0.78rem; color:var(--muted); margin:0;"><?= e($c['scope']) ?></p>
          <span class="cert-status"><?= e($c['status']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
