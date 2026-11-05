/* Monte Napoleone — landing behaviour: gallery, popup, AJAX forms */
(function () {
  'use strict';
  var cfg = window.MN_CFG || {};
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ---------- UTM capture (kept for the session) ---------- */
  var UTM_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'];
  var utm = {};
  try {
    var params = new URLSearchParams(window.location.search);
    var stored = JSON.parse(window.sessionStorage.getItem('mn_utm') || '{}');
    UTM_KEYS.forEach(function (k) { if (params.get(k)) { stored[k] = params.get(k); } });
    window.sessionStorage.setItem('mn_utm', JSON.stringify(stored));
    utm = stored;
  } catch (e) { /* storage blocked */ }

  /* ---------- Gallery ---------- */
  var gal = $('[data-mn-gallery]');
  if (gal) {
    var slides = $$('.gal-frame img', gal);
    var dots = $$('.gal-dots button', gal);
    var cap = $('[data-mn-caption]', gal);
    var num = $('[data-mn-num]', gal);
    var cur = 0;
    var timer = null;
    var delay = parseInt(gal.getAttribute('data-autoplay'), 10) || 0;
    var pad = function (x) { return x < 10 ? '0' + x : String(x); };

    var go = function (i) {
      var n = slides.length;
      if (!n) { return; }
      cur = ((i % n) + n) % n;
      slides.forEach(function (s, k) { s.classList.toggle('is-active', k === cur); });
      dots.forEach(function (d, k) { d.classList.toggle('is-active', k === cur); d.setAttribute('aria-current', k === cur ? 'true' : 'false'); });
      if (cap) { cap.textContent = slides[cur].getAttribute('data-caption') || ''; }
      if (num) { num.textContent = pad(cur + 1); }
      restart();
    };
    var restart = function () {
      if (timer) { clearInterval(timer); }
      if (delay > 0 && slides.length > 1) { timer = setInterval(function () { go(cur + 1); }, delay * 1000); }
    };

    var prev = $('[data-mn-prev]', gal);
    var next = $('[data-mn-next]', gal);
    if (prev) { prev.addEventListener('click', function () { go(cur - 1); }); }
    if (next) { next.addEventListener('click', function () { go(cur + 1); }); }
    dots.forEach(function (d, k) { d.addEventListener('click', function () { go(k); }); });

    var frame = $('.gal-frame', gal);
    var tx = null;
    frame.addEventListener('touchstart', function (e) { tx = e.touches && e.touches[0] ? e.touches[0].clientX : null; }, { passive: true });
    frame.addEventListener('touchend', function (e) {
      if (tx == null) { return; }
      var t = e.changedTouches && e.changedTouches[0];
      var dx = t ? t.clientX - tx : 0;
      tx = null;
      if (Math.abs(dx) > 40) { go(dx > 0 ? cur + 1 : cur - 1); } // RTL: swipe right = next
    });
    frame.addEventListener('mouseenter', function () { if (timer) { clearInterval(timer); } });
    frame.addEventListener('mouseleave', restart);
    go(0);
  }

  /* ---------- Popup ---------- */
  var modal = $('[data-mn-modal-root]');
  var lastFocus = null;
  var openModal = function (e) {
    if (!modal) { return; }
    if (e) { e.preventDefault(); }
    lastFocus = document.activeElement;
    resetForm(modal);
    modal.hidden = false;
    document.body.classList.add('mn-modal-open');
    var first = $('input:not([type=hidden]), select, textarea', modal);
    if (first) { setTimeout(function () { first.focus(); }, 30); }
  };
  var closeModal = function () {
    if (!modal) { return; }
    modal.hidden = true;
    document.body.classList.remove('mn-modal-open');
    if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
  };
  document.addEventListener('click', function (e) {
    var opener = e.target.closest('[data-mn-modal]');
    if (opener) { openModal(e); return; }
    if (e.target.closest('[data-mn-close]')) { closeModal(); return; }
    if (modal && e.target === modal) { closeModal(); }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal && !modal.hidden) { closeModal(); }
  });

  /* ---------- Forms ---------- */
  function resetForm(root) {
    $$('[data-mn-form-wrap]', root).forEach(function (w) {
      var f = $('form', w);
      if (f) { f.reset(); }
      $$('.is-invalid', w).forEach(function (el) { el.classList.remove('is-invalid'); });
      var err = $('[data-mn-error]', w);
      if (err) { err.textContent = ''; }
      $('[data-mn-form-body]', w).hidden = false;
      $('[data-mn-success]', w).hidden = true;
      stamp(f);
    });
  }

  function stamp(form) {
    if (!form) { return; }
    var ts = form.querySelector('[name=mn_ts]');
    if (ts) { ts.value = String(Date.now()); }
    var pu = form.querySelector('[name=page_url]');
    if (pu) { pu.value = window.location.href; }
  }

  function clientValidate(form) {
    var msgs = cfg.msg || {};
    var fields = $$('.field', form);
    for (var i = 0; i < fields.length; i++) {
      var el = fields[i];
      var v = (el.value || '').trim();
      var label = el.getAttribute('data-label') || '';
      var type = el.getAttribute('data-type');
      el.classList.remove('is-invalid');
      if (el.required && (v === '' || (type === 'text' && v.length < 2))) {
        return { el: el, msg: (msgs.required || '').replace('{label}', label) };
      }
      if (v && type === 'tel') {
        var d = v.replace(/[٠-٩]/g, function (c) { return String(c.charCodeAt(0) - 1632); }).replace(/\D/g, '');
        if (d.length < 7 || d.length > 15) { return { el: el, msg: msgs.phone }; }
      }
      if (v && type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
        return { el: el, msg: msgs.email };
      }
    }
    var groups = $$('.mn-choices[data-required]', form);
    for (var g = 0; g < groups.length; g++) {
      if (!groups[g].querySelector('input:checked')) {
        return { el: groups[g].querySelector('input'), msg: (msgs.required || '').replace('{label}', groups[g].getAttribute('data-label') || '') };
      }
    }
    return null;
  }

  $$('[data-mn-form-wrap]').forEach(function (wrap) {
    var form = $('form', wrap);
    var err = $('[data-mn-error]', wrap);
    var btn = $('button[type=submit]', form);
    stamp(form);

    var again = $('[data-mn-again]', wrap);
    if (again) { again.addEventListener('click', function () { resetForm(wrap.parentNode); }); }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      err.textContent = '';
      var bad = clientValidate(form);
      if (bad) {
        err.textContent = bad.msg || '';
        if (bad.el) { bad.el.classList.add('is-invalid'); bad.el.focus(); }
        return;
      }
      var fd = new FormData(form);
      fd.append('action', 'mn_submit_form');
      Object.keys(utm).forEach(function (k) { fd.append(k, utm[k]); });

      btn.disabled = true;
      fetch(cfg.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
        .then(function (r) { return r.json().catch(function () { return { success: false }; }); })
        .then(function (res) {
          btn.disabled = false;
          if (!res || !res.success) {
            var d = res && res.data ? res.data : {};
            err.textContent = d.message || (cfg.msg && cfg.msg.failed) || 'Error';
            if (d.field) {
              var el = form.querySelector('[name="f[' + d.field + ']"], [name="f[' + d.field + '][]"]');
              if (el) { el.classList.add('is-invalid'); el.focus(); }
            }
            return;
          }
          var data = res.data || {};
          if (window.dataLayer) { window.dataLayer.push({ event: 'mn_lead', form_id: fd.get('form_id') }); }
          if (typeof window.fbq === 'function') { window.fbq('track', 'Lead'); }
          if (typeof window.gtag === 'function') { window.gtag('event', 'generate_lead', { form_id: fd.get('form_id') }); }
          if (data.redirect) {
            // Keep the button locked and give tracking events a moment to send.
            btn.disabled = true;
            setTimeout(function () { window.location.href = data.redirect; }, 500);
            return;
          }
          $('[data-mn-success-title]', wrap).textContent = data.title || '';
          $('[data-mn-success-text]', wrap).textContent = data.text || '';
          $('[data-mn-form-body]', wrap).hidden = true;
          $('[data-mn-success]', wrap).hidden = false;
        })
        .catch(function () {
          btn.disabled = false;
          err.textContent = (cfg.msg && cfg.msg.failed) || 'Error';
        });
    });
  });

  /* Coming back from the Thank You page (browser Back): unlock the buttons. */
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) { $$('[data-mn-form] button[type=submit]').forEach(function (b) { b.disabled = false; }); }
  });
})();
