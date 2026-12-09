(() => {
  const root = document.documentElement;
  const saved = localStorage.getItem('za-theme');
  if (saved === 'dark') root.classList.add('dark-theme');

  const toggle = document.querySelector('[data-theme-toggle]');
  if (toggle) {
    const syncLabel = () => {
      const dark = root.classList.contains('dark-theme');
      toggle.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
      toggle.setAttribute('title', dark ? 'Switch to light mode' : 'Switch to dark mode');
    };
    syncLabel();
    toggle.addEventListener('click', () => {
      root.classList.toggle('dark-theme');
      localStorage.setItem('za-theme', root.classList.contains('dark-theme') ? 'dark' : 'light');
      syncLabel();
    });
  }

  const menuToggle = document.querySelector('.menu-toggle');
  const mainNav = document.querySelector('.main-nav');
  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', () => {
      const open = mainNav.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
    const revealItems = document.querySelectorAll(
      'main > section, .cta-section, .screenshot-card, .feature-card, .solution-row, .price-card, .contact-form, .values-grid article'
    );
    const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          currentObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

    revealItems.forEach(item => {
      item.classList.add('animate-on-scroll');
      observer.observe(item);
    });
    root.classList.add('has-scroll-animations');
  }
})();
