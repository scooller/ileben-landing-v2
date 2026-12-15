import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';

function compareItems(a, b, mode) {
  switch (mode) {
    case 'date-asc':
      return Number(a.dataset.date || 0) - Number(b.dataset.date || 0);
    case 'title-asc':
      return (a.dataset.title || '').localeCompare(b.dataset.title || '');
    case 'title-desc':
      return (b.dataset.title || '').localeCompare(a.dataset.title || '');
    case 'menu_order-asc':
      return Number(a.dataset.menuOrder || 0) - Number(b.dataset.menuOrder || 0);
    case 'date-desc':
    default:
      return Number(b.dataset.date || 0) - Number(a.dataset.date || 0);
  }
}

export function initLatestPosts() {
  document.querySelectorAll('.bs-latest-posts').forEach((root) => {
    if (root.dataset.latestPostsInit === 'true') {
      return;
    }
    root.dataset.latestPostsInit = 'true';

    const listEl = root.querySelector('.bs-latest-posts-list');
    if (!listEl) {
      return;
    }

    const swiperEl = root.querySelector('.bs-latest-posts-swiper');
    let swiper = null;

    if (swiperEl) {
      const ds = swiperEl.dataset;
      const id = ds.sliderId;
      const nav = ds.nav === 'true';
      const pagination = ds.pagination === 'true';
      const rootFontSize = parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
      const spaceBetweenRem = ds.spaceBetweenRem !== undefined ? Number(ds.spaceBetweenRem) : 1.5;

      swiper = new Swiper(swiperEl, {
        modules: [Navigation, Pagination],
        slidesPerView: Number(ds.slidesMobile) || 1,
        spaceBetween: spaceBetweenRem * rootFontSize,
        loop: ds.loop === 'true',
        speed: 450,
        breakpoints: {
          768: { slidesPerView: Number(ds.slidesTablet) || 2 },
          992: { slidesPerView: Number(ds.slidesDesktop) || 3 },
        },
        navigation: nav && id ? {
          prevEl: `.swiper-button-prev-${id}`,
          nextEl: `.swiper-button-next-${id}`,
        } : false,
        pagination: pagination && id ? {
          el: `.swiper-pagination-${id}`,
          clickable: true,
        } : false,
      });
    }

    const catSelect = root.querySelector('.js-latest-posts-cat');
    const orderSelect = root.querySelector('.js-latest-posts-order');
    if (!catSelect && !orderSelect) {
      return;
    }

    const emptyEl = root.querySelector('.js-latest-posts-empty');
    const allItems = Array.from(listEl.querySelectorAll('.bs-latest-posts-item'));

    const applyFilters = () => {
      const term = catSelect ? catSelect.value : '';
      const orderMode = orderSelect ? orderSelect.value : '';

      let visible = allItems.filter((item) => {
        if (!term) {
          return true;
        }
        const terms = (item.dataset.terms || '').split(',').filter(Boolean);
        return terms.includes(term);
      });

      if (orderMode) {
        visible.sort((a, b) => compareItems(a, b, orderMode));
      }

      listEl.replaceChildren(...visible);

      if (emptyEl) {
        emptyEl.classList.toggle('d-none', visible.length > 0);
      }

      if (swiper) {
        swiper.update();
        swiper.slideTo(0, 0);
      }
    };

    catSelect?.addEventListener('change', applyFilters);
    orderSelect?.addEventListener('change', applyFilters);
  });
}
