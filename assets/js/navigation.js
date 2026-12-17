/**
 * Adaptive Sticky Header, Mega-Menu, Mobile Full-Screen Overlay & Desktop Cursor
 */
(function () {
  'use strict';

  var header = document.getElementById('site-header');
  var progressBar = document.getElementById('header-scroll-progress');
  var megaTrigger = document.getElementById('mega-menu-trigger');
  var megaWrap = document.getElementById('mega-menu-trigger-wrap');
  var megaMenu = document.getElementById('businesses-mega-menu');
  var mobileToggle = document.getElementById('mobile-menu-toggle');
  var mobileOverlay = document.getElementById('mobile-nav-overlay');
  var mobileClose = document.getElementById('mobile-menu-close');

  // 1. Adaptive Header Surface & Scroll Progress
  var surfaceSections = Array.prototype.slice.call(document.querySelectorAll('[data-header-surface]'));

  function updateHeaderState() {
    var scrollY = window.scrollY || window.pageYOffset || 0;
    var docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    if (progressBar) {
      var pct = Math.min(100, Math.max(0, (scrollY / docHeight) * 100));
      progressBar.style.width = pct.toFixed(2) + '%';
    }

    if (!header) return;
    var startTheme = header.getAttribute('data-start-theme') || 'transparent-dark';

    if (scrollY < 48 && surfaceSections.length > 0 && startTheme === 'transparent-dark') {
      setHeaderTheme('transparent-dark');
      return;
    }

    var probeY = 48;
    var matchedTheme = startTheme === 'ivory' ? 'ivory' : 'dark';
    for (var i = 0; i < surfaceSections.length; i++) {
      var rect = surfaceSections[i].getBoundingClientRect();
      if (rect.top <= probeY && rect.bottom > probeY) {
        matchedTheme = surfaceSections[i].getAttribute('data-header-surface') || matchedTheme;
        break;
      }
    }
    setHeaderTheme(matchedTheme);
  }

  function setHeaderTheme(theme) {
    if (!header) return;
    header.classList.remove('site-header--transparent-dark', 'site-header--dark', 'site-header--ivory');
    header.classList.add('site-header--' + theme);
  }

  window.addEventListener('scroll', updateHeaderState, { passive: true });
  window.addEventListener('resize', updateHeaderState, { passive: true });
  updateHeaderState();

  // 2. Desktop Mega-Menu Controls
  var megaCloseTimer = null;

  function openMegaMenu() {
    if (!megaMenu || !megaTrigger) return;
    clearTimeout(megaCloseTimer);
    if (header) header.classList.add('has-mega-open');
    megaMenu.removeAttribute('hidden');
    requestAnimationFrame(function () {
      megaMenu.classList.add('is-open');
    });
    megaTrigger.setAttribute('aria-expanded', 'true');
  }

  function closeMegaMenu() {
    if (!megaMenu || !megaTrigger) return;
    megaMenu.classList.remove('is-open');
    if (header) header.classList.remove('has-mega-open');
    megaTrigger.setAttribute('aria-expanded', 'false');
    megaCloseTimer = setTimeout(function () {
      if (!megaMenu.classList.contains('is-open')) {
        megaMenu.setAttribute('hidden', '');
      }
    }, 220);
  }

  if (megaTrigger && megaMenu) {
    megaTrigger.addEventListener('click', function (e) {
      e.preventDefault();
      var expanded = megaTrigger.getAttribute('aria-expanded') === 'true';
      if (expanded) {
        closeMegaMenu();
      } else {
        openMegaMenu();
      }
    });

    if (megaWrap) {
      megaWrap.addEventListener('mouseenter', function () {
        if (window.innerWidth >= 1024) openMegaMenu();
      });
      megaWrap.addEventListener('mouseleave', function () {
        megaCloseTimer = setTimeout(closeMegaMenu, 180);
      });
    }

    megaMenu.addEventListener('mouseenter', function () {
      clearTimeout(megaCloseTimer);
    });
    megaMenu.addEventListener('mouseleave', function () {
      megaCloseTimer = setTimeout(closeMegaMenu, 160);
    });

    document.addEventListener('click', function (e) {
      if (!megaMenu.hidden && !megaMenu.contains(e.target) && (!megaWrap || !megaWrap.contains(e.target))) {
        closeMegaMenu();
      }
    });
  }

  // 3. Mobile Full-Screen Overlay Menu with Focus Trap
  function trapOverlayFocus(e) {
    if (!mobileOverlay || mobileOverlay.hidden || e.key !== 'Tab') return;
    var focusables = Array.prototype.slice.call(
      mobileOverlay.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
    ).filter(function (el) { return el.offsetParent !== null; });
    if (!focusables.length) return;
    var first = focusables[0];
    var last = focusables[focusables.length - 1];
    if (e.shiftKey && document.activeElement === first) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && document.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  }

  function openMobileMenu() {
    if (!mobileOverlay || !mobileToggle) return;
    mobileOverlay.removeAttribute('hidden');
    mobileOverlay.setAttribute('aria-hidden', 'false');
    mobileToggle.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    document.addEventListener('keydown', trapOverlayFocus);
    requestAnimationFrame(function () {
      mobileOverlay.classList.add('is-open');
      if (mobileClose) mobileClose.focus();
    });
  }

  function closeMobileMenu() {
    if (!mobileOverlay || !mobileToggle) return;
    mobileOverlay.classList.remove('is-open');
    mobileOverlay.setAttribute('aria-hidden', 'true');
    mobileToggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    document.removeEventListener('keydown', trapOverlayFocus);
    setTimeout(function () {
      if (!mobileOverlay.classList.contains('is-open')) {
        mobileOverlay.setAttribute('hidden', '');
      }
    }, 220);
    mobileToggle.focus();
  }

  if (mobileToggle && mobileOverlay) {
    mobileToggle.addEventListener('click', openMobileMenu);
    if (mobileClose) {
      mobileClose.addEventListener('click', closeMobileMenu);
    }
    var overlayLinks = mobileOverlay.querySelectorAll('a');
    for (var j = 0; j < overlayLinks.length; j++) {
      overlayLinks[j].addEventListener('click', function () {
        closeMobileMenu();
      });
    }
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      if (megaMenu && !megaMenu.hidden) closeMegaMenu();
      if (mobileOverlay && !mobileOverlay.hidden) closeMobileMenu();
    }
  });

  // 4. Subtle Desktop Pointer Cursor Accent
  var cursorEl = document.getElementById('custom-cursor');
  if (cursorEl && window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    var cursorActive = false;
    document.addEventListener('mousemove', function (e) {
      if (!cursorActive) {
        cursorEl.classList.add('is-visible');
        cursorActive = true;
      }
      cursorEl.style.left = e.clientX + 'px';
      cursorEl.style.top = e.clientY + 'px';
      var interactive = e.target && e.target.closest('a, button, input, select, textarea');
      cursorEl.classList.toggle('is-interactive', Boolean(interactive));
    }, { passive: true });

    document.addEventListener('mouseleave', function () {
      cursorEl.classList.remove('is-visible');
      cursorActive = false;
    });
  }
})();
