// Reveal on scroll: use IntersectionObserver to add .visible to .reveal elements
// Respect users who prefer reduced motion
(function () {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) return; // désactiver les animations pour les utilisateurs concernés

  const revealClass = 'reveal';
  const visibleClass = 'visible';
  const itemClass = 'reveal-item';

  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;

      const root = entry.target;
      // Animer la section principale
      root.classList.add(visibleClass);

      // Si la section contient des enfants avec la classe .reveal-item, les animer en cascade
      const children = root.querySelectorAll('.' + itemClass);
      if (children.length) {
        children.forEach((child, idx) => {
          // délai progressif en ms
          const delay = Math.min(160 * idx, 720);
          setTimeout(() => child.classList.add(visibleClass), delay);
        });
      }

      // On n'a plus besoin d'observer cet élément
      io.unobserve(root);
    });
  }, { threshold: 0.12 });

  document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('.' + revealClass);
    // marquer automatiquement certains enfants comme reveal-item pour le stagger
    const childSelector = 'h1,h2,h3,p,img,ul,ol,blockquote,a,button,div';
    items.forEach((el) => {
      const children = el.querySelectorAll(childSelector);
      children.forEach((c) => c.classList.add('reveal-item'));
      io.observe(el);
    });
  });
})();
