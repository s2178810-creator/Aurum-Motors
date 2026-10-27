// Aurum Motors — small, dependency-free interactions
const menuToggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');
if (menuToggle && nav) {
  menuToggle.addEventListener('click', () => {
    const open = nav.classList.toggle('nav-open');
    menuToggle.setAttribute('aria-expanded', String(open));
    document.body.classList.toggle('menu-is-open', open);
  });
  nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    nav.classList.remove('nav-open');
    menuToggle.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('menu-is-open');
  }));
}

// Inventory search + make filter
const searchInput = document.querySelector('#car-search');
const brandFilter = document.querySelector('#brand-filter');
const inventoryGrid = document.querySelector('#inventory-grid');
if (searchInput && brandFilter && inventoryGrid) {
  const cards = [...inventoryGrid.querySelectorAll('.car-card')];
  const count = document.querySelector('#result-count');
  const empty = document.querySelector('#empty-state');
  const updateInventory = () => {
    const query = searchInput.value.trim().toLowerCase();
    const brand = brandFilter.value;
    let visible = 0;
    cards.forEach(card => {
      const matchesText = card.dataset.search.includes(query);
      const matchesBrand = brand === 'all' || card.dataset.brand === brand;
      const show = matchesText && matchesBrand;
      card.hidden = !show;
      if (show) visible++;
    });
    count.textContent = visible;
    empty.hidden = visible !== 0;
    inventoryGrid.hidden = visible === 0;
  };
  searchInput.addEventListener('input', updateInventory);
  brandFilter.addEventListener('change', updateInventory);
  document.querySelector('#reset-filters')?.addEventListener('click', () => {
    searchInput.value = '';
    brandFilter.value = 'all';
    updateInventory();
  });
}

// The contact form submits to submit-contact.php for server-side validation and database storage.


// AURUM signature experience: preloader, scroll progress, reveal choreography and tactile card motion.
(() => {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.documentElement.classList.add('js-ready');

  // Elegant loading curtain: never delays interaction for more than a short beat.
  const loader = document.createElement('div');
  loader.className = 'aurum-loader';
  loader.setAttribute('aria-hidden', 'true');
  loader.innerHTML = '<div class="loader-mark">A</div><div class="loader-wordmark">AURUM <span>MOTORS</span></div><div class="loader-track"><i></i></div><div class="loader-caption">THE ART OF THE DRIVE</div>';
  document.body.prepend(loader);
  const dismissLoader = () => {
    if (loader.classList.contains('is-gone')) return;
    loader.classList.add('is-gone');
    document.body.classList.add('page-is-ready');
    window.setTimeout(() => loader.remove(), reduceMotion ? 50 : 900);
  };
  window.addEventListener('load', () => window.setTimeout(dismissLoader, reduceMotion ? 0 : 520), { once: true });
  window.setTimeout(dismissLoader, 1800);

  const progress = document.createElement('div');
  progress.className = 'scroll-progress';
  progress.innerHTML = '<span></span>';
  document.body.appendChild(progress);
  const updateProgress = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    progress.firstElementChild.style.transform = `scaleX(${max > 0 ? window.scrollY / max : 0})`;
  };
  window.addEventListener('scroll', updateProgress, { passive: true });
  updateProgress();

  // Reveal content as it enters the viewport, without hiding content if JS is disabled.
  const revealSelectors = '.section-heading, .car-card, .editorial-photo, .editorial-copy, .experience-intro, .service-row, .closing-inner, .story-intro > *, .values-grid article, .contact-detail, .contact-form, .inventory-toolbar, .page-hero .container';
  const revealNodes = [...document.querySelectorAll(revealSelectors)];
  if (!reduceMotion && 'IntersectionObserver' in window) {
    revealNodes.forEach((node, index) => {
      node.classList.add('reveal-pending');
      if (node.matches('.car-card, .service-row, .values-grid article')) {
        node.style.setProperty('--reveal-delay', `${(index % 3) * 90}ms`);
      }
    });
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -36px 0px' });
    revealNodes.forEach(node => observer.observe(node));
  }

  // Slow cinematic parallax on the hero image (desktop pointers only).
  const hero = document.querySelector('.hero');
  const heroImage = document.querySelector('.hero-image');
  if (hero && heroImage && !reduceMotion && window.matchMedia('(pointer:fine)').matches) {
    hero.addEventListener('pointermove', event => {
      const rect = hero.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width - .5;
      const y = (event.clientY - rect.top) / rect.height - .5;
      heroImage.style.transform = `scale(1.07) translate(${x * -12}px, ${y * -8}px)`;
    });
    hero.addEventListener('pointerleave', () => { heroImage.style.transform = ''; });
  }

  // Subtle 3D response on vehicle photography, disabled on touch screens.
  if (!reduceMotion && window.matchMedia('(pointer:fine)').matches) {
    document.querySelectorAll('.car-card').forEach(card => {
      card.addEventListener('pointermove', event => {
        const rect = card.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width - .5;
        const y = (event.clientY - rect.top) / rect.height - .5;
        card.style.setProperty('--tilt-x', `${y * -2.4}deg`);
        card.style.setProperty('--tilt-y', `${x * 2.4}deg`);
        card.classList.add('is-tilting');
      });
      card.addEventListener('pointerleave', () => card.classList.remove('is-tilting'));
    });
  }

  // Animated number count-up for the signature metrics.
  const metrics = [...document.querySelectorAll('.stats-grid strong')];
  if (!reduceMotion && metrics.length && 'IntersectionObserver' in window) {
    const counterObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting || entry.target.dataset.counted) return;
        const el = entry.target;
        const original = el.textContent.trim();
        const match = original.match(/^(\d+)(.*)$/);
        if (!match) return;
        el.dataset.counted = 'true';
        const target = Number(match[1]);
        const suffix = match[2];
        const start = performance.now();
        const duration = 1050;
        const tick = now => {
          const t = Math.min(1, (now - start) / duration);
          const eased = 1 - Math.pow(1 - t, 4);
          el.innerHTML = `${Math.round(target * eased)}<span>${suffix.replace(/[+%]/g, '')}</span>`;
          if (t < 1) requestAnimationFrame(tick);
          else el.innerHTML = `${target}<span>${suffix}</span>`;
        };
        requestAnimationFrame(tick);
        counterObserver.unobserve(el);
      });
    }, { threshold: .7 });
    metrics.forEach(metric => counterObserver.observe(metric));
  }
})();


// Desktop-only ambient gold aura and magnetic CTA micro-interactions.
(() => {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion || !window.matchMedia('(pointer:fine)').matches) return;
  const aura = document.createElement('div');
  aura.className = 'aurum-aura';
  aura.setAttribute('aria-hidden', 'true');
  document.body.appendChild(aura);
  let raf = 0;
  window.addEventListener('pointermove', event => {
    if (raf) cancelAnimationFrame(raf);
    raf = requestAnimationFrame(() => {
      aura.style.left = `${event.clientX}px`;
      aura.style.top = `${event.clientY}px`;
    });
  }, { passive: true });
  document.querySelectorAll('.hero-actions .btn, .header-cta').forEach(button => {
    button.addEventListener('pointermove', event => {
      const rect = button.getBoundingClientRect();
      const x = event.clientX - rect.left - rect.width / 2;
      const y = event.clientY - rect.top - rect.height / 2;
      button.style.transform = `translate(${x * .035}px, ${y * .07 - 1}px)`;
    });
    button.addEventListener('pointerleave', () => { button.style.transform = ''; });
  });
})();


// Atelier interaction layer: cursor halo, scroll-reactive header and magnetic controls.
(() => {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(pointer:fine)').matches;
  const header = document.querySelector('.site-header');
  const onScroll = () => { if (header) header.classList.toggle('scrolled', window.scrollY > 24); };
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  if (reduceMotion || !finePointer) return;

  const cursor = document.createElement('div');
  cursor.className = 'aurum-cursor'; cursor.setAttribute('aria-hidden', 'true'); document.body.appendChild(cursor);
  let cursorFrame = 0;
  window.addEventListener('pointermove', e => {
    if (cursorFrame) cancelAnimationFrame(cursorFrame);
    cursorFrame = requestAnimationFrame(() => { cursor.style.left = `${e.clientX}px`; cursor.style.top = `${e.clientY}px`; cursor.classList.add('is-visible'); });
  }, { passive: true });
  document.addEventListener('pointerover', e => { if (e.target.closest('a,button,input,select,textarea,.car-card')) cursor.classList.add('is-active'); });
  document.addEventListener('pointerout', e => { if (e.target.closest('a,button,input,select,textarea,.car-card')) cursor.classList.remove('is-active'); });
  document.addEventListener('pointerleave', () => cursor.classList.remove('is-visible'));

  // Gentle magnetic response, never applied to form controls or navigation links.
  document.querySelectorAll('.hero-actions .btn, .closing-inner .btn, .header-cta').forEach(el => {
    el.addEventListener('pointermove', e => {
      const r = el.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - .5;
      const y = (e.clientY - r.top) / r.height - .5;
      el.style.transform = `translate(${x * 7}px, ${y * 5}px)`;
    });
    el.addEventListener('pointerleave', () => { el.style.transform = ''; });
  });

  // Scroll-linked image depth: subtle enough to keep the page comfortable to read.
  const depthImages = [...document.querySelectorAll('.editorial-photo img, .story-image-band img')];
  if ('IntersectionObserver' in window && depthImages.length) {
    const io = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.dataset.depthActive = '1';
      else delete entry.target.dataset.depthActive;
    }), { rootMargin: '120px 0px' });
    depthImages.forEach(img => io.observe(img));
    let depthFrame = 0;
    window.addEventListener('scroll', () => {
      if (depthFrame) return;
      depthFrame = requestAnimationFrame(() => {
        depthImages.forEach(img => { if (img.dataset.depthActive) { const r = img.getBoundingClientRect(); img.style.translate = `0 ${Math.max(-12, Math.min(12, (r.top + r.height / 2 - innerHeight / 2) * -.018))}px`; } });
        depthFrame = 0;
      });
    }, { passive: true });
  }
})();


// AURUM scene director: the hero becomes a tactile, user-controlled campaign rather than a static banner.
(() => {
  const hero = document.querySelector('.hero');
  const image = document.querySelector('.hero-image');
  const choices = [...document.querySelectorAll('.scene-choice')];
  if (!hero || !image || !choices.length) return;
  const scenes = {
    noir: { image: 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=2400&q=95', position: '58% 57%', label: 'THE ART OF THE DRIVE' },
    velocity: { image: 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=2400&q=95', position: 'center 58%', label: 'BUILT TO BE FELT' },
    afterglow: { image: 'https://images.unsplash.com/photo-1503735879917-1d5c2f6b3b3b?auto=format&fit=crop&w=2400&q=95', position: 'center 54%', label: 'ARRIVE DIFFERENTLY' }
  };
  choices.forEach((choice, index) => {
    choice.addEventListener('click', () => {
      const scene = scenes[choice.dataset.scene];
      if (!scene) return;
      choices.forEach(item => { const active = item === choice; item.classList.toggle('is-active', active); item.setAttribute('aria-pressed', String(active)); });
      hero.classList.add('scene-changing');
      image.style.setProperty('--scene-next', `url("${scene.image}")`);
      image.style.backgroundImage = `url("${scene.image}")`;
      image.style.backgroundPosition = scene.position;
      const eyebrow = hero.querySelector('.hero-content .eyebrow');
      if (eyebrow) eyebrow.dataset.sceneLabel = scene.label;
      window.setTimeout(() => hero.classList.remove('scene-changing'), 760);
    });
    choice.style.setProperty('--choice-delay', `${index * 90}ms`);
  });
})();

// Scroll velocity gives the editorial marquee a little extra energy while the visitor moves.
(() => {
  const track = document.querySelector('.motion-marquee-track');
  if (!track || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  let previousY = window.scrollY, previousTime = performance.now(), speed = 0, frame = false;
  window.addEventListener('scroll', () => {
    if (frame) return; frame = true;
    requestAnimationFrame(now => {
      const y = window.scrollY;
      const dt = Math.max(16, now - previousTime);
      speed = Math.min(1, Math.abs(y - previousY) / dt * 2.8);
      track.style.setProperty('--scroll-energy', String(speed));
      track.style.animationDuration = `${34 - speed * 12}s`;
      previousY = y; previousTime = now; frame = false;
    });
  }, { passive: true });
})();
