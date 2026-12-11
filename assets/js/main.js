/* Unique TV Repair: site interactions. No dependencies; GSAP is optional enhancement. */
(function () {
  'use strict';
  var doc = document.documentElement;
  doc.classList.add('js');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ---------- header state ---------- */
  function initHeader() {
    var header = $('[data-header]');
    if (!header) return;
    var ticking = false;
    function update() {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
      ticking = false;
    }
    window.addEventListener('scroll', function () {
      if (!ticking) { window.requestAnimationFrame(update); ticking = true; }
    }, { passive: true });
    update();
  }

  /* ---------- mobile menu ---------- */
  function initMenu() {
    var panel = $('[data-menu]');
    var openBtn = $('[data-menu-open]');
    if (!panel || !openBtn) return;
    var closeBtn = $('[data-menu-close]', panel);
    function open() {
      panel.hidden = false;
      void panel.offsetWidth; panel.classList.add('open');
      document.body.classList.add('menu-open');
      openBtn.setAttribute('aria-expanded', 'true');
      closeBtn.focus();
    }
    function close() {
      panel.classList.remove('open');
      document.body.classList.remove('menu-open');
      openBtn.setAttribute('aria-expanded', 'false');
      setTimeout(function () { panel.hidden = true; }, reduce ? 0 : 450);
      openBtn.focus();
    }
    openBtn.addEventListener('click', open);
    closeBtn.addEventListener('click', close);
    panel.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') close();
      if (e.key === 'Tab') {
        var f = $$('a[href], button', panel);
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    $$('a', panel).forEach(function (a) { a.addEventListener('click', function () { document.body.classList.remove('menu-open'); }); });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', function (m) { if (m.matches && !panel.hidden) close(); });
  }

  /* ---------- accordion (animated <details>) ---------- */
  function initAccordion() {
    $$('[data-accordion] details').forEach(function (d) {
      var summary = $('summary', d);
      var body = $('.acc-body', d);
      summary.addEventListener('click', function (e) {
        if (reduce || !body.animate) return;
        e.preventDefault();
        if (d.open) {
          var h = body.offsetHeight;
          var a = body.animate({ height: [h + 'px', '0px'], opacity: [1, 0] }, { duration: 260, easing: 'cubic-bezier(.4,0,.2,1)' });
          a.onfinish = function () { d.open = false; };
        } else {
          d.open = true;
          var t = body.offsetHeight;
          body.animate({ height: ['0px', t + 'px'], opacity: [0, 1] }, { duration: 320, easing: 'cubic-bezier(.2,.7,.2,1)' });
        }
      });
    });
  }

  /* ---------- process tabs ---------- */
  function initProcess() {
    $$('[data-process]').forEach(function (root) {
      var tabs = $$('[role="tab"]', root);
      var panels = $$('[role="tabpanel"]', root);
      var line = $('[data-process-line]', root);
      function select(i, focus) {
        tabs.forEach(function (t, k) {
          var on = k === i;
          t.setAttribute('aria-selected', on ? 'true' : 'false');
          t.tabIndex = on ? 0 : -1;
          if (panels[k]) panels[k].hidden = !on;
        });
        if (line) line.style.transform = 'scaleY(' + (i / (tabs.length - 1)) + ')';
        if (focus) tabs[i].focus();
      }
      if (line && !reduce) line.style.transition = 'transform .5s cubic-bezier(.2,.7,.2,1)';
      tabs.forEach(function (t, i) {
        t.addEventListener('click', function () { select(i); });
        t.addEventListener('keydown', function (e) {
          var k = e.key, n = tabs.length;
          if (k === 'ArrowDown' || k === 'ArrowRight') { e.preventDefault(); select((i + 1) % n, true); }
          if (k === 'ArrowUp' || k === 'ArrowLeft') { e.preventDefault(); select((i - 1 + n) % n, true); }
          if (k === 'Home') { e.preventDefault(); select(0, true); }
          if (k === 'End') { e.preventDefault(); select(n - 1, true); }
        });
      });
      select(0);
    });
  }

  /* ---------- lightbox ---------- */
  function initLightbox() {
    var lb = $('[data-lightbox]');
    if (!lb) return;
    var img = $('[data-lb-img]', lb), cap = $('[data-lb-cap]', lb), count = $('[data-lb-count]', lb);
    var items = [], idx = 0, lastFocus = null;
    function show(i) {
      idx = (i + items.length) % items.length;
      var a = items[idx];
      img.src = a.getAttribute('href');
      img.alt = a.getAttribute('data-caption') || '';
      cap.textContent = a.getAttribute('data-caption') || '';
      count.textContent = (idx + 1) + ' / ' + items.length;
    }
    function open(group, i) {
      items = group; lastFocus = document.activeElement;
      show(i);
      lb.hidden = false;
      void lb.offsetWidth; lb.classList.add('open');
      document.body.classList.add('menu-open');
      $('[data-lb-close]', lb).focus();
    }
    function close() {
      lb.classList.remove('open');
      document.body.classList.remove('menu-open');
      setTimeout(function () { lb.hidden = true; img.src = 'data:image/gif;base64,R0lGODlhAQABAAAAACw='; }, 250);
      if (lastFocus) lastFocus.focus();
    }
    $$('[data-gallery]').forEach(function (g) {
      var group = $$('[data-lightbox-item]', g);
      group.forEach(function (a, i) {
        a.addEventListener('click', function (e) { e.preventDefault(); open(group, i); });
      });
    });
    $('[data-lb-close]', lb).addEventListener('click', close);
    $('[data-lb-prev]', lb).addEventListener('click', function () { show(idx - 1); });
    $('[data-lb-next]', lb).addEventListener('click', function () { show(idx + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb || e.target.classList.contains('lb-stage')) close(); });
    document.addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(idx - 1);
      if (e.key === 'ArrowRight') show(idx + 1);
      if (e.key === 'Tab') {
        var f = $$('button', lb), first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    var sx = null;
    lb.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx;
      if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
      sx = null;
    });
  }

  /* ---------- contact form: client-side validation ---------- */
  function initForm() {
    $$('form[data-validate]').forEach(function (form) {
      var started = form.querySelector('[name="ts"]');
      function setError(field, msg) {
        var box = form.querySelector('[data-error-for="' + field.name + '"]');
        field.setAttribute('aria-invalid', msg ? 'true' : 'false');
        if (box) { box.textContent = msg || ''; box.hidden = !msg; }
      }
      function check(field) {
        var v = (field.value || '').trim();
        if (field.required && !v) return setError(field, field.getAttribute('data-msg-required') || 'This field is required.'), false;
        if (field.name === 'phone' && v && !/^(\+?91[\s-]?)?[6-9]\d{4}[\s-]?\d{5}$/.test(v)) return setError(field, 'Enter a valid 10-digit Indian mobile number.'), false;
        if (field.maxLength > 0 && v.length > field.maxLength) return setError(field, 'Please keep this shorter.'), false;
        setError(field, ''); return true;
      }
      $$('input, select, textarea', form).forEach(function (f) {
        if (f.type === 'hidden' || f.closest('[aria-hidden="true"]')) return;
        f.addEventListener('blur', function () { if (f.value) check(f); });
        f.addEventListener('input', function () { if (f.getAttribute('aria-invalid') === 'true') check(f); });
      });
      form.addEventListener('submit', function (e) {
        var ok = true, firstBad = null;
        $$('input, select, textarea', form).forEach(function (f) {
          if (f.type === 'hidden' || f.closest('[aria-hidden="true"]')) return;
          if (!check(f)) { ok = false; firstBad = firstBad || f; }
        });
        if (!ok) { e.preventDefault(); firstBad.focus(); return; }
        if (form.hasAttribute('data-wa-form')) { e.preventDefault(); sendWhatsApp(form); return; }
        var btn = form.querySelector('[type="submit"]');
        if (btn) { btn.disabled = true; btn.setAttribute('aria-busy', 'true'); btn.querySelector('[data-label]').textContent = 'Sending…'; }
      });
      if (form.hasAttribute('data-wa-form')) prefill(form);
    });
  }

  /* Enquiry form -> WhatsApp chat with the details filled in (no server needed). */
  function sendWhatsApp(form) {
    var val = function (n) { var f = form.elements[n]; return f ? (f.value || '').trim() : ''; };
    if (val('website')) return; // honeypot filled: a bot
    var lines = [
      'Hello, I would like to book a TV repair.',
      '',
      'Name: ' + val('name'),
      'Phone: ' + val('phone'),
      'TV brand: ' + val('brand'),
      'Problem: ' + val('problem')
    ];
    if (val('message')) lines.push('', val('message'));
    var url = 'https://wa.me/' + form.getAttribute('data-wa') + '?text=' + encodeURIComponent(lines.join('\n'));
    var win = window.open(url, '_blank', 'noopener');
    if (!win) window.location.href = url;
    var box = $('[data-form-box]'), sent = $('[data-form-sent]');
    if (box && sent) {
      box.hidden = true; sent.hidden = false; sent.classList.add('flex');
      sent.setAttribute('tabindex', '-1'); sent.focus();
    }
  }

  /* Prefill from the homepage quick-booking bar: ?brand=&problem=&area= (only known options are accepted). */
  function prefill(form) {
    var q = new URLSearchParams(window.location.search);
    ['brand', 'problem'].forEach(function (n) {
      var v = q.get(n), sel = form.elements[n];
      if (!v || !sel) return;
      for (var i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value === v) { sel.value = v; break; }
      }
    });
    var area = (q.get('area') || '').replace(/[^\w\s.,()&-]/g, '').slice(0, 60);
    if (area && form.elements.message && !form.elements.message.value) form.elements.message.value = 'Area: ' + area + '\n';
  }

  /* ---------- "Open now" badges, worked out in the browser in the shop's time zone ---------- */
  function initOpenNow() {
    var cfg;
    try { cfg = JSON.parse(doc.getAttribute('data-hours') || ''); } catch (e) { return; }
    var open = false;
    try {
      var parts = {};
      new Intl.DateTimeFormat('en-US', { timeZone: cfg.tz, weekday: 'long', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' })
        .formatToParts(new Date()).forEach(function (p) { parts[p.type] = p.value; });
      var t = (parts.hour === '24' ? '00' : parts.hour) + ':' + parts.minute;
      open = cfg.days.indexOf(parts.weekday) !== -1 && t >= cfg.open && t < cfg.close;
    } catch (e) { return; }
    $$('[data-open-led]').forEach(function (el) { el.classList.toggle('led-off', !open); });
    $$('[data-open-text]').forEach(function (el) {
      el.textContent = open ? (el.getAttribute('data-open') || 'Open now') : (el.getAttribute('data-closed') || 'Closed now');
    });
  }

  /* ---------- GSAP scroll animations (progressive enhancement) ---------- */
  function initMotion() {
    if (reduce || !window.gsap || !window.ScrollTrigger) return;
    var gsap = window.gsap;
    gsap.registerPlugin(window.ScrollTrigger);
    gsap.defaults({ ease: 'power3.out', duration: 0.9 });

    // CSS transitions on the same properties fight GSAP (values get recorded mid-transition),
    // so they are switched off while a reveal runs and restored afterwards.
    function reveal(targets, vars, trigger, start) {
      gsap.set(targets, { transition: 'none' });
      vars.scrollTrigger = { trigger: trigger, start: start, once: true };
      vars.onComplete = function () { gsap.set(targets, { clearProps: 'transition,transform,opacity,visibility' }); };
      gsap.from(targets, vars);
    }
    $$('[data-reveal]').forEach(function (el) {
      reveal(el, { y: 36, autoAlpha: 0 }, el, 'top 86%');
    });
    $$('[data-stagger]').forEach(function (el) {
      reveal(el.children, { y: 30, autoAlpha: 0, stagger: 0.08, duration: 0.75 }, el, 'top 85%');
    });
    $$('[data-img-reveal]').forEach(function (el) {
      var im = el.querySelector('img');
      var tl = gsap.timeline({ scrollTrigger: { trigger: el, start: 'top 85%', once: true } });
      tl.fromTo(el, { clipPath: 'inset(100% 0 0 0)' }, { clipPath: 'inset(0% 0 0 0)', duration: 1.1, ease: 'power4.inOut' });
      if (im) tl.from(im, { scale: 1.18, duration: 1.4, ease: 'power3.out' }, 0);
    });
    $$('[data-parallax]').forEach(function (el) {
      gsap.fromTo(el, { yPercent: -8 }, { yPercent: 8, ease: 'none', scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true } });
    });
    var art = $('[data-hero-art]');
    if (art && window.matchMedia('(min-width: 1024px)').matches) {
      $$('[data-float]', art).forEach(function (el) {
        gsap.to(el, { y: parseFloat(el.getAttribute('data-float')) * 3, ease: 'none', scrollTrigger: { trigger: art, start: 'top top', end: 'bottom top', scrub: true } });
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    initOpenNow(); initHeader(); initMenu(); initAccordion(); initProcess(); initLightbox(); initForm(); initMotion();
  });
})();
