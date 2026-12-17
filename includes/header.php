<?php
/**
 * Site Header, Sticky Adaptive Navigation, Mega-Menu & Mobile Full-Screen Overlay
 */

declare(strict_types=1);

$pageTitle = $pageTitle ?? $config['seo']['default_title'];
$pageDescription = $pageDescription ?? $config['seo']['default_description'];
$pageCanonical = $pageCanonical ?? canonical_url(current_path());
$pageOgImage = $pageOgImage ?? canonical_url($config['seo']['og_image']);
$headerStartTheme = $headerStartTheme ?? 'transparent-dark';
$bodyClass = $bodyClass ?? '';
$showIntro = $showIntro ?? false;
$currentPath = current_path();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <link rel="canonical" href="<?= e($pageCanonical) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($config['app']['name']) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:url" content="<?= e($pageCanonical) ?>">
  <meta property="og:image" content="<?= e($pageOgImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="#0B382A">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('/assets/images/brand/favicon-32x32.png')) ?>">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= e(asset('/assets/images/brand/favicon-16x16.png')) ?>">
  <link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset('/assets/images/brand/android-chrome-192x192.png')) ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('/assets/images/brand/apple-touch-icon.png')) ?>">

  <?php if (!empty($preloadHero)): ?>
    <link rel="preload" as="image" href="<?= e(asset('/assets/images/hero/hero-campus.webp')) ?>" imagesrcset="<?= e(asset('/assets/images/hero/hero-campus-960.webp')) ?> 960w, <?= e(asset('/assets/images/hero/hero-campus.webp')) ?> 1344w" imagesizes="100vw" type="image/webp">
  <?php endif; ?>

  <link rel="stylesheet" href="<?= e(asset('/assets/css/fonts.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('/assets/css/tokens.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('/assets/css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('/assets/css/sections.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('/assets/css/pages.css')) ?>">

  <?php if (!empty($extraJsonLd)): ?>
    <script type="application/ld+json" nonce="<?= e(csp_nonce()) ?>"><?= $extraJsonLd ?></script>
  <?php endif; ?>

  <?php if ($showIntro): ?>
    <script nonce="<?= e(csp_nonce()) ?>">
      (function () {
        try {
          var seen = sessionStorage.getItem('saadhana_intro_seen') === '1';
          var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
          if (!seen && !reduced) {
            document.documentElement.classList.add('intro-pending');
          }
        } catch (err) {}
      })();
    </script>
  <?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>">
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <header class="site-header site-header--<?= e($headerStartTheme) ?>" id="site-header" data-start-theme="<?= e($headerStartTheme) ?>">
    <div class="site-header__inner container">
      <div class="site-header__brand">
        <div class="header-logo-dark">
          <?= render_brand_lockup('dark', true, 'brand-lockup--header') ?>
        </div>
        <div class="header-logo-light">
          <?= render_brand_lockup('light', true, 'brand-lockup--header') ?>
        </div>
      </div>

      <nav class="site-nav" aria-label="Primary Navigation">
        <ul class="site-nav__list">
          <li class="site-nav__item">
            <a href="<?= e(url('/')) ?>" class="site-nav__link <?= $currentPath === '/' ? 'is-active' : '' ?>">HOME</a>
          </li>
          <li class="site-nav__item">
            <a href="<?= e(url('/about.php')) ?>" class="site-nav__link <?= str_contains($currentPath, '/about') ? 'is-active' : '' ?>">ABOUT THE GROUP</a>
          </li>
          <li class="site-nav__item site-nav__item--mega" id="mega-menu-trigger-wrap">
            <button type="button"
                    class="site-nav__link site-nav__trigger"
                    id="mega-menu-trigger"
                    aria-expanded="false"
                    aria-controls="businesses-mega-menu">
              <span>OUR BUSINESSES</span>
              <svg class="site-nav__chevron" width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true">
                <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="square"/>
              </svg>
            </button>
          </li>
          <li class="site-nav__item">
            <a href="<?= e(url('/#our-vision')) ?>" class="site-nav__link">OUR VISION</a>
          </li>
          <li class="site-nav__item">
            <a href="<?= e(url('/contact.php')) ?>" class="site-nav__link <?= str_contains($currentPath, '/contact') ? 'is-active' : '' ?>">CONTACT</a>
          </li>
        </ul>
      </nav>

      <button type="button"
              class="mobile-menu-btn"
              id="mobile-menu-toggle"
              aria-label="Open navigation menu"
              aria-expanded="false"
              aria-controls="mobile-nav-overlay">
        <span class="mobile-menu-btn__bar"></span>
        <span class="mobile-menu-btn__bar"></span>
      </button>
    </div>

    <!-- Scroll Progress Hairline -->
    <div class="site-header__progress-track" aria-hidden="true">
      <div class="site-header__progress-bar" id="header-scroll-progress"></div>
    </div>

    <!-- Desktop Mega-Menu -->
    <div class="mega-menu" id="businesses-mega-menu" hidden aria-label="Group Businesses Directory">
      <div class="mega-menu__inner container">
        <div class="mega-menu__intro">
          <div class="mega-menu__mark"><?= render_ribbon_svg('ribbon-svg ribbon-svg--sm') ?></div>
          <h2 class="mega-menu__title">One Group. Multiple Frontiers.</h2>
          <p class="mega-menu__desc">Anchored in active electronics manufacturing in Mysuru while expanding responsibly into three future ventures.</p>
          <a href="<?= e(url('/#businesses-showcase')) ?>" class="btn-inline">Explore All Divisions</a>
        </div>
        <div class="mega-menu__grid">
          <?php foreach ($divisions as $_navDiv): ?>
            <a href="<?= e(url($_navDiv['route'])) ?>" class="mega-card <?= $_navDiv['status_type'] === 'operating' ? 'mega-card--operating' : 'mega-card--developing' ?>">
              <div class="mega-card__top">
                <span class="mega-card__order"><?= e($_navDiv['order']) ?></span>
                <span class="status-pill status-pill--<?= e($_navDiv['status_type']) ?>"><?= e($_navDiv['status_label']) ?></span>
              </div>
              <h3 class="mega-card__title"><?= e($_navDiv['nav_title']) ?></h3>
              <p class="mega-card__lead"><?= e($_navDiv['headline_lead']) ?></p>
              <span class="mega-card__cta">
                <?= e($_navDiv['cta_label']) ?>
                <svg width="14" height="10" viewBox="0 0 14 10" fill="none" aria-hidden="true">
                  <path d="M1 5H13M13 5L9 1M13 5L9 9" stroke="currentColor" stroke-width="1.4"/>
                </svg>
              </span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile Full-Screen Navigation Overlay -->
  <div class="mobile-nav-overlay" id="mobile-nav-overlay" hidden aria-hidden="true">
    <div class="mobile-nav-overlay__inner container">
      <div class="mobile-nav-overlay__top">
        <?= render_brand_lockup('dark', true, 'brand-lockup--mobile-overlay') ?>
        <button type="button" class="mobile-menu-close" id="mobile-menu-close" aria-label="Close navigation menu">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 4L20 20M20 4L4 20" stroke="currentColor" stroke-width="1.75"/>
          </svg>
        </button>
      </div>

      <nav class="mobile-nav-overlay__nav" aria-label="Mobile Primary Navigation">
        <ul class="mobile-nav-overlay__links">
          <li><a href="<?= e(url('/')) ?>" class="mobile-nav-link">Home</a></li>
          <li><a href="<?= e(url('/about.php')) ?>" class="mobile-nav-link">About the Group</a></li>
          <li><a href="<?= e(url('/#our-vision')) ?>" class="mobile-nav-link">Our Vision</a></li>
          <li><a href="<?= e(url('/contact.php')) ?>" class="mobile-nav-link">Contact &amp; Enquiries</a></li>
        </ul>

        <div class="mobile-nav-overlay__divisions">
          <p class="mobile-nav-overlay__label">Group Divisions</p>
          <ul class="mobile-divisions-list">
            <?php foreach ($divisions as $_mobDiv): ?>
              <li>
                <a href="<?= e(url($_mobDiv['route'])) ?>" class="mobile-division-link">
                  <span class="mobile-division-link__title"><?= e($_mobDiv['order']) ?> — <?= e($_mobDiv['nav_title']) ?></span>
                  <span class="status-pill status-pill--<?= e($_mobDiv['status_type']) ?>"><?= e($_mobDiv['status_label']) ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </nav>
    </div>
  </div>

  <main id="main-content">
