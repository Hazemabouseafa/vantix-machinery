/* VANTIX MACHINERY - GSAP Motion + Interactive Catalog, Modals & Accessible Forms */
(function () {
  'use strict';

  // 0. Guarantee direct mailto: links even behind Cloudflare Email Obfuscation / proxies
  document.querySelectorAll('a.vx-mailto[data-eu][data-ed]').forEach(function (el) {
    var u = el.getAttribute('data-eu');
    var d = el.getAttribute('data-ed');
    if (u && d) {
      var addr = u + '@' + d;
      el.setAttribute('href', 'mailto:' + addr);
      var txt = el.querySelector('.vx-mailto-text');
      if (txt && txt.textContent.indexOf('@') === -1) {
        txt.textContent = addr;
      }
    }
  });

  // 1. Mobile Drawer Dialog
  var drawer = document.getElementById('vx-mobile-drawer');
  var openBtn = document.getElementById('vx-drawer-open');
  var closeBtn = document.getElementById('vx-drawer-close');
  if (drawer && openBtn) {
    openBtn.addEventListener('click', function () {
      drawer.showModal();
      openBtn.setAttribute('aria-expanded', 'true');
    });
    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        drawer.close();
      });
    }
    drawer.addEventListener('close', function () {
      openBtn.setAttribute('aria-expanded', 'false');
    });
    drawer.addEventListener('click', function (e) {
      if (e.target === drawer) drawer.close();
    });
  }

  // 2. Hero Slide Switcher (accessible manual + gentle paused autoplay)
  var slides = document.querySelectorAll('.vx-hero-slide');
  var dots = document.querySelectorAll('.vx-dot');
  if (slides.length > 1 && dots.length) {
    var activeSlide = 0;
    var timer = null;
    var goSlide = function (n) {
      activeSlide = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === activeSlide); });
      dots.forEach(function (d, i) {
        d.classList.toggle('is-active', i === activeSlide);
        d.setAttribute('aria-selected', i === activeSlide ? 'true' : 'false');
      });
    };
    dots.forEach(function (d) {
      d.addEventListener('click', function () {
        clearInterval(timer);
        goSlide(parseInt(d.getAttribute('data-dot'), 10) || 0);
      });
    });
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
      timer = setInterval(function () { goSlide(activeSlide + 1); }, 5500);
    }
  }

  // 3. Products Filtering & Search
  var grid = document.getElementById('vx-products-grid');
  if (grid) {
    var pills = document.querySelectorAll('#vx-cat-filters .vx-filter-pill');
    var searchInput = document.getElementById('vx-prod-search');
    var emptyMsg = document.getElementById('vx-prod-empty');
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.vx-prod-card'));
    var currCat = (new URLSearchParams(location.search)).get('cat') || 'all';

    var applyFilters = function () {
      var term = searchInput ? searchInput.value.trim().toLowerCase() : '';
      var visible = 0;
      cards.forEach(function (c) {
        var cats = (c.getAttribute('data-cats') || '').split(/\s+/);
        var hay = c.getAttribute('data-search') || '';
        var matchCat = (currCat === 'all') || cats.indexOf(currCat) !== -1;
        var matchSearch = !term || hay.indexOf(term) !== -1;
        var show = matchCat && matchSearch;
        c.hidden = !show;
        if (show) visible++;
      });
      if (emptyMsg) emptyMsg.hidden = visible > 0;
    };

    pills.forEach(function (p) {
      p.addEventListener('click', function () {
        currCat = p.getAttribute('data-filter') || 'all';
        pills.forEach(function (x) { x.classList.toggle('is-active', x === p); });
        applyFilters();
      });
    });
    if (searchInput) searchInput.addEventListener('input', applyFilters);
    applyFilters();
  }

  // 4. Product Spec & Video Modal
  var modal = document.getElementById('vx-product-modal');
  var modalBody = document.getElementById('vx-modal-content');
  var modalClose = document.getElementById('vx-modal-close');
  var esc = function (str) {
    var div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
  };
  if (modal && modalBody) {
    document.addEventListener('click', function (e) {
      var specBtn = e.target.closest('.vx-open-spec');
      if (specBtn) {
        try {
          var d = JSON.parse(specBtn.getAttribute('data-product'));
          var specsHtml = '';
          if (d.specs && d.specs.length) {
            specsHtml = '<table class="vx-spec-table"><tbody>' + d.specs.map(function (r) {
              return '<tr><th scope="row">' + esc(r.k) + '</th><td class="vx-num">' + esc(r.v) + '</td></tr>';
            }).join('') + '</tbody></table>';
          }
          var docsHtml = '';
          if (d.docs && d.docs.length) {
            docsHtml = '<div class="vx-docs-list">' + d.docs.map(function (doc) {
              return '<a class="vx-doc-btn" href="' + esc(doc.url) + '" target="_blank" rel="noopener">' + esc(doc.label) + '</a>';
            }).join('') + '</div>';
          }
          var quoteText = (window.VANTIX_CFG && VANTIX_CFG.isRtl) ? 'اطلب عرض سعر' : 'Request a Quote';
          var fullPageText = (window.VANTIX_CFG && VANTIX_CFG.isRtl) ? 'صفحة المنتج الكاملة' : 'Full Product Page';
          modalBody.innerHTML =
            '<div class="vx-modal-grid">' +
              '<div class="vx-modal-img"><img src="' + esc(d.img) + '" alt="' + esc(d.title) + '"></div>' +
              '<div>' +
                (d.code ? '<span class="vx-prod-code">' + esc(d.code) + '</span>' : '') +
                '<h2 id="vx-modal-title" class="vx-h2">' + esc(d.title) + '</h2>' +
                '<p class="vx-lead">' + esc(d.summary) + '</p>' +
                specsHtml + docsHtml +
                '<div class="vx-single-actions">' +
                  '<a class="vx-btn vx-btn-orange vx-btn-sm" href="' + esc(d.quoteUrl) + '">' + quoteText + '</a>' +
                  '<a class="vx-btn vx-btn-outline-dark vx-btn-sm" href="' + esc(d.url) + '">' + fullPageText + '</a>' +
                '</div>' +
              '</div>' +
            '</div>';
          modal.showModal();
        } catch (err) {}
      }

      var vidBtn = e.target.closest('.vx-open-video');
      if (vidBtn) {
        try {
          var v = JSON.parse(vidBtn.getAttribute('data-video'));
          modalBody.innerHTML =
            '<h2 id="vx-modal-title" class="vx-h3" style="margin-bottom:0.65rem">' + esc(v.title) + '</h2>' +
            '<p style="color:#47586E;margin-bottom:1rem">' + esc(v.summary) + '</p>' +
            '<video controls autoplay playsinline style="width:100%;max-height:62dvh;border-radius:6px;background:#000" poster="' + esc(v.img) + '">' +
              '<source src="' + esc(v.video) + '" type="video/mp4">' +
            '</video>';
          modal.showModal();
        } catch (err) {}
      }
    });

    var closeModal = function () {
      var v = modalBody.querySelector('video');
      if (v) v.pause();
      modal.close();
    };
    if (modalClose) modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
  }

  // 5. Accessible Form Validation & AJAX Submission (Blur validate + Input clear)
  var attachForm = function (formId, actionName, statusId) {
    var form = document.getElementById(formId);
    var statusEl = document.getElementById(statusId);
    if (!form) return;

    var validateField = function (el) {
      if (!el.hasAttribute('required') && !el.value) return true;
      var errEl = el.getAttribute('aria-describedby') ? document.getElementById(el.getAttribute('aria-describedby')) : null;
      var ok = el.checkValidity();
      el.setAttribute('aria-invalid', ok ? 'false' : 'true');
      if (errEl) errEl.textContent = ok ? '' : el.validationMessage;
      return ok;
    };

    form.querySelectorAll('input[required], textarea[required]').forEach(function (inp) {
      inp.addEventListener('blur', function () { validateField(inp); });
      inp.addEventListener('input', function () {
        if (inp.getAttribute('aria-invalid') === 'true' && inp.checkValidity()) {
          inp.setAttribute('aria-invalid', 'false');
          var errEl = inp.getAttribute('aria-describedby') ? document.getElementById(inp.getAttribute('aria-describedby')) : null;
          if (errEl) errEl.textContent = '';
        }
      });
    });

    form.addEventListener('submit', function (e) {
      if (!window.VANTIX_CFG || !VANTIX_CFG.ajaxUrl) return;
      var inputs = Array.prototype.slice.call(form.querySelectorAll('input[required], textarea[required]'));
      var firstBad = null;
      inputs.forEach(function (inp) {
        if (!validateField(inp) && !firstBad) firstBad = inp;
      });
      if (firstBad) {
        e.preventDefault();
        firstBad.focus();
        return;
      }
      e.preventDefault();
      var btn = form.querySelector('[type="submit"]');
      if (btn) btn.disabled = true;
      if (statusEl) { statusEl.className = 'vx-form-status'; statusEl.textContent = VANTIX_CFG.i18n.sending; }

      var fd = new FormData(form);
      fd.set('action', actionName);
      fetch(VANTIX_CFG.ajaxUrl, { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (statusEl) {
            statusEl.className = 'vx-form-status ' + (res.ok ? 'is-ok' : 'is-err');
            statusEl.textContent = res.message || '';
          }
          if (res.ok) form.reset();
        })
        .catch(function () {
          if (statusEl) { statusEl.className = 'vx-form-status is-err'; statusEl.textContent = VANTIX_CFG.i18n.reqErr; }
        })
        .finally(function () { if (btn) btn.disabled = false; });
    });
  };

  attachForm('vx-quote-form', 'vx_submit_quote', 'vx-quote-status');
  attachForm('vx-newsletter-form', 'vx_subscribe_newsletter', 'vx-news-status');

  // 6. GSAP 3.13 + ScrollTrigger + SplitText Choreography (Visible by default!)
  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    if (typeof SplitText !== 'undefined') gsap.registerPlugin(SplitText);

    var mm = gsap.matchMedia();
    mm.add('(prefers-reduced-motion: no-preference)', function () {
      document.documentElement.classList.add('intro-owned');

      // Focal Hero Entrance (only on front-page primary hero, safe padding on line masks)
      var heroTitle = document.querySelector('.vx-hero [data-split-hero]');
      var isRtl = document.documentElement.dir === 'rtl';
      if (heroTitle && typeof SplitText !== 'undefined' && !isRtl) {
        document.fonts.ready.then(function () {
          var split = SplitText.create(heroTitle, { type: 'lines', mask: 'lines', linesClass: 'line' });
          gsap.from(split.lines, {
            yPercent: 100,
            duration: 0.75,
            ease: 'power4.out',
            stagger: 0.07,
            onComplete: function () { split.revert(); }
          });
        });
      }

      gsap.from('[data-intro-meta]', {
        y: 12, duration: 0.55, stagger: 0.06, ease: 'power3.out', clearProps: 'transform'
      });

      gsap.from('.vx-ribbon-orange, .vx-ribbon-navy', {
        xPercent: isRtl ? 5 : -5, duration: 0.85, stagger: 0.05, ease: 'expo.out', clearProps: 'transform'
      });

      // Below-the-fold Media Clip & Settle (visible by default)
      gsap.utils.toArray('[data-reveal="media"]').forEach(function (fig) {
        if (fig.getBoundingClientRect().top < window.innerHeight * 0.92) return;
        var img = fig.querySelector('img');
        var tl = gsap.timeline({
          defaults: { immediateRender: false },
          scrollTrigger: { trigger: fig, start: 'top 92%', once: true }
        });
        tl.fromTo(fig,
          { clipPath: 'inset(5% 5% 5% 5% round 6px)' },
          { clipPath: 'inset(0% 0% 0% 0% round 6px)', duration: 0.8, ease: 'power3.out', clearProps: 'clipPath' },
          0
        );
        if (img) tl.fromTo(img, { scale: 1.06 }, { scale: 1, duration: 0.95, ease: 'power3.out', clearProps: 'scale' }, 0);
      });

      // Staggered Card Grids (never start at opacity: 0 — visible-by-default contract!)
      gsap.utils.toArray('[data-stagger="cards"]').forEach(function (wrap) {
        if (wrap.getBoundingClientRect().top < window.innerHeight * 0.92) return;
        gsap.from(wrap.children, {
          y: 18,
          duration: 0.55,
          stagger: { amount: 0.32 },
          ease: 'power2.out',
          immediateRender: false,
          clearProps: 'transform',
          scrollTrigger: { trigger: wrap, start: 'top 92%', once: true }
        });
      });

      // Copy Blocks (visible-by-default contract)
      gsap.utils.toArray('[data-reveal="block"]').forEach(function (blk) {
        if (blk.getBoundingClientRect().top < window.innerHeight * 0.92) return;
        gsap.from(blk, {
          y: 14,
          duration: 0.55,
          ease: 'power3.out',
          immediateRender: false,
          clearProps: 'transform',
          scrollTrigger: { trigger: blk, start: 'top 92%', once: true }
        });
      });
    });
  }
})();
