<?php
/**
 * Homepage — SHREE SAADHANA GROUP OF COMPANIES
 * Cinematic 8-Chapter Scroll Experience + Custom Opening Brand Animation
 */

declare(strict_types=1);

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
    'foundingDate' => '2015',
    'founder'  => [
        '@type' => 'Person',
        'name'  => 'Mr. Kumar D',
    ],
    'address' => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => 'Plot No. 431/A/90, Behind SBI Bank, Hebbal Industrial Estate',
        'addressLocality' => 'Mysuru',
        'addressRegion'   => 'Karnataka',
        'postalCode'      => '570016',
        'addressCountry'  => 'IN',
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
        'desc' => 'Timely delivery, responsive technical support, and enduring industrial relationships built over a decade in Mysuru.',
    ],
];

require __DIR__ . '/includes/header.php';
?>

<!-- ======================================================================
     OPENING BRAND INTRODUCTION (Ivory Canvas -> Ribbon S -> Group Lockup)
     ====================================================================== -->
<section class="brand-intro" id="brand-intro" hidden aria-label="Shree Saadhana Brand Introduction">
  <button type="button" class="brand-intro__skip" id="brand-intro-skip">Skip Intro</button>
  <div class="brand-intro__stage">
    <div class="brand-intro__emblem">
      <?= render_ribbon_svg('brand-intro__svg', false, 'intro-ribbon-svg') ?>
    </div>
    <div class="brand-intro__wordmark-wrap">
      <?= render_picture(
          '/assets/images/brand/saadhana-wordmark.webp',
          '/assets/images/brand/saadhana-wordmark.png',
          'saadhana tech wordmark',
          'brand-intro__wordmark-img',
          715,
          123,
          false
      ) ?>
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

<!-- ======================================================================
     SECTION 01 — CINEMATIC HERO
     ====================================================================== -->
<section class="hero-chapter" id="hero" data-header-surface="transparent-dark">
  <div class="hero-chapter__media">
    <?= render_picture(
        '/assets/images/hero/hero-campus.webp',
        '/assets/images/hero/hero-campus.jpg',
        'Precision industrial architecture representing Shree Saadhana Group of Companies',
        'hero-chapter__img',
        1344,
        756,
        false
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

<!-- ======================================================================
     SECTION 02 — THE GROUP VISION (Pinned Storytelling)
     ====================================================================== -->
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
          <article class="vision-statement is-active" data-stage="0">
            <h2 class="vision-statement__headline"><em>Growth</em> Begins With Vision.</h2>
            <p class="vision-statement__sub">Every enduring enterprise starts with a clear conviction—rooted in industrial discipline and built to evolve across generations.</p>
          </article>
          <article class="vision-statement" data-stage="1">
            <h2 class="vision-statement__headline">Vision becomes <em>action</em>.</h2>
            <p class="vision-statement__sub">Since 2015 in Mysuru, electronics engineering and daily manufacturing precision have translated intent into dependable products.</p>
          </article>
          <article class="vision-statement" data-stage="2">
            <h2 class="vision-statement__headline">Action creates <em>opportunity</em>.</h2>
            <p class="vision-statement__sub">Operational stability unlocks responsible expansion—extending our standards into learning, spatial development, and hospitality.</p>
          </article>
          <article class="vision-statement" data-stage="3">
            <h2 class="vision-statement__headline">Opportunity builds a <em>legacy</em>.</h2>
            <p class="vision-statement__sub">Different industries united by one ribbon of integrity, measured craftsmanship, and shared human commitment.</p>
          </article>
        </div>

        <div class="vision-stepper" aria-label="Vision Sequence Progress">
          <div class="vision-stepper__line-track" aria-hidden="true">
            <div class="vision-stepper__line-fill" id="vision-line-fill"></div>
          </div>
          <div class="vision-stepper__controls" role="tablist">
            <button type="button" class="vision-step-btn is-active" role="tab" aria-selected="true" data-vision-step="0">
              <span class="vision-step-btn__num">01</span>
              <span class="vision-step-btn__label">Vision</span>
            </button>
            <button type="button" class="vision-step-btn" role="tab" aria-selected="false" data-vision-step="1">
              <span class="vision-step-btn__num">02</span>
              <span class="vision-step-btn__label">Action</span>
            </button>
            <button type="button" class="vision-step-btn" role="tab" aria-selected="false" data-vision-step="2">
              <span class="vision-step-btn__num">03</span>
              <span class="vision-step-btn__label">Opportunity</span>
            </button>
            <button type="button" class="vision-step-btn" role="tab" aria-selected="false" data-vision-step="3">
              <span class="vision-step-btn__num">04</span>
              <span class="vision-step-btn__label">Legacy</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 03 — INTRODUCING THE FOUR BUSINESSES
     ====================================================================== -->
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
          <!-- Authentic Multi-Specimen Manufacturing Photography from Supplied PDF -->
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
                  '/assets/images/electronics/manufacturing-assembly-line.webp',
                  '/assets/images/electronics/manufacturing-assembly-line.jpg',
                  'Precision electronic PCB component assembly operations',
                  '',
                  1086,
                  618,
                  true
              ) ?>
              <figcaption class="specimen-tile__caption">PCB Assembly &amp; Quality Inspection</figcaption>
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
              <figcaption class="specimen-tile__caption">Custom Assembled PCB Batches</figcaption>
            </figure>
          </div>
        <?php else: ?>
          <div class="division-band__frame">
            <?= render_picture(
                $div['cover_image'],
                $div['cover_image_960'] ?? $div['cover_image'],
                $div['cover_alt'],
                'division-band__img',
                1344,
                756,
                true
            ) ?>
          </div>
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

<!-- ======================================================================
     SECTION 04 — OUR FOUNDATION
     ====================================================================== -->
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

<!-- ======================================================================
     SECTION 05 — THE EXISTING BUSINESS IN DETAIL (SHREE SAADHANA TECHNOLOGY)
     ====================================================================== -->
<section class="electronics-detail" id="shree-saadhana-technology" data-header-surface="dark">
  <div class="container">
    <!-- Company Overview & Documentary Verification -->
    <div class="electronics-detail__intro">
      <div>
        <span class="status-pill status-pill--operating"><?= e($electronics['status_label']) ?></span>
        <h2 class="electronics-detail__title">Shree Saadhana Technology</h2>
        <p class="electronics-detail__copy">
          Founded in 2015 by Mr. Kumar D and situated at Hebbal Industrial Estate, Mysuru, Shree Saadhana Technology is our established electronics manufacturing enterprise—specializing in PCB design and layout, electronic component assembly, wave soldering, and rigorous quality testing for industrial and consumer power applications.
        </p>
        <p class="electronics-detail__copy">
          Through a disciplined semi-automatic production model that marries skilled manual assembly flexibility with wave soldering consistency and ERP-tracked workflows, the unit serves electrical equipment and industrial automation clients with customized, dependable hardware.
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
              '/assets/images/electronics/production-floor-facility.webp',
              '/assets/images/electronics/production-floor-facility.jpg',
              'Electronics production floor and assembly line equipment',
              '',
              1150,
              626,
              true
          ) ?>
          <figcaption class="facility-showcase__caption">
            Documented production floor adopting semi-automatic wave soldering alongside skilled manual PCB assembly and ERP operational tracking.
          </figcaption>
        </figure>

        <div class="facility-showcase__credentials">
          <?= render_picture(
              $electronics['certificate']['image'],
              '/assets/images/certificates/msme-zed-bronze-certificate.jpg',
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
              <strong>UDYAM:</strong> <?= e($electronics['certificate']['udyam']) ?> · <strong>Issued:</strong> <?= e($electronics['certificate']['issued']) ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Dedicated 5-Product Showcase -->
    <div class="products-showcase">
      <div class="products-showcase__head">
        <div>
          <h2 class="products-showcase__title">Documented Product Portfolio</h2>
        </div>
        <p class="products-showcase__note">
          Genuine assemblies and power control modules manufactured at our Mysuru facility—verified directly from company engineering records.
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

    <!-- 7-Stage Manufacturing Workflow -->
    <div class="workflow-showcase">
      <div class="workflow-showcase__head">
        <div>
          <h2 class="workflow-showcase__title">Seven-Stage Manufacturing Workflow</h2>
        </div>
        <p class="workflow-showcase__lead">
          Every board progresses through structured quality checkpoints—balancing manual placement versatility for custom orders with uniform wave soldering and ESD-protected delivery.
        </p>
      </div>

      <div class="workflow-sequence">
        <?php foreach ($electronics['process_steps'] as $step): ?>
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
                  $step['title'] . ' stage at Shree Saadhana Technology',
                  '',
                  600,
                  340,
                  true
              ) ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="electronics-detail__cta-bar">
        <div>
          <h3 class="electronics-detail__cta-title">Explore Technical Capabilities &amp; Quality Assurance</h3>
          <p class="electronics-detail__cta-sub">Inspect full manufacturing services, process controls, and request a custom PCB assembly quote.</p>
        </div>
        <a href="<?= e(url($electronics['route'])) ?>" class="btn btn--primary">Visit Electronics Division</a>
      </div>
    </div>
  </div>
</section>

<!-- ======================================================================
     SECTION 06 — ABOUT THE GROUP
     ====================================================================== -->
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

<!-- ======================================================================
     SECTION 07 — FUTURE VISION ("Different Industries. Shared Ambition.")
     ====================================================================== -->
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
              $div['cover_image_960'] ?? $div['cover_image'],
              $div['cover_alt'],
              'convergence-panel__bg',
              960,
              540,
              true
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

<!-- ======================================================================
     SECTION 08 — CONTACT AND BUSINESS ENQUIRIES
     ====================================================================== -->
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
