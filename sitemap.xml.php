<?php
/**
 * Dynamic XML Sitemap — Reads All Registered Divisions Automatically + <lastmod>
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');

$fileMod = static function (string $relPath): string {
    $abs = SAADHANA_ROOT . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($relPath, '/'));
    return is_file($abs) ? date('Y-m-d', (int) filemtime($abs)) : date('Y-m-d');
};

$urls = [
    ['loc' => canonical_url('/'), 'priority' => '1.0', 'freq' => 'weekly', 'lastmod' => $fileMod('index.php')],
    ['loc' => canonical_url('/about.php'), 'priority' => '0.8', 'freq' => 'monthly', 'lastmod' => $fileMod('about.php')],
    ['loc' => canonical_url('/contact.php'), 'priority' => '0.8', 'freq' => 'monthly', 'lastmod' => $fileMod('contact.php')],
    ['loc' => canonical_url('/privacy.php'), 'priority' => '0.4', 'freq' => 'yearly', 'lastmod' => $fileMod('privacy.php')],
];

$divMod = $fileMod('config/divisions.php');
foreach ($divisions as $div) {
    $urls[] = [
        'loc'      => canonical_url($div['route']),
        'priority' => $div['status_type'] === 'operating' ? '0.9' : '0.8',
        'freq'     => 'monthly',
        'lastmod'  => $divMod,
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . e($u['loc']) . "</loc>\n";
    echo '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
    echo '    <changefreq>' . e($u['freq']) . "</changefreq>\n";
    echo '    <priority>' . e($u['priority']) . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
