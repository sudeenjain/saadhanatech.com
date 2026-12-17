<?php
/**
 * Corporate 404 Handler — Shree Saadhana Group of Companies
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/brand-mark.php';

if (!headers_sent()) {
    http_response_code(404);
}

$pageTitle = 'Page Not Found (404) | Shree Saadhana Group of Companies';
$pageDescription = 'The requested page could not be located on the Shree Saadhana Group of Companies website.';
$headerStartTheme = 'dark';
$bodyClass = 'page-404';

require __DIR__ . '/includes/header.php';
?>

<section class="error-404" data-header-surface="dark">
  <div class="container">
    <div class="error-404__code">404</div>
    <h1 class="error-404__title">Page Not Found.</h1>
    <p class="error-404__desc">
      The corporate page or business division route you requested is unavailable or may have moved.
    </p>
    <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
      <a href="<?= e(url('/')) ?>" class="btn btn--primary">Return Home</a>
      <a href="<?= e(url('/electronics-manufacturing/')) ?>" class="btn btn--outline-light">Electronics Manufacturing</a>
      <a href="<?= e(url('/contact.php')) ?>" class="btn btn--outline-light">Contact Us</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
