(function () {
  'use strict';
  if (window.npTrack) return;
  window.dataLayer = window.dataLayer || [];
  window.npTrack = function (event) {
    window.dataLayer.push({ event: event });
  };
  document.addEventListener('click', function (e) {
    const link = e.target.closest('a[href]');
    if (!link) return;
    if (link.protocol === 'tel:') window.npTrack('phone_click');
    if (link.protocol === 'mailto:') window.npTrack('email_click');
  }, true);
})();
