/**
 * Future Feeding — Interactive Behaviour
 * Header scroll hide/show, mobile drawer + scroll lock, search modal,
 * hero video toggle, FAQ tabs + accordions, video modal, footer accordions, back-to-top.
 */
(function () {
  'use strict';

  /* ---------- 1. Header: hide on scroll down, show on scroll up ---------- */
  function initHeader() {
    var header = document.getElementById('fe-header');
    if (!header) return;

    var lastY = window.pageYOffset || 0;
    var ticking = false;
    var threshold = 8;
    var revealZone = 160;

    function update() {
      var y = window.pageYOffset || 0;
      var diff = y - lastY;
      header.classList.toggle('is-sticky', y > 10);

      if (document.body.classList.contains('fe-menu-open') || y < revealZone) {
        header.classList.remove('fe-header--hidden');
      } else if (diff > threshold) {
        header.classList.add('fe-header--hidden');
      } else if (diff < -threshold) {
        header.classList.remove('fe-header--hidden');
      }

      if (Math.abs(diff) > threshold) lastY = y;
      ticking = false;
    }

    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(update);
        ticking = true;
      }
    }, { passive: true });
    header.addEventListener('focusin', function () {
      header.classList.remove('fe-header--hidden');
    });
    update();
  }

  /* ---------- 2. Mobile Drawer + Scroll Lock ---------- */
  function initMobileDrawer() {
    var toggleBtn = document.getElementById('fe-mobile-menu-toggle');
    var drawer = document.getElementById('fe-mobile-drawer');
    if (!toggleBtn || !drawer) return;

    var savedY = 0;
    var locked = false;

    function lock() {
      if (locked) return;
      locked = true;
      savedY = window.pageYOffset || document.documentElement.scrollTop || 0;
      document.documentElement.classList.add('fe-menu-open');
      document.body.classList.add('fe-menu-open');
      document.body.style.top = '-' + savedY + 'px';
    }

    function unlock() {
      if (!locked) return;
      locked = false;
      document.documentElement.classList.remove('fe-menu-open');
      document.body.classList.remove('fe-menu-open');
      document.body.style.top = '';
      var root = document.documentElement;
      var prev = root.style.scrollBehavior;
      root.style.scrollBehavior = 'auto';
      window.scrollTo(0, savedY);
      window.requestAnimationFrame(function () { root.style.scrollBehavior = prev; });
    }

    function setOpen(open) {
      toggleBtn.classList.toggle('is-active', open);
      toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      drawer.classList.toggle('is-open', open);
      if (open) lock(); else unlock();
    }

    toggleBtn.addEventListener('click', function () {
      setOpen(!drawer.classList.contains('is-open'));
    });

    drawer.querySelectorAll('.fe-mobile-sub-toggle').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var item = btn.closest('.fe-mobile-drawer__item');
        if (item) item.classList.toggle('is-sub-open');
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
        setOpen(false);
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 1024 && drawer.classList.contains('is-open')) {
        setOpen(false);
      }
    });
  }

  /* ---------- 3. Mobile Full-Screen Search Modal ---------- */
  function initSearchModal() {
    var openBtn = document.getElementById('fe-mobile-search-toggle');
    var modal = document.getElementById('fe-search-modal');
    var closeBtn = document.getElementById('fe-search-modal-close');
    var input = modal ? modal.querySelector('input') : null;
    if (!openBtn || !modal) return;

    function open() {
      document.body.classList.add('fe-search-open');
      modal.classList.add('is-open');
      setTimeout(function () { if (input) input.focus(); }, 120);
    }

    function close() {
      document.body.classList.remove('fe-search-open');
      modal.classList.remove('is-open');
    }

    openBtn.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) close();
    });
  }

  /* ---------- 4. FAQ Tabs & Accordions ---------- */
  function initFaq() {
    document.querySelectorAll('.fe101-faq').forEach(function (wrap) {
      wrap.querySelectorAll('.fe101-faq__tab-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var tab = btn.getAttribute('data-tab');
          wrap.querySelectorAll('.fe101-faq__tab-btn').forEach(function (b) {
            b.classList.remove('fe101-faq__tab-btn--active');
          });
          btn.classList.add('fe101-faq__tab-btn--active');
          wrap.querySelectorAll('.fe101-faq__panel').forEach(function (p) {
            p.classList.toggle('fe101-faq__panel--active', p.getAttribute('data-panel') === tab);
          });
        });
      });

      wrap.querySelectorAll('.fe101-faq__item-question').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var item = btn.closest('.fe101-faq__item');
          var panel = btn.closest('.fe101-faq__panel');
          var wasOpen = item.classList.contains('fe101-faq__item--open');

          if (panel) {
            panel.querySelectorAll('.fe101-faq__item--open').forEach(function (openItem) {
              openItem.classList.remove('fe101-faq__item--open');
              var ic = openItem.querySelector('.fe101-faq__item-icon');
              if (ic) ic.textContent = '+';
            });
          }

          if (!wasOpen) {
            item.classList.add('fe101-faq__item--open');
            var icon = btn.querySelector('.fe101-faq__item-icon');
            if (icon) icon.textContent = '−';
          }
        });
      });
    });
  }

  /* ---------- 5. Video Modal Overlay ---------- */
  function initVideoModal() {
    var overlay = document.getElementById('fe101-video-overlay');
    var player = document.getElementById('fe101-video-player');
    if (!overlay || !player) return;

    function openVideo(src) {
      player.setAttribute('src', src);
      overlay.classList.add('fe101-active');
      var p = player.play();
      if (p && typeof p.catch === 'function') p.catch(function () {});
    }

    function closeVideo() {
      overlay.classList.remove('fe101-active');
      player.pause();
      player.removeAttribute('src');
      player.load();
    }

    document.addEventListener('click', function (e) {
      var trigger = e.target.closest('[data-video-src]');
      if (!trigger) return;
      e.preventDefault();
      openVideo(trigger.getAttribute('data-video-src'));
    });

    var closeBtn = overlay.querySelector('.fe101-video-overlay__close');
    if (closeBtn) closeBtn.addEventListener('click', closeVideo);
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closeVideo();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && overlay.classList.contains('fe101-active')) closeVideo();
    });
  }

  /* ---------- 6. Footer Mobile Accordions ---------- */
  function initFooter() {
    var cols = document.querySelectorAll('.fe-footer-acc');
    cols.forEach(function (col) {
      var head = col.querySelector('.fe-footer-acc__head');
      if (!head) return;
      head.addEventListener('click', function () {
        if (window.innerWidth > 767) return;
        col.classList.toggle('is-open');
      });
    });
  }

  /* ---------- 7. Back-to-top Floating Button ---------- */
  function initBackToTop() {
    var btn = document.getElementById('fe-btt');
    if (!btn) return;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
      btn.blur();
    });
    var ticking = false;
    function update() {
      ticking = false;
      var y = window.pageYOffset || document.documentElement.scrollTop || 0;
      btn.classList.toggle('is-visible', y > 80);
    }
    window.addEventListener('scroll', function () {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(update);
      }
    }, { passive: true });
    update();
  }

  /* ---------- 8. Articles & Guides Filtering ---------- */
  function initArticleFilters() {
    var grid = document.getElementById('fe-articles-grid');
    if (!grid) return;

    var cards = Array.prototype.slice.call(grid.querySelectorAll('.fe-article-card'));
    var countEl = document.getElementById('fe-articles-count');
    var chips = document.querySelectorAll('[data-filter-group][data-filter-val]');
    var active = { stage: 'all', topic: 'all', type: 'all' };

    function apply() {
      var visible = 0;
      cards.forEach(function (c) {
        var okStage = active.stage === 'all' || c.getAttribute('data-stage') === active.stage;
        var okTopic = active.topic === 'all' || c.getAttribute('data-topic') === active.topic;
        var okType = active.type === 'all' || c.getAttribute('data-type') === active.type;
        var show = okStage && okTopic && okType;
        c.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      if (countEl) countEl.textContent = visible + (visible === 1 ? ' Result' : ' Results');
    }

    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        var grp = chip.getAttribute('data-filter-group');
        var val = chip.getAttribute('data-filter-val');
        active[grp] = val;
        document.querySelectorAll('[data-filter-group="' + grp + '"]').forEach(function (c) {
          c.classList.toggle('is-active', c === chip);
        });
        apply();
      });
    });
  }

  function init() {
    initHeader();
    initMobileDrawer();
    initSearchModal();
    initFaq();
    initVideoModal();
    initFooter();
    initBackToTop();
    initArticleFilters();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
