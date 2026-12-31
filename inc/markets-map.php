<?php
declare(strict_types=1);
/** @var array $markets */
?>
<div class="markets-layout reveal">
  <div class="map-board">
    <div id="realExportMap" class="real-map-canvas" role="img" aria-label="Geographically accurate interactive map connecting Tiruppur, India to eight European export markets"></div>
    <div class="map-legend">
      <span><i class="lg-dot lg-origin"></i>Tiruppur, India (Origin)</span>
      <span><i class="lg-dot lg-market"></i>Listed Markets</span>
      <span><i class="lg-dot lg-active"></i>Selected Market</span>
    </div>
  </div>

  <div class="market-detail-panel">
    <img id="marketFlag" class="market-flag-lg" src="<?= e($markets[0]['flag']) ?>" alt="<?= e($markets[0]['name']) ?> map flag">
    <span class="eyebrow eyebrow-dark" id="marketRegion"><?= e($markets[0]['region']) ?></span>
    <h3 class="display-md" id="marketName"><?= e($markets[0]['name']) ?></h3>
    <p id="marketNote" class="muted" style="margin-top:0.5rem;"><?= e($markets[0]['note']) ?></p>

    <div class="market-pills">
      <?php foreach ($markets as $i => $m): ?>
        <button type="button" class="market-pill <?= $i === 0 ? 'is-active' : '' ?>" data-market-code="<?= e($m['code']) ?>">
          <img src="<?= e($m['flag']) ?>" alt="">
          <span><?= e($m['name']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<script type="application/json" id="marketsData"><?= json_encode($markets, JSON_UNESCAPED_SLASHES) ?></script>
<script src="assets/js/vendor/d3.min.js" defer></script>
<script src="assets/js/vendor/topojson-client.min.js" defer></script>
<script src="assets/js/markets-map.js?v=1.0" defer></script>
