<?php
declare(strict_types=1);
$regions = get_regions();
?>
<div class="regional-exp reveal" style="margin-top:3rem;">
  <div class="section-head" style="margin-bottom:1.5rem;">
    <span class="eyebrow eyebrow-dark">Regional Buyer Experience</span>
    <h3 class="display-md">Tailored Colour &amp; Capability Profiles</h3>
    <p class="muted" style="max-width:62ch; margin:0;">Regional colour accents adapt selectively without replacing the permanent Sree Dharani Exports brand identity. Non-European regions are marked openly as <em>Open for Export Enquiries</em>.</p>
  </div>

  <div class="regional-grid">
    <?php foreach ($regions as $r): ?>
      <article class="region-card" data-region="<?= e($r['slug']) ?>">
        <div class="region-bar"></div>
        <div class="region-card-body">
          <div class="region-head">
            <h4><?= e($r['name']) ?></h4>
            <span class="region-badge"><?= e($r['status']) ?></span>
          </div>
          <dl class="region-dl">
            <div><dt>Buyer Expectations</dt><dd><?= e($r['expectations']) ?></dd></div>
            <div><dt>Product Specs</dt><dd><?= e($r['specs']) ?></dd></div>
            <div><dt>Quality Assurance</dt><dd><?= e($r['qa']) ?></dd></div>
            <div><dt>Export Docs &amp; Packaging</dt><dd><?= e($r['docs']) ?> <?= e($r['packaging']) ?></dd></div>
          </dl>
          <a href="contact.php?region=<?= e($r['slug']) ?>#rfq" class="region-cta">Regional Enquiry →</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div>
