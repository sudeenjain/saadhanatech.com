/**
 * Opening Brand Introduction — Session-Aware SVG + Original Logo Reveal
 * Includes keyboard focus trap while active and automatic fail-safe fallback.
 */
(function () {
  'use strict';

  var introEl = document.getElementById('brand-intro');
  if (!introEl) {
    document.documentElement.classList.remove('intro-pending');
    return;
  }

  var skipBtn = document.getElementById('brand-intro-skip');
  var hasClosed = false;

  function markSeen() {
    try {
      sessionStorage.setItem('saadhana_intro_seen', '1');
    } catch (e) {}
  }

  function trapFocus(evt) {
    if (hasClosed || evt.key !== 'Tab') return;
    if (skipBtn) {
      evt.preventDefault();
      skipBtn.focus();
    }
  }

  function finishIntro(immediate) {
    if (hasClosed) return;
    hasClosed = true;
    markSeen();
    document.removeEventListener('keydown', trapFocus);
    document.documentElement.classList.remove('intro-pending');
    document.body.style.overflow = '';

    var finishEvent = new CustomEvent('saadhana:intro-complete');

    if (immediate || typeof window.gsap === 'undefined') {
      introEl.classList.remove('is-active');
      introEl.setAttribute('hidden', '');
      window.dispatchEvent(finishEvent);
      return;
    }

    window.gsap.to(introEl, {
      yPercent: -100,
      duration: 0.7,
      ease: 'power3.inOut',
      onComplete: function () {
        introEl.classList.remove('is-active');
        introEl.setAttribute('hidden', '');
        window.dispatchEvent(finishEvent);
      }
    });
  }

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var alreadySeen = false;
  try {
    alreadySeen = sessionStorage.getItem('saadhana_intro_seen') === '1';
  } catch (e) {}

  if (alreadySeen || reducedMotion || typeof window.gsap === 'undefined') {
    finishIntro(true);
    return;
  }

  introEl.removeAttribute('hidden');
  introEl.classList.add('is-active');
  document.body.style.overflow = 'hidden';
  document.addEventListener('keydown', trapFocus);

  if (skipBtn) {
    skipBtn.focus();
    skipBtn.addEventListener('click', function () {
      finishIntro(false);
    });
  }

  document.addEventListener('keydown', function onKeyDown(evt) {
    if (evt.key === 'Escape' && !hasClosed) {
      document.removeEventListener('keydown', onKeyDown);
      finishIntro(false);
    }
  });

  var safetyTimer = setTimeout(function () {
    if (!hasClosed) finishIntro(false);
  }, 6000);

  try {
    var gsap = window.gsap;
    var trace = introEl.querySelector('.ribbon-trace');
    var topFold = introEl.querySelector('.ribbon-part--top');
    var midFold = introEl.querySelector('.ribbon-part--mid');
    var botFold = introEl.querySelector('.ribbon-part--bottom');
    var sqBL = introEl.querySelector('.ribbon-square--bl');
    var sqTR = introEl.querySelector('.ribbon-square--tr');
    var originalOverlay = introEl.querySelector('.brand-intro__original-overlay');
    var parentLine = introEl.querySelector('.brand-intro__parent-line');
    var parentName = introEl.querySelector('.brand-intro__parent-name');
    var parentSub = introEl.querySelector('.brand-intro__parent-sub');
    var statement = introEl.querySelector('.brand-intro__statement');

    var traceLen = trace && trace.getTotalLength ? trace.getTotalLength() : 620;
    if (trace) {
      gsap.set(trace, { strokeDasharray: traceLen, strokeDashoffset: traceLen, opacity: 1 });
    }
    gsap.set([topFold, midFold, botFold, sqBL, sqTR], { opacity: 0, scale: 0.94, transformOrigin: 'center center' });
    gsap.set([originalOverlay, parentName, parentSub, statement], { opacity: 0, y: 12 });
    gsap.set(parentLine, { scaleX: 0, transformOrigin: 'center center' });

    var tl = gsap.timeline({
      onComplete: function () {
        clearTimeout(safetyTimer);
        finishIntro(false);
      }
    });

    if (trace) {
      tl.to(trace, { strokeDashoffset: 0, duration: 0.72, ease: 'power2.inOut' });
    }
    tl.to(topFold, { opacity: 1, scale: 1, duration: 0.32, ease: 'power2.out' }, '-=0.32')
      .to(midFold, { opacity: 1, scale: 1, duration: 0.32, ease: 'power2.out' }, '-=0.2')
      .to(botFold, { opacity: 1, scale: 1, duration: 0.32, ease: 'power2.out' }, '-=0.2')
      .to(trace, { opacity: 0, duration: 0.22 }, '-=0.1')
      .to([sqBL, sqTR], { opacity: 1, scale: 1, duration: 0.34, stagger: 0.1, ease: 'back.out(1.6)' }, '-=0.15')
      // Cross-fade into exact original supplied logo artwork on clean white ground
      .to(originalOverlay, { opacity: 1, y: 0, duration: 0.45, ease: 'power2.out' }, '+=0.08')
      .to(parentLine, { scaleX: 1, duration: 0.34, ease: 'power3.out' }, '+=0.12')
      .to(parentName, { opacity: 1, y: 0, duration: 0.42, ease: 'power3.out' }, '-=0.14')
      .to(parentSub, { opacity: 1, y: 0, duration: 0.35, ease: 'power3.out' }, '-=0.18')
      .to(statement, { opacity: 1, y: 0, duration: 0.42, ease: 'power3.out' }, '-=0.08')
      .to({}, { duration: 0.55 });
  } catch (err) {
    clearTimeout(safetyTimer);
    finishIntro(true);
  }
})();
