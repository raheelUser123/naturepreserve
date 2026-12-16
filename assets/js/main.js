/* ============================================================
   NATURE'S PRESERVE LANDSCAPING — interactions
   nav · forms · gallery · lightbox · before/after · carousel
   ============================================================ */
(function () {
  'use strict';
  var $  = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- header state ---------- */
  var header = $('.site-header');
  function onScroll() {
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 8);
    var sticky = $('.sticky-cta');
    if (sticky) sticky.classList.toggle('is-shown', window.scrollY > 480);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if ($('.sticky-cta')) document.body.classList.add('has-sticky');

  /* ---------- mobile nav ---------- */
  var toggle = $('.nav-toggle');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var open = document.body.classList.toggle('nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.documentElement.style.overflow = open ? 'hidden' : '';
    });
    $$('.mobile-nav a').forEach(function (a) {
      a.addEventListener('click', function () {
        document.body.classList.remove('nav-open');
        document.documentElement.style.overflow = '';
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && document.body.classList.contains('nav-open')) toggle.click();
    });
  }

  /* ---------- reveal on scroll ---------- */
  var revealables = $$('.reveal');
  if (revealables.length) {
    if (reduce || !('IntersectionObserver' in window)) {
      revealables.forEach(function (el) { el.classList.add('is-in'); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
        });
      }, { threshold: .12, rootMargin: '0px 0px -6% 0px' });
      revealables.forEach(function (el) { io.observe(el); });
    }
  }

  /* ---------- animated counters ---------- */
  var counters = $$('[data-count]');
  if (counters.length && !reduce && 'IntersectionObserver' in window) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target, target = parseFloat(el.getAttribute('data-count'));
        var dec = (el.getAttribute('data-count').indexOf('.') > -1) ? 1 : 0;
        var t0 = null, dur = 1400;
        function tick(t) {
          if (!t0) t0 = t;
          var p = Math.min((t - t0) / dur, 1);
          var eased = 1 - Math.pow(1 - p, 3);
          el.textContent = (target * eased).toFixed(dec);
          if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
        cio.unobserve(el);
      });
    }, { threshold: .6 });
    counters.forEach(function (el) { cio.observe(el); });
  } else {
    counters.forEach(function (el) { el.textContent = el.getAttribute('data-count'); });
  }

  /* ---------- select placeholder colour ---------- */
  $$('input[type="date"].control').forEach(function (d) {
    if (!d.getAttribute('min')) d.min = new Date().toISOString().split('T')[0];
  });
  $$('select.control').forEach(function (sel) {
    var paint = function () { sel.classList.toggle('is-placeholder', !sel.value); };
    sel.addEventListener('change', paint); paint();
  });

  /* ---------- validation ---------- */
  function validateField(field) {
    var wrap = field.closest('.field');
    if (!wrap) return true;
    var msg = $('.msg', wrap);
    var ok = true;
    if (field.hasAttribute('required') && !field.value.trim()) ok = false;
    if (ok && field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(field.value)) ok = false;
    if (ok && field.type === 'tel' && field.value && field.value.replace(/\D/g, '').length < 10) ok = false;
    if (ok && field.hasAttribute('pattern') && field.value && !(new RegExp('^(?:' + field.getAttribute('pattern') + ')$')).test(field.value)) ok = false;
    if (ok && field.tagName === 'SELECT' && field.hasAttribute('required') && !field.value) ok = false;
    wrap.classList.toggle('is-error', !ok);
    wrap.classList.toggle('is-ok', ok && !!field.value);
    if (msg) msg.textContent = ok ? (msg.getAttribute('data-ok') || '') : (msg.getAttribute('data-err') || 'This field is required.');
    return ok;
  }
  $$('.control').forEach(function (f) {
    f.addEventListener('blur', function () { if (f.value || f.closest('.field').classList.contains('is-error')) validateField(f); });
    f.addEventListener('input', function () { if (f.closest('.field').classList.contains('is-error')) validateField(f); });
  });

  /* ---------- generic form submit (quick quote + quote + contact) ---------- */
  $$('form[data-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (form.dataset.sending) return;
      var fields = $$('.control[required], .control[type="email"], .control[type="tel"]', form);
      var firstBad = null;
      fields.forEach(function (f) { if (!validateField(f) && !firstBad) firstBad = f; });
      if (firstBad) { firstBad.focus(); return; }
      var btn = $('.btn[type="submit"], button[type="submit"]', form);
      var label = btn ? btn.innerHTML : '';
      if (btn) { btn.disabled = true; btn.classList.add('is-disabled'); btn.innerHTML = 'Sending…'; }

      function finish(ok, note) {
        if (!ok) delete form.dataset.sending;
        if (btn) { btn.disabled = false; btn.classList.remove('is-disabled'); btn.innerHTML = label; }
        var success = $(form.getAttribute('data-success-target') || '.form-success', form.closest('.form-card, .qq-card, section, .panel') || document);
        if (ok && success) {
          if (note) { var p = document.createElement('p'); p.className = 'form-success-note'; p.textContent = note; success.appendChild(p); }
          success.classList.add('is-shown');
          form.style.display = 'none';
          if (success.scrollIntoView) success.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
        } else if (!ok) {
          var box = $('.form-error', form) || (function () {
            var d = document.createElement('div'); d.className = 'form-error'; d.setAttribute('role', 'alert');
            form.insertBefore(d, form.firstChild); return d;
          })();
          box.textContent = note || 'Something went wrong on our side. Please try again, or call us — we answer.';
          box.classList.add('is-shown');
        } else {
          form.reset();
        }
      }

      var fd = new FormData(form);
      form.dataset.sending = '1';
      fetch(form.action, { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(function (res) { return res.json().then(function (j) { return { status: res.status, json: j }; }); })
        .then(function (r) {
          if (r.status >= 200 && r.status < 300 && r.json && r.json.ok === true) {
            var events = { contact: 'contact_success', quote: 'quote_success', 'quick-quote': 'quick_quote_success' };
            finish(true, r.json.message || '');
            if (window.npTrack && events[form.dataset.form]) window.npTrack(events[form.dataset.form]);
          }
          else finish(false, r.json && r.json.message ? r.json.message : '');
        })
        .catch(function () {
          finish(false, 'Unable to submit right now. Please try again or call us.');
        });
    });
  });

  /* ---------- upload dropzone ---------- */
  $$('.dropzone').forEach(function (dz) {
    var input = $('input[type="file"]', dz) || document.getElementById(dz.getAttribute('data-input'));
    var list = $(dz.getAttribute('data-list') || '.dz-files');
    if (!input) return;
    function render(files) {
      if (!list) return;
      list.innerHTML = '';
      Array.prototype.slice.call(files).forEach(function (f, i) {
        var chip = document.createElement('span');
        chip.className = 'dz-chip';
        var img = '';
        if (/^image\//.test(f.type)) img = URL.createObjectURL(f);
        chip.innerHTML = (img ? '<img src="' + img + '" alt="">' : '') +
          '<span>' + (f.name.length > 26 ? f.name.slice(0, 23) + '…' : f.name) + '</span>' +
          '<button type="button" aria-label="Remove ' + f.name + '">&times;</button>';
        chip.querySelector('button').addEventListener('click', function () {
          var dt = new DataTransfer();
          Array.prototype.slice.call(input.files).forEach(function (x, j) { if (j !== i) dt.items.add(x); });
          input.files = dt.files;
          render(input.files);
        });
        list.appendChild(chip);
      });
    }
    input.addEventListener('change', function () { render(input.files); });
    ['dragenter', 'dragover'].forEach(function (ev) {
      dz.addEventListener(ev, function (e) { e.preventDefault(); dz.classList.add('is-drag'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
      dz.addEventListener(ev, function (e) { e.preventDefault(); dz.classList.remove('is-drag'); });
    });
    dz.addEventListener('drop', function (e) {
      if (e.dataTransfer && e.dataTransfer.files.length) { input.files = e.dataTransfer.files; render(input.files); }
    });
  });

  /* ---------- gallery filter ---------- */
  var chips = $$('.chip[data-filter]');
  if (chips.length) {
    chips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        chips.forEach(function (c) { c.classList.remove('is-active'); c.setAttribute('aria-pressed', 'false'); });
        chip.classList.add('is-active'); chip.setAttribute('aria-pressed', 'true');
        var f = chip.getAttribute('data-filter');
        $$('.proj-card[data-cat]').forEach(function (card) {
          var show = f === 'all' || card.getAttribute('data-cat').split(' ').indexOf(f) > -1;
          card.classList.toggle('is-hidden', !show);
          if (show && !reduce) { card.style.animation = 'none'; void card.offsetWidth; card.style.animation = 'rise .5s var(--e-out)'; }
        });
      });
    });
  }

  /* ---------- lightbox ---------- */
  var lb = $('.lightbox');
  if (lb) {
    var lbImg = $('img', lb), lbCap = $('.cap .t', lb) || $('.t', lb), lbSub = $('.s', lb);
    var items = $$('.proj-card[data-lightbox]');
    var idx = 0;
    function open(i) {
      idx = (i + items.length) % items.length;
      var card = items[idx];
      var img = $('img', card);
      lbImg.src = img.getAttribute('src');
      lbImg.alt = img.alt || '';
      if (lbCap) lbCap.textContent = card.getAttribute('data-title') || '';
      if (lbSub) lbSub.textContent = card.getAttribute('data-sub') || '';
      lb.classList.add('is-open');
      document.documentElement.style.overflow = 'hidden';
    }
    function close() { lb.classList.remove('is-open'); document.documentElement.style.overflow = ''; }
    items.forEach(function (card, i) {
      card.addEventListener('click', function (e) { e.preventDefault(); open(i); });
    });
    $('.lb-close', lb).addEventListener('click', close);
    $('.lb-prev', lb).addEventListener('click', function () { open(idx - 1); });
    $('.lb-next', lb).addEventListener('click', function () { open(idx + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
    document.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') open(idx - 1);
      if (e.key === 'ArrowRight') open(idx + 1);
    });
  }

  /* ---------- before / after ---------- */
  $$('.ba').forEach(function (ba) {
    var range = $('input[type="range"]', ba);
    if (!range) return;
    var set = function () { ba.style.setProperty('--pos', range.value + '%'); };
    range.addEventListener('input', set); set();
  });

  /* ---------- testimonial carousel ---------- */
  var track = $('.quote-track');
  if (track) {
    var slides = $('.quote-slides', track);
    var quotes = $$('.quote', slides);
    var dots = $$('.quote-nav .dots button');
    var i = 0, timer = null;
    function go(n) {
      i = (n + quotes.length) % quotes.length;
      slides.style.transform = 'translateX(-' + (i * 100) + '%)';
      dots.forEach(function (d, j) { d.classList.toggle('is-active', j === i); });
    }
    dots.forEach(function (d, j) { d.addEventListener('click', function () { go(j); restart(); }); });
    var prev = $('.quote-nav .arrows .icon-btn[data-dir="prev"]');
    var next = $('.quote-nav .arrows .icon-btn[data-dir="next"]');
    if (prev) prev.addEventListener('click', function () { go(i - 1); restart(); });
    if (next) next.addEventListener('click', function () { go(i + 1); restart(); });
    function restart() { if (timer) clearInterval(timer); if (!reduce) timer = setInterval(function () { go(i + 1); }, 7000); }
    /* swipe */
    var x0 = null;
    track.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0;
      if (Math.abs(dx) > 44) { go(i + (dx < 0 ? 1 : -1)); restart(); }
      x0 = null;
    }, { passive: true });
    go(0); restart();
  }

  /* ---------- footer year ---------- */
  $$('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });
})();
