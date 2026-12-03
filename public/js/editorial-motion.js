(() => {
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const items = document.querySelectorAll('[data-reveal]');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('editorial-visible');
      observer.unobserve(entry.target);
    });
  }, {threshold: 0.08});
  items.forEach(item => {
    if (item.getBoundingClientRect().top > window.innerHeight) {
      item.classList.add('editorial-pending');
      observer.observe(item);
    }
  });
})();