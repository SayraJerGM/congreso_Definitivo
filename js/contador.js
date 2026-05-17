/**
 * contador.js  — JS libre
 * Anima contadores numéricos cuando entran al viewport.
 * Uso: <span class="contador" data-target="500">0</span>
 */
(function() {
  function animarContador(el) {
    var destino  = parseInt(el.getAttribute('data-target'), 10);
    var duracion = 1800; // ms
    var inicio   = Date.now();
    var inicio_val = 0;

    function tick() {
      var t        = Math.min((Date.now() - inicio) / duracion, 1);
      var eased    = 1 - Math.pow(1 - t, 3); // ease-out cubic
      var actual   = Math.round(inicio_val + eased * (destino - inicio_val));
      el.textContent = actual.toLocaleString('es-MX');
      if (t < 1) requestAnimationFrame(tick);
      else el.textContent = destino.toLocaleString('es-MX');
    }
    requestAnimationFrame(tick);
  }

  document.addEventListener('DOMContentLoaded', function() {
    var contadores = document.querySelectorAll('.contador');
    if (!contadores.length) return;

    if ('IntersectionObserver' in window) {
      var obs = new IntersectionObserver(function(entries, observer) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            animarContador(entry.target);
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.4 });
      contadores.forEach(function(c) { obs.observe(c); });
    } else {
      contadores.forEach(animarContador);
    }
  });
})();
