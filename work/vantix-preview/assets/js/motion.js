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

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var canAnimate = !reduced && window.gsap;
  if (canAnimate) {
    document.documentElement.classList.add('js-motion');
    if (window.ScrollTrigger) gsap.registerPlugin(ScrollTrigger);
    if (window.Lenis) {
      var lenis = new Lenis({ anchors: true, allowNestedScroll: true, respectReducedMotion: true });
      if (window.ScrollTrigger) lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
      gsap.ticker.lagSmoothing(0);
    }
    gsap.fromTo('.hero-copy .reveal', { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.85, stagger: 0.11, ease: 'power3.out', delay: 0.12 });
    gsap.fromTo('.hero-visual', { x: 28, opacity: 0 }, { x: 0, opacity: 1, duration: 1.05, ease: 'power2.out', delay: 0.28 });
    if (window.ScrollTrigger) {
      gsap.to('.hero-visual img', { scale: 1.09, y: -24, ease: 'none', scrollTrigger: { trigger: '.site-hero', start: 'top top', end: 'bottom top', scrub: 0.8 } });
    }
    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          gsap.to(entry.target, { y: 0, opacity: 1, duration: 0.7, ease: 'power2.out' });
          observer.unobserve(entry.target);
        });
      }, { threshold: 0.14, rootMargin: '0px 0px -4% 0px' });
      document.querySelectorAll('.reveal:not(.hero-copy .reveal):not(.hero-visual)').forEach(function (el) {
        gsap.set(el, { y: 18, opacity: 0 }); observer.observe(el);
      });
    } else {
      gsap.set('.reveal', { y: 0, opacity: 1 });
    }
  }
}());
