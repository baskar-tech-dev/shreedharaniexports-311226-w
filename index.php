<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/data.php';

$page_title = 'Sree Dharani Exports | Engineered for Fashion. Built for the World.';
$page_desc = 'Sree Dharani Exports is a knitted garment manufacturer and exporter in Tiruppur, Tamil Nadu, India. Explore 9 manufacturing departments, 4 product collections, quality systems, CSR initiatives, and global markets.';
$active_nav = 'home';
$canonical_path = '';

$departments = get_departments();
$collections = get_collections();
$qualityStages = get_quality_stages();
$certs = get_certifications();
$markets = get_markets();

$capabilities = [
    [
        'key' => 'knitting',
        'tab' => 'Fabric & Knitting',
        'badge' => 'Department 01',
        'title' => 'Circular Knitted Fabrics (100–400 GSM)',
        'desc' => 'Foundation-level fabric production using Reiter (Rieter) and Mayer & Cie circular knitting machines for dependable garment construction.',
        'image' => 'assets/images/knitting.jpg',
        'points' => ['100–400 GSM fabric weight range (published)', 'Reiter & Mayer & Cie machinery', 'Cotton, polyester, viscose & blend compatibility downstream'],
    ],
    [
        'key' => 'dyeing',
        'tab' => 'Dyeing & Compacting',
        'badge' => 'Departments 02–03',
        'title' => 'Softflow Dyeing, HTHP & Shrinkage Control',
        'desc' => 'Controlled wet processing paired with compacting to stabilize knit dimensions and handfeel before cutting.',
        'image' => 'assets/images/dyeing.jpg',
        'points' => ['Softflow & HTHP dyeing machines', 'Azo-free dyes & chemicals referenced to OEKO-TEX', 'Compacting for dimensional stability & reduced shrinkage'],
    ],
    [
        'key' => 'printing',
        'tab' => 'Printing',
        'badge' => 'Department 04',
        'title' => 'Rotary & Placement Printing',
        'desc' => 'All-over prints on Stormac rotary equipment and crisp placement graphics on Hebbecker & MHM machines.',
        'image' => 'assets/images/printing.jpg',
        'points' => ['Reactive, pigment & discharge techniques', 'Plastisol, non-PVC, flock & glitter finishes', 'All-over & placement print capability'],
    ],
    [
        'key' => 'embroidery',
        'tab' => 'Embroidery',
        'badge' => 'Department 05',
        'title' => 'Barudan Multi-Head & Hand Craft',
        'desc' => 'Japanese Barudan computerized embroidery plus decorative hand embellishments for fashion-forward knitwear.',
        'image' => 'assets/images/embroidery.jpg',
        'points' => ['Chain, loop stitch & chenille embroidery', 'Up to 8–9 colors (published)', 'Sequins, beads, stone fixing, rhinestones & heat transfer'],
    ],
    [
        'key' => 'garmenting',
        'tab' => 'Cutting & Sewing',
        'badge' => 'Departments 06–07',
        'title' => 'Auto CAD Cutting & 200 Sewing Machines',
        'desc' => 'Precision cutting backed by Auto CAD and band-knife machines feeding our 200-machine modern garment sewing unit.',
        'image' => 'assets/images/stitching.jpg',
        'points' => ['Fully automatic cutting machine with Auto CAD', 'Band-knife precision for babywear & kidswear', '200 modern sewing machines (homepage published)'],
    ],
    [
        'key' => 'finishing',
        'tab' => 'Labels & Finishing',
        'badge' => 'Departments 08–09',
        'title' => 'Checking, Automated Ironing & Export Packing',
        'desc' => 'Piece-by-piece checking, automated ironing lines, and export packing sourced from certified suppliers.',
        'image' => 'assets/images/packing.jpg',
        'points' => ['100% garment checking before packing (published)', 'Automated ironing lines as final visual check', 'OEKO-TEX certified labels & tags from certified suppliers (claimed)'],
    ],
];

$journey = [
    ['01', 'Product Development', 'Share tech packs, fabric targets, and silhouettes to align on garment construction and sampling.', 'assets/images/banner/home-ban2.jpg'],
    ['02', 'Fabric & Knitting', 'Circular knitted fabrics from 100–400 GSM using Reiter and Mayer & Cie machines.', 'assets/images/knitting.jpg'],
    ['03', 'Dyeing & Compacting', 'Softflow & HTHP dyeing with controlled compacting for dimensional stability.', 'assets/images/dyeing.jpg'],
    ['04', 'Printing & Embroidery', 'Stormac rotary, Hebbecker & MHM printing plus Barudan multi-head & hand embroidery.', 'assets/images/printing.jpg'],
    ['05', 'Cutting', 'Auto CAD automatic cutting and band-knife cutting for babywear & kidswear.', 'assets/images/cutting.jpg'],
    ['06', 'Sewing', 'Garment assembly across our 200-machine modern sewing floor.', 'assets/images/stitching.jpg'],
    ['07', 'Quality Inspection', 'In-line checks, lab validation, 100% checking, and AQL 2.5 final audit.', 'assets/images/checking.jpg'],
    ['08', 'Ironing & Finishing', 'Automated ironing lines acting as a final presentation checkpoint.', 'assets/images/ironing.jpg'],
    ['09', 'Packing & Dispatch', 'Export-ready packing with labels and tags from certified suppliers.', 'assets/images/packing.jpg'],
];

include __DIR__ . '/inc/header.php';
?>

<!-- SECTION 01: SIGNATURE EDITORIAL SPLIT SHOWCASE HERO -->
<section class="atelier-hero" id="mfgHero" aria-label="Sree Dharani Exports Hero">
  <div class="container atelier-grid">
    <!-- Left Column: Crisp Editorial Copy, CTAs & Aligned Metrics -->
    <div class="atelier-copy">
      <p class="atelier-kicker">
        <span class="atelier-kicker-dot" aria-hidden="true"></span>
        TIRUPPUR, INDIA &nbsp;&middot;&nbsp; KNITTED GARMENT MANUFACTURER &amp; EXPORTER
      </p>

      <h1 class="atelier-title">
        <span class="hw-line"><span class="hw-inner">Your Manufacturing Partner in India.</span></span>
        <span class="hw-line"><span class="hw-inner atelier-accent">Your Confidence in Every Shipment.</span></span>
      </h1>

      <p class="atelier-subhead">From Fabric Development to Export-Ready Garments.</p>

      <p class="atelier-lead">Partner with an integrated knitted garment manufacturing facility in Tiruppur, India. Across 9 in-house departments, we connect fabric development, sampling, production and quality inspection into one coordinated manufacturing ecosystem &mdash; helping international fashion brands source with confidence and manufacture with consistency.</p>

      <div class="atelier-cta-row">
        <a href="contact.php#rfq" class="btn atelier-btn-primary">
          Request a Manufacturing Quotation
          <span class="btn-arrow" aria-hidden="true">→</span>
        </a>
        <a href="infrastructure.php" class="btn atelier-btn-secondary">Explore Our 9 Departments</a>
      </div>

      <ul class="atelier-trust-grid" aria-label="Trust highlights">
        <li>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <span>9 In-House Manufacturing Departments</span>
        </li>
        <li>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <span>Integrated Production Capabilities</span>
        </li>
        <li>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <span>AQL 2.5 Final Inspection</span>
        </li>
        <li>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          <span>Tiruppur, India's Textile Manufacturing Hub</span>
        </li>
      </ul>
    </div>

    <!-- Right Column: Full-Brightness Living Factory Frame + Thumbnail Switcher -->
    <div class="atelier-visual">
      <div class="atelier-frame">
        <div class="atelier-stage" aria-hidden="true">
          <div class="atelier-slide is-active" data-slide="0">
            <img src="assets/images/banner/hero-floor.jpg" alt="Integrated garment sewing floor at Sree Dharani Exports Tiruppur" fetchpriority="high">
          </div>
          <div class="atelier-slide" data-slide="1">
            <img src="assets/images/banner/home-ban2.jpg" alt="Sree Dharani Exports garment sample showroom" loading="eager">
          </div>
          <div class="atelier-slide" data-slide="2">
            <img src="assets/images/banner/home-ban6.jpg" alt="Automated ironing and finishing department" loading="lazy">
          </div>
          <div class="atelier-slide" data-slide="3">
            <img src="assets/images/banner/home-ban1.jpg" alt="Sree Dharani Exports manufacturing facility building in Tiruppur" loading="lazy">
          </div>
        </div>

        <div class="atelier-frame-caption">
          <div>
            <span class="afc-kicker" id="atelierChapterBadge">01 / 04 &bull; Production Floor</span>
            <h2 class="afc-title" id="atelierChapterTitle">Integrated Sewing Floor</h2>
          </div>
          <div class="afc-nav">
            <button type="button" class="afc-arrow" id="atelierPrevBtn" aria-label="Previous highlight">‹</button>
            <button type="button" class="afc-arrow" id="atelierNextBtn" aria-label="Next highlight">›</button>
          </div>
        </div>
      </div>

      <div class="atelier-thumbs" role="tablist" aria-label="Factory chapters">
        <button type="button" class="atelier-chapter-btn is-active" role="tab" aria-selected="true" data-slide-to="0" data-num="01" data-badge="01 / 04 • Production Floor" data-title="Integrated Sewing Floor" data-desc="Full-scale sewing lines running coordinated export garment production in Tiruppur.">
          <span class="ac-label">Production</span>
          <span class="ac-bar"><span></span></span>
        </button>
        <button type="button" class="atelier-chapter-btn" role="tab" aria-selected="false" data-slide-to="1" data-num="02" data-badge="02 / 04 • Design Hub" data-title="Garment Sample Showroom" data-desc="Export-ready Men's, Women's, Kids' and Children's knitwear collections.">
          <span class="ac-label">Showroom</span>
          <span class="ac-bar"><span></span></span>
        </button>
        <button type="button" class="atelier-chapter-btn" role="tab" aria-selected="false" data-slide-to="2" data-num="03" data-badge="03 / 04 • Finishing" data-title="Ironing &amp; Finishing Line" data-desc="Automated steam finishing and 100% piece checking prior to export packing.">
          <span class="ac-label">Finishing</span>
          <span class="ac-bar"><span></span></span>
        </button>
        <button type="button" class="atelier-chapter-btn" role="tab" aria-selected="false" data-slide-to="3" data-num="04" data-badge="04 / 04 • Facility" data-title="Sree Dharani Exports Tiruppur Facility" data-desc="Integrated garment manufacturing campus housing 9 coordinated in-house departments.">
          <span class="ac-label">Facility</span>
          <span class="ac-bar"><span></span></span>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 02: FLOATING SPLIT TRUST PILL BAR -->
<div class="trust-bar-wrap">
  <div class="container">
    <div class="trust-bar-grid">
      <div class="trust-pill">
        <div class="kpi-strip">
          <div class="kpi-item">
            <span class="kpi-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="13" width="18" height="7" rx="2"/><path d="M6 13V7a2 2 0 0 1 2-2h9l2 4v4"/><circle cx="17" cy="10" r="1"/></svg>
            </span>
            <div>
              <div class="kpi-val" data-counter="200">200</div>
              <div class="kpi-lbl">Modern Sewing Machines</div>
            </div>
          </div>

          <div class="kpi-item">
            <span class="kpi-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 12h6M9 16h6"/></svg>
            </span>
            <div>
              <div class="kpi-val" data-counter="9">9</div>
              <div class="kpi-lbl">Production Departments</div>
            </div>
          </div>

          <div class="kpi-item">
            <span class="kpi-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            </span>
            <div>
              <div class="kpi-val">AQL 2.5</div>
              <div class="kpi-lbl">Quality Inspection</div>
            </div>
          </div>

          <div class="kpi-item">
            <span class="kpi-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </span>
            <div>
              <div class="kpi-val">8</div>
              <div class="kpi-lbl">Export Markets Listed</div>
            </div>
          </div>
        </div>
      </div>

      <div class="trust-pill" title="Logos displayed on legacy shreedharaniexports.com — active certificate PDFs pending verification">
        <div class="cert-strip">
          <img src="assets/images/sedex.jpg" alt="SEDEX logo">
          <img src="assets/images/disney.jpg" alt="Disney logo">
          <img src="assets/images/oekotex.jpg" alt="OEKO-TEX logo">
          <img src="assets/images/gots.jpg" alt="GOTS logo">
          <img src="assets/images/bci.jpg" alt="Better Cotton logo">
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SECTION 03: WARM CREAM PRODUCT SHOWCASE -->
<section class="cream-showcase" id="collections">
  <div class="fabric-wave" aria-hidden="true"></div>
  <div class="container">
    <div class="section-head section-head-row reveal">
      <div>
        <span class="eyebrow eyebrow-orange">What We Manufacture</span>
        <h2 class="display-lg">Stylish. Comfortable. <span class="text-blue">Globally Preferred.</span></h2>
      </div>
      <a href="products.php" class="link-circle-cta">
        Explore Our Product Range
        <span class="circle-arrow" aria-hidden="true">→</span>
      </a>
    </div>

    <div class="b2b-accordion" id="divAccordion" role="region" aria-label="Manufacturing divisions">
      <div class="acc-panel is-active" data-acc-panel tabindex="0" role="button" aria-expanded="true">
        <div class="acc-bg"><img src="assets/images/campaign/ivory-men.jpg" alt="" aria-hidden="true" loading="lazy"></div>
        <div class="acc-scrim" aria-hidden="true"></div>

        <div class="acc-collapsed" aria-hidden="true">
          <span class="acc-c-num">01</span>
          <span class="acc-c-title">Men's Wear</span>
          <span class="acc-c-plus">+</span>
        </div>

        <div class="acc-expanded">
          <div class="acc-copy">
            <span class="acc-kicker">Division 01 &bull; 12 Reference Styles</span>
            <h3 class="acc-title">Men's Wear</h3>
            <p class="acc-desc">Polos, crew &amp; V-neck tees, sweatshirts, hoodies, and joggers engineered for repeat-order export consistency.</p>
            <span class="acc-spec">100&ndash;400 GSM Circular Knits</span>
            <a href="mens-wear.php" class="acc-cta">Explore Division <span>&rarr;</span></a>
          </div>
          <div class="acc-photo">
            <img src="assets/images/campaign/ivory-men.jpg" alt="Men's knitted garment division at Sree Dharani Exports" loading="lazy">
          </div>
        </div>
      </div>

      <div class="acc-panel" data-acc-panel tabindex="0" role="button" aria-expanded="false">
        <div class="acc-bg"><img src="assets/images/campaign/ivory-women.jpg" alt="" aria-hidden="true" loading="lazy"></div>
        <div class="acc-scrim" aria-hidden="true"></div>

        <div class="acc-collapsed" aria-hidden="true">
          <span class="acc-c-num">02</span>
          <span class="acc-c-title">Women's Wear</span>
          <span class="acc-c-plus">+</span>
        </div>

        <div class="acc-expanded">
          <div class="acc-copy">
            <span class="acc-kicker">Division 02 &bull; 12 Reference Styles</span>
            <h3 class="acc-title">Women's Wear</h3>
            <p class="acc-desc">Fashion tops, tunics, loungewear, active knits, and soft basics finished with controlled compacting.</p>
            <span class="acc-spec">Softflow Dyed &amp; Compacted</span>
            <a href="womens-wear.php" class="acc-cta">Explore Division <span>&rarr;</span></a>
          </div>
          <div class="acc-photo">
            <img src="assets/images/campaign/ivory-women.jpg" alt="Women's knitted garment division at Sree Dharani Exports" loading="lazy">
          </div>
        </div>
      </div>

      <div class="acc-panel" data-acc-panel tabindex="0" role="button" aria-expanded="false">
        <div class="acc-bg"><img src="assets/images/kids.jpg" alt="" aria-hidden="true" loading="lazy"></div>
        <div class="acc-scrim" aria-hidden="true"></div>

        <div class="acc-collapsed" aria-hidden="true">
          <span class="acc-c-num">03</span>
          <span class="acc-c-title">Kids' Wear</span>
          <span class="acc-c-plus">+</span>
        </div>

        <div class="acc-expanded">
          <div class="acc-copy">
            <span class="acc-kicker">Division 03 &bull; 12 Reference Styles</span>
            <h3 class="acc-title">Kids' Wear</h3>
            <p class="acc-desc">Printed tees, co-ord sets, fleece hoodies, shorts, and pyjamas with azo-free inks and embroidery.</p>
            <span class="acc-spec">Azo-Free Prints &amp; Embroidery</span>
            <a href="kids-wear.php" class="acc-cta">Explore Division <span>&rarr;</span></a>
          </div>
          <div class="acc-photo">
            <img src="assets/images/kids.jpg" alt="Kids' knitted garment division at Sree Dharani Exports" loading="lazy">
          </div>
        </div>
      </div>

      <div class="acc-panel" data-acc-panel tabindex="0" role="button" aria-expanded="false">
        <div class="acc-bg"><img src="assets/images/children.jpg" alt="" aria-hidden="true" loading="lazy"></div>
        <div class="acc-scrim" aria-hidden="true"></div>

        <div class="acc-collapsed" aria-hidden="true">
          <span class="acc-c-num">04</span>
          <span class="acc-c-title">Children's Wear</span>
          <span class="acc-c-plus">+</span>
        </div>

        <div class="acc-expanded">
          <div class="acc-copy">
            <span class="acc-kicker">Division 04 &bull; 12 Reference Styles</span>
            <h3 class="acc-title">Children's Wear</h3>
            <p class="acc-desc">Babywear, infant sets, soft cotton basics, and seasonal knits cut with band-knife precision.</p>
            <span class="acc-spec">Band-Knife Precision Cutting</span>
            <a href="childrens-wear.php" class="acc-cta">Explore Division <span>&rarr;</span></a>
          </div>
          <div class="acc-photo">
            <img src="assets/images/children.jpg" alt="Children's knitted garment division at Sree Dharani Exports" loading="lazy">
          </div>
        </div>
      </div>
    </div>

    <div class="scroll-indicator" aria-hidden="true">
      <span class="mouse-icon"></span>
      <span>Scroll Down</span>
    </div>
  </div>
</section>

<!-- DUAL-TRACK KINETIC MARQUEE SYSTEM -->
<div class="kinetic-marquee-band" aria-label="Manufacturing and export keywords">
  <div class="km-row km-row-blue">
    <div class="km-track km-left">
      <?php
      $km1 = ['Knitwear', 'Garment Development', 'Manufacturing', 'Quality', 'Global Partnership', 'Exports'];
      for ($r = 0; $r < 4; $r++):
        foreach ($km1 as $term): ?>
          <span class="km-item"><?= e($term) ?> <span class="km-sep">✦</span></span>
        <?php endforeach;
      endfor; ?>
    </div>
  </div>
  <div class="km-row km-row-lime">
    <div class="km-track km-right">
      <?php
      $km2 = ['Circular Knitting', 'Softflow Dyeing', 'Compacting', 'Printing', 'Embroidery', 'AQL 2.5 Audit'];
      for ($r = 0; $r < 4; $r++):
        foreach ($km2 as $term): ?>
          <span class="km-item"><?= e($term) ?> <span class="km-sep">●</span></span>
        <?php endforeach;
      endfor; ?>
    </div>
  </div>
</div>

<!-- SECTION 06: FULL-WIDTH SHAPE-MORPHING 9-DEPARTMENT SHOWCASE -->
<div class="fw-scroll-track" id="factory-scroll-track">
<section class="fw-factory fw-morph-mode" id="factory-explorer" aria-label="Nine manufacturing departments">
  <div class="fw-inner container">
    <div class="fw-top">
      <span class="eyebrow eyebrow-orange" style="margin:0;"><?= count($departments) ?> Manufacturing Stages</span>
      <a href="infrastructure.php" class="btn btn-outline-ink btn-sm">Full Infrastructure →</a>
    </div>

    <div class="fw-split">
      <div class="fw-content">
        <div class="fw-num-line">
          <span class="fw-active-num" id="expCounter">01 / <?= str_pad((string)count($departments), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="fw-short-tag" id="deptBadge">Department <?= e($departments[0]['num']) ?> — <?= e($departments[0]['short']) ?></span>
        </div>
        <h2 class="fw-dept-title" id="deptTitle"><?= e($departments[0]['name']) ?></h2>
        <p class="fw-dept-summary" id="deptSummary"><?= e($departments[0]['summary']) ?></p>

        <div class="fw-inline-specs">
          <div>
            <span class="fw-spec-label">Machinery</span>
            <ul id="deptMachines" class="fw-spec-list">
              <?php foreach ($departments[0]['machines'] as $m): ?><li><?= e($m) ?></li><?php endforeach; ?>
            </ul>
          </div>
          <div>
            <span class="fw-spec-label">Capabilities</span>
            <ul id="deptHighlights" class="fw-spec-list">
              <?php foreach ($departments[0]['highlights'] as $h): ?><li><?= e($h) ?></li><?php endforeach; ?>
            </ul>
          </div>
        </div>

        <p class="fw-note" id="deptNote"><?= e($departments[0]['note']) ?></p>
        <a id="deptCta" href="contact.php?dept=<?= e($departments[0]['slug']) ?>#rfq" class="btn btn-orange btn-sm">Inquire About This Department →</a>
      </div>

      <div class="fw-photo-stage">
        <div class="fw-shape-frame shape-0" id="deptShapeFrame">
          <img id="deptImg" src="<?= e($departments[0]['image']) ?>" alt="<?= e($departments[0]['name']) ?> department at Sree Dharani Exports">
        </div>
      </div>
    </div>

    <div class="fw-bottom">
      <div class="fw-progress-track">
        <div class="fw-progress-fill" id="expProgressFill"></div>
      </div>
      <div class="fw-bottom-row">
        <div class="fw-tabs" role="tablist" aria-label="Jump to department">
          <?php foreach ($departments as $i => $d): ?>
            <button type="button" class="dept-btn fw-tab <?= $i === 0 ? 'is-active' : '' ?>" data-dept-index="<?= $i ?>">
              <span><?= e($d['num']) ?></span> <?= e($d['name']) ?>
            </button>
          <?php endforeach; ?>
        </div>
        <div class="explorer-nav-btns">
          <button type="button" class="exp-nav-btn fw-arrow" id="expPrevBtn" aria-label="Previous department">←</button>
          <button type="button" class="exp-nav-btn fw-arrow" id="expNextBtn" aria-label="Next department">→</button>
        </div>
      </div>
    </div>
  </div>
  <script type="application/json" id="departmentsData"><?= json_encode($departments, JSON_UNESCAPED_SLASHES) ?></script>
</section>
</div>

<!-- SECTION 07: OUR PEOPLE & EXPERTISE -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="section-head section-head-row reveal">
      <div>
        <span class="eyebrow eyebrow-dark">Human Craftsmanship</span>
        <h2 class="display-lg">Experience Is Our Strongest Resource.</h2>
      </div>
      <p class="lead muted">Sree Dharani Exports operates across specialized teams supporting buyers from inquiry through final shipment. Approved leadership portraits and staff bios will be published once supplied by the client.</p>
    </div>

    <div class="people-grid">
      <div class="people-card accent-blue reveal">
        <span class="people-tag">Leadership &amp; Management</span>
        <h3>Production Oversight</h3>
        <p>Guiding factory operations, capacity planning, and long-term manufacturing standards in Tiruppur.</p>
      </div>
      <div class="people-card accent-orange reveal">
        <span class="people-tag">Merchandising &amp; Technical</span>
        <h3>Buyer Coordination</h3>
        <p>Supporting product development, fabric/trim alignment, CAD patterning, and sampling communication.</p>
      </div>
      <div class="people-card accent-pink reveal">
        <span class="people-tag">Quality &amp; Floor Teams</span>
        <h3>Skilled Workforce</h3>
        <p>Dedicated sewing operators, roaming in-line QCs, and 100% checking teams upholding export quality.</p>
      </div>
    </div>
  </div>
</section>

<!-- MANUFACTURING CAPABILITIES: INTERACTIVE EXPLORER -->
<section class="section-pad bg-cool">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow eyebrow-dark">Interactive Explorer</span>
      <h2 class="display-lg">Your Design. Our Manufacturing Expertise.</h2>
    </div>

    <div class="cap-tabs" role="tablist" aria-label="Manufacturing capabilities">
      <?php foreach ($capabilities as $i => $cap): ?>
        <button type="button" class="cap-tab <?= $i === 0 ? 'is-active' : '' ?>" data-cap-btn="<?= $i ?>"><?= e($cap['tab']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="cap-stage reveal">
      <div class="cap-stage-media">
        <img id="capImg" src="<?= e($capabilities[0]['image']) ?>" alt="<?= e($capabilities[0]['title']) ?>">
      </div>
      <div>
        <span class="eyebrow" id="capBadge"><?= e($capabilities[0]['badge']) ?></span>
        <h3 class="display-md" id="capTitle"><?= e($capabilities[0]['title']) ?></h3>
        <p class="lead" id="capDesc" style="color:rgba(255,255,255,0.86); margin-top:0.85rem;"><?= e($capabilities[0]['desc']) ?></p>
        <ul class="cap-list" id="capList">
          <?php foreach ($capabilities[0]['points'] as $pt): ?>
            <li><?= e($pt) ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="contact.php#rfq" class="btn btn-lime btn-sm">Discuss Your Specification →</a>
      </div>
    </div>
    <script type="application/json" id="capabilitiesData"><?= json_encode($capabilities, JSON_UNESCAPED_SLASHES) ?></script>
  </div>
</section>

<!-- SECTION 08: QUALITY ASSURANCE -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="section-head section-head-row reveal">
      <div>
        <span class="eyebrow eyebrow-orange">4-Stage Quality System</span>
        <h2 class="display-lg">Quality Is Built Into Every Step.</h2>
      </div>
      <a href="quality.php" class="btn btn-ink btn-sm">Explore Quality Assurance →</a>
    </div>

    <div class="qa-connector-wrap">
      <svg class="qa-connector-svg" viewBox="0 0 1200 22" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <path d="M120 11 H1080" stroke="#23764B" stroke-width="3" stroke-linecap="round"/>
      </svg>
      <div class="qa-grid">
      <?php foreach ($qualityStages as $q): ?>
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
    </div>
  </div>
</section>

<!-- SECTION 09: PEOPLE, PLANET & PROGRESS -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="section-head section-head-row reveal">
      <div>
        <span class="eyebrow">People. Planet. Progress.</span>
        <h2 class="display-lg">Building Responsible Fashion, Together.</h2>
      </div>
      <a href="csr.php" class="btn btn-outline-ink btn-sm">View Full CSR Report →</a>
    </div>

    <div class="csr-trio">
      <div class="csr-pillar bg-pink reveal">
        <div class="csr-pillar-img"><img src="assets/images/about1.jpg" alt="People and workplace welfare at Sree Dharani Exports" loading="lazy"></div>
        <div class="csr-pillar-body">
          <h3>People</h3>
          <ul>
            <li>Over 70% female workforce (published on CSR page)</li>
            <li>Creche &amp; childcare facilities</li>
            <li>Subsidized canteen &amp; on-site medical clinic</li>
          </ul>
        </div>
      </div>

      <div class="csr-pillar bg-lime reveal">
        <div class="csr-pillar-img"><img src="assets/images/LIQUID---ZLD.jpg" alt="Zero Liquid Discharge water recycling plant" loading="lazy"></div>
        <div class="csr-pillar-body">
          <h3>Planet</h3>
          <ul>
            <li>Zero Liquid Discharge (ZLD) effluent treatment</li>
            <li>98% water recycling &amp; reuse claimed in dyeing</li>
            <li>Windmill &amp; solar renewable power initiatives</li>
          </ul>
        </div>
      </div>

      <div class="csr-pillar bg-violet reveal">
        <div class="csr-pillar-img"><img src="assets/images/CSR-EDUCATIONAL.jpg" alt="Community education support by Sree Dharani Exports" loading="lazy"></div>
        <div class="csr-pillar-body">
          <h3>Community</h3>
          <ul>
            <li>Education support for underprivileged children</li>
            <li>Local tree plantation drives</li>
            <li>Free eye &amp; general medical camps</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 10: CERTIFICATIONS & COMPLIANCE -->
<section class="section-pad bg-cool">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow eyebrow-dark">Transparency First</span>
      <h2 class="display-lg">Standards That Support Global Partnerships.</h2>
      <p class="lead muted">Logos below appear on the legacy Sree Dharani Exports website. Current certificate validity, scope, and PDF documents are flagged for client verification before publication as active certifications.</p>
    </div>

    <div class="cert-grid">
      <?php foreach ($certs as $c): ?>
        <div class="cert-card reveal">
          <img src="<?= e($c['logo']) ?>" alt="<?= e($c['name']) ?> logo" loading="lazy">
          <h3><?= e($c['name']) ?></h3>
          <span class="cert-status"><?= e($c['status']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SECTION 11: GLOBAL MARKETS -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="section-head section-head-row reveal">
      <div>
        <span class="eyebrow eyebrow-orange">Export Footprint</span>
        <h2 class="display-lg">Made in Tiruppur. Connected to Global Fashion.</h2>
      </div>
      <a href="markets.php" class="btn btn-blue btn-sm">Explore Global Markets →</a>
    </div>

    <?php include __DIR__ . '/inc/markets-map.php'; ?>
    <?php include __DIR__ . '/inc/regional-experience.php'; ?>
  </div>
</section>

<!-- SECTION 12: BUYER PARTNERSHIP JOURNEY -->
<section class="section-pad bg-lime">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow eyebrow-dark">How We Work</span>
      <h2 class="display-lg">From Your First Idea to Your Next Collection.</h2>
    </div>

    <div class="partner-grid">
      <?php
      $steps = [
          ['01', 'Share Requirements', 'Send garment type, target GSM, quantity range, or tech pack.'],
          ['02', 'Product Discussion', 'Align on fabric options, printing/embroidery, and trims.'],
          ['03', 'Development & Sampling', 'Confirm fit, construction, and finish samples before bulk.'],
          ['04', 'Production Planning', 'Schedule knitting, dyeing, cutting, and sewing lines.'],
          ['05', 'Manufacturing & Quality', 'In-line checks, lab validation, and AQL 2.5 audit.'],
          ['06', 'Finishing & Shipment', 'Automated ironing, export packing, and dispatch coordination.'],
      ];
      foreach ($steps as $s): ?>
        <div class="partner-step reveal">
          <div class="partner-step-num"><?= e($s[0]) ?></div>
          <h3><?= e($s[1]) ?></h3>
          <p><?= e($s[2]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SECTION 13: FINAL CONVERSION -->
<section class="conversion-band">
  <div class="container conversion-grid">
    <div class="reveal">
      <span class="eyebrow eyebrow-dark">Ready to Build Together?</span>
      <h2 class="display-lg" style="margin-bottom:1rem;">Have a Collection in Mind? Let's Make It Happen.</h2>
      <p class="lead" style="color:rgba(255,255,255,0.92); margin-bottom:1.75rem;">Start a structured B2B quotation inquiry or request a factory visit in Tiruppur, Tamil Nadu, India.</p>
      <div class="hero-actions">
        <a href="contact.php#rfq" class="btn btn-lime">Start a Manufacturing Inquiry</a>
        <a href="contact.php?type=visit#rfq" class="btn btn-outline-white">Schedule a Factory Visit</a>
      </div>
    </div>
    <div class="conversion-img reveal">
      <img src="assets/images/banner/home-ban2.jpg" alt="Sree Dharani Exports finished knitted garment showroom" loading="lazy">
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
