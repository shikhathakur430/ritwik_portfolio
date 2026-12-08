/**
 * RITWIK SACHDEVA PORTFOLIO - MAIN SCRIPT
 * Handles preloader, fixed header scroll state, mobile navigation & dropdowns,
 * hero typing animation, scroll reveal animations, counters, and floating dock actions.
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initPreloader();
    initHeaderAndNav();
    initTypingAnimation();
    initScrollReveal();
    initCounters();
    initFloatingDock();
    initCustomCursor();
    initServiceDetailsToggles();
    initFaqAccordion();
  });

  /* 0. Theme Toggle & Persistence (Default: Dark Mode) */
  function initThemeToggle() {
    const STORAGE_KEY = 'ritwik_portfolio_theme';
    const root = document.documentElement;
    const toggleBtn = document.getElementById('theme-toggle-btn');

    const getStoredTheme = () => {
      try {
        const saved = window.localStorage.getItem(STORAGE_KEY);
        return saved === 'light' || saved === 'dark' ? saved : 'dark';
      } catch (err) {
        return 'dark';
      }
    };

    const applyTheme = (theme, animate) => {
      if (animate) {
        root.classList.add('theme-transitioning');
        window.setTimeout(() => root.classList.remove('theme-transitioning'), 360);
      }

      if (theme === 'light') {
        root.setAttribute('data-theme', 'light');
      } else {
        root.setAttribute('data-theme', 'dark');
      }

      if (toggleBtn) {
        const isLight = theme === 'light';
        toggleBtn.setAttribute('aria-pressed', String(isLight));
        toggleBtn.setAttribute('aria-label', isLight ? 'Switch Theme (Current: Light Mode)' : 'Switch Theme (Current: Dark Mode)');
      }

      try {
        window.localStorage.setItem(STORAGE_KEY, theme);
      } catch (err) {
        // Ignore storage restrictions
      }
    };

    // Sync initial attribute and button aria state cleanly
    applyTheme(getStoredTheme(), false);

    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        const current = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
        const next = current === 'light' ? 'dark' : 'light';
        applyTheme(next, true);
      });
    }
  }

  /* 1. Branded Preloader */
  function initPreloader() {
    const preloader = document.getElementById('site-preloader');
    if (!preloader) return;

    const hidePreloader = () => {
      preloader.classList.add('is-hidden');
      window.setTimeout(() => {
        preloader.style.display = 'none';
      }, 480);
    };

    if (document.readyState === 'complete') {
      window.setTimeout(hidePreloader, 260);
    } else {
      window.addEventListener('load', () => window.setTimeout(hidePreloader, 260));
      // Safety fallback so preloader never blocks longer than 1.6s
      window.setTimeout(hidePreloader, 1600);
    }
  }

  /* 2. Header Scroll, Active Link, Desktop & Mobile Dropdowns */
  function initHeaderAndNav() {
    const header = document.getElementById('site-header');
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');

    // Scroll shadow
    if (header) {
      const onScroll = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 18);
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Active page highlight fallback
    const currentFile = window.location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.nav-link[data-page], .mobile-nav-link[data-page]').forEach((link) => {
      const page = link.getAttribute('data-page');
      if (page === currentFile || (currentFile === '' && page === 'index.html')) {
        link.classList.add('active');
        link.setAttribute('aria-current', 'page');
      }
    });

    // Desktop dropdown keyboard/click toggle support
    document.querySelectorAll('.nav-item.has-dropdown').forEach((item) => {
      const trigger = item.querySelector('.nav-link');
      const dropdown = item.querySelector('.dropdown-menu');
      if (!trigger || !dropdown) return;

      trigger.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          // Allow navigation on normal click, toggle on Space
          if (e.key === ' ') {
            e.preventDefault();
            item.classList.toggle('is-open');
          }
        } else if (e.key === 'Escape') {
          item.classList.remove('is-open');
          trigger.focus();
        }
      });

      document.addEventListener('click', (e) => {
        if (!item.contains(e.target)) {
          item.classList.remove('is-open');
        }
      });
    });

    // Mobile drawer toggle
    if (mobileToggle && mobileDrawer) {
      const toggleDrawer = (forceState) => {
        const isOpen = typeof forceState === 'boolean'
          ? forceState
          : !mobileDrawer.classList.contains('is-open');

        mobileDrawer.classList.toggle('is-open', isOpen);
        mobileToggle.setAttribute('aria-expanded', String(isOpen));
        mobileDrawer.setAttribute('aria-hidden', String(!isOpen));
        document.body.style.overflow = isOpen ? 'hidden' : '';
      };

      mobileToggle.addEventListener('click', () => toggleDrawer());

      // Mobile dropdown accordions
      mobileDrawer.querySelectorAll('.mobile-dropdown-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const targetId = btn.getAttribute('aria-controls');
          const submenu = document.getElementById(targetId);
          if (!submenu) return;
          const expanded = btn.getAttribute('aria-expanded') === 'true';
          btn.setAttribute('aria-expanded', String(!expanded));
          submenu.classList.toggle('is-open', !expanded);
        });
      });

      // Close drawer when clicking any navigation link inside it
      mobileDrawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => toggleDrawer(false));
      });

      window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
          toggleDrawer(false);
          mobileToggle.focus();
        }
      });

      window.addEventListener('resize', () => {
        if (window.innerWidth > 960 && mobileDrawer.classList.contains('is-open')) {
          toggleDrawer(false);
        }
      });
    }
  }

  /* 3. Hero Typing Animation */
  function initTypingAnimation() {
    const target = document.getElementById('hero-typing-text');
    if (!target) return;

    const titles = [
      'Brand Strategist',
      'Growth Advisor',
      'Digital Marketer',
      'Campaign Planner'
    ];

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) {
      target.textContent = titles[0];
      return;
    }

    let titleIndex = 0;
    let charIndex = titles[0].length;
    let isDeleting = false;

    function tick() {
      const current = titles[titleIndex];
      if (!isDeleting) {
        charIndex += 1;
        target.textContent = current.slice(0, charIndex);
        if (charIndex >= current.length) {
          isDeleting = true;
          window.setTimeout(tick, 1850);
          return;
        }
        window.setTimeout(tick, 85);
      } else {
        charIndex -= 1;
        target.textContent = current.slice(0, charIndex);
        if (charIndex <= 0) {
          isDeleting = false;
          titleIndex = (titleIndex + 1) % titles.length;
          window.setTimeout(tick, 320);
          return;
        }
        window.setTimeout(tick, 48);
      }
    }

    window.setTimeout(() => {
      isDeleting = true;
      tick();
    }, 1700);
  }

  /* 4. Scroll Reveal Observer */
  function initScrollReveal() {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    // Immediately reveal any element already visible in or near the initial viewport
    const revealAboveFold = () => {
      const vh = window.innerHeight || document.documentElement.clientHeight;
      items.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < vh * 0.96) {
          el.classList.add('is-visible');
        }
      });
    };
    revealAboveFold();

    if (!('IntersectionObserver' in window)) {
      items.forEach((el) => el.classList.add('is-visible'));
      return;
    }

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -20px 0px' }
    );

    items.forEach((el) => {
      if (!el.classList.contains('is-visible')) {
        observer.observe(el);
      }
    });
  }

  /* 5. Animated Genuine Editable Statistics */
  function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const animateCounter = (el) => {
      const target = Number(el.getAttribute('data-counter')) || 0;
      const suffix = el.getAttribute('data-suffix') || '';
      const duration = 1100;
      const startTime = performance.now();

      const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(eased * target);
        el.textContent = `${current}${suffix}`;
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = `${target}${suffix}`;
        }
      };
      requestAnimationFrame(step);
    };

    if (!('IntersectionObserver' in window)) {
      counters.forEach(animateCounter);
      return;
    }

    const obs = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.4 }
    );

    counters.forEach((c) => obs.observe(c));
  }

  /* 6. Floating Dock Go Up Action */
  function initFloatingDock() {
    const goUpBtn = document.getElementById('dock-go-up');

    if (goUpBtn) {
      goUpBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  }

  /* 7. Subtle Custom Desktop Cursor */
  function initCustomCursor() {
    const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!canHover || prefersReduced) return;

    const cursor = document.createElement('div');
    cursor.className = 'custom-cursor';
    cursor.setAttribute('aria-hidden', 'true');
    document.body.appendChild(cursor);

    let mouseX = -100;
    let mouseY = -100;
    let posX = -100;
    let posY = -100;
    let visible = false;

    document.addEventListener('mousemove', (e) => {
      mouseX = e.clientX;
      mouseY = e.clientY;
      if (!visible) {
        visible = true;
        cursor.classList.add('is-active');
      }
    });

    document.addEventListener('mouseleave', () => {
      visible = false;
      cursor.classList.remove('is-active');
    });

    const interactiveSelector = 'a, button, input, select, textarea, .project-card, .service-preview-card';
    document.addEventListener('mouseover', (e) => {
      if (e.target.closest(interactiveSelector)) {
        cursor.classList.add('is-hovering');
      }
    });
    document.addEventListener('mouseout', (e) => {
      if (e.target.closest(interactiveSelector)) {
        cursor.classList.remove('is-hovering');
      }
    });

    function render() {
      posX += (mouseX - posX) * 0.22;
      posY += (mouseY - posY) * 0.22;
      cursor.style.left = `${posX}px`;
      cursor.style.top = `${posY}px`;
      requestAnimationFrame(render);
    }
    requestAnimationFrame(render);
  }

  /* 8. Services Page "Learn More" Inline Details Toggles */
  function initServiceDetailsToggles() {
    document.querySelectorAll('[data-service-toggle]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-service-toggle');
        const panel = document.getElementById(targetId);
        if (!panel) return;
        const isOpen = panel.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', String(isOpen));
        btn.textContent = isOpen ? 'Show Less' : 'Learn More';
      });
    });
  }
  /* 9. Home Page Interactive FAQ Accordion */
  function initFaqAccordion() {
    const items = document.querySelectorAll('.faq-item');
    if (!items.length) return;

    items.forEach((item) => {
      const trigger = item.querySelector('.faq-trigger');
      const panel = item.querySelector('.faq-panel');
      if (!trigger || !panel) return;

      trigger.addEventListener('click', () => {
        const isOpen = item.classList.toggle('is-open');
        trigger.setAttribute('aria-expanded', String(isOpen));
        panel.setAttribute('aria-hidden', String(!isOpen));
      });
    });
  }
})();
