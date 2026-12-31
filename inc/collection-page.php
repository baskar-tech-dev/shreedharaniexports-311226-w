<?php
declare(strict_types=1);
/** @var string $collection_key */
require_once __DIR__ . '/data.php';

$all_collections = get_collections();
$col = $all_collections[$collection_key];
$page_title = "{$col['title']} Manufacturing | Sree Dharani Exports Tiruppur";
$page_desc = "{$col['title']} knitted garment manufacturing by Sree Dharani Exports in Tiruppur, India. {$col['tagline']}";
$active_nav = 'products';
$canonical_path = $col['page'];
$bg_class = 'bg-' . $col['accent'];

include __DIR__ . '/header.php';
?>

<section class="page-hero <?= e($bg_class) ?>">
  <div class="container page-hero-grid">
    <div class="reveal">
      <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <a href="products.php">Collections</a> <span>/</span> <span><?= e($col['title']) ?></span></div>
      <span class="eyebrow eyebrow-dark"><?= e($col['eyebrow']) ?> • 12 Genuine Photos</span>
      <h1 class="display-xl" style="margin-bottom:1rem;"><?= e($col['title']) ?></h1>
      <p class="lead" style="opacity:0.94; margin-bottom:1.5rem;"><?= e($col['description']) ?></p>
      <div class="hero-actions" style="margin-bottom:0;">
        <a href="contact.php?category=<?= e($col['slug']) ?>#rfq" class="btn btn-lime">Inquire About <?= e($col['title']) ?></a>
        <a href="infrastructure.php" class="btn btn-outline-white">View Production Floor</a>
      </div>
    </div>
    <div class="page-hero-media reveal">
      <img src="<?= e($col['banner']) ?>" alt="<?= e($col['title']) ?> collection by Sree Dharani Exports">
    </div>
  </div>
</section>

<section class="section-pad-sm bg-cool" style="border-bottom:1px solid var(--line);">
  <div class="container">
    <div class="section-head" style="margin-bottom:1rem;">
      <span class="eyebrow eyebrow-dark">Published Garment Types</span>
      <h2 class="display-md">Available <?= e($col['title']) ?> Categories</h2>
    </div>
    <div class="chip-cloud">
      <?php foreach ($col['garments'] as $g): ?>
        <span class="garment-chip"><?= e($g) ?></span>
      <?php endforeach; ?>
    </div>
    <p class="muted" style="font-size:0.86rem; margin-top:1rem;">Fabric compositions, GSM targets, prints, embroidery, and custom trims are developed per buyer tech pack upon inquiry. No unverified MOQ or lead times are published.</p>
  </div>
</section>

<section class="section-pad lookbook-section">
  <div class="container">
    <div class="lookbook-head reveal">
      <div>
        <span class="eyebrow">Collection Lookbook</span>
        <h2 class="display-lg"><?= e($col['title']) ?> Showcase</h2>
      </div>
      <div class="lookbook-controls">
        <span class="lookbook-count"><?= count($col['images']) ?> Styles</span>
        <div class="lookbook-toggle" role="group" aria-label="Gallery layout">
          <button type="button" class="lt-btn is-active" data-lookbook-view="editorial" aria-pressed="true">Editorial</button>
          <button type="button" class="lt-btn" data-lookbook-view="grid" aria-pressed="false">Index Grid</button>
        </div>
      </div>
    </div>

    <div class="lookbook-grid is-editorial accent-<?= e($col['accent']) ?>" id="lookbookGrid">
      <?php foreach ($col['images'] as $idx => $img):
        $num = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
        $caption = "{$col['title']} — Style {$num}";
        $isFeature = ($idx === 0 || $idx === 5);
        $garmentTag = $col['garments'][$idx % count($col['garments'])] ?? $col['title'];
        ?>
        <button type="button" class="lookbook-item <?= $isFeature ? 'is-feature' : '' ?> reveal"
                data-lightbox-src="<?= e($img) ?>"
                data-lightbox-caption="<?= e($caption) ?>"
                aria-label="Inspect <?= e($caption) ?>">
          <div class="lookbook-media">
            <img src="<?= e($img) ?>" alt="<?= e($caption) ?> manufactured by Sree Dharani Exports" loading="<?= $idx < 3 ? 'eager' : 'lazy' ?>">
            <span class="lookbook-num" aria-hidden="true"><?= e($num) ?></span>
            <div class="lookbook-overlay" aria-hidden="true">
              <div class="lo-meta">
                <span class="lo-cat"><?= e($garmentTag) ?></span>
                <span class="lo-name">Style <?= e($num) ?></span>
              </div>
              <span class="lo-action">Inspect ↗</span>
            </div>
          </div>
          <div class="lookbook-caption">
            <span class="lc-num"><?= e($num) ?></span>
            <span class="lc-title"><?= e($garmentTag) ?></span>
            <span class="lc-plus" aria-hidden="true">↗</span>
          </div>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section-pad-sm bg-cool">
  <div class="container">
    <div class="section-head" style="margin-bottom:1.25rem;">
      <span class="eyebrow eyebrow-dark">Explore Other Collections</span>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:0.75rem;">
      <?php foreach ($all_collections as $k => $other): if ($k === $collection_key) continue; ?>
        <a href="<?= e($other['page']) ?>" class="btn btn-outline-ink btn-sm"><?= e($other['title']) ?> →</a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="conversion-band">
  <div class="container conversion-grid">
    <div class="reveal">
      <h2 class="display-lg" style="margin-bottom:1rem;">Develop Your <?= e($col['title']) ?> Line With Us.</h2>
      <p class="lead" style="color:rgba(255,255,255,0.92); margin-bottom:1.5rem;">Upload your tech pack or reference images directly in our multi-step RFQ form.</p>
      <a href="contact.php?category=<?= e($col['slug']) ?>#rfq" class="btn btn-lime">Start Product Development Inquiry →</a>
    </div>
    <div class="conversion-img reveal">
      <img src="<?= e($col['cover']) ?>" alt="<?= e($col['title']) ?>">
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
