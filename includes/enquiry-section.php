<?php
/**
 * Reusable Routed Business Enquiry Form Component
 *
 * Expects optional `$preselectedCategory` (general|electronics|education|development|hospitality)
 * and `$sectionTitle` / `$sectionSubtitle`.
 */

declare(strict_types=1);

$categories = get_enquiry_categories();
$preselected = $preselectedCategory ?? ($_GET['category'] ?? 'general');
if (!array_key_exists($preselected, $categories)) {
    $preselected = 'general';
}
$formId = $enquiryFormId ?? 'group-enquiry-form';
$sourcePage = $enquirySource ?? current_path();
$sectionHeading = $enquiryHeading ?? 'Start a Conversation With Shree Saadhana.';
$sectionIntro = $enquiryIntro ?? 'Select the appropriate business enquiry route so your message reaches the relevant corporate or electronics manufacturing desk.';
?>
<div class="enquiry-shell" data-enquiry-wrapper>
  <div class="enquiry-shell__aside">
    <h2 class="enquiry-shell__title"><?= e($sectionHeading) ?></h2>
    <p class="enquiry-shell__intro"><?= e($sectionIntro) ?></p>

    <div class="enquiry-categories-preview" aria-label="Available enquiry categories">
      <p class="enquiry-categories-preview__label">Enquiry Routing Channels</p>
      <ul class="enquiry-categories-preview__list">
        <?php foreach ($categories as $catKey => $catMeta): ?>
          <li>
            <button type="button"
                    class="enquiry-cat-chip <?= $preselected === $catKey ? 'is-selected' : '' ?>"
                    data-select-category="<?= e($catKey) ?>"
                    data-form-target="<?= e($formId) ?>">
              <span class="enquiry-cat-chip__dot" aria-hidden="true"></span>
              <span><?= e($catMeta['label']) ?></span>
            </button>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="enquiry-office-block">
      <h3 class="enquiry-office-block__heading">Manufacturing &amp; Corporate Unit</h3>
      <p class="enquiry-office-block__line"><strong>Shree Saadhana Technology</strong> (Est. 2015 · Proprietorship)</p>
      <p class="enquiry-office-block__line"><?= e($config['contact']['unit_address']) ?></p>
      <?php if (!empty($config['contact']['email'])): ?>
        <p class="enquiry-office-block__line">
          <a href="mailto:<?= e($config['contact']['email']) ?>"><?= e($config['contact']['email']) ?></a>
        </p>
      <?php endif; ?>
      <?php if (!empty($config['contact']['phone'])): ?>
        <p class="enquiry-office-block__line">
          <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $config['contact']['phone'])) ?>"><?= e($config['contact']['phone']) ?></a>
        </p>
      <?php endif; ?>
      <?php if (!empty($config['contact']['whatsapp'])): ?>
        <p class="enquiry-office-block__line">
          <a href="https://wa.me/<?= e($config['contact']['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Corporate Desk</a>
        </p>
      <?php endif; ?>
    </div>
  </div>

  <div class="enquiry-shell__form-wrap">
    <form class="enquiry-form"
          id="<?= e($formId) ?>"
          action="<?= e(url('/api/enquiry.php')) ?>"
          method="post"
          novalidate
          data-enquiry-form>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="source_page" value="<?= e($sourcePage) ?>">
      <input type="hidden" name="form_timing" value="<?= e(form_timing_token()) ?>">

      <!-- Honeypot spam trap -->
      <div class="hp-field" aria-hidden="true">
        <label for="<?= e($formId) ?>-website">Leave this field blank</label>
        <input type="text" id="<?= e($formId) ?>-website" name="website_url" tabindex="-1" autocomplete="off">
      </div>

      <div class="form-grid">
        <div class="form-field form-field--full">
          <label class="form-label" for="<?= e($formId) ?>-category">Enquiry Category <span aria-hidden="true">*</span></label>
          <select class="form-control form-control--select" id="<?= e($formId) ?>-category" name="category" required>
            <?php foreach ($categories as $catKey => $catMeta): ?>
              <option value="<?= e($catKey) ?>" <?= $preselected === $catKey ? 'selected' : '' ?>>
                <?= e($catMeta['label']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <span class="form-error" data-error-for="category" role="alert"></span>
        </div>

        <div class="form-field">
          <label class="form-label" for="<?= e($formId) ?>-name">Full Name <span aria-hidden="true">*</span></label>
          <input class="form-control" type="text" id="<?= e($formId) ?>-name" name="full_name" required maxlength="120" autocomplete="name" placeholder="Your full name">
          <span class="form-error" data-error-for="full_name" role="alert"></span>
        </div>

        <div class="form-field">
          <label class="form-label" for="<?= e($formId) ?>-company">Organization / Company</label>
          <input class="form-control" type="text" id="<?= e($formId) ?>-company" name="company_name" maxlength="160" autocomplete="organization" placeholder="Company or institution name (optional)">
          <span class="form-error" data-error-for="company_name" role="alert"></span>
        </div>

        <div class="form-field">
          <label class="form-label" for="<?= e($formId) ?>-email">Email Address <span aria-hidden="true">*</span></label>
          <input class="form-control" type="email" id="<?= e($formId) ?>-email" name="email" required maxlength="180" autocomplete="email" placeholder="name@company.com">
          <span class="form-error" data-error-for="email" role="alert"></span>
        </div>

        <div class="form-field">
          <label class="form-label" for="<?= e($formId) ?>-phone">Phone / Contact Number</label>
          <input class="form-control" type="tel" id="<?= e($formId) ?>-phone" name="phone" maxlength="30" autocomplete="tel" placeholder="+91 ... (optional)">
          <span class="form-error" data-error-for="phone" role="alert"></span>
        </div>

        <div class="form-field form-field--full">
          <label class="form-label" for="<?= e($formId) ?>-subject">Subject <span aria-hidden="true">*</span></label>
          <input class="form-control" type="text" id="<?= e($formId) ?>-subject" name="subject" required maxlength="200" placeholder="Brief summary of your requirement or enquiry">
          <span class="form-error" data-error-for="subject" role="alert"></span>
        </div>

        <div class="form-field form-field--full">
          <label class="form-label" for="<?= e($formId) ?>-message">Enquiry Details <span aria-hidden="true">*</span></label>
          <textarea class="form-control form-control--textarea" id="<?= e($formId) ?>-message" name="message" rows="5" required maxlength="4000" placeholder="Share product specifications, batch requirements, partnership inquiry, or venture questions..."></textarea>
          <span class="form-error" data-error-for="message" role="alert"></span>
        </div>
      </div>

      <div class="enquiry-form__footer">
        <button type="submit" class="btn btn--primary" data-submit-btn>
          <span class="btn__text">Submit Business Enquiry</span>
          <span class="btn__spinner" aria-hidden="true"></span>
        </button>
        <p class="enquiry-form__note">
          Your enquiry is routed directly to the relevant Shree Saadhana team. <a href="<?= e(url('/privacy.php')) ?>">Privacy Notice</a>.
        </p>
      </div>

      <div class="form-status" data-form-status role="status" aria-live="polite" hidden></div>
    </form>
  </div>
</div>
