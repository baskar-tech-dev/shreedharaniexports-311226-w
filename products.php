<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/data.php';

$page_title = 'Product Collections | Sree Dharani Exports Tiruppur';
$page_desc = 'Explore four knitted garment collections from Sree Dharani Exports: Men\'s Wear, Women\'s Wear, Kids Wear, and Children\'s Wear.';
$active_nav = 'products';
$canonical_path = 'products.php';
$collections = get_collections();
include __DIR__ . '/inc/header.php';
?>

<section class="page-hero bg-pink">
  <div class="container page-hero-grid">
    <div class="reveal">
      <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Product Collections</span></div>
      <span class="eyebrow eyebrow-dark">48 Genuine Photographs</span>
      <h1 class="display-xl" style="margin-bottom:1rem;">Four Collections. Endless Knit Possibilities.</h1>
      <p class="lead" style="opacity:0.95;">Each apparel division features its own editorial gallery, published garment categories, and direct product development inquiry.</p>
    </div>
    <div class="page-hero-media reveal">
      <img src="assets/images/banner/home-ban2.jpg" alt="Sree Dharani Exports garment showroom">
    </div>
  </div>
</section>

<section class="section-pad bg-white">
  <div class="container">
    <div class="collection-grid">
      <?php foreach ($collections as $col): ?>
        <a href="<?= e($col['page']) ?>" class="collection-card accent-<?= e($col['accent']) ?> reveal">
          <div class="collection-card-media">
            <img src="<?= e($col['cover']) ?>" alt="<?= e($col['title']) ?>" loading="lazy">
          </div>
          <div class="collection-card-body">
            <span class="collection-eyebrow"><?= e($col['eyebrow']) ?> • 12 Photos</span>
            <h2 class="collection-title"><?= e($col['title']) ?></h2>
            <p class="collection-desc"><?= e($col['tagline']) ?></p>
            <span class="collection-cta">Explore Collection →</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
