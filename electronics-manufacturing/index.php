<?php
/**
 * Dedicated Landing Page — Electronics Manufacturing (Shree Saadhana Technology)
 * Route: /electronics-manufacturing/
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/brand-mark.php';

$div = $divisions['electronics-manufacturing'];
$pageTitle = $div['seo']['title'];
$pageDescription = $div['seo']['description'];
$pageCanonical = canonical_url($div['route']);
$pageOgImage = canonical_url('/assets/images/electronics/factory-hebbal-mysuru.jpg');
$headerStartTheme = 'transparent-dark';
$bodyClass = 'page-division page-electronics';

require __DIR__ . '/../includes/header.php';
?>

<section class="page-hero" data-header-surface="transparent-dark">
  <div class="page-hero__bg">
    <?= render_picture(
        '/assets/images/electronics/factory-hebbal-mysuru.webp',
        '/assets/images/electronics/factory-hebbal-mysuru.jpg',
        $div['cover_alt'],
        '',
        1600,
        616,
        false
    ) ?>
  </div>
  <div class="container page-hero__content">
    <div class="page-hero__meta">
      <span class="status-pill status-pill--operating"><?= e($div['status_label']) ?></span>
      <span style="font-size: 0.85rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--color-gold); font-weight: 700;">
        <?= e($div['legal_note']) ?>
      </span>
    </div>
    <h1 class="page-hero__title"><?= e($div['display_title']) ?></h1>
    <p class="page-hero__lead"><?= e($div['headline_lead']) ?> — <?= e($div['summary']) ?></p>
  </div>
</section>

<!-- Company Introduction & Verified Operations Facts -->
<section class="page-band page-band--ivory theme-ivory" data-header-surface="ivory">
  <div class="container editorial-split">
    <div>
      <h2 class="editorial-split__heading">Established Manufacturing Craft Since 2015</h2>
      <p style="font-size: var(--text-lead); color: var(--text-on-light-muted); margin-bottom: 1.25rem;">
        Operating from Plot No. 431/A/90 behind SBI Bank at Hebbal Industrial Estate, Mysuru, Shree Saadhana Technology (founded by Mr. Kumar D) supports industrial, electrical protection, and OEM electronics partners across Karnataka and India.
      </p>
      <p style="color: var(--text-on-light-muted); margin-bottom: 1.5rem;">
        The company focuses on Printed Circuit Board (PCB) layout and manufacturing, precision electronic component assembly, semi-automatic wave soldering, hand soldering, and strict functional testing—handling direct supply and customized client job-work orders reliably.
      </p>

      <ul class="scope-tags">
        <?php foreach ($div['categories'] as $cap): ?>
          <li><?= e($cap) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div>
      <div style="background: var(--color-white); border: 1px solid var(--border-light); border-top: 3px solid var(--color-green-primary); padding: 2rem;">
        <h3 style="font-size: 1.25rem; color: var(--color-green-forest); margin-bottom: 1.25rem;">Verified Unit Profile &amp; Credentials</h3>
        <dl style="display: grid; grid-template-columns: 1fr; gap: 0.9rem; margin: 0;">
          <?php foreach ($div['facts'] as $fact): ?>
            <div style="display: flex; justify-content: space-between; gap: 1rem; padding-bottom: 0.7rem; border-bottom: 1px solid var(--border-light);">
              <dt style="font-weight: 700; color: var(--color-green-forest); font-size: 0.88rem;"><?= e($fact['label']) ?></dt>
              <dd style="margin: 0; color: var(--text-on-light-muted); font-size: 0.92rem; text-align: right;"><?= e($fact['value']) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>

        <div style="display: grid; grid-template-columns: 100px 1fr; gap: 1.15rem; align-items: center; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--border-light);">
          <?= render_picture(
              $div['certificate']['image'],
              '/assets/images/certificates/msme-zed-bronze-certificate.jpg',
              $div['certificate']['alt'],
              '',
              672,
              890,
              true
          ) ?>
          <div>
            <strong style="display: block; color: var(--color-green-forest); font-size: 0.96rem;"><?= e($div['certificate']['title']) ?></strong>
            <span style="display: block; font-size: 0.84rem; color: var(--text-on-light-muted); margin-top: 0.25rem;">
              Ministry of MSME Scheme · <?= e($div['certificate']['udyam']) ?> · Issued <?= e($div['certificate']['issued']) ?>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Product Portfolio & Manufacturing Process -->
<section class="page-band page-band--obsidian" data-header-surface="dark">
  <div class="container">
    <div class="products-showcase" style="padding-top: 0;">
      <div class="products-showcase__head">
        <div>
          <h2 class="products-showcase__title">Product Portfolio</h2>
        </div>
        <p class="products-showcase__note">
          Genuine electronic assemblies, control cards, power conversion modules, and air purification systems documented at Shree Saadhana Technology.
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

    <!-- Manufacturing Workflow -->
    <div class="workflow-showcase">
      <div class="workflow-showcase__head">
        <div>
          <h2 class="workflow-showcase__title">Manufacturing Process</h2>
        </div>
        <p class="workflow-showcase__lead">
          Seven sequential stages from schematic layout through wave soldering, multi-point inspection, ESD packaging, and delivery.
        </p>
      </div>

      <div class="workflow-sequence">
        <?php foreach ($div['process_steps'] as $step): ?>
          <article class="workflow-stage">
            <div class="workflow-stage__num"><?= e($step['step']) ?></div>
            <div>
              <h3 class="workflow-stage__title"><?= e($step['title']) ?></h3>
              <p class="workflow-stage__text"><?= e($step['text']) ?></p>
            </div>
            <div class="workflow-stage__thumb">
              <?= render_picture(
                  $step['image'],
                  str_replace('.webp', '.jpg', $step['image']),
                  $step['title'],
                  '',
                  600,
                  340,
                  true
              ) ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Services, Quality Assurance & Technology Adoption -->
<section class="page-band page-band--forest" data-header-surface="dark">
  <div class="container">
    <h2 style="font-size: var(--text-h2); color: var(--color-white); margin-bottom: 0.75rem;">
      Services, Quality Assurance &amp; Technology Adoption
    </h2>
    <p style="color: var(--text-on-dark-muted); max-width: 62ch;">
      Our semi-automatic manufacturing discipline combines trained technicians, wave soldering uniformity, and ERP operational traceability (covering customer records, financial transactions, employee records, and daily activity).
    </p>

    <div class="services-grid">
      <?php foreach ($div['services'] as $svc): ?>
        <article class="service-panel">
          <h3 class="service-panel__title"><?= e($svc['title']) ?></h3>
          <p class="service-panel__detail"><?= e($svc['detail']) ?></p>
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
