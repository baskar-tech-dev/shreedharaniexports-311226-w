<?php
declare(strict_types=1);
require_once __DIR__ . '/data.php';

$page_title = $page_title ?? 'Sree Dharani Exports | Global Knitted Garment Manufacturer & Exporter';
$page_desc = $page_desc ?? 'Sree Dharani Exports is a knitted garment manufacturer and exporter in Tiruppur, Tamil Nadu, India, offering integrated circular knitting, dyeing, printing, embroidery, cutting, sewing, and export finishing.';
$active_nav = $active_nav ?? 'home';
$canonical_path = $canonical_path ?? '';
$body_class = $body_class ?? ($active_nav === 'home' ? '' : 'has-solid-header');
$canonical_url = 'https://shreedharaniexports.bizlinkmini.com/' . ltrim($canonical_path, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_desc) ?>">
  <link rel="canonical" href="<?= e($canonical_url) ?>">
  <meta property="og:title" content="<?= e($page_title) ?>">
  <meta property="og:description" content="<?= e($page_desc) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($canonical_url) ?>">
  <meta property="og:image" content="https://shreedharaniexports.bizlinkmini.com/assets/images/banner/home-ban1.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="#102D46">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css?v=8.1">
  <link rel="stylesheet" href="assets/css/motion.css?v=2.6">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Sree Dharani Exports",
    "url": "https://shreedharaniexports.bizlinkmini.com/",
    "logo": "https://shreedharaniexports.bizlinkmini.com/assets/images/logo.png",
    "description": "Knitted garment manufacturer and exporter based in Tiruppur, Tamil Nadu, India.",
    "email": "<?= e(SITE_EMAIL) ?>",
    "telephone": "<?= e(SITE_PHONE_PRIMARY) ?>",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "D.No.110/1,2&3, Kangeyam Main Road, Vijayapuram, Pallakattupudur",
      "addressLocality": "Tiruppur",
      "postalCode": "641606",
      "addressRegion": "Tamil Nadu",
      "addressCountry": "IN"
    }
  }
  </script>
</head>
<body class="<?= e($body_class) ?>">
  <div class="page-veil" id="pageVeil" aria-hidden="true"></div>
  <a href="#main-content" class="skip-link">Skip to main content</a>

  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      <a href="index.php" class="brand-group" aria-label="Shree Dharani Exports Home">
        <span class="brand-wordmark">
          <strong class="bw-main">Shree Dharani Exports</strong>
          <span class="bw-sub">Global Apparels Manufacturing</span>
        </span>
      </a>

      <nav class="primary-nav" aria-label="Main navigation">
        <ul class="nav-list">
          <li><a href="index.php" class="<?= $active_nav === 'home' ? 'is-active' : '' ?>">Home</a></li>
          <li><a href="about.php" class="<?= $active_nav === 'about' ? 'is-active' : '' ?>">About Us</a></li>
          <li class="has-dropdown">
            <button type="button" class="nav-dropdown-btn <?= $active_nav === 'products' ? 'is-active' : '' ?>" aria-expanded="false" aria-haspopup="true">
              Products
              <svg class="nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div class="nav-dropdown nav-mega" role="menu" aria-label="Product collections">
              <div class="nav-mega-head">
                <span class="nm-kicker">Collections</span>
                <span class="nm-count">48 Styles</span>
              </div>
              <div class="nav-mega-grid">
                <a href="mens-wear.php" class="nav-mega-item" role="menuitem">
                  <span class="nm-thumb"><img src="assets/images/products/MEN-1.jpg" alt="Men's Wear" loading="lazy"></span>
                  <span class="nm-info">
                    <strong>Men's Wear</strong>
                    <span>Polos &amp; Tees &middot; 12 Styles</span>
                  </span>
                  <span class="nm-arrow" aria-hidden="true">↗</span>
                </a>
                <a href="womens-wear.php" class="nav-mega-item" role="menuitem">
                  <span class="nm-thumb"><img src="assets/images/products/WOMEN-1.jpg" alt="Women's Wear" loading="lazy"></span>
                  <span class="nm-info">
                    <strong>Women's Wear</strong>
                    <span>Tops &amp; Knits &middot; 12 Styles</span>
                  </span>
                  <span class="nm-arrow" aria-hidden="true">↗</span>
                </a>
                <a href="kids-wear.php" class="nav-mega-item" role="menuitem">
                  <span class="nm-thumb"><img src="assets/images/products/KIDS-1.jpg" alt="Kids' Wear" loading="lazy"></span>
                  <span class="nm-info">
                    <strong>Kids' Wear</strong>
                    <span>Everyday Sets &middot; 12 Styles</span>
                  </span>
                  <span class="nm-arrow" aria-hidden="true">↗</span>
                </a>
                <a href="childrens-wear.php" class="nav-mega-item" role="menuitem">
                  <span class="nm-thumb"><img src="assets/images/products/CHILD-1.jpg" alt="Children's Wear" loading="lazy"></span>
                  <span class="nm-info">
                    <strong>Children's Wear</strong>
                    <span>Soft Knits &middot; 12 Styles</span>
                  </span>
                  <span class="nm-arrow" aria-hidden="true">↗</span>
                </a>
              </div>
              <div class="nav-mega-foot">
                <a href="products.php" class="nm-foot-link">View All Collections →</a>
                <a href="contact.php#rfq" class="nm-foot-cta">Request Custom Tech Pack</a>
              </div>
            </div>
          </li>
          <li><a href="infrastructure.php" class="<?= $active_nav === 'infrastructure' ? 'is-active' : '' ?>">Infrastructure</a></li>
          <li><a href="quality.php" class="<?= $active_nav === 'quality' ? 'is-active' : '' ?>">Quality</a></li>
          <li><a href="csr.php" class="<?= $active_nav === 'csr' ? 'is-active' : '' ?>">Sustainability</a></li>
          <li><a href="markets.php" class="<?= $active_nav === 'markets' ? 'is-active' : '' ?>">Markets</a></li>
          <li><a href="contact.php" class="<?= $active_nav === 'contact' ? 'is-active' : '' ?>">Contact</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <a href="contact.php#rfq" class="btn btn-orange btn-sm">Request a Quote →</a>
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobileDrawer">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
    <div class="mobile-drawer-inner">
      <div class="mobile-drawer-head">
        <span class="brand-wordmark is-light">
          <strong class="bw-main">Shree Dharani Exports</strong>
          <span class="bw-sub">Global Apparels Manufacturing</span>
        </span>
        <button type="button" class="drawer-close" id="drawerClose" aria-label="Close menu">&times;</button>
      </div>
      <nav class="mobile-nav" aria-label="Mobile navigation">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <div class="mobile-nav-group">
          <span class="mobile-nav-label">Products</span>
          <a href="mens-wear.php" class="sub-link">Men's Wear</a>
          <a href="womens-wear.php" class="sub-link">Women's Wear</a>
          <a href="kids-wear.php" class="sub-link">Kids' Wear</a>
          <a href="childrens-wear.php" class="sub-link">Children's Wear</a>
        </div>
        <a href="infrastructure.php">Infrastructure</a>
        <a href="quality.php">Quality Assurance</a>
        <a href="csr.php">Sustainability &amp; CSR</a>
        <a href="markets.php">Global Markets</a>
        <a href="contact.php#rfq" class="btn btn-orange btn-block" style="margin-top: 1rem;">Request a Quote →</a>
      </nav>
      <div class="mobile-drawer-foot">
        <a href="tel:<?= e(SITE_PHONE_PRIMARY_TEL) ?>"><?= e(SITE_PHONE_PRIMARY) ?></a>
        <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
      </div>
    </div>
  </div>
  <div class="drawer-backdrop" id="drawerBackdrop"></div>

  <main id="main-content">
