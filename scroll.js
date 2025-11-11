// reveal on scroll for .reveal elements
(function () {
  const reveals = document.querySelectorAll('.reveal');

  function checkReveal() {
    reveals.forEach(el => {
      const top = el.getBoundingClientRect().top;
      if (top < window.innerHeight - 60) {
        el.classList.add('active');
      }
    });
  }

  window.addEventListener('scroll', checkReveal, { passive: true });
  window.addEventListener('resize', checkReveal);
  // run once
  document.addEventListener('DOMContentLoaded', checkReveal);
  setTimeout(checkReveal, 200);
})();
