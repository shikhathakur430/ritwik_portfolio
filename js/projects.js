/**
 * RITWIK SACHDEVA PORTFOLIO - MARKETING CASE STUDIES FILTERING & PREVIEW MODAL
 * Replace liveDemoUrl below with your published case-study deck links when ready.
 */
(function () {
  'use strict';

  const PROJECTS_DATA = {
    'velvet-crumb': {
      title: 'Velvet Crumb — Artisan Bakery Launch Strategy',
      category: 'Launch Campaigns',
      image: 'assets/images/project-landing.jpg',
      summary: 'A warm seasonal product launch strategy for an artisan bakery brand, aligning neighborhood storytelling, pre-order messaging, and digital touchpoints.',
      role: 'Launch Strategy & Messaging Architecture (Editable Case Study Concept)',
      deliverables: [
        'Offer positioning and seasonal menu launch narrative',
        'Pre-order landing flow and clear customer call-to-action',
        'Local search and social content pillar roadmap'
      ],
      tech: ['Launch Strategy', 'Messaging', 'Customer Funnel', 'Brand Voice'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'atelier-monolith': {
      title: 'Atelier Monolith — Architecture Brand Positioning',
      category: 'Brand Strategy',
      image: 'assets/images/project-business.jpg',
      summary: 'A refined brand positioning framework for an architectural practice, organizing service tiers, client trust signals, and consultation discovery flow.',
      role: 'Brand Positioning & Content Structure (Editable Case Study Concept)',
      deliverables: [
        'Editorial brand narrative and target-client persona mapping',
        'Service architecture and high-trust consultation pathway',
        'Consistent visual tone across digital touchpoints'
      ],
      tech: ['Brand Positioning', 'B2B Advisory', 'Content Architecture', 'SEO Brief'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'bloom-botanicals': {
      title: 'Bloom Botanicals — Skincare Brand Growth',
      category: 'E-commerce Growth',
      image: 'assets/images/project-ecommerce.jpg',
      summary: 'An e-commerce merchandising and digital marketing blueprint highlighting product discovery, collection storytelling, and retention-ready customer journeys.',
      role: 'E-commerce Marketing & Customer Journey (Editable Case Study Concept)',
      deliverables: [
        'Category storytelling and product-tier value framing',
        'Merchandising flow and browse-to-cart friction audit',
        'Email lifecycle and seasonal campaign calendar'
      ],
      tech: ['E-commerce Growth', 'Retention', 'Merchandising', 'Paid Social'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'prism-atelier': {
      title: 'Prism Creative — Studio Identity & Campaign Direction',
      category: 'Creative Strategy',
      image: 'assets/images/project-creative.jpg',
      summary: 'A distinctive creative direction and brand voice playbook designed to help a modern studio stand out with clear differentiation and audience clarity.',
      role: 'Creative Marketing Direction (Editable Case Study Concept)',
      deliverables: [
        'Brand voice guidelines and key differentiator messaging',
        'Interactive showcase storytelling and content pillars',
        'Cross-channel campaign visual and copy direction'
      ],
      tech: ['Creative Direction', 'Brand Identity', 'Content Pillars', 'Positioning'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'aura-launch': {
      title: 'Aura Desk — Product Go-To-Market Plan',
      category: 'Launch Campaigns',
      image: 'assets/images/service-landing.jpg',
      summary: 'A focused go-to-market strategy crafted to clarify product benefits, build early waitlist interest, and guide prospects smoothly toward inquiry.',
      role: 'Go-To-Market Planning (Editable Case Study Concept)',
      deliverables: [
        'Above-the-fold value proposition and benefit hierarchy',
        'Waitlist capture strategy and launch sequence messaging',
        'Campaign landing page conversion audit'
      ],
      tech: ['Go-To-Market', 'Value Framing', 'Waitlist Funnel', 'Copy Direction'],
      liveDemoUrl: '',
      githubUrl: ''
    },
    'katha-digital': {
      title: 'Katha Advisory — Consultancy Growth Framework',
      category: 'Brand Strategy',
      image: 'assets/images/service-responsive.jpg',
      summary: 'A multi-touchpoint marketing strategy tailored for an advisory practice, focused on thought leadership, clear service clarity, and effortless prospect communication.',
      role: 'Advisory Positioning & Content Plan (Editable Case Study Concept)',
      deliverables: [
        'Executive messaging matrix and service tier differentiation',
        'Multi-channel content visibility across desktop and mobile journeys',
        'Clear consultation onboarding and follow-up touchpoints'
      ],
      tech: ['Consultancy Brand', 'Thought Leadership', 'Audience Mapping', 'Journey Audit'],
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
        demoBtn.textContent = 'View Full Case Study';
      } else {
        demoBtn.href = 'contact.html?service=Brand%20Strategy';
        demoBtn.removeAttribute('target');
        demoBtn.textContent = 'Request Similar Strategy';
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
          'Editable Case Study Slot: Update visuals, strategy notes, and live presentation links directly inside js/projects.js.';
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
