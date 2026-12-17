// He’s Still Inside — interactions du site promo
(() => {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Nav : fond plein après le hero
  const nav = document.getElementById('nav');
  const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 80);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Menu mobile
  const burger = document.getElementById('burger');
  const menu = document.getElementById('menu');
  const setMenu = (open) => {
    burger.setAttribute('aria-expanded', String(open));
    burger.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    menu.classList.toggle('is-open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  };
  burger.addEventListener('click', () => setMenu(burger.getAttribute('aria-expanded') !== 'true'));
  menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setMenu(false)));

  // Apparition des éléments au scroll
  const reveals = document.querySelectorAll('.reveal');
  if (reduceMotion || !('IntersectionObserver' in window)) {
    reveals.forEach((el) => el.classList.add('is-visible'));
  } else {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach((el, i) => {
      el.style.transitionDelay = `${(i % 4) * 80}ms`;
      io.observe(el);
    });
  }

  // Parallaxe légère sur le hero
  const heroBg = document.querySelector('[data-parallax]');
  if (heroBg && !reduceMotion) {
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        const y = Math.min(window.scrollY, window.innerHeight);
        heroBg.style.transform = `translateY(${y * 0.25}px) scale(${1 + y / 6000})`;
        ticking = false;
      });
    }, { passive: true });
  }

  // Modale : trailer + agrandissement des captures
  const modal = document.getElementById('modal');
  const content = document.getElementById('modal-content');
  const closeBtn = document.getElementById('modal-close');
  let lastFocus = null;

  // Quand le trailer existera : mettre l’ID YouTube ici (ex. 'dQw4w9WgXcQ')
  const TRAILER_YOUTUBE_ID = '';

  const openModal = (html) => {
    lastFocus = document.activeElement;
    content.innerHTML = html;
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    closeBtn.focus();
  };
  const closeModal = () => {
    modal.hidden = true;
    content.innerHTML = '';
    document.body.style.overflow = '';
    if (lastFocus) lastFocus.focus();
  };

  document.querySelectorAll('[data-trailer]').forEach((btn) => btn.addEventListener('click', () => {
    openModal(TRAILER_YOUTUBE_ID
      ? `<div style="aspect-ratio:16/9"><iframe width="100%" height="100%" src="https://www.youtube-nocookie.com/embed/${TRAILER_YOUTUBE_ID}?autoplay=1" title="Trailer He’s Still Inside" frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe></div>`
      : '<div class="modal__placeholder"><div><p class="meta meta--bleu">Trailer officiel n°1</p><p class="display display--md">Bientôt…</p><p class="quote" style="font-size:28px">Ne fais pas de bruit.</p></div></div>');
  }));

  document.querySelectorAll('[data-lightbox]').forEach((btn) => btn.addEventListener('click', () => {
    openModal(`<img src="${btn.dataset.lightbox}" alt="${btn.getAttribute('aria-label').replace('Agrandir la ', '')}">`);
  }));

  closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.hidden) closeModal();
    if (e.key === 'Escape' && menu.classList.contains('is-open')) setMenu(false);
  });
})();
