document.addEventListener('DOMContentLoaded', function () {
  const qtyInputs = document.querySelectorAll('.quantity input.qty');
  qtyInputs.forEach(function(input) { input.setAttribute('min', '1'); });
  const toggle = document.querySelector('.mobile-menu-toggle');
  if (toggle) {
    toggle.addEventListener('click', function() {
      const open = document.body.classList.toggle('menu-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      const icon = toggle.querySelector('i');
      if (icon) { icon.className = open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars'; }
    });
  }
  window.addEventListener('resize', function() {
    if (window.innerWidth > 992) {
      document.body.classList.remove('menu-open');
      if (toggle) {
        toggle.setAttribute('aria-expanded', 'false');
        const icon = toggle.querySelector('i');
        if (icon) { icon.className = 'fa-solid fa-bars'; }
      }
    }
  });
});
