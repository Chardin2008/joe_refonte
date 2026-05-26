document.addEventListener('DOMContentLoaded', () => {
  const loader = document.querySelector('[data-loader]');
  const header = document.querySelector('[data-site-header]');
  const toggle = document.querySelector('[data-nav-toggle]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (loader) {
    window.setTimeout(() => loader.classList.add('is-hidden'), reducedMotion ? 0 : 2300);
  }

  if (header && toggle) {
    const close = () => {
      header.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('menu-open');
    };

    toggle.addEventListener('click', () => {
      const open = header.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      document.body.classList.toggle('menu-open', open);
    });

    header.querySelectorAll('a').forEach((link) => link.addEventListener('click', close));
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') close();
    });
  }

  document.querySelectorAll('.reveal').forEach((element) => {
    if (!('IntersectionObserver' in window) || reducedMotion) {
      element.classList.add('is-visible');
      return;
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    observer.observe(element);
  });

  document.querySelectorAll('[data-diagnostic]').forEach((panel) => {
    const form = panel.querySelector('.diagnostic-controls');
    const opportunity = panel.querySelector('[data-opportunity]');
    const recommendation = panel.querySelector('[data-recommendation]');
    const meter = panel.querySelector('[data-meter-fill]');
    const rankSignal = panel.querySelector('[data-signal-rank]');
    const citySignal = panel.querySelector('[data-signal-city]');
    const goalSignal = panel.querySelector('[data-signal-goal]');

    if (!form || !opportunity || !recommendation) return;

    const goalLabels = {
      calls: 'Appels',
      site: 'Site référencé',
      cities: 'Multi-villes',
    };

    const rankLabels = {
      4: 'Position actuelle faible',
      3: 'Présence à renforcer',
      2: 'Visibilité à convertir',
      1: 'Top 3 à défendre',
    };

    const update = () => {
      const data = new FormData(form);
      const rank = Number(data.get('rank') || 4);
      const goal = String(data.get('goal') || 'calls');
      const city = String(data.get('city') || 'Votre ville').trim() || 'Votre ville';

      let score = 88;
      let title = 'Potentiel de visibilité élevé';
      let text = 'Un bilan Plombier Visible est recommandé pour identifier les villes, pages et freins qui limitent vos appels.';

      if (rank === 3) {
        score = 66;
        title = 'Potentiel de visibilité moyen';
        text = 'Votre site existe dans le paysage Google, mais il faut prioriser les requêtes locales à fort potentiel et les pages à renforcer.';
      }

      if (rank <= 2) {
        score = rank === 2 ? 48 : 34;
        title = rank === 2 ? 'Potentiel à convertir' : 'Visibilité à défendre';
        text = rank === 2
          ? 'Votre visibilité commence à travailler. Le sujet devient la conversion, les appels et les villes secondaires.'
          : 'Votre présence est déjà forte. L’audit sert à protéger les positions, élargir les villes et mieux mesurer les demandes.';
      }

      if (goal === 'site') {
        text = 'Créer un site pensé dès le départ pour le référencement local peut éviter de payer plus tard une refonte corrective.';
      }

      if (goal === 'cities') {
        text = 'Le vrai enjeu devient la carte des villes : lesquelles cibler, dans quel ordre, et avec quelles pages locales.';
      }

      opportunity.textContent = title;
      recommendation.textContent = text;

      if (meter) meter.style.width = `${score}%`;
      if (rankSignal) rankSignal.textContent = rankLabels[rank] || rankLabels[4];
      if (citySignal) citySignal.textContent = city;
      if (goalSignal) goalSignal.textContent = goalLabels[goal] || goalLabels.calls;
    };

    form.addEventListener('change', update);
    form.addEventListener('input', update);
    update();
  });

  document.querySelectorAll('[data-fallback-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const note = form.querySelector('[data-form-note]');
      if (note) {
        note.textContent = 'Formulaire prêt. Il reste à connecter l’email de réception ou le plugin choisi.';
      }
    });
  });

  const captureButtons = document.querySelectorAll('[data-lightbox-src]');
  if (captureButtons.length) {
    const lightbox = document.createElement('div');
    lightbox.className = 'capture-lightbox';
    lightbox.hidden = true;
    lightbox.innerHTML = `
      <div class="capture-lightbox-inner" role="dialog" aria-modal="true" aria-label="Capture en grand">
        <button class="capture-lightbox-close" type="button" aria-label="Fermer la capture">×</button>
        <img alt="">
      </div>
    `;
    document.body.appendChild(lightbox);

    const image = lightbox.querySelector('img');
    const closeButton = lightbox.querySelector('.capture-lightbox-close');

    const close = () => {
      lightbox.hidden = true;
      document.body.classList.remove('lightbox-open');
      if (image) {
        image.removeAttribute('src');
        image.setAttribute('alt', '');
      }
    };

    captureButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const src = button.getAttribute('data-lightbox-src');
        const alt = button.getAttribute('data-lightbox-alt') || 'Capture en grand';
        if (!src || !image) return;

        image.src = src;
        image.alt = alt;
        lightbox.hidden = false;
        document.body.classList.add('lightbox-open');
        if (closeButton) closeButton.focus();
      });
    });

    if (closeButton) {
      closeButton.addEventListener('click', close);
    }

    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox) close();
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !lightbox.hidden) close();
    });
  }
});
