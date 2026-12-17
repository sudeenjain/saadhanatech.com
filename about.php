<?php
/**
 * About the Group — Shree Saadhana Group of Companies
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/brand-mark.php';

$pageTitle = 'About the Group | Shree Saadhana Group of Companies';
$pageDescription = 'Learn how Shree Saadhana Group of Companies unites active electronics manufacturing in Mysuru (est. 2015) with planned expansion into education, design & development, and hospitality.';
$pageCanonical = canonical_url('/about.php');
$headerStartTheme = 'ivory';
$bodyClass = 'page-about';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--ivory" data-header-surface="ivory">
  <div class="container page-hero__content">
    <h1 class="page-hero__title">One Vision Across Complementary Industries.</h1>
    <p class="page-hero__lead">
      Shree Saadhana Group of Companies establishes a unified corporate framework anchored in tangible electronics manufacturing and oriented toward steady multi-sector expansion.
    </p>
  </div>
</section>

<section class="page-band page-band--obsidian" data-header-surface="dark">
  <div class="container editorial-split">
    <div>
      <h2 class="editorial-split__heading" style="color: var(--color-white);">Grounded in Proven Manufacturing Craft</h2>
      <p style="font-size: var(--text-lead); color: var(--text-on-dark-muted); margin-bottom: 1.25rem;">
        The group’s operational foundation began in 2015 when founder Mr. Kumar D established Shree Saadhana Technology in Hebbal Industrial Estate, Mysuru, Karnataka.
      </p>
      <p style="color: var(--text-on-dark-muted);">
        Over the years, the unit has operated as a dedicated PCB design, electronic component assembly, wave soldering, and testing enterprise—recognized under GSTIN <strong style="color: var(--color-white);">29ECDPK4040K1ZH</strong> and holding MSME Sustainable (ZED) Bronze Certification (<strong style="color: var(--color-white);">UDYAM-KR-22-0056262</strong>).
      </p>
    </div>

    <div>
      <h2 class="editorial-split__heading" style="color: var(--color-white);">Honest Multi-Industry Progression</h2>
      <p style="color: var(--text-on-dark-muted); margin-bottom: 1.25rem;">
        As Shree Saadhana prepares to extend its entrepreneurial discipline into Education, Design, Construction &amp; Land Development, and Hotels &amp; Hospitality, our parent identity commits to factual transparency.
      </p>
      <p style="color: var(--text-on-dark-muted);">
        Electronics manufacturing remains our active operating enterprise today; our three new verticals are communicated honestly as developing group ventures designed to mature responsibly.
      </p>
      <div style="margin-top: 1.75rem;">
        <a href="<?= e(url('/contact.php')) ?>" class="btn btn--primary">Connect With the Group</a>
      </div>
    </div>
  </div>
</section>

<section class="page-band page-band--ivory theme-ivory" data-header-surface="ivory">
  <div class="container">
    <h2 style="font-size: var(--text-h2); color: var(--color-green-forest); margin-bottom: 0.75rem;">Group Portfolio Structure</h2>
    <p style="color: var(--text-on-light-muted); max-width: 60ch;">
      Modular corporate structure enabling established operations and future group divisions to grow under shared brand standards.
    </p>

    <div class="pillars-grid">
      <?php foreach ($divisions as $div): ?>
        <article class="pillar-block">
          <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
            <span style="font-family: var(--font-display); font-weight: 800; color: var(--color-gold);"><?= e($div['order']) ?></span>
            <span class="status-pill status-pill--on-light status-pill--<?= e($div['status_type']) ?>"><?= e($div['status_label']) ?></span>
          </div>
          <h3 class="pillar-block__title" style="color: var(--color-green-forest);"><?= e($div['nav_title']) ?></h3>
          <p style="color: var(--text-on-light-muted); margin-bottom: 1.25rem;"><?= e($div['summary']) ?></p>
          <a href="<?= e(url($div['route'])) ?>" class="btn-inline" style="color: var(--color-green-primary); border-bottom-color: var(--color-green-primary);">
            <?= e($div['cta_label']) ?> &rarr;
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
