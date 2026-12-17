<?php
/**
 * Corporate Footer — Shree Saadhana Group of Companies
 */

declare(strict_types=1);

$contactEmail = trim((string) ($config['contact']['email'] ?? ''));
$contactPhone = trim((string) ($config['contact']['phone'] ?? ''));
$contactWhatsapp = trim((string) ($config['contact']['whatsapp'] ?? ''));
$officeAddress = trim((string) ($config['contact']['office_address'] ?? ''));
?>
  </main>

  <footer class="site-footer" id="site-footer">
    <div class="site-footer__ribbon-backdrop" aria-hidden="true">
      <?= render_ribbon_svg('ribbon-svg ribbon-svg--watermark') ?>
    </div>

    <div class="container site-footer__inner">
      <div class="site-footer__top">
        <div class="site-footer__brand">
          <?= render_brand_lockup('dark', true, 'brand-lockup--footer') ?>
          <p class="site-footer__statement">
            Building Beyond Boundaries. Rooted in active electronics manufacturing in Mysuru and expanding purposefully across education, design &amp; development, and hospitality.
          </p>
        </div>

        <div class="site-footer__cols">
          <div class="site-footer__col">
            <h2 class="site-footer__heading">Group Navigation</h2>
            <ul class="site-footer__links">
              <li><a href="<?= e(url('/')) ?>">Home</a></li>
              <li><a href="<?= e(url('/about.php')) ?>">About the Group</a></li>
              <li><a href="<?= e(url('/#our-vision')) ?>">Our Vision</a></li>
              <li><a href="<?= e(url('/#foundation')) ?>">Our Foundation</a></li>
              <li><a href="<?= e(url('/contact.php')) ?>">Contact &amp; Enquiries</a></li>
              <li><a href="<?= e(url('/privacy.php')) ?>">Privacy &amp; Enquiry Notice</a></li>
            </ul>
          </div>

          <div class="site-footer__col">
            <h2 class="site-footer__heading">Group Businesses</h2>
            <ul class="site-footer__links">
              <?php foreach ($divisions as $_footerDiv): ?>
                <li>
                  <a href="<?= e(url($_footerDiv['route'])) ?>">
                    <span><?= e($_footerDiv['nav_title']) ?></span>
                    <span class="site-footer__tag"><?= $_footerDiv['status_type'] === 'operating' ? 'Active' : 'Venture' ?></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="site-footer__col">
            <h2 class="site-footer__heading">Registered Operations</h2>
            <p class="site-footer__meta-title">Shree Saadhana Technology</p>
            <p class="site-footer__meta">
              <?= e($config['contact']['unit_address'] ?? $officeAddress) ?>
            </p>
            <p class="site-footer__meta">
              Est. 2015 · Proprietorship (Factory / Manufacturing Unit)<br>
              GSTIN: 29ECDPK4040K1ZH · UDYAM-KR-22-0056262
            </p>
            <?php if ($contactEmail !== '' || $contactPhone !== '' || $contactWhatsapp !== ''): ?>
              <ul class="site-footer__contact-links">
                <?php if ($contactEmail !== ''): ?>
                  <li><a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a></li>
                <?php endif; ?>
                <?php if ($contactPhone !== ''): ?>
                  <li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contactPhone)) ?>"><?= e($contactPhone) ?></a></li>
                <?php endif; ?>
                <?php if ($contactWhatsapp !== ''): ?>
                  <li><a href="https://wa.me/<?= e($contactWhatsapp) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Corporate Desk</a></li>
                <?php endif; ?>
              </ul>
            <?php else: ?>
              <p class="site-footer__meta">
                <a href="<?= e(url('/contact.php')) ?>" class="site-footer__cta-link">Submit a routed business enquiry &rarr;</a>
              </p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="site-footer__bottom">
        <p class="site-footer__copy">
          &copy; <?= date('Y') ?> <?= e($config['app']['name']) ?>. All rights reserved.
        </p>
        <p class="site-footer__note">
          Electronics Manufacturing: Active Operating Business · Education, Design &amp; Development, Hospitality: Developing Group Ventures.
        </p>
      </div>
    </div>
  </footer>

  <!-- Custom Cursor Accent (Desktop Pointer Devices Only) -->
  <div class="custom-cursor" id="custom-cursor" aria-hidden="true"></div>

  <script defer src="<?= e(asset('/assets/js/vendor/gsap.min.js')) ?>"></script>
  <script defer src="<?= e(asset('/assets/js/vendor/ScrollTrigger.min.js')) ?>"></script>
  <?php if ($showIntro): ?>
    <script defer src="<?= e(asset('/assets/js/intro.js')) ?>"></script>
  <?php endif; ?>
  <script defer src="<?= e(asset('/assets/js/navigation.js')) ?>"></script>
  <script defer src="<?= e(asset('/assets/js/storytelling.js')) ?>"></script>
  <script defer src="<?= e(asset('/assets/js/forms.js')) ?>"></script>
</body>
</html>
