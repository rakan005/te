// Minimal navigation JavaScript; no JS framework is used.
document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.querySelector('.nav-toggle');
  var menu = document.querySelector('.nav-links');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      menu.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', menu.classList.contains('is-open') ? 'true' : 'false');
    });
  }
  var nav = document.getElementById('siteNav');
  function updateNav() {
    if (nav && window.scrollY > 25) { nav.classList.add('scrolled'); }
    else if (nav && document.body.classList.contains('is-home')) { nav.classList.remove('scrolled'); }
  }
  window.addEventListener('scroll', updateNav);
  updateNav();
});
