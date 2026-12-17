<?php
/**
 * Contact & Routed Business Enquiries Hub
 */

declare(strict_types=1);

$needsSession = true;
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/brand-mark.php';

$pageTitle = 'Contact & Business Enquiries | Shree Saadhana Group of Companies';
$pageDescription = 'Submit enquiries to Shree Saadhana Group of Companies across General Group, Electronics Manufacturing (Mysuru), Education, Construction & Development, and Hospitality.';
$pageCanonical = canonical_url('/contact.php');
$headerStartTheme = 'ivory';
$bodyClass = 'page-contact';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--ivory" data-header-surface="ivory">
  <div class="container page-hero__content">
    <h1 class="page-hero__title">Contact &amp; Business Enquiries.</h1>
    <p class="page-hero__lead">
      Reach our Mysuru electronics manufacturing desk directly or submit an enquiry for any of the group’s developing expansion ventures.
    </p>
  </div>
</section>

<section class="page-band page-band--ivory theme-ivory" data-header-surface="ivory">
  <div class="container">
    <?php
    $enquiryFormId = 'contact-page-form';
    $enquiryHeading = 'Direct Corporate Enquiry';
    $enquiryIntro = 'Every enquiry category is validated and routed appropriately. Please specify your requirements clearly.';
    require __DIR__ . '/includes/enquiry-section.php';
    ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
