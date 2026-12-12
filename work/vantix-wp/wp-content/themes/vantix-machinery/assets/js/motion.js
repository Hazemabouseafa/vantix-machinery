(function () {
  'use strict';
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.primary-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var isOpen = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!isOpen));
      toggle.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
      nav.classList.toggle('is-open', !isOpen);
    });
    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Open navigation');
      });
    });
  }

  // Hero word rotation: independent of GSAP/Lenis so it never stops (CDN failure, reduced motion, busy main thread).
  (function () {
    var word = document.querySelector('.hero-rotating-word');
    if (!word) return;
    var words = ['growing.', 'flowing.', 'thriving.', 'moving.'];
    var index = words.indexOf(word.textContent.trim());
    if (index < 0) index = words.length - 1;
    var canAnimate = typeof word.animate === 'function' &&
      !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function showNext() {
      index = (index + 1) % words.length;
      var next = words[index];
      if (!canAnimate) { word.textContent = next; return; }
      var out = word.animate(
        [{ transform: 'translateY(0)', opacity: 1 }, { transform: 'translateY(-120%)', opacity: 0 }],
        { duration: 260, easing: 'ease-in', fill: 'forwards' }
      );
      setTimeout(function () {
        out.cancel();
        word.textContent = next;
        word.animate(
          [{ transform: 'translateY(120%)', opacity: 0 }, { transform: 'translateY(0)', opacity: 1 }],
          { duration: 340, easing: 'cubic-bezier(.2,.75,.25,1)' }
        );
      }, 270);
    }
    setInterval(showNext, 2000);
  }());

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var canAnimate = !reduced && window.gsap;
  if (canAnimate) {
    document.documentElement.classList.add('js-motion');
    if (window.ScrollTrigger) {
      gsap.registerPlugin(ScrollTrigger);
      document.documentElement.classList.add('method-scroll-motion');
    }
    if (window.Lenis) {
      var lenis = new Lenis({ anchors: true, allowNestedScroll: true, respectReducedMotion: true });
      if (window.ScrollTrigger) lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
      gsap.ticker.lagSmoothing(0);
    }
    var heroEntrance = gsap.timeline({ defaults: { ease: 'power3.out' } });
    heroEntrance.fromTo('.hero-location', { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.48 });
    heroEntrance.fromTo('.hero-title-line > span', { yPercent: 112 }, { yPercent: 0, duration: 0.82, stagger: 0.095 }, '-=0.2');
    heroEntrance.fromTo('.hero-intro', { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.52 }, '-=0.43');
    heroEntrance.fromTo('.hero-actions', { y: 12, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45 }, '-=0.32');
    heroEntrance.fromTo('.hero-meta', { y: 10, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4 }, '-=0.26');
    gsap.fromTo('.hero-visual', { x: 28, opacity: 0 }, { x: 0, opacity: 1, duration: 1.05, ease: 'power2.out', delay: 0.28 });
    if (window.ScrollTrigger) {
      gsap.to('.hero-schematic', { scale: 1.025, y: -12, ease: 'none', scrollTrigger: { trigger: '.site-hero', start: 'top top', end: 'bottom top', scrub: 0.8 } });
      var flowPath = document.querySelector('.schematic-flow-path');
      if (flowPath) {
        var flowLength = flowPath.getTotalLength();
        gsap.set(flowPath, { strokeDasharray: flowLength, strokeDashoffset: flowLength });
        gsap.to(flowPath, { strokeDashoffset: 0, ease: 'none', scrollTrigger: { trigger: '.site-hero', start: 'top top', end: 'bottom top', scrub: 0.7 } });
      }
      document.querySelectorAll('.scroll-type').forEach(function (element) {
        var words = element.textContent.trim().split(/\s+/);
        var fragment = document.createDocumentFragment();
        var wordSpans = [];
        words.forEach(function (word, index) {
          var span = document.createElement('span');
          span.className = 'scroll-word';
          span.textContent = word;
          wordSpans.push(span);
          fragment.appendChild(span);
          if (index < words.length - 1) fragment.appendChild(document.createTextNode(' '));
        });
        element.replaceChildren(fragment);
        var isDark = element.closest('.method-section');
        gsap.fromTo(wordSpans, { color: window.getComputedStyle(element).color }, {
          color: isDark ? '#f4f7fb' : '#071c38', ease: 'none', stagger: 0.025,
          scrollTrigger: { trigger: element, start: 'top 82%', end: 'bottom 42%', scrub: 0.35 }
        });
      });
      document.querySelectorAll('.scroll-heading').forEach(function (heading) {
        var words = [];
        var wrapText = function (node) {
          if (node.nodeType === Node.TEXT_NODE) {
            var fragment = document.createDocumentFragment();
            node.textContent.split(/(\s+)/).forEach(function (part) {
              if (!part) return;
              if (/^\s+$/.test(part)) { fragment.appendChild(document.createTextNode(part)); return; }
              var outer = document.createElement('span');
              outer.className = 'scroll-heading-word';
              var inner = document.createElement('span');
              inner.className = 'scroll-heading-word-inner';
              inner.textContent = part;
              outer.appendChild(inner);
              fragment.appendChild(outer);
              words.push(inner);
            });
            node.replaceWith(fragment);
          } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
            Array.from(node.childNodes).forEach(wrapText);
          }
        };
        Array.from(heading.childNodes).forEach(wrapText);
        if (words.length) gsap.fromTo(words, { yPercent: 108 }, {
          yPercent: 0, ease: 'power3.out', stagger: 0.035,
          scrollTrigger: { trigger: heading, start: 'top 84%', end: 'top 48%', scrub: 0.45 }
        });
      });
      var methodGrid = document.querySelector('.method-grid');
      var progressFill = document.querySelector('.method-progress-fill');
      var progressPoints = gsap.utils.toArray('.method-progress-point');
      if (methodGrid && progressFill && progressPoints.length) {
        var setActivePoint = function (progress) {
          progressPoints.forEach(function (point, index) {
            point.classList.toggle('is-active', index / (progressPoints.length - 1) <= progress + 0.001);
          });
        };
        var motionModes = gsap.matchMedia();
        motionModes.add('(min-width: 701px)', function () {
          gsap.set(progressFill, { scaleX: 0, transformOrigin: 'left center' });
          gsap.to(progressFill, { scaleX: 1, ease: 'none', scrollTrigger: {
            trigger: methodGrid, start: 'top 72%', end: 'bottom 48%', scrub: 0.45,
            onUpdate: function (self) { setActivePoint(self.progress); }
          } });
        });
        motionModes.add('(max-width: 700px)', function () {
          gsap.set(progressFill, { scaleY: 0, transformOrigin: 'center top' });
          gsap.to(progressFill, { scaleY: 1, ease: 'none', scrollTrigger: {
            trigger: methodGrid, start: 'top 72%', end: 'bottom 48%', scrub: 0.45,
            onUpdate: function (self) { setActivePoint(self.progress); }
          } });
        });
      }
    }
  }
}());
