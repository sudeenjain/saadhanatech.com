/**
 * Scroll Storytelling & GSAP ScrollTrigger Choreography
 * Ensures 100% visibility before trigger (immediateRender: false), synchronized
 * stepper navigation, keyboard ARIA tab support, and responsive pin refresh.
 */
(function () {
  'use strict';

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var visionContainer = document.querySelector('[data-vision-statements]');
  var visionStatements = Array.prototype.slice.call(document.querySelectorAll('.vision-statement'));
  var visionStepBtns = Array.prototype.slice.call(document.querySelectorAll('.vision-step-btn'));
  var visionLineFill = document.getElementById('vision-line-fill');
  var visionTrigger = null;

  function activateVisionStage(idx) {
    if (!visionStatements.length) return;
    var safeIdx = Math.max(0, Math.min(visionStatements.length - 1, idx));
    visionStatements.forEach(function (el, i) {
      var active = i === safeIdx;
      el.classList.toggle('is-active', active);
      el.setAttribute('aria-hidden', active ? 'false' : 'true');
    });
    visionStepBtns.forEach(function (btn, i) {
      var active = i === safeIdx;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
      btn.setAttribute('tabindex', active ? '0' : '-1');
    });
    if (visionLineFill) {
      visionLineFill.style.width = (((safeIdx + 1) / visionStatements.length) * 100) + '%';
    }
  }

  if (visionContainer && window.innerWidth >= 1024) {
    visionContainer.classList.add('vision-statements--interactive');
    activateVisionStage(0);
  }

  function selectVisionByClickOrKey(idx) {
    if (visionContainer) visionContainer.classList.add('vision-statements--interactive');
    activateVisionStage(idx);
    if (visionTrigger && typeof visionTrigger.start === 'number' && typeof visionTrigger.end === 'number') {
      var targetProgress = (idx + 0.15) / Math.max(1, visionStatements.length);
      var targetScroll = visionTrigger.start + (visionTrigger.end - visionTrigger.start) * targetProgress;
      window.scrollTo({ top: targetScroll, behavior: reducedMotion ? 'auto' : 'smooth' });
    }
  }

  visionStepBtns.forEach(function (btn, i) {
    btn.addEventListener('click', function () {
      selectVisionByClickOrKey(i);
    });
    btn.addEventListener('keydown', function (e) {
      var nextIdx = null;
      if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
        nextIdx = (i + 1) % visionStepBtns.length;
      } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
        nextIdx = (i - 1 + visionStepBtns.length) % visionStepBtns.length;
      } else if (e.key === 'Home') {
        nextIdx = 0;
      } else if (e.key === 'End') {
        nextIdx = visionStepBtns.length - 1;
      }
      if (nextIdx !== null) {
        e.preventDefault();
        visionStepBtns[nextIdx].focus();
        selectVisionByClickOrKey(nextIdx);
      }
    });
  });

  if (reducedMotion || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
    return;
  }

  var gsap = window.gsap;
  var ScrollTrigger = window.ScrollTrigger;
  gsap.registerPlugin(ScrollTrigger);

  function playHeroReveal() {
    var heroWords = document.querySelectorAll('.hero-chapter__title .word-inner');
    var heroLead = document.querySelector('.hero-chapter__lead');
    var heroActions = document.querySelector('.hero-chapter__actions');
    var heroImg = document.querySelector('.hero-chapter__img');

    if (heroWords.length) {
      gsap.from(heroWords, {
        yPercent: 100,
        duration: 0.72,
        stagger: 0.08,
        ease: 'power3.out',
        clearProps: 'transform'
      });
    }
    if (heroLead) {
      gsap.from(heroLead, { opacity: 0, y: 16, duration: 0.62, delay: 0.22, ease: 'power3.out', clearProps: 'all' });
    }
    if (heroActions) {
      gsap.from(heroActions, { opacity: 0, y: 14, duration: 0.62, delay: 0.32, ease: 'power3.out', clearProps: 'all' });
    }
    if (heroImg) {
      gsap.fromTo(heroImg, { scale: 1.09 }, { scale: 1.02, duration: 1.6, ease: 'power2.out' });
    }
  }

  if (document.documentElement.classList.contains('intro-pending')) {
    window.addEventListener('saadhana:intro-complete', playHeroReveal, { once: true });
  } else {
    playHeroReveal();
  }

  var mm = gsap.matchMedia();

  mm.add('(min-width: 1024px)', function () {
    var visionSection = document.getElementById('our-vision');
    var visionTrace = visionSection ? visionSection.querySelector('.ribbon-trace') : null;
    if (visionSection && visionStatements.length > 1) {
      if (visionTrace && visionTrace.getTotalLength) {
        var vLen = visionTrace.getTotalLength();
        gsap.set(visionTrace, { strokeDasharray: vLen, strokeDashoffset: vLen });
      }

      visionTrigger = ScrollTrigger.create({
        trigger: visionSection,
        start: 'top top',
        end: '+=240%',
        pin: true,
        anticipatePin: 1,
        invalidateOnRefresh: true,
        scrub: 0.4,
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

    gsap.utils.toArray('.division-band').forEach(function (band) {
      var visual = band.querySelector('.division-band__visual');
      var body = band.querySelector('.division-band__body');
      if (visual) {
        gsap.from(visual, {
          immediateRender: false,
          scale: 0.97,
          y: 18,
          duration: 0.65,
          ease: 'power2.out',
          clearProps: 'all',
          scrollTrigger: {
            trigger: band,
            start: 'top 80%',
            once: true
          }
        });
      }
      if (body) {
        gsap.from(body, {
          immediateRender: false,
          y: 22,
          duration: 0.65,
          ease: 'power3.out',
          clearProps: 'all',
          scrollTrigger: {
            trigger: band,
            start: 'top 80%',
            once: true
          }
        });
      }
    });
  });

  gsap.utils.toArray('.product-specimen, .workflow-stage, .convergence-panel').forEach(function (item) {
    gsap.from(item, {
      immediateRender: false,
      y: 18,
      duration: 0.55,
      ease: 'power2.out',
      clearProps: 'all',
      scrollTrigger: {
        trigger: item,
        start: 'top 88%',
        once: true
      }
    });
  });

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

  window.addEventListener('load', function () {
    ScrollTrigger.refresh();
  });
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(function () {
      ScrollTrigger.refresh();
    });
  }
})();
