/**
 * Opening Brand Introduction — Session-Aware SVG & GSAP Choreography
 * Fail-safe: Immediately yields to main site if reduced-motion is requested or GSAP fails.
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

  function finishIntro(immediate) {
    if (hasClosed) return;
    hasClosed = true;
    markSeen();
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
      duration: 0.72,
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

  // Activate intro lock cleanly
  introEl.removeAttribute('hidden');
  introEl.classList.add('is-active');
  document.body.style.overflow = 'hidden';

  if (skipBtn) {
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

  // Safety timeout: never trap a visitor if a timeline stalls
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
    var wordmark = introEl.querySelector('.brand-intro__wordmark-wrap');
    var parentLine = introEl.querySelector('.brand-intro__parent-line');
    var parentName = introEl.querySelector('.brand-intro__parent-name');
    var parentSub = introEl.querySelector('.brand-intro__parent-sub');
    var statement = introEl.querySelector('.brand-intro__statement');

    var traceLen = trace && trace.getTotalLength ? trace.getTotalLength() : 620;
    if (trace) {
      gsap.set(trace, { strokeDasharray: traceLen, strokeDashoffset: traceLen, opacity: 1 });
    }
    gsap.set([topFold, midFold, botFold, sqBL, sqTR], { opacity: 0, scale: 0.94, transformOrigin: 'center center' });
    gsap.set([wordmark, parentName, parentSub, statement], { opacity: 0, y: 14 });
    gsap.set(parentLine, { scaleX: 0, transformOrigin: 'center center' });

    var tl = gsap.timeline({
      onComplete: function () {
        clearTimeout(safetyTimer);
        finishIntro(false);
      }
    });

    if (trace) {
      tl.to(trace, { strokeDashoffset: 0, duration: 0.78, ease: 'power2.inOut' });
    }
    tl.to(topFold, { opacity: 1, scale: 1, duration: 0.34, ease: 'power2.out' }, '-=0.35')
      .to(midFold, { opacity: 1, scale: 1, duration: 0.34, ease: 'power2.out' }, '-=0.22')
      .to(botFold, { opacity: 1, scale: 1, duration: 0.34, ease: 'power2.out' }, '-=0.22')
      .to(trace, { opacity: 0, duration: 0.25 }, '-=0.1')
      .to([sqBL, sqTR], { opacity: 1, scale: 1, duration: 0.36, stagger: 0.1, ease: 'back.out(1.6)' }, '-=0.15')
      .to(wordmark, { opacity: 1, y: 0, duration: 0.42, ease: 'power3.out' }, '-=0.05')
      .to(parentLine, { scaleX: 1, duration: 0.36, ease: 'power3.out' }, '+=0.18')
      .to(parentName, { opacity: 1, y: 0, duration: 0.45, ease: 'power3.out' }, '-=0.15')
      .to(parentSub, { opacity: 1, y: 0, duration: 0.38, ease: 'power3.out' }, '-=0.2')
      .to(statement, { opacity: 1, y: 0, duration: 0.45, ease: 'power3.out' }, '-=0.1')
      .to({}, { duration: 0.55 });
  } catch (err) {
    clearTimeout(safetyTimer);
    finishIntro(true);
  }
})();
