<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/data.php';

$page_title = 'Manufacturing Infrastructure | 9 Departments | Sree Dharani Exports Tiruppur';
$page_desc = 'Explore all nine Sree Dharani Exports manufacturing departments: Knitting, Softflow Dyeing, Compacting, Printing, Embroidery, Cutting, Sewing, Checking, and Ironing & Packing.';
$active_nav = 'infrastructure';
$canonical_path = 'infrastructure.php';
$departments = get_departments();
include __DIR__ . '/inc/header.php';
?>

<section class="page-hero bg-ink">
  <div class="container page-hero-grid">
    <div class="reveal">
      <div class="breadcrumb" style="color:rgba(255,255,255,0.75);"><a href="index.php">Home</a> <span>/</span> <span>Infrastructure</span></div>
      <span class="eyebrow">9 Connected Departments</span>
      <h1 class="display-xl" style="color:var(--white); margin-bottom:1rem;">A Complete Manufacturing Ecosystem.</h1>
      <p class="lead" style="color:rgba(255,255,255,0.86);">From circular knitted fabric production (100–400 GSM) to automated ironing and export packing — inspect the genuine departments published by Sree Dharani Exports.</p>
    </div>
    <div class="page-hero-media reveal">
      <img src="assets/images/banner/home-ban3.jpg" alt="Sewing floor precision at Sree Dharani Exports">
    </div>
  </div>
</section>

<section class="section-pad-sm bg-lime" style="border-bottom:1px solid var(--line);">
  <div class="container" style="display:flex; flex-wrap:wrap; gap:0.55rem; align-items:center;">
    <span style="font-family:var(--font-display); font-weight:700; font-size:0.82rem; text-transform:uppercase; margin-right:0.5rem;">Jump to:</span>
    <?php foreach ($departments as $d): ?>
      <a href="#dept-<?= e($d['slug']) ?>" class="garment-chip" style="font-size:0.78rem;"><?= e($d['num']) ?> <?= e($d['name']) ?></a>
    <?php endforeach; ?>
  </div>
</section>

<section class="section-pad bg-cool">
  <div class="container">
    <?php foreach ($departments as $i => $d): ?>
      <article id="dept-<?= e($d['slug']) ?>" class="dept-detail-row accent-<?= e($d['accent']) ?> <?= $i % 2 === 1 ? 'is-reverse' : '' ?> reveal">
        <div class="dept-detail-media">
          <img src="<?= e($d['image']) ?>" alt="<?= e($d['name']) ?> department at Sree Dharani Exports" loading="lazy">
        </div>
        <div>
          <span class="eyebrow eyebrow-dark">Department <?= e($d['num']) ?> • <?= e($d['short']) ?></span>
          <h2 class="display-md" style="margin-bottom:0.75rem;"><?= e($d['name']) ?></h2>
          <p class="muted" style="margin-top:0; font-size:1.02rem;"><?= e($d['summary']) ?></p>

          <div class="dept-meta-grid">
            <div class="dept-meta-box">
              <h4>Published Machinery</h4>
              <ul>
                <?php foreach ($d['machines'] as $m): ?><li><?= e($m) ?></li><?php endforeach; ?>
              </ul>
            </div>
            <div class="dept-meta-box">
              <h4>Department Capabilities</h4>
              <ul>
                <?php foreach ($d['highlights'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>

          <p class="verify-note"><?= e($d['note']) ?></p>
          <a href="contact.php?dept=<?= e($d['slug']) ?>#rfq" class="btn btn-orange btn-sm">Inquire About <?= e($d['name']) ?> →</a>
        </div>
      </article>

      <?php if ($d['slug'] === 'compacting'): ?>
        <div class="dept-detail-row accent-lime reveal" style="display:block; background:var(--white);">
          <span class="eyebrow">Interactive Comparison</span>
          <h3 class="display-md">Why Compacting Matters Before Cutting</h3>
          <p class="muted" style="max-width:65ch; margin:0.5rem 0 0;">Drag the slider to compare pre-compacting dyed fabric against finished compacted fabric ready for precision Auto CAD cutting.</p>
          <div class="compare-box">
            <div class="compare-side compare-before">
              <img src="assets/images/dyeing.jpg" alt="Pre-compacting wet-processed knit fabric at Sree Dharani Exports">
              <span class="compare-label compare-label-right"><strong>Before Compacting</strong><small>Higher Tension &amp; Shrinkage Risk</small></span>
            </div>
            <div class="compare-side compare-after" id="compareAfter">
              <img src="assets/images/compacting.jpg" alt="Controlled compacted fabric finishing at Sree Dharani Exports">
              <span class="compare-label compare-label-left"><strong>After Compacting</strong><small>Stabilized Dimensions &amp; Smooth Finish</small></span>
            </div>
            <div class="compare-handle" id="compareHandle"><span class="compare-knob" aria-hidden="true">⇆</span></div>
            <input type="range" min="10" max="90" value="50" id="compareRange" class="compare-range" aria-label="Compare before and after compacting">
          </div>
          <p class="verify-note" style="margin-bottom:0; border-top:0; padding-top:0.75rem;">Uses genuine Sree Dharani Exports Softflow Dyeing (`dyeing.jpg`) and Compacting (`compacting.jpg`) department photographs to illustrate the stage transition. Side-by-side macro fabric swatch photos can be added when supplied.</p>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
