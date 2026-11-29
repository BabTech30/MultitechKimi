/* Multitech34 — script du site public (léger, sans dépendance). */
(function () {
  'use strict';

  // --- Mesure d'audience sans cookie ---------------------------------------
  function send(payload) {
    try {
      var body = JSON.stringify(payload);
      if (navigator.sendBeacon) {
        navigator.sendBeacon('/api/t', new Blob([body], { type: 'application/json' }));
      } else {
        fetch('/api/t', { method: 'POST', body: body, keepalive: true, headers: { 'Content-Type': 'application/json' } });
      }
    } catch (e) { /* la mesure ne doit jamais gêner la navigation */ }
  }

  var path = location.pathname;
  if (path.indexOf('/admin') !== 0 && navigator.doNotTrack !== '1') {
    var q = new URLSearchParams(location.search);
    send({
      p: path,
      r: document.referrer || '',
      w: window.innerWidth || 0,
      us: q.get('utm_source') || '',
      um: q.get('utm_medium') || '',
      uc: q.get('utm_campaign') || ''
    });

    // Clics sur le téléphone, WhatsApp et l'e-mail : ce sont les vraies conversions.
    document.addEventListener('click', function (ev) {
      var link = ev.target.closest && ev.target.closest('a[href^="tel:"], a[href^="mailto:"], a[href*="wa.me/"]');
      if (link) {
        var href = link.getAttribute('href');
        send({ e: href.indexOf('tel:') === 0 ? 'tel' : (href.indexOf('wa.me/') !== -1 ? 'whatsapp' : 'email'), p: path });
      }
    });
  }

  // --- Menu mobile ---------------------------------------------------------
  var toggle = document.querySelector('.nav-toggle');
  var menu = document.getElementById('menu');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = menu.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    });
    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape' && menu.classList.contains('is-open')) {
        menu.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  // --- Formulaire : champs « société » visibles pour les professionnels -----
  document.querySelectorAll('[data-lead-form]').forEach(function (form) {
    function sync() {
      var checked = form.querySelector('input[name="client_type"]:checked');
      form.classList.toggle('is-pro', !!checked && checked.value !== 'particulier');
    }
    form.addEventListener('change', function (ev) {
      if (ev.target.name === 'client_type') { sync(); }
    });
    sync();
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn) { btn.disabled = true; btn.textContent = 'Envoi en cours…'; }
    });
  });
})();
