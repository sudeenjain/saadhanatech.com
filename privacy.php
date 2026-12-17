<?php
/**
 * Privacy & Business Enquiry Notice — Shree Saadhana Group of Companies
 */

declare(strict_types=1);

$needsSession = false;
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/brand-mark.php';

$pageTitle = 'Privacy & Enquiry Notice | Shree Saadhana Group of Companies';
$pageDescription = 'How Shree Saadhana Group of Companies handles business enquiry submissions, data protection, and corporate disclosures.';
$pageCanonical = canonical_url('/privacy.php');
$headerStartTheme = 'ivory';
$bodyClass = 'page-privacy';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--ivory" data-header-surface="ivory">
  <div class="container page-hero__content">
    <h1 class="page-hero__title">Privacy &amp; Enquiry Notice.</h1>
    <p class="page-hero__lead">
      Transparency regarding information submitted through business enquiry forms on this corporate website.
    </p>
  </div>
</section>

<section class="page-band page-band--ivory theme-ivory" data-header-surface="ivory">
  <div class="container" style="max-width: 820px;">
    <h2 style="font-size: var(--text-h3); color: var(--color-green-forest); margin-bottom: 1rem;">1. Purpose of Enquiry Information</h2>
    <p style="color: var(--text-on-light-muted); margin-bottom: 1.75rem;">
      Details provided in the contact and division enquiry forms—such as your name, organization, email address, phone number, and project message—are collected solely to route and respond to your business enquiry across Shree Saadhana Group of Companies and Shree Saadhana Technology (Mysuru).
    </p>

    <h2 style="font-size: var(--text-h3); color: var(--color-green-forest); margin-bottom: 1rem;">2. Cookies &amp; Session Usage</h2>
    <p style="color: var(--text-on-light-muted); margin-bottom: 1.75rem;">
      Pages containing enquiry forms use strictly necessary first-party session cookies for form security tokens and spam rate-limiting. Session storage is also used strictly on the browser to remember whether you have already viewed or skipped the opening brand animation during your current visit. No third-party advertising trackers or analytics cookies are loaded.
    </p>

    <h2 style="font-size: var(--text-h3); color: var(--color-green-forest); margin-bottom: 1rem;">3. Business Status Disclosures</h2>
    <p style="color: var(--text-on-light-muted); margin-bottom: 2rem;">
      Shree Saadhana Technology (Hebbal Industrial Estate, Mysuru, est. 2015) is the group’s active operating manufacturing unit. Education, Design, Construction &amp; Land Development, and Hotels &amp; Hospitality are presented as developing group ventures; architectural visuals shown for developing divisions are illustrative concepts rather than operational properties.
    </p>

    <a href="<?= e(url('/contact.php')) ?>" class="btn btn--dark">Return to Contact &amp; Enquiries</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
