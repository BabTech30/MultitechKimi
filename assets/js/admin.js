/* Multitech34 — tableau de bord : info-bulles des graphiques et confirmations. */
(function () {
  'use strict';
  var tip = document.getElementById('tip');
  if (tip) {
    document.addEventListener('mousemove', function (ev) {
      var hit = ev.target.closest && ev.target.closest('[data-tip]');
      if (!hit) { tip.hidden = true; return; }
      tip.textContent = hit.getAttribute('data-tip');
      tip.style.left = ev.clientX + 'px';
      tip.style.top = ev.clientY + 'px';
      tip.hidden = false;
    });
  }
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      if (!window.confirm(form.getAttribute('data-confirm'))) { ev.preventDefault(); }
    });
  });
})();
