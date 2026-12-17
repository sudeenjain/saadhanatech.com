<?php
/**
 * Homepage — SHREE SAADHANA GROUP OF COMPANIES
 */

declare(strict_types=1);

$needsSession = true;
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/brand-mark.php';

$pageTitle = $config['seo']['default_title'];
$pageDescription = $config['seo']['default_description'];
$headerStartTheme = 'transparent-dark';
$bodyClass = 'page-home';
$showIntro = true;
$preloadHero = true;

$orgSchema = [
    '@context' => 'https://schema.org',
    '@type'    => 'Organization',
    'name'     => 'Shree Saadhana Group of Companies',
    'url'      => canonical_url('/'),
    'logo'     => canonical_url('/assets/images/brand/saadhana-logo-white-bg.png'),
    'subOrganization' => [
        '@type'        => 'Organization',
        'name'         => 'Shree Saadhana Technology',
        'foundingDate' => '2015',
        'founder'      => [
            '@type' => 'Person',
            'name'  => 'Mr. Kumar D',
        ],
        'address' => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => '431/A/90, Behind SBI Bank, Hebbal Industrial Estate',
            'addressLocality' => 'Mysuru',
            'addressRegion'   => 'Karnataka',
            'postalCode'      => '570016',
            'addressCountry'  => 'IN',
        ],
    ],
];
$extraJsonLd = json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$electronics = $divisions['electronics-manufacturing'];
$divisionCount = count($divisions);
$operatingCount = count(array_filter($divisions, static fn (array $d): bool => ($d['status_type'] ?? '') === 'operating'));
$developingCount = $divisionCount - $operatingCount;
$divisionsHeadline = $divisionCount === 4 ? 'Four Industries. One Group.' : ($divisionCount . ' Industries. One Group.');
$divisionsSubtitle = $developingCount > 0
    ? sprintf(
        'Anchored in %d active operating %s—paired with %d developing group expansion %s.',
        $operatingCount,
        $operatingCount === 1 ? 'division' : 'divisions',
        $developingCount,
        $developingCount === 1 ? 'venture' : 'ventures'
    )
    : 'Operating divisions unified under Shree Saadhana Group of Companies.';

$foundationValues = [
    [
        'name' => 'Integrity',
        'desc' => 'Transparent business governance, honest disclosures across every stage of group growth, and straightforward partner accountability.',
    ],
    [
        'name' => 'Quality',
        'desc' => 'Stage-by-stage manufacturing discipline, documented verification, and durable engineering built to uphold client reliability.',
    ],
    [
        'name' => 'Responsibility',
        'desc' => 'Respect for workplace safety, ESD-protected craft, ethical practices, and sustainable operations aligned with MSME ZED principles.',
    ],
    [
        'name' => 'Innovation',
        'desc' => 'Pragmatic technology adoption—combining skilled craftsmanship with semi-automatic production, ERP tracking, and custom product development.',
    ],
    [
        'name' => 'Long-term vision',
        'desc' => 'Patient expansion into new sectors grounded in operational readiness rather than rushed claims.',
    ],
    [
        'name' => 'Customer commitment',
        'desc' => 'Timely delivery, responsive technical support, and enduring industrial relationships built in Mysuru since 2015.',
    ],
];

require __DIR__ . '/includes/header.php';
?>

<section class="brand-intro" id="brand-intro" role="dialog" aria-modal="true" aria-label="Shree Saadhana Brand Introduction" hidden>
  <button type="button" class="brand-intro__skip" id="brand-intro-skip">Skip Intro</button>
  <div class="brand-intro__stage">
    <div class="brand-intro__emblem">
      <?= render_ribbon_svg('brand-intro__svg', false, 'intro-ribbon-svg') ?>
      <div class="brand-intro__original-overlay" aria-hidden="true">
        <?= render_picture(
            '/assets/images/brand/saadhana-logo-white-bg.webp',
            '/assets/images/brand/saadhana-logo-white-bg.png',
            'Shree Saadhana Technology original logo',
            'brand-intro__original-img',
            715,
            524,
            false
        ) ?>
      </div>
    </div>
    <div class="brand-intro__parent-lockup">
      <div class="brand-intro__parent-line" aria-hidden="true"></div>
      <div class="brand-intro__parent-name">SHREE SAADHANA</div>
      <div class="brand-intro__parent-sub">GROUP OF COMPANIES</div>
    </div>
    <div class="brand-intro__statement">
      <p class="brand-intro__statement-main">Building Beyond Boundaries.</p>
      <p class="brand-intro__statement-sub">One vision. Multiple industries. A future built together.</p>
    </div>
  </div>
</section>

<section class="hero-chapter" id="hero" data-header-surface="transparent-dark">
  <div class="hero-chapter__media">
    <?= render_picture(
        '/assets/images/hero/hero-campus.webp',
        '/assets/images/hero/hero-campus.jpg',
        'Precision industrial architecture representing Shree Saadhana Group of Companies',
        'hero-chapter__img',
        1344,
        756,
        false,
        '',
        '/assets/images/hero/hero-campus-960.webp',
        '100vw'
    ) ?>
    <div class="hero-chapter__scrim" aria-hidden="true"></div>
  </div>

  <div class="container hero-chapter__content">
    <h1 class="hero-chapter__title">
      <span class="word-wrap"><span class="word-inner">An</span></span>
      <span class="word-wrap"><span class="word-inner">Ambition</span></span>
      <span class="word-wrap"><span class="word-inner word-accent">Beyond</span></span>
      <span class="word-wrap"><span class="word-inner">One</span></span>
      <span class="word-wrap"><span class="word-inner">Industry.</span></span>
    </h1>

    <p class="hero-chapter__lead">
      Shree Saadhana brings together diverse business ambitions under one vision — creating opportunities across manufacturing, education, development and hospitality.
    </p>

    <div class="hero-chapter__actions">
      <a href="#businesses-showcase" class="btn btn--primary">Explore Group Divisions</a>
      <a href="#contact-enquiries" class="btn btn--outline-light">Business Enquiries</a>
    </div>
  </div>

  <a href="#our-vision" class="hero-chapter__scroll-cue" aria-label="Scroll to Group Vision">
    <span>Scroll</span>
    <span class="hero-chapter__scroll-line" aria-hidden="true"></span>
  </a>
</section>

<section class="vision-chapter" id="our-vision" data-header-surface="dark">
  <div class="vision-chapter__stage">
    <div class="container vision-chapter__grid">
      <div class="vision-chapter__geometric">
        <div class="vision-chapter__emblem">
          <?= render_ribbon_svg('ribbon-svg ribbon-svg--vision', true) ?>
        </div>
      </div>

      <div class="vision-chapter__story">
        <p class="vision-chapter__prompt">Shree Saadhana Vision</p>

        <div class="vision-statements" data-vision-statements>
          <article class="vision-statement is-active" id="vision-panel-0" role="tabpanel" aria-labelledby="vision-tab-0" data-stage="0">
            <h2 class="vision-statement__headline"><em>Growth</em> Begins With Vision.</h2>
            <p class="vision-statement__sub">Every enduring enterprise starts with a clear conviction—rooted in industrial discipline and built to evolve across generations.</p>
          </article>
          <article class="vision-statement" id="vision-panel-1" role="tabpanel" aria-labelledby="vision-tab-1" data-stage="1">
            <h2 class="vision-statement__headline">Vision becomes <em>action</em>.</h2>
            <p class="vision-statement__sub">Since 2015 in Mysuru, electronics engineering and daily manufacturing precision have translated intent into dependable products.</p>
          </article>
          <article class="vision-statement" id="vision-panel-2" role="tabpanel" aria-labelledby="vision-tab-2" data-stage="2">
            <h2 class="vision-statement__headline">Action creates <em>opportunity</em>.</h2>
            <p class="vision-statement__sub">Operational stability unlocks responsible expansion—extending our standards into learning, spatial development, and hospitality.</p>
          </article>
          <article class="vision-statement" id="vision-panel-3" role="tabpanel" aria-labelledby="vision-tab-3" data-stage="3">
            <h2 class="vision-statement__headline">Opportunity builds a <em>legacy</em>.</h2>
            <p class="vision-statement__sub">Different industries united by one ribbon of integrity, measured craftsmanship, and shared human commitment.</p>
          </article>
        </div>

        <div class="vision-stepper" aria-label="Vision Sequence Progress">
          <div class="vision-stepper__line-track" aria-hidden="true">
            <div class="vision-stepper__line-fill" id="vision-line-fill"></div>
          </div>
          <div class="vision-stepper__controls" role="tablist" aria-label="Group Vision Stages">
            <button type="button" class="vision-step-btn is-active" id="vision-tab-0" role="tab" aria-selected="true" aria-controls="vision-panel-0" data-vision-step="0">
              <span class="vision-step-btn__num">01</span>
              <span class="vision-step-btn__label">Vision</span>
            </button>
            <button type="button" class="vision-step-btn" id="vision-tab-1" role="tab" aria-selected="false" aria-controls="vision-panel-1" data-vision-step="1">
              <span class="vision-step-btn__num">02</span>
              <span class="vision-step-btn__label">Action</span>
            </button>
            <button type="button" class="vision-step-btn" id="vision-tab-2" role="tab" aria-selected="false" aria-controls="vision-panel-2" data-vision-step="2">
              <span class="vision-step-btn__num">03</span>
              <span class="vision-step-btn__label">Opportunity</span>
            </button>
            <button type="button" class="vision-step-btn" id="vision-tab-3" role="tab" aria-selected="false" aria-controls="vision-panel-3" data-vision-step="3">
              <span class="vision-step-btn__num">04</span>
              <span class="vision-step-btn__label">Legacy</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="divisions-chapter" id="businesses-showcase" data-header-surface="ivory">
  <div class="divisions-chapter__header">
    <div class="container">
      <div class="divisions-chapter__header-grid">
        <div>
          <h2 class="divisions-chapter__title"><?= e($divisionsHeadline) ?></h2>
        </div>
        <div>
          <p class="divisions-chapter__subtitle">
            <?= e($divisionsSubtitle) ?>
          </p>
        </div>
      </div>

      <nav class="divisions-chapter__nav-rail" aria-label="Jump to division chapter">
        <?php foreach ($divisions as $slug => $div): ?>
          <a href="#division-<?= e($slug) ?>" class="division-jump-pill">
            <span class="division-jump-pill__num"><?= e($div['order']) ?></span>
            <span><?= e($div['short_label']) ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
    </div>
  </div>

  <?php
  $themeCycle = ['operating', 'ivory', 'obsidian', 'deep'];
  $index = 0;
  foreach ($divisions as $slug => $div):
      if ($div['status_type'] === 'operating') {
          $bandTheme = ($index === 0) ? 'operating' : 'obsidian';
      } else {
          $bandTheme = $themeCycle[$index % count($themeCycle)];
          if ($bandTheme === 'operating') {
              $bandTheme = 'deep';
          }
      }
      $headerSurface = $bandTheme === 'ivory' ? 'ivory' : 'dark';
      $reverseClass = ($index % 2 === 1) ? 'division-band--reverse' : '';
      $btnClass = $bandTheme === 'ivory' ? 'btn--dark' : 'btn--primary';
      $index++;
  ?>
  <article class="division-band division-band--<?= e($bandTheme) ?> <?= e($reverseClass) ?>"
           id="division-<?= e($slug) ?>"
           data-header-surface="<?= e($headerSurface) ?>">
    <div class="container division-band__grid">
      <div class="division-band__visual">
        <?php if ($slug === 'electronics-manufacturing'): ?>
          <div class="electronics-specimen-collage">
            <figure class="specimen-tile specimen-tile--wide">
              <?= render_picture(
                  '/assets/images/electronics/factory-hebbal-mysuru.webp',
                  '/assets/images/electronics/factory-hebbal-mysuru.jpg',
                  'Shree Saadhana Technology factory exterior at Hebbal Industrial Estate, Mysuru',
                  '',
                  1600,
                  616,
                  true
              ) ?>
              <figcaption class="specimen-tile__caption">Hebbal Industrial Estate Facility, Mysuru (Est. 2015)</figcaption>
            </figure>
            <figure class="specimen-tile">
              <?= render_picture(
                  '/assets/images/process/process-wave-soldering-machine.webp',
                  '/assets/images/process/process-wave-soldering-machine.jpg',
                  'Wave soldering machine process illustration',
                  '',
                  544,
                  250,
                  true
              ) ?>
              <figcaption class="specimen-tile__caption">Wave Soldering Process</figcaption>
            </figure>
            <figure class="specimen-tile">
              <?= render_picture(
                  '/assets/images/electronics/product-pcb-assemblies.webp',
                  '/assets/images/electronics/product-pcb-assemblies.jpg',
                  'Assembled industrial printed circuit boards',
                  '',
                  550,
                  382,
                  true
              ) ?>
              <figcaption class="specimen-tile__caption">PCB Assemblies</figcaption>
            </figure>
          </div>
        <?php else: ?>
          <figure class="division-band__frame">
            <?= render_picture(
                $div['cover_image'],
                $div['cover_image_fallback'] ?? $div['cover_image'],
                $div['cover_alt'],
                'division-band__img',
                1344,
                756,
                true,
                '',
                $div['cover_image_960'] ?? '',
                '(max-width: 1023px) 100vw, 52vw'
            ) ?>
            <?php if (!empty($div['cover_caption'])): ?>
              <figcaption class="division-band__caption"><?= e($div['cover_caption']) ?></figcaption>
            <?php endif; ?>
          </figure>
        <?php endif; ?>
      </div>

      <div class="division-band__body">
        <div class="division-band__meta-row">
          <span class="division-band__order">DIVISION <?= e($div['order']) ?></span>
          <span class="status-pill status-pill--<?= e($div['status_type']) ?>"><?= e($div['status_label']) ?></span>
        </div>

        <h3 class="division-band__title"><?= e($div['name']) ?></h3>
        <p class="division-band__lead"><?= e($div['headline_lead']) ?></p>
        <p class="division-band__desc"><?= e($div['summary']) ?></p>

        <?php if (!empty($div['categories'])): ?>
          <ul class="division-band__scope">
            <?php foreach (array_slice($div['categories'], 0, 4) as $catItem): ?>
              <li><?= e($catItem) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <a href="<?= e(url($div['route'])) ?>" class="btn <?= e($btnClass) ?>">
          <span><?= e($div['cta_label']) ?></span>
          <svg width="16" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
            <path d="M1 6H15M15 6L10 1M15 6L10 11" stroke="currentColor" stroke-width="1.6"/>
          </svg>
        </a>
      </div>
    </div>
  </article>
  <?php endforeach; ?>
</section>

<section class="foundation-chapter theme-ivory" id="foundation" data-header-surface="ivory">
  <div class="container">
    <div class="foundation-chapter__top">
      <h2 class="foundation-chapter__title">Values That Anchor Every Venture.</h2>
      <p class="foundation-chapter__lead">
        Whether assembling industrial electronics today or preparing future enterprises, Shree Saadhana Group is governed by practical principles earned on the factory floor.
      </p>
    </div>

    <div class="foundation-list">
      <?php foreach ($foundationValues as $val): ?>
        <article class="foundation-item">
          <div class="foundation-item__header">
            <span class="foundation-item__square" aria-hidden="true"></span>
            <h3 class="foundation-item__name"><?= e($val['name']) ?></h3>
          </div>
          <p class="foundation-item__desc"><?= e($val['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="electronics-detail" id="shree-saadhana-technology" data-header-surface="dark">
  <div class="container">
    <div class="electronics-detail__intro">
      <div>
        <span class="status-pill status-pill--operating"><?= e($electronics['status_label']) ?></span>
        <h2 class="electronics-detail__title">Shree Saadhana Technology</h2>
        <p class="electronics-detail__copy">
          Founded in 2015 by Mr. Kumar D and situated at Hebbal Industrial Estate, Mysuru, Shree Saadhana Technology is our operating electronics manufacturing enterprise—specializing in PCB design and layout, electronic component assembly, wave soldering, and stage-by-stage inspection and testing.
        </p>
        <p class="electronics-detail__copy">
          Through a balanced semi-automatic manufacturing model combining manual component placement flexibility with wave soldering consistency and ERP operational records, the unit supplies direct orders and client job-work across Mysuru and nearby industrial areas.
        </p>

        <div class="facts-ribbon">
          <?php foreach ($electronics['facts'] as $fact): ?>
            <div>
              <span class="facts-ribbon__label"><?= e($fact['label']) ?></span>
              <span class="facts-ribbon__value"><?= e($fact['value']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="facility-showcase">
        <figure class="facility-showcase__primary">
          <?= render_picture(
              '/assets/images/electronics/factory-hebbal-mysuru.webp',
              '/assets/images/electronics/factory-hebbal-mysuru.jpg',
              'Shree Saadhana Technology manufacturing facility at Hebbal Industrial Estate, Mysuru',
              '',
              1600,
              616,
              true
          ) ?>
          <figcaption class="facility-showcase__caption">
            Shree Saadhana Technology unit at Hebbal Industrial Estate, Mysuru (Proprietorship · Factory / Manufacturing Unit).
          </figcaption>
        </figure>

        <div class="facility-showcase__credentials">
          <?= render_picture(
              $electronics['certificate']['image'],
              $electronics['certificate']['image_jpg'],
              $electronics['certificate']['alt'],
              'facility-showcase__cert-img',
              672,
              890,
              true
          ) ?>
          <div>
            <h3 class="facility-showcase__cert-title"><?= e($electronics['certificate']['title']) ?></h3>
            <p class="facility-showcase__cert-meta">
              Awarded under the Ministry of MSME Sustainable (ZED) Certification Scheme to Shree Saadhana Technologies, Hebbal Industrial Estate, Mysuru.<br>
              <strong>UDYAM:</strong> <?= e($electronics['certificate']['udyam']) ?> · <strong>NIC:</strong> <?= e($electronics['certificate']['nic']) ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="products-showcase">
      <div class="products-showcase__head">
        <div>
          <h2 class="products-showcase__title">Products &amp; Electronic Assemblies</h2>
        </div>
        <p class="products-showcase__note">
          Core product categories and assemblies built and supported at our Hebbal Industrial Estate unit in Mysuru.
        </p>
      </div>

      <div class="product-specimens">
        <?php foreach ($electronics['products'] as $product): ?>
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
          Each assembly moves sequentially from layout design and procurement through manual placement, wave soldering, inspection, ESD-safe packaging, and final delivery.
        </p>
      </div>

      <div class="workflow-sequence">
        <?php foreach ($electronics['process_steps'] as $step): ?>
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

      <div class="electronics-detail__cta-bar">
        <div>
          <h3 class="electronics-detail__cta-title">Explore Capabilities, Vision, Quality Policy &amp; Services</h3>
          <p class="electronics-detail__cta-sub">Inspect full manufacturing services, quality assurance methods, and request a custom PCB assembly quote.</p>
        </div>
        <a href="<?= e(url($electronics['route'])) ?>" class="btn btn--primary">Visit Electronics Division</a>
      </div>
    </div>
  </div>
</section>

<section class="about-group-chapter theme-ivory" id="about-group" data-header-surface="ivory">
  <div class="container about-group-chapter__grid">
    <div>
      <h2 class="about-group-chapter__statement">
        Built From Industrial Roots. Structured for Multi-Industry Growth.
      </h2>
      <div class="about-group-chapter__body">
        <p>
          Shree Saadhana Group of Companies brings together a decade of disciplined manufacturing operations in Mysuru with a clear long-term architecture for multi-sector expansion.
        </p>
        <p>
          Rather than treating expansion as mere branding, the group preserves transparency: Shree Saadhana Technology stands as our established operating cornerstone, while Education, Design &amp; Construction, and Hotels &amp; Hospitality are structured purposefully as developing group ventures.
        </p>
      </div>
      <div style="margin-top: 2rem;">
        <a href="<?= e(url('/about.php')) ?>" class="btn btn--dark">Read About the Group</a>
      </div>
    </div>

    <aside class="about-group-chapter__architecture">
      <h3 class="about-group-chapter__arch-title">Current Group Architecture</h3>
      <ul class="about-group-chapter__arch-list">
        <?php foreach ($divisions as $div): ?>
          <li class="about-group-chapter__arch-item">
            <span class="about-group-chapter__arch-name"><?= e($div['nav_title']) ?></span>
            <span class="status-pill status-pill--on-light status-pill--<?= e($div['status_type']) ?>">
              <?= e($div['status_label']) ?>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
      <p style="font-size: 0.9rem; color: var(--text-on-light-muted);">
        Our modular group foundation enables emerging divisions to mature independently while sharing unified corporate values and accountability.
      </p>
    </aside>
  </div>
</section>

<section class="future-vision-chapter" id="future-vision" data-header-surface="dark">
  <div class="container">
    <div class="future-vision-chapter__head">
      <h2 class="future-vision-chapter__title">Different Industries. Shared Ambition.</h2>
      <p class="future-vision-chapter__sub">
        Every business unit traces back to one recognizable mark—connecting manufacturing craft, knowledge, built spaces, and hospitality under one enduring identity.
      </p>
    </div>

    <div class="convergence-panels">
      <?php foreach ($divisions as $div): ?>
        <a href="<?= e(url($div['route'])) ?>" class="convergence-panel">
          <?= render_picture(
              $div['cover_image'],
              $div['cover_image_fallback'] ?? $div['cover_image'],
              $div['cover_alt'],
              'convergence-panel__bg',
              960,
              540,
              true,
              '',
              $div['cover_image_960'] ?? '',
              '(max-width: 767px) 100vw, 25vw'
          ) ?>
          <div class="convergence-panel__content">
            <span class="convergence-panel__order"><?= e($div['order']) ?></span>
            <h3 class="convergence-panel__title"><?= e($div['nav_title']) ?></h3>
            <div class="convergence-panel__status">
              <span class="status-pill status-pill--<?= e($div['status_type']) ?>"><?= e($div['status_label']) ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="convergence-anchor">
      <div class="convergence-anchor__ribbon">
        <?= render_ribbon_svg('ribbon-svg ribbon-svg--convergence', true) ?>
      </div>
      <div class="convergence-anchor__label">SHREE SAADHANA · GROUP OF COMPANIES</div>
    </div>
  </div>
</section>

<section class="contact-chapter theme-ivory" id="contact-enquiries" data-header-surface="ivory">
  <div class="container">
    <?php
    $enquiryFormId = 'home-enquiry-form';
    $preselectedCategory = 'general';
    require __DIR__ . '/includes/enquiry-section.php';
    ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
