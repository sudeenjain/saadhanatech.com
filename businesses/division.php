<?php
/**
 * Modular Division Landing Page Controller
 *
 * Renders distinct visual treatments per developing division while enabling any
 * future 5th or 6th business added to `config/divisions.php` to work seamlessly.
 */

declare(strict_types=1);

$needsSession = true;
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/brand-mark.php';

$requestedSlug = $divisionSlug ?? (string) ($_GET['slug'] ?? '');
$requestedSlug = trim($requestedSlug, "/ \t\n\r\0\x0B");

if ($requestedSlug === '' || !isset($divisions[$requestedSlug])) {
    http_response_code(404);
    require __DIR__ . '/../404.php';
    exit;
}

if ($requestedSlug === 'electronics-manufacturing') {
    require __DIR__ . '/../electronics-manufacturing/index.php';
    exit;
}

$div = $divisions[$requestedSlug];
$pageTitle = $div['seo']['title'] ?? ($div['nav_title'] . ' | Shree Saadhana Group of Companies');
$pageDescription = $div['seo']['description'] ?? $div['summary'];
$pageCanonical = canonical_url($div['route']);
$pageOgImage = canonical_url($div['cover_image_fallback'] ?? $div['cover_image']);
$bodyClass = 'page-division page-division--' . $requestedSlug;

// Tailor distinct structural treatment per vertical
if ($requestedSlug === 'education') {
    $headerStartTheme = 'ivory';
    $heroMode = 'editorial-ivory';
    $pillarSurface = 'obsidian';
} elseif ($requestedSlug === 'construction-development') {
    $headerStartTheme = 'transparent-dark';
    $heroMode = 'cinematic-dark';
    $pillarSurface = 'ivory';
} else {
    $headerStartTheme = 'transparent-dark';
    $heroMode = 'split-forest';
    $pillarSurface = 'obsidian';
}

require __DIR__ . '/../includes/header.php';
?>

<?php if ($heroMode === 'editorial-ivory'): ?>
<section class="page-hero page-hero--ivory" data-header-surface="ivory">
  <div class="container">
    <div class="editorial-split" style="align-items: center;">
      <div>
        <div class="page-hero__meta">
          <span class="status-pill status-pill--on-light status-pill--<?= e($div['status_type']) ?>"><?= e($div['status_label']) ?></span>
          <span class="page-hero__note-label" style="color: var(--color-green-primary);"><?= e($div['legal_note']) ?></span>
        </div>
        <h1 class="page-hero__title"><?= e($div['name']) ?></h1>
        <p class="page-hero__lead"><?= e($div['headline_lead']) ?></p>
      </div>
      <figure class="division-concept-figure">
        <?= render_picture(
            $div['cover_image'],
            $div['cover_image_fallback'] ?? $div['cover_image'],
            $div['cover_alt'],
            '',
            1344,
            756,
            false,
            '',
            $div['cover_image_960'] ?? '',
            '(max-width: 900px) 100vw, 48vw'
        ) ?>
        <?php if (!empty($div['cover_caption'])): ?>
          <figcaption class="division-concept-figure__caption"><?= e($div['cover_caption']) ?></figcaption>
        <?php endif; ?>
      </figure>
    </div>
  </div>
</section>
<?php elseif ($heroMode === 'split-forest'): ?>
<section class="page-hero page-hero--split" data-header-surface="dark">
  <div class="container page-hero__split-grid">
    <div class="page-hero__split-copy">
      <div class="page-hero__meta">
        <span class="status-pill status-pill--<?= e($div['status_type']) ?>"><?= e($div['status_label']) ?></span>
        <span class="page-hero__note-label"><?= e($div['legal_note']) ?></span>
      </div>
      <h1 class="page-hero__title"><?= e($div['name']) ?></h1>
      <p class="page-hero__lead"><?= e($div['headline_lead']) ?></p>
    </div>
    <figure class="page-hero__split-media">
      <?= render_picture(
          $div['cover_image'],
          $div['cover_image_fallback'] ?? $div['cover_image'],
          $div['cover_alt'],
          '',
          1344,
          756,
          false,
          '',
          $div['cover_image_960'] ?? '',
          '(max-width: 900px) 100vw, 48vw'
      ) ?>
      <?php if (!empty($div['cover_caption'])): ?>
        <figcaption class="page-hero__split-caption"><?= e($div['cover_caption']) ?></figcaption>
      <?php endif; ?>
    </figure>
  </div>
</section>
<?php else: ?>
<section class="page-hero" data-header-surface="transparent-dark">
  <div class="page-hero__bg">
    <?= render_picture(
        $div['cover_image'],
        $div['cover_image_fallback'] ?? $div['cover_image'],
        $div['cover_alt'],
        '',
        1344,
        756,
        false,
        '',
        $div['cover_image_960'] ?? '',
        '100vw'
    ) ?>
  </div>
  <div class="container page-hero__content">
    <div class="page-hero__meta">
      <span class="status-pill status-pill--<?= e($div['status_type']) ?>"><?= e($div['status_label']) ?></span>
      <span class="page-hero__note-label"><?= e($div['legal_note']) ?></span>
    </div>
    <h1 class="page-hero__title"><?= e($div['name']) ?></h1>
    <p class="page-hero__lead"><?= e($div['headline_lead']) ?></p>
    <?php if (!empty($div['cover_caption'])): ?>
      <p style="font-size: 0.82rem; color: var(--text-on-dark-subtle); margin-top: 0.75rem;"><?= e($div['cover_caption']) ?></p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="page-band page-band--ivory theme-ivory" data-header-surface="ivory">
  <div class="container editorial-split">
    <div>
      <h2 class="editorial-split__heading">Division Vision &amp; Expansion Scope</h2>
      <p style="font-size: var(--text-lead); color: var(--text-on-light-muted); margin-bottom: 1.25rem;">
        <?= e($div['summary']) ?>
      </p>
      <p style="color: var(--text-on-light-muted);">
        <?= e($div['vision_note']) ?>
      </p>

      <div class="venture-notice">
        <strong>Group Disclosure:</strong> <?= e($div['display_title']) ?> is currently positioned as a <strong><?= e($div['status_label']) ?></strong> under Shree Saadhana Group of Companies. Only Shree Saadhana Technology (Mysuru) is an established operating entity today; formal operational milestones for this venture will be communicated only upon launch readiness.
      </div>
    </div>

    <div>
      <h2 class="editorial-split__heading">Intended Areas of Activity</h2>
      <p style="color: var(--text-on-light-muted);">
        Core domains planned under the <?= e($div['nav_title']) ?> roadmap:
      </p>
      <?php if (!empty($div['categories'])): ?>
        <ul class="scope-tags">
          <?php foreach ($div['categories'] as $cat): ?>
            <li><?= e($cat) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php if (!empty($div['pillars'])): ?>
<section class="page-band page-band--<?= e($pillarSurface) ?> <?= $pillarSurface === 'ivory' ? 'theme-ivory' : '' ?>"
         data-header-surface="<?= $pillarSurface === 'ivory' ? 'ivory' : 'dark' ?>">
  <div class="container">
    <h2 style="font-size: var(--text-h2); margin-bottom: 1rem;">
      Guiding Principles for This Venture
    </h2>
    <p style="opacity: 0.84; max-width: 60ch;">
      Structured with the same clarity, governance, and commitment to durable standards that underpin our operating industrial enterprise.
    </p>

    <div class="pillars-grid">
      <?php foreach ($div['pillars'] as $pillar): ?>
        <article class="pillar-block">
          <h3 class="pillar-block__title"><?= e($pillar['title']) ?></h3>
          <p><?= e($pillar['detail']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="page-band page-band--ivory theme-ivory" id="division-enquiry" data-header-surface="ivory">
  <div class="container">
    <?php
    $enquiryFormId = 'division-enquiry-form';
    $preselectedCategory = (string) ($div['enquiry_key'] ?? 'general');
    $enquiryHeading = 'Register an Enquiry — ' . $div['nav_title'];
    $enquiryIntro = 'Connect with the Shree Saadhana Group corporate desk regarding strategic partnerships, collaboration, or early expansion discussions in ' . $div['nav_title'] . '.';
    require __DIR__ . '/../includes/enquiry-section.php';
    ?>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
