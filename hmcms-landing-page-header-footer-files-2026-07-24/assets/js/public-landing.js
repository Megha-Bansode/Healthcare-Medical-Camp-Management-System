(() => {
  const root = document.documentElement;
  const header = document.querySelector('#publicHeader');
  const menuToggle = document.querySelector('.public-menu-toggle');
  const navigation = document.querySelector('#publicNavigation');
  const backToTop = document.querySelector('.public-back-to-top');
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

  const setMenu = (open) => {
    root.classList.toggle('public-menu-open', open);
    document.body.classList.toggle('public-menu-open', open);
    menuToggle?.setAttribute('aria-expanded', String(open));
    menuToggle?.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    if (menuToggle) {
      menuToggle.innerHTML = `<i class="fa-solid fa-${open ? 'xmark' : 'bars'}" aria-hidden="true"></i>`;
    }
  };

  menuToggle?.addEventListener('click', () => {
    setMenu(!root.classList.contains('public-menu-open'));
  });
  navigation?.addEventListener('click', (event) => {
    if (event.target.closest('a')) setMenu(false);
  });
  addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setMenu(false);
  });
  addEventListener('resize', () => {
    if (innerWidth > 860) setMenu(false);
  }, { passive: true });

  const syncScrollUi = () => {
    header?.classList.toggle('is-scrolled', scrollY > 12);
    backToTop?.classList.toggle('is-visible', scrollY > 560);
  };
  syncScrollUi();
  addEventListener('scroll', syncScrollUi, { passive: true });
  backToTop?.addEventListener('click', () => scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' }));

  const revealItems = [...document.querySelectorAll('.public-reveal')];
  revealItems.forEach((item, index) => item.style.setProperty('--public-delay', `${Math.min(index % 4, 3) * 65}ms`));

  if (reducedMotion || !('IntersectionObserver' in window)) {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  } else {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.09, rootMargin: '0px 0px -6% 0px' });
    revealItems.forEach((item) => observer.observe(item));
  }
})();
