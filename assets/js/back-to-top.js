/* Aeriqora: a dependency-free, motion-aware scroll progress control. */
(function () {
  'use strict';
  var button = document.querySelector('[data-aeriqora-back-to-top]');
  if (!button) return;

  var threshold = Number(window.aeriqoraBackToTop && window.aeriqoraBackToTop.threshold);
  threshold = Number.isFinite(threshold) ? Math.max(0, Math.min(10000, threshold)) : 600;
  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  var scheduled = false;

  function update() {
    var maximum = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
    var ratio = maximum > 0 ? Math.min(1, Math.max(0, window.scrollY / maximum)) : 0;
    button.hidden = maximum === 0 || window.scrollY === 0 || window.scrollY < threshold;
    button.style.setProperty('--aeriqora-back-top-progress', (ratio * 360).toFixed(2) + 'deg');
    scheduled = false;
  }

  function scheduleUpdate() {
    if (!scheduled) {
      scheduled = true;
      window.requestAnimationFrame(update);
    }
  }

  button.addEventListener('click', function (event) {
    window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
    // Do not leave a keyboard user's focus on a control that becomes hidden.
    if (event.detail === 0) {
      var target = document.getElementById('wp--skip-link--target') || document.querySelector('main');
      if (target) {
        if (!target.hasAttribute('tabindex')) target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
      }
    }
  });
  window.addEventListener('scroll', scheduleUpdate, { passive: true });
  window.addEventListener('resize', scheduleUpdate, { passive: true });
  window.addEventListener('load', update, { once: true });
  update();
})();
