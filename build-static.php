<?php
declare(strict_types=1);

/**
 * Generates static .html pages from the PHP templates so the site can be
 * hosted directly on GitHub Pages (which does not execute PHP).
 *
 * Usage: php build-static.php
 */

$root = __DIR__;
$pages = [
    'index.php',
    'about.php',
    'products.php',
    'mens-wear.php',
    'womens-wear.php',
    'kids-wear.php',
    'childrens-wear.php',
    'infrastructure.php',
    'quality.php',
    'csr.php',
    'markets.php',
    'company-profile.php',
    'contact.php',
];

$phpBin = PHP_BINARY;

foreach ($pages as $phpFile) {
    $htmlFile = preg_replace('/\.php$/', '.html', $phpFile);
    $srcPath = $root . DIRECTORY_SEPARATOR . $phpFile;
    if (!is_file($srcPath)) {
        fwrite(STDERR, "Skipping missing file: {$phpFile}\n");
        continue;
    }

    // Run each page in an isolated PHP CLI process via a temp snippet to avoid Windows shell-quoting issues.
    $code = sprintf(
        '<?php $_SERVER["REQUEST_METHOD"]="GET"; $_SERVER["HTTP_HOST"]="shreedharaniexports.bizlinkmini.com"; chdir(%s); require %s;',
        var_export($root, true),
        var_export($srcPath, true)
    );
    $runner = tempnam(sys_get_temp_dir(), 'sde_build_');
    file_put_contents($runner, $code);
    $cmd = escapeshellarg($phpBin) . ' -d display_errors=0 ' . escapeshellarg($runner);
    $output = [];
    $exitCode = 0;
    exec($cmd, $output, $exitCode);
    @unlink($runner);

    if ($exitCode !== 0) {
        fwrite(STDERR, "ERROR rendering {$phpFile} (exit {$exitCode})\n");
        exit($exitCode);
    }

    $html = implode("\n", $output) . "\n";

    // Rewrite internal .php links and canonical/og URLs to .html
    $html = preg_replace_callback(
        '/\b([a-z0-9-]+)\.php\b/i',
        static fn(array $m): string => $m[1] . '.html',
        $html
    );

    // Enable static-mode handling for the RFQ form on GitHub Pages
    if ($phpFile === 'contact.php') {
        $html = str_replace(
            '<form id="rfqForm" method="POST" action="contact.html#rfq"',
            '<form id="rfqForm" method="POST" action="contact.html#rfq" data-static="true"',
            $html
        );
        $html = preg_replace(
            '/<input type="hidden" name="csrf_token" value="[^"]*">/',
            '<input type="hidden" name="csrf_token" value="static">',
            $html
        );
    }

    file_put_contents($root . DIRECTORY_SEPARATOR . $htmlFile, $html);
    echo "Built {$htmlFile} (" . strlen($html) . " bytes)\n";
}

// Static redirect for legacy product.php -> products.html
$redirectHtml = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="0; url=products.html">
  <link rel="canonical" href="https://shreedharaniexports.bizlinkmini.com/products.html">
  <title>Redirecting to Products | Sree Dharani Exports</title>
</head>
<body>
  <p>Redirecting to <a href="products.html">Product Collections</a>…</p>
</body>
</html>

HTML;
file_put_contents($root . DIRECTORY_SEPARATOR . 'product.html', $redirectHtml);
echo "Built product.html (redirect)\n";

// Update sitemap.xml to point to static .html pages
$sitemapUrls = [
    'https://shreedharaniexports.bizlinkmini.com/',
    'https://shreedharaniexports.bizlinkmini.com/about.html',
    'https://shreedharaniexports.bizlinkmini.com/products.html',
    'https://shreedharaniexports.bizlinkmini.com/mens-wear.html',
    'https://shreedharaniexports.bizlinkmini.com/womens-wear.html',
    'https://shreedharaniexports.bizlinkmini.com/kids-wear.html',
    'https://shreedharaniexports.bizlinkmini.com/childrens-wear.html',
    'https://shreedharaniexports.bizlinkmini.com/infrastructure.html',
    'https://shreedharaniexports.bizlinkmini.com/quality.html',
    'https://shreedharaniexports.bizlinkmini.com/csr.html',
    'https://shreedharaniexports.bizlinkmini.com/markets.html',
    'https://shreedharaniexports.bizlinkmini.com/company-profile.html',
    'https://shreedharaniexports.bizlinkmini.com/contact.html',
];
$sitemap = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
$sitemap .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($sitemapUrls as $url) {
    $sitemap .= "  <url><loc>{$url}</loc></url>\n";
}
$sitemap .= "</urlset>\n";
file_put_contents($root . DIRECTORY_SEPARATOR . 'sitemap.xml', $sitemap);
echo "Updated sitemap.xml\n";
