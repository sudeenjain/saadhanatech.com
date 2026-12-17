<?php
/**
 * Dynamic XML Sitemap — Reads All Registered Divisions Automatically
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [
    ['loc' => canonical_url('/'), 'priority' => '1.0', 'freq' => 'weekly'],
    ['loc' => canonical_url('/about.php'), 'priority' => '0.8', 'freq' => 'monthly'],
    ['loc' => canonical_url('/contact.php'), 'priority' => '0.8', 'freq' => 'monthly'],
];

foreach ($divisions as $div) {
    $urls[] = [
        'loc'      => canonical_url($div['route']),
        'priority' => $div['status_type'] === 'operating' ? '0.9' : '0.8',
        'freq'     => 'monthly',
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . e($u['loc']) . "</loc>\n";
    echo '    <changefreq>' . e($u['freq']) . "</changefreq>\n";
    echo '    <priority>' . e($u['priority']) . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
