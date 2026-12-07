/**
 * RITWIK SACHDEVA PORTFOLIO - PROJECTS FILTERING & INTERACTIVE PREVIEW MODAL
 * Replace liveDemoUrl and githubUrl below with your live project links when ready.
 */
(function () {
  'use strict';

  const PROJECTS_DATA = {
    'velvet-crumb': {
      title: 'Velvet Crumb — Artisan Bakery Landing Page',
      category: 'Landing Pages',
      image: 'assets/images/project-landing.jpg',
      summary: 'A warm, high-converting product launch landing page crafted for an artisan bakery brand with editorial typography, seasonal menu highlights, and quick pre-order CTAs.',
      role: 'Design & Frontend Development (Editable Project Concept)',
      deliverables: [
        'Responsive hero showcase with clear call-to-action',
        'Interactive seasonal menu tabs and mobile-first layout',
        'Fast-loading semantic HTML5 and clean CSS3 transitions'
      ],
      tech: ['HTML5', 'CSS3', 'JavaScript', 'Responsive UI'],
      liveDemoUrl: '', // Add your live URL here when deployed
      githubUrl: ''    // Add your GitHub repository URL here
    },
    'atelier-monolith': {
      title: 'Atelier Monolith — Architecture Studio Website',
      category: 'Business Websites',
      image: 'assets/images/project-business.jpg',
      summary: 'A multi-section business website built for a modern interior and architectural practice, pairing calm editorial spacing with clear project storytelling.',
      role: 'UI Structure & Frontend Build (Editable Project Concept)',
      deliverables: [
        'Asymmetrical editorial grid for studio portfolio',
        'Service breakdown and consultation inquiry flow',
        'Accessible navigation across desktop, tablet, and mobile'
      ],
      tech: ['HTML5', 'CSS Grid', 'Vanilla JS', 'SEO Meta'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'bloom-botanicals': {
      title: 'Bloom Botanicals — Boutique Skincare Storefront',
      category: 'E-commerce',
      image: 'assets/images/project-ecommerce.jpg',
      summary: 'An inviting e-commerce storefront interface featuring clean product cards, category browsing, variant selection states, and a warm pastel visual palette.',
      role: 'Frontend Storefront UI (Editable Project Concept)',
      deliverables: [
        'Clean product grid with hover preview and category tags',
        'Interactive filterable product showcase',
        'Mobile-friendly product card and cart drawer UI'
      ],
      tech: ['HTML5', 'CSS3', 'JavaScript', 'E-commerce UI'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'prism-atelier': {
      title: 'Prism Creative — Digital Studio Showcase',
      category: 'Creative Websites',
      image: 'assets/images/project-creative.jpg',
      summary: 'A vibrant, personality-driven creative studio website combining playful rounded geometry, smooth scroll reveals, and interactive case preview cards.',
      role: 'Creative Concept & Frontend Code (Editable Project Concept)',
      deliverables: [
        'Custom marquee and interactive motion accents',
        'Modular component styling without heavy frameworks',
        'Cross-browser responsive performance optimization'
      ],
      tech: ['HTML5', 'CSS3', 'Vanilla JS', 'Motion UI'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'aura-launch': {
      title: 'Aura Desk — Productivity App Launch Page',
      category: 'Landing Pages',
      image: 'assets/images/service-landing.jpg',
      summary: 'A focused single-product launch page designed to turn visitor curiosity into sign-ups with clear feature sections, visual hierarchy, and clean forms.',
      role: 'Landing Page Build (Editable Project Concept)',
      deliverables: [
        'Conversion-oriented section flow and visual contrast',
        'Client-side validated waitlist and inquiry form',
        'Lightweight CSS-only hover and reveal polish'
      ],
      tech: ['HTML5', 'CSS3', 'JavaScript', 'Form Validation'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'katha-digital': {
      title: 'Katha Advisory — Consulting Firm Website',
      category: 'Business Websites',
      image: 'assets/images/service-responsive.jpg',
      summary: 'A structured multi-device corporate website tailored for a boutique consultancy, built for clarity, fast loading, and effortless reading on every screen.',
      role: 'Responsive Website Build (Editable Project Concept)',
      deliverables: [
        'Multi-breakpoint responsive layout (desktop, tablet, phone)',
        'Clear service hierarchy and contact touchpoints',
        'Clean semantic markup for strong search indexing'
      ],
      tech: ['HTML5', 'CSS3', 'Responsive Design', 'Git'],
      liveDemoUrl: '',
      githubUrl: ''
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    initCategoryFilters();
    initProjectModal();
  });

  function initCategoryFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn[data-filter]');
    const projectCards = document.querySelectorAll('.project-card[data-category]');
    if (!filterButtons.length || !projectCards.length) return;

    const applyFilter = (category) => {
      const normalized = category.trim().toLowerCase();

      filterButtons.forEach((btn) => {
        const btnCat = btn.getAttribute('data-filter').trim().toLowerCase();
        const isActive = btnCat === normalized;
        btn.classList.toggle('active', isActive);
        btn.setAttribute('aria-pressed', String(isActive));
      });

      projectCards.forEach((card) => {
        const cardCat = card.getAttribute('data-category').trim().toLowerCase();
        const matches = normalized === 'all' || cardCat === normalized;
        card.style.display = matches ? 'flex' : 'none';
      });
    };

    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        applyFilter(btn.getAttribute('data-filter'));
      });
    });

    // Respect ?category= query parameter from header dropdown
    const params = new URLSearchParams(window.location.search);
    const urlCat = params.get('category');
    if (urlCat) {
      const matchingBtn = Array.from(filterButtons).find(
        (b) => b.getAttribute('data-filter').toLowerCase() === urlCat.trim().toLowerCase()
      );
      if (matchingBtn) {
        applyFilter(matchingBtn.getAttribute('data-filter'));
      }
    }
  }

  function initProjectModal() {
    const modal = document.getElementById('project-preview-modal');
    if (!modal) return;

    const closeBtn = modal.querySelector('#project-modal-close');
    const titleEl = modal.querySelector('#modal-project-title');
    const catEl = modal.querySelector('#modal-project-category');
    const imgEl = modal.querySelector('#modal-project-img');
    const summaryEl = modal.querySelector('#modal-project-summary');
    const roleEl = modal.querySelector('#modal-project-role');
    const listEl = modal.querySelector('#modal-project-deliverables');
    const techEl = modal.querySelector('#modal-project-tech');
    const noteEl = modal.querySelector('#modal-project-link-note');
    const demoBtn = modal.querySelector('#modal-live-demo');
    const gitBtn = modal.querySelector('#modal-github-link');

    const openProjectModal = (projectId, triggerType) => {
      const data = PROJECTS_DATA[projectId];
      if (!data) return;

      titleEl.textContent = data.title;
      catEl.textContent = data.category;
      imgEl.src = data.image;
      imgEl.alt = data.title;
      summaryEl.textContent = data.summary;
      roleEl.textContent = data.role;

      listEl.innerHTML = data.deliverables
        .map((item) => `<li>${item}</li>`)
        .join('');

      techEl.innerHTML = data.tech
        .map((tag) => `<span class="tech-tag">${tag}</span>`)
        .join('');

      if (data.liveDemoUrl) {
        demoBtn.href = data.liveDemoUrl;
        demoBtn.target = '_blank';
        demoBtn.rel = 'noopener noreferrer';
        demoBtn.textContent = 'Open Live Demo';
      } else {
        demoBtn.href = 'contact.html?service=Website%20Development';
        demoBtn.removeAttribute('target');
        demoBtn.textContent = 'Request Similar Project';
      }

      if (data.githubUrl) {
        gitBtn.href = data.githubUrl;
        gitBtn.target = '_blank';
        gitBtn.rel = 'noopener noreferrer';
        gitBtn.style.display = 'inline-flex';
      } else {
        gitBtn.style.display = 'none';
      }

      if (!data.liveDemoUrl && !data.githubUrl) {
        noteEl.style.display = 'block';
        noteEl.textContent =
          triggerType === 'github'
            ? 'Editable Placeholder: Add your repository URL inside js/projects.js when you publish this project on GitHub.'
            : triggerType === 'demo'
              ? 'Editable Placeholder: Add your live deployment URL inside js/projects.js to link directly to the live site.'
              : 'Editable Portfolio Concept: Update screenshots, descriptions, and live/GitHub URLs directly in js/projects.js.';
      } else {
        noteEl.style.display = 'none';
      }

      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (closeBtn) closeBtn.focus();
    };

    const closeProjectModal = () => {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-project-open]');
      if (!trigger) return;
      const projectId = trigger.getAttribute('data-project-open');
      const actionType = trigger.getAttribute('data-action-type') || 'preview';

      const data = PROJECTS_DATA[projectId];
      if (data && actionType === 'demo' && data.liveDemoUrl) {
        window.open(data.liveDemoUrl, '_blank', 'noopener,noreferrer');
        return;
      }
      if (data && actionType === 'github' && data.githubUrl) {
        window.open(data.githubUrl, '_blank', 'noopener,noreferrer');
        return;
      }

      e.preventDefault();
      openProjectModal(projectId, actionType);
    });

    if (closeBtn) closeBtn.addEventListener('click', closeProjectModal);
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeProjectModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) {
        closeProjectModal();
      }
    });
  }
})();
