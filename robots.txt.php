<?php
/**
 * Dynamic Robots.txt — Emits Absolute Canonical Sitemap URL
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');
?>
User-agent: *
Allow: /
Disallow: /config/
Disallow: /database/
Disallow: /includes/
Disallow: /uploads/
Disallow: /api/

Sitemap: <?= canonical_url('/sitemap.xml') . "\n" ?>
