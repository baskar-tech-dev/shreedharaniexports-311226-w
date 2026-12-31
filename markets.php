<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/data.php';

$page_title = 'Global Export Markets | Sree Dharani Exports Tiruppur, India';
$page_desc = 'Explore the eight European export markets listed by Sree Dharani Exports: France, Netherlands, Spain, Germany, Italy, United Kingdom, Denmark, and Poland.';
$active_nav = 'markets';
$canonical_path = 'markets.php';
$markets = get_markets();
include __DIR__ . '/inc/header.php';
?>

<section class="page-hero bg-blue">
  <div class="container page-hero-grid">
    <div class="reveal">
      <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Global Markets</span></div>
      <span class="eyebrow">8 Listed European Markets</span>
      <h1 class="display-xl" style="margin-bottom:1rem;">Connecting Tiruppur Manufacturing to Global Fashion.</h1>
      <p class="lead" style="color:rgba(255,255,255,0.9);">Explore the international destinations published on the legacy Sree Dharani Exports website. No unnamed customer endorsements or unverified active contracts are implied.</p>
    </div>
    <div class="page-hero-media reveal">
      <img src="assets/images/banner/mark-ban.jpg" alt="Global export markets served from Tiruppur">
    </div>
  </div>
</section>

<section class="section-pad bg-white">
  <div class="container">
    <?php include __DIR__ . '/inc/markets-map.php'; ?>
    <?php include __DIR__ . '/inc/regional-experience.php'; ?>
  </div>
</section>

<section class="section-pad bg-cool">
  <div class="container">
    <div class="qa-grid">
      <?php foreach ($markets as $m): ?>
        <div class="people-card reveal" style="text-align:center;">
          <img src="<?= e($m['flag']) ?>" alt="<?= e($m['name']) ?> map flag" style="width:96px; height:68px; object-fit:contain; margin:0 auto 0.9rem;">
          <h3><?= e($m['name']) ?></h3>
          <p><?= e($m['region']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
