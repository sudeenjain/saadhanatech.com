<?php
/**
 * Dedicated Landing Page — Electronics Manufacturing (Shree Saadhana Technology)
 * Route: /electronics-manufacturing/
 */

declare(strict_types=1);

$needsSession = true;
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/brand-mark.php';

$div = $divisions['electronics-manufacturing'];
$pageTitle = $div['seo']['title'];
$pageDescription = $div['seo']['description'];
$pageCanonical = canonical_url($div['route']);
$pageOgImage = canonical_url('/assets/images/electronics/factory-hebbal-mysuru.jpg');
$headerStartTheme = 'dark';
$bodyClass = 'page-division page-electronics';

require __DIR__ . '/../includes/header.php';
?>

<!-- Split Industrial Hero: Zero Text Collision Over Factory Signboard -->
<section class="page-hero page-hero--split" data-header-surface="dark">
  <div class="container page-hero__split-grid">
    <div class="page-hero__split-copy">
      <div class="page-hero__meta">
        <span class="status-pill status-pill--operating"><?= e($div['status_label']) ?></span>
        <span class="page-hero__note-label"><?= e($div['legal_note']) ?></span>
      </div>
      <h1 class="page-hero__title"><?= e($div['display_title']) ?></h1>
      <p class="page-hero__lead"><?= e($div['headline_lead']) ?> — <?= e($div['summary']) ?></p>
      <div style="margin-top: 1.75rem; display: flex; flex-wrap: wrap; gap: 1rem;">
        <a href="#electronics-enquiry" class="btn btn--primary">Request Assembly Quote</a>
        <a href="#electronics-products" class="btn btn--outline-light">View Product Portfolio</a>
      </div>
    </div>

    <figure class="page-hero__split-media">
      <?= render_picture(
          '/assets/images/electronics/factory-hebbal-mysuru.webp',
          '/assets/images/electronics/factory-hebbal-mysuru.jpg',
          $div['cover_alt'],
          '',
          1600,
          616,
          false
      ) ?>
      <figcaption class="page-hero__split-caption"><?= e($div['cover_caption']) ?></figcaption>
    </figure>
  </div>
</section>

<!-- Company Profile, Credentials & Operational Scope -->
<section class="page-band page-band--ivory theme-ivory" data-header-surface="ivory">
  <div class="container editorial-split">
    <div>
      <h2 class="editorial-split__heading">Established Manufacturing Craft Since 2015</h2>
      <p style="font-size: var(--text-lead); color: var(--text-on-light-muted); margin-bottom: 1.25rem;">
        Located at 431/A/90, Behind SBI Bank in Hebbal Industrial Estate, Mysuru, Shree Saadhana Technology (founded by Mr. Kumar D) primarily serves local industries, electrical equipment manufacturers, and industrial automation companies in Mysuru and nearby industrial areas.
      </p>
      <p style="color: var(--text-on-light-muted); margin-bottom: 1.5rem;">
        Registered as a Proprietorship and classified under GST records as a factory / manufacturing unit, the company handles both direct supply and customized job-work orders—focusing on Printed Circuit Board (PCB) layout and assembly, wave soldering, hand soldering, and quality inspection.
      </p>

      <ul class="scope-tags">
        <?php foreach ($div['categories'] as $cap): ?>
          <li><?= e($cap) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div>
      <div class="credentials-box">
        <h3 class="credentials-box__title">Company Profile &amp; Registrations</h3>
        <dl class="credentials-list">
          <?php foreach ($div['facts'] as $fact): ?>
            <div class="credentials-list__row">
              <dt><?= e($fact['label']) ?></dt>
              <dd><?= e($fact['value']) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>

        <div class="credentials-cert">
          <?= render_picture(
              $div['certificate']['image'],
              $div['certificate']['image_jpg'],
              $div['certificate']['alt'],
              '',
              672,
              890,
              true
          ) ?>
          <div>
            <strong><?= e($div['certificate']['title']) ?></strong>
            <span>
              Ministry of MSME Scheme · <?= e($div['certificate']['udyam']) ?><br>
              NIC Code: <?= e($div['certificate']['nic']) ?>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Vision, Mission & Quality Policy (PDF Chapters 3.2 & 3.8) -->
<section class="page-band page-band--forest" data-header-surface="dark">
  <div class="container">
    <div class="editorial-split" style="margin-bottom: 3.5rem;">
      <div class="policy-card">
        <h2 class="policy-card__title">Company Vision</h2>
        <ul class="policy-list">
          <?php foreach ($div['vision'] as $item): ?>
            <li><?= e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="policy-card">
        <h2 class="policy-card__title">Company Mission</h2>
        <ul class="policy-list">
          <?php foreach ($div['mission'] as $item): ?>
            <li><?= e($item) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="policy-card policy-card--wide">
      <h2 class="policy-card__title">Quality Policy &amp; Seven Commitments</h2>
      <?php foreach ($div['quality_policy']['statements'] as $stmt): ?>
        <blockquote class="policy-quote">&ldquo;<?= e($stmt) ?>&rdquo;</blockquote>
      <?php endforeach; ?>
      <ol class="policy-principles">
        <?php foreach ($div['quality_policy']['principles'] as $principle): ?>
          <li><?= e($principle) ?></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<!-- Product Portfolio & Manufacturing Process -->
<section class="page-band page-band--obsidian" id="electronics-products" data-header-surface="dark">
  <div class="container">
    <div class="products-showcase" style="padding-top: 0;">
      <div class="products-showcase__head">
        <div>
          <h2 class="products-showcase__title">Products &amp; Electronic Assemblies</h2>
        </div>
        <p class="products-showcase__note">
          Product assemblies, control cards, power conversion modules, and indoor systems documented in the Shree Saadhana Technology company report.
        </p>
      </div>

      <div class="product-specimens">
        <?php foreach ($div['products'] as $product): ?>
          <article class="product-specimen">
            <div class="product-specimen__media">
              <?= render_picture(
                  $product['image'],
                  $product['image_jpg'],
                  $product['alt'],
                  '',
                  (int) $product['width'],
                  (int) $product['height'],
                  true
              ) ?>
            </div>
            <div>
              <div class="product-specimen__meta">
                <span class="product-specimen__code"><?= e($product['code']) ?></span>
                <span class="product-specimen__cat"><?= e($product['category']) ?></span>
              </div>
              <h3 class="product-specimen__name"><?= e($product['name']) ?></h3>
              <p class="product-specimen__desc"><?= e($product['description']) ?></p>
              <ul class="product-specimen__highlights">
                <?php foreach ($product['highlights'] as $hl): ?>
                  <li><?= e($hl) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="workflow-showcase">
      <div class="workflow-showcase__head">
        <div>
          <h2 class="workflow-showcase__title">Manufacturing &amp; Quality Workflow</h2>
        </div>
        <p class="workflow-showcase__lead">
          Seven sequential operational stages from circuit layout and stores procurement through wave soldering, multi-method inspection, ESD-safe packaging, and delivery.
        </p>
      </div>

      <div class="workflow-sequence">
        <?php foreach ($div['process_steps'] as $step): ?>
          <?php $hasThumb = !empty($step['image']); ?>
          <article class="workflow-stage <?= $hasThumb ? '' : 'workflow-stage--text-only' ?>">
            <div class="workflow-stage__num"><?= e($step['step']) ?></div>
            <div>
              <h3 class="workflow-stage__title"><?= e($step['title']) ?></h3>
              <p class="workflow-stage__text"><?= e($step['text']) ?></p>
            </div>
            <?php if ($hasThumb): ?>
              <div class="workflow-stage__thumb">
                <?= render_picture(
                    $step['image'],
                    $step['image_jpg'],
                    $step['image_alt'] ?: $step['title'],
                    '',
                    600,
                    340,
                    true
                ) ?>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Services, Applications Served & Technology Adoption -->
<section class="page-band page-band--forest" data-header-surface="dark">
  <div class="container">
    <h2 style="font-size: var(--text-h2); color: var(--color-white); margin-bottom: 0.75rem;">
      Services, Applications &amp; Technology Adoption
    </h2>
    <p style="color: var(--text-on-dark-muted); max-width: 66ch;">
      Our semi-automatic manufacturing discipline combines manual component placement versatility with wave soldering precision, dedicated visual/magnified/continuity/functional QC inspection (plus rework verification), and an ERP system recording customer, financial, employee, and daily operational data.
    </p>

    <div class="services-grid">
      <?php foreach ($div['services'] as $svc): ?>
        <article class="service-panel">
          <h3 class="service-panel__title"><?= e($svc['title']) ?></h3>
          <p class="service-panel__detail"><?= e($svc['detail']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <h3 style="font-size: var(--text-h3); color: var(--color-white); margin: 3rem 0 1.25rem;">
      Applications &amp; Industry Uses
    </h3>
    <div class="services-grid">
      <?php foreach ($div['applications'] as $app): ?>
        <article class="service-panel">
          <h4 class="service-panel__title" style="font-size: 1.1rem;"><?= e($app['title']) ?></h4>
          <p class="service-panel__detail"><?= e($app['detail']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Electronics Division Enquiry Form -->
<section class="page-band page-band--ivory theme-ivory" id="electronics-enquiry" data-header-surface="ivory">
  <div class="container">
    <?php
    $enquiryFormId = 'electronics-enquiry-form';
    $preselectedCategory = 'electronics';
    $enquiryHeading = 'Request PCB Assembly or Electronics Manufacturing';
    $enquiryIntro = 'Share your schematic scope, batch requirements, control card inquiry, or power module specifications with our Mysuru manufacturing unit.';
    require __DIR__ . '/../includes/enquiry-section.php';
    ?>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
