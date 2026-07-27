(() => {
  const root = document.documentElement;
  const header = document.querySelector('#publicHeader');
  const menuToggle = document.querySelector('.public-menu-toggle');
  const navigation = document.querySelector('#publicNavigation');
  const backToTop = document.querySelector('.public-back-to-top');
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const navigationLinks = [...document.querySelectorAll('.public-navigation a[href*="#"]')];
  const campSearch = document.querySelector('#campSearch');
  const campCity = document.querySelector('#campCity');
  const campDate = document.querySelector('#campDate');
  const campCategory = document.querySelector('#campCategory');
  const campReset = document.querySelector('#campFilterReset');
  const campCards = [...document.querySelectorAll('#campGrid .public-camp-card')];
  const campEmpty = document.querySelector('#campEmpty');
  const backgroundLayers = [...document.querySelectorAll('.public-background-layer')];
  const scriptUrl = document.currentScript?.src || location.href;
  const imageUrl = (name) => new URL(`../images/clinical/${name}`, scriptUrl).href;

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

  if (backgroundLayers.length === 2 && document.querySelector('.public-hero')) {
    const sceneSheet = imageUrl('landing-background-scenes-v2.webp');
    const heroScene = imageUrl('community-medical-camp-hero.webp');
    const sceneDefinitions = [
      { selector: '.public-hero', image: heroScene, position: 'center', size: 'cover' },
      { selector: '#about', image: sceneSheet, position: '0% 0%', size: '300% 300%' },
      { selector: '#why-us', image: sceneSheet, position: '0% 0%', size: '300% 300%' },
      { selector: '#upcoming-camps', image: sceneSheet, position: '50% 0%', size: '300% 300%' },
      { selector: '#services', image: sceneSheet, position: '0% 0%', size: '300% 300%' },
      { selector: '.public-process-section', image: sceneSheet, position: '100% 0%', size: '300% 300%' },
      { selector: '.public-stat-band', image: sceneSheet, position: '50% 50%', size: '300% 300%' },
      { selector: '#awareness', image: sceneSheet, position: '0% 50%', size: '300% 300%' },
      { selector: '#registration', image: sceneSheet, position: '100% 100%', size: '300% 300%' },
      { selector: '.public-testimonial-section', image: sceneSheet, position: '100% 50%', size: '300% 300%' },
      { selector: '.public-emergency-band', image: sceneSheet, position: '0% 100%', size: '300% 300%' },
      { selector: '#contact', image: sceneSheet, position: '50% 100%', size: '300% 300%' },
    ].map((scene) => ({ ...scene, element: document.querySelector(scene.selector) })).filter((scene) => scene.element);
    const loadedScenes = new Map();
    const visibleScenes = new Map();
    let activeLayerIndex = 0;
    let activeScene = sceneDefinitions[0];
    let requestedScene = sceneDefinitions[0];
    let sceneRequest = 0;

    const loadBackground = (url) => {
      if (loadedScenes.has(url)) return loadedScenes.get(url);
      const request = new Promise((resolve) => {
        const image = new Image();
        image.decoding = 'async';
        image.onload = () => resolve(url);
        image.onerror = () => resolve('');
        image.src = url;
      });
      loadedScenes.set(url, request);
      return request;
    };

    const applyLayerScene = (layer, scene) => {
      layer.style.backgroundImage = `url("${scene.image}")`;
      layer.style.backgroundPosition = scene.position;
      layer.style.backgroundSize = scene.size;
    };

    const transitionToScene = async (scene, immediate = false) => {
      if (!scene || (!immediate && requestedScene === scene)) return;
      requestedScene = scene;
      const requestId = ++sceneRequest;
      const loadedUrl = await loadBackground(scene.image);
      if (!loadedUrl || requestId !== sceneRequest) return;
      const nextIndex = immediate ? activeLayerIndex : 1 - activeLayerIndex;
      const nextLayer = backgroundLayers[nextIndex];
      const previousLayer = backgroundLayers[activeLayerIndex];
      applyLayerScene(nextLayer, scene);
      if (immediate) {
        nextLayer.classList.add('is-active');
        previousLayer === nextLayer || previousLayer.classList.remove('is-active');
      } else {
        nextLayer.classList.remove('is-active');
        requestAnimationFrame(() => {
          nextLayer.classList.add('is-active');
          previousLayer.classList.remove('is-active');
        });
        activeLayerIndex = nextIndex;
      }
      activeScene = scene;
    };

    applyLayerScene(backgroundLayers[0], sceneDefinitions[0]);
    loadBackground(heroScene);

    if ('IntersectionObserver' in window) {
      const sceneObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => visibleScenes.set(entry.target, entry.isIntersecting ? entry.intersectionRatio : 0));
        const nextScene = sceneDefinitions
          .filter((scene) => (visibleScenes.get(scene.element) || 0) > 0)
          .sort((a, b) => (visibleScenes.get(b.element) || 0) - (visibleScenes.get(a.element) || 0))[0];
        if (nextScene) transitionToScene(nextScene);
      }, { rootMargin: '-18% 0px -42% 0px', threshold: [0.05, 0.18, 0.35, 0.6] });
      sceneDefinitions.forEach((scene) => sceneObserver.observe(scene.element));
    }

  }

  const filterCamps = () => {
    const query = campSearch?.value.trim().toLowerCase() || '';
    const city = campCity?.value || '';
    const date = campDate?.value || '';
    const category = campCategory?.value || '';
    let matches = 0;

    campCards.forEach((card) => {
      const visible = (!query || card.dataset.search?.includes(query))
        && (!city || card.dataset.city === city)
        && (!date || card.dataset.date === date)
        && (!category || card.dataset.category === category);
      card.hidden = !visible;
      if (visible) matches += 1;
    });
    if (campEmpty) campEmpty.hidden = matches !== 0;
  };

  [campSearch, campCity, campDate, campCategory].forEach((control) => {
    control?.addEventListener(control === campSearch ? 'input' : 'change', filterCamps);
  });
  campReset?.addEventListener('click', () => {
    [campSearch, campCity, campDate, campCategory].forEach((control) => {
      if (control) control.value = '';
    });
    filterCamps();
    campSearch?.focus();
  });

  const trackedSections = navigationLinks
    .map((link) => {
      const target = link.hash ? document.querySelector(link.hash) : null;
      return target ? { link, target } : null;
    })
    .filter(Boolean);

  if ('IntersectionObserver' in window && trackedSections.length) {
    const sectionObserver = new IntersectionObserver((entries) => {
      const visible = entries
        .filter((entry) => entry.isIntersecting)
        .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
      if (!visible) return;
      navigationLinks.forEach((link) => link.classList.remove('is-active'));
      trackedSections.find(({ target }) => target === visible.target)?.link.classList.add('is-active');
    }, { rootMargin: '-28% 0px -58% 0px', threshold: [0.05, 0.25, 0.5] });
    trackedSections.forEach(({ target }) => sectionObserver.observe(target));
  }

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

  const counters = [...document.querySelectorAll('[data-public-count]')];
  const animateCounter = (counter) => {
    if (counter.dataset.counted === 'true') return;
    counter.dataset.counted = 'true';
    const target = Number(counter.dataset.publicCount || 0);
    if (reducedMotion) {
      counter.textContent = target.toLocaleString();
      return;
    }
    const started = performance.now();
    const duration = 1300;
    const tick = (now) => {
      const progress = Math.min((now - started) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      counter.textContent = Math.round(target * eased).toLocaleString();
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  if ('IntersectionObserver' in window) {
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      });
    }, { threshold: 0.45 });
    counters.forEach((counter) => counterObserver.observe(counter));
  } else {
    counters.forEach(animateCounter);
  }

  const heroVisual = document.querySelector('.public-hero-visual');
  if (heroVisual && !reducedMotion && matchMedia('(pointer: fine)').matches) {
    heroVisual.addEventListener('pointermove', (event) => {
      const bounds = heroVisual.getBoundingClientRect();
      const x = (event.clientX - bounds.left) / bounds.width - 0.5;
      const y = (event.clientY - bounds.top) / bounds.height - 0.5;
      heroVisual.style.setProperty('--public-pointer-x', `${x * 12}px`);
      heroVisual.style.setProperty('--public-pointer-y', `${y * 9}px`);
    });
    heroVisual.addEventListener('pointerleave', () => {
      heroVisual.style.removeProperty('--public-pointer-x');
      heroVisual.style.removeProperty('--public-pointer-y');
    });
  }

  document.querySelector('#publicContactForm')?.addEventListener('submit', (event) => {
    event.preventDefault();
    const form = event.currentTarget;
    const status = form.querySelector('.public-form-status');
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    if (status) status.textContent = 'Thank you. Your enquiry is ready for the SwasthyaSetu care team.';
    form.reset();
  });

  document.querySelector('.public-newsletter')?.addEventListener('submit', (event) => {
    event.preventDefault();
    const input = event.currentTarget.querySelector('input[type="email"]');
    if (!input?.value || !input.checkValidity()) {
      input?.reportValidity();
      return;
    }
    input.value = '';
    input.placeholder = 'Thank you for subscribing';
  });
})();
