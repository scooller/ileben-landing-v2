// Bootstrap modules already imported in main.js — use getInstance/getOrCreateInstance
import Dropdown from 'bootstrap/js/dist/dropdown';
import Collapse from 'bootstrap/js/dist/collapse';

function getHeaderOffset() {
  const header = document.getElementById('site-header');
  if (!header) return 0;

  const styles = window.getComputedStyle(header);
  const isFixed = styles.position === 'fixed' || header.classList.contains('fixed-top');
  return isFixed ? header.offsetHeight : 0;
}

function smoothScrollToTarget(target) {
  const offset = getHeaderOffset();
  const targetY = target.getBoundingClientRect().top + window.pageYOffset - offset;
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const canUseGsapScroll = Boolean(window.gsap && window.gsap.plugins && window.gsap.plugins.ScrollToPlugin);

  if (canUseGsapScroll && !prefersReducedMotion) {
    window.gsap.to(window, {
      duration: 0.8,
      scrollTo: { y: targetY, autoKill: true },
      ease: 'power2.out'
    });
  } else {
    window.scrollTo({ top: targetY, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
  }
}

function initSmoothScrollAnchors() {
  const links = Array.from(
    document.querySelectorAll('a[href*="#"]:not([href="#"]):not([href="#0"])')
  ).filter((link) => {
    const href = link.getAttribute('href') || '';
    if (link.hasAttribute('data-bs-toggle')) return false;

    let url;
    try {
      url = new URL(href, window.location.href);
    } catch (error) {
      return false;
    }

    const isSamePage =
      url.origin === window.location.origin &&
      url.pathname.replace(/\/$/, '') === window.location.pathname.replace(/\/$/, '');

    return Boolean(url.hash) && (href.startsWith('#') || isSamePage);
  });

  if (!links.length) return;

  links.forEach((link) => {
    link.addEventListener('click', (event) => {
      const href = link.getAttribute('href') || '';

      let url;
      try {
        url = new URL(href, window.location.href);
      } catch (error) {
        return;
      }

      const target = document.querySelector(url.hash);
      if (!target) return;

      event.preventDefault();
      smoothScrollToTarget(target);

      if (history.pushState) {
        history.pushState(null, '', url.hash);
      }
    });
  });
}

export function initNav() {
  const header = document.getElementById('site-header');
  if (header) {
    const syncHeaderHeight = () => {
      document.documentElement.style.setProperty('--site-header-height', `${header.offsetHeight}px`);
    };
    syncHeaderHeight();
    window.addEventListener('resize', syncHeaderHeight, { passive: true });
  }

  const navbars = document.querySelectorAll('.navbar');
  if (!navbars.length) return;

  navbars.forEach((navbar) => {
    navbar.querySelectorAll('.dropdown-toggle').forEach((toggle) => {
      Dropdown.getOrCreateInstance(toggle);
    });
  });

  const toggler = document.querySelector('[data-bs-toggle="collapse"][data-bs-target="#primaryMenu"]');
  const menu = document.getElementById('primaryMenu');
  if (toggler && menu) {
    const collapse = Collapse.getOrCreateInstance(menu, { toggle: false });
    const hideMenu = () => {
      if (window.innerWidth < 992 && menu.classList.contains('show')) {
        collapse.hide();
      }
    };

    menu.addEventListener('click', (event) => {
      const link = event.target?.closest('a');
      if (link && !link.hasAttribute('data-bs-toggle')) {
        hideMenu();
      }
    });

    document.addEventListener('click', (event) => {
      if (!menu.contains(event.target) && !toggler.contains(event.target)) {
        hideMenu();
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        hideMenu();
      }
    });
  }

  initSmoothScrollAnchors();
  initTabsArrows();
}

function initTabsArrows() {
  document.querySelectorAll('[data-tabs-arrows="true"]').forEach((wrapper) => {
    const tabs = Array.from(wrapper.querySelectorAll('[role="tab"]'));
    const prevBtn = wrapper.querySelector('.bs-tabs-prev');
    const nextBtn = wrapper.querySelector('.bs-tabs-next');
    if (tabs.length < 2 || !prevBtn || !nextBtn) return;

    const loop = wrapper.dataset.tabsLoop === 'true';
    const getActiveIdx = () => Math.max(0, tabs.findIndex((t) => t.classList.contains('active')));

    const syncButtons = () => {
      if (loop) return;
      const idx = getActiveIdx();
      prevBtn.disabled = idx <= 0;
      nextBtn.disabled = idx >= tabs.length - 1;
    };

    const go = (delta) => {
      const idx = getActiveIdx();
      let nextIdx = idx + delta;
      if (loop) {
        nextIdx = (nextIdx + tabs.length) % tabs.length;
      } else if (nextIdx < 0 || nextIdx >= tabs.length) {
        return;
      }
      tabs[nextIdx].click();
    };

    prevBtn.addEventListener('click', () => go(-1));
    nextBtn.addEventListener('click', () => go(1));
    wrapper.addEventListener('shown.bs.tab', syncButtons);
    syncButtons();
  });
}
