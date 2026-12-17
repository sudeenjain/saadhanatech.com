<?php
/**
 * Modular Division Landing Page Controller
 *
 * Powers Education, Design/Construction/Land Development, Hospitality, AND
 * any future 5th/6th group division added to `config/divisions.php`.
 */

declare(strict_types=1);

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
$pageOgImage = canonical_url($div['cover_image']);
$headerStartTheme = 'transparent-dark';
$bodyClass = 'page-division page-division--' . $requestedSlug;

// Distinct visual palette atmosphere per developing division while keeping parent identity
$bandMoodMap = [
    'education'                => 'ivory',
    'construction-development' => 'obsidian',
    'hospitality'              => 'forest',
];
$heroAccentClass = $bandMoodMap[$requestedSlug] ?? 'ivory';

require __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" data-header-surface="transparent-dark">
  <div class="page-hero__bg">
    <?= render_picture(
        $div['cover_image'],
        $div['cover_image_960'] ?? $div['cover_image'],
        $div['cover_alt'],
        '',
        1344,
        756,
        false
    ) ?>
  </div>
  <div class="container page-hero__content">
    <div class="page-hero__meta">
      <span class="status-pill status-pill--<?= e($div['status_type']) ?>"><?= e($div['status_label']) ?></span>
      <span style="font-size: 0.85rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--color-gold); font-weight: 700;">
        <?= e($div['legal_note']) ?>
      </span>
    </div>
    <h1 class="page-hero__title"><?= e($div['name']) ?></h1>
    <p class="page-hero__lead"><?= e($div['headline_lead']) ?></p>
  </div>
</section>

<section class="page-band page-band--ivory theme-ivory" data-header-surface="ivory">
  <div class="container editorial-split">
    <div>
      <h2 class="editorial-split__heading">Division Vision &amp; Expansion Intent</h2>
      <p style="font-size: var(--text-lead); color: var(--text-on-light-muted); margin-bottom: 1.25rem;">
        <?= e($div['summary']) ?>
      </p>
      <p style="color: var(--text-on-light-muted);">
        <?= e($div['vision_note']) ?>
      </p>

      <div class="venture-notice">
        <strong>Group Disclosure:</strong> <?= e($div['display_title']) ?> is currently positioned as a <strong><?= e($div['status_label']) ?></strong> under Shree Saadhana Group of Companies. Only Shree Saadhana Technology (Mysuru) is an established operating entity today; formal operational milestones for this division will be communicated upon launch readiness.
      </div>
    </div>

    <div>
      <h2 class="editorial-split__heading">Intended Areas of Activity</h2>
      <p style="color: var(--text-on-light-muted);">
        Core domains scoped under the <?= e($div['nav_title']) ?> roadmap:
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
<section class="page-band page-band--<?= e($heroAccentClass === 'ivory' ? 'obsidian' : $heroAccentClass) ?>"
         data-header-surface="dark">
  <div class="container">
    <h2 style="font-size: var(--text-h2); color: var(--color-white); margin-bottom: 1rem;">
      Guiding Principles for This Venture
    </h2>
    <p style="color: var(--text-on-dark-muted); max-width: 60ch;">
      Structured with the same clarity, governance, and commitment to durable standards that underpin our operating industrial enterprise.
    </p>

    <div class="pillars-grid">
      <?php foreach ($div['pillars'] as $pillar): ?>
        <article class="pillar-block" style="background: var(--color-obsidian-elevated); border-color: var(--border-dark);">
          <h3 class="pillar-block__title" style="color: var(--color-gold);"><?= e($pillar['title']) ?></h3>
          <p style="color: var(--text-on-dark-muted);"><?= e($pillar['detail']) ?></p>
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
