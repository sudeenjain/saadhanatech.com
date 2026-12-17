/**
 * Scroll Storytelling & GSAP ScrollTrigger Choreography
 * Preserves 100% content visibility under reduced motion or script fallback.
 */
(function () {
  'use strict';

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var visionContainer = document.querySelector('[data-vision-statements]');
  var visionStatements = Array.prototype.slice.call(document.querySelectorAll('.vision-statement'));
  var visionStepBtns = Array.prototype.slice.call(document.querySelectorAll('.vision-step-btn'));
  var visionLineFill = document.getElementById('vision-line-fill');

  function activateVisionStage(idx) {
    if (!visionStatements.length) return;
    var safeIdx = Math.max(0, Math.min(visionStatements.length - 1, idx));
    visionStatements.forEach(function (el, i) {
      el.classList.toggle('is-active', i === safeIdx);
    });
    visionStepBtns.forEach(function (btn, i) {
      var active = i === safeIdx;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    if (visionLineFill) {
      visionLineFill.style.width = (((safeIdx + 1) / visionStatements.length) * 100) + '%';
    }
  }

  // Interactive Stepper Clicks work even without ScrollTrigger
  if (visionContainer && window.innerWidth >= 1024) {
    visionContainer.classList.add('vision-statements--interactive');
    activateVisionStage(0);
  }
  visionStepBtns.forEach(function (btn, i) {
    btn.addEventListener('click', function () {
      if (visionContainer) visionContainer.classList.add('vision-statements--interactive');
      activateVisionStage(i);
    });
  });

  if (reducedMotion || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
    return;
  }

  var gsap = window.gsap;
  var ScrollTrigger = window.ScrollTrigger;
  gsap.registerPlugin(ScrollTrigger);

  // 1. Hero Reveal (triggered cleanly after intro or immediately)
  function playHeroReveal() {
    var heroWords = document.querySelectorAll('.hero-chapter__title .word-inner');
    var heroLead = document.querySelector('.hero-chapter__lead');
    var heroActions = document.querySelector('.hero-chapter__actions');
    var heroImg = document.querySelector('.hero-chapter__img');

    if (heroWords.length) {
      gsap.from(heroWords, {
        yPercent: 105,
        duration: 0.78,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform'
      });
    }
    if (heroLead) {
      gsap.from(heroLead, { opacity: 0, y: 18, duration: 0.65, delay: 0.25, ease: 'power3.out', clearProps: 'all' });
    }
    if (heroActions) {
      gsap.from(heroActions, { opacity: 0, y: 16, duration: 0.65, delay: 0.36, ease: 'power3.out', clearProps: 'all' });
    }
    if (heroImg) {
      gsap.fromTo(heroImg, { scale: 1.11 }, { scale: 1.02, duration: 1.8, ease: 'power2.out' });
    }
  }

  if (document.documentElement.classList.contains('intro-pending')) {
    window.addEventListener('saadhana:intro-complete', playHeroReveal, { once: true });
  } else {
    playHeroReveal();
  }

  // Desktop-only Pinned Group Vision & Advanced Scroll Choreography
  var mm = gsap.matchMedia();

  mm.add('(min-width: 1024px)', function () {
    // Section 02: Pinned 4-Statement Vision Sequence
    var visionSection = document.getElementById('our-vision');
    var visionTrace = visionSection ? visionSection.querySelector('.ribbon-trace') : null;
    if (visionSection && visionStatements.length > 1) {
      if (visionTrace && visionTrace.getTotalLength) {
        var vLen = visionTrace.getTotalLength();
        gsap.set(visionTrace, { strokeDasharray: vLen, strokeDashoffset: vLen });
      }

      ScrollTrigger.create({
        trigger: visionSection,
        start: 'top top',
        end: '+=240%',
        pin: true,
        scrub: 0.45,
        onUpdate: function (self) {
          var count = visionStatements.length;
          var idx = Math.min(count - 1, Math.floor(self.progress * count));
          activateVisionStage(idx);
          if (visionTrace && visionTrace.getTotalLength) {
            var total = visionTrace.getTotalLength();
            visionTrace.style.strokeDashoffset = (total * (1 - self.progress)).toFixed(1);
          }
        }
      });
    }

    // Section 03: Division Bands Visual Scale & Content Settle
    gsap.utils.toArray('.division-band').forEach(function (band) {
      var visual = band.querySelector('.division-band__visual');
      var body = band.querySelector('.division-band__body');
      if (visual) {
        gsap.from(visual, {
          opacity: 0.2,
          scale: 0.96,
          duration: 0.75,
          ease: 'power2.out',
          clearProps: 'all',
          scrollTrigger: {
            trigger: band,
            start: 'top 76%',
            once: true
          }
        });
      }
      if (body) {
        gsap.from(body, {
          opacity: 0.15,
          y: 28,
          duration: 0.72,
          ease: 'power3.out',
          clearProps: 'all',
          scrollTrigger: {
            trigger: band,
            start: 'top 76%',
            once: true
          }
        });
      }
    });
  });

  // Progressive Reveals Across All Viewports (subtle, never blocking readability)
  gsap.utils.toArray('.product-specimen, .workflow-stage, .convergence-panel').forEach(function (item) {
    gsap.from(item, {
      opacity: 0.15,
      y: 22,
      duration: 0.62,
      ease: 'power2.out',
      clearProps: 'all',
      scrollTrigger: {
        trigger: item,
        start: 'top 86%',
        once: true
      }
    });
  });

  // Section 07 Ribbon Trace Scrub
  var futureTrace = document.querySelector('#future-vision .ribbon-trace');
  if (futureTrace && futureTrace.getTotalLength) {
    var fLen = futureTrace.getTotalLength();
    gsap.set(futureTrace, { strokeDasharray: fLen, strokeDashoffset: fLen });
    gsap.to(futureTrace, {
      strokeDashoffset: 0,
      ease: 'none',
      scrollTrigger: {
        trigger: '#future-vision',
        start: 'top 75%',
        end: 'bottom 70%',
        scrub: 0.4
      }
    });
  }
})();
