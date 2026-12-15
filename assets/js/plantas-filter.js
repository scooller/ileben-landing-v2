export function initPlantasFilter() {
  const wrappers = document.querySelectorAll('.bs-plantas-filters-wrapper');
  const i18n = window.ILEBEN_I18N || {};
  const noResultsMessage = i18n.plantasNoResults || 'No results found for the selected filters.';
  
  wrappers.forEach((wrapper) => {
    const form = wrapper.querySelector('[data-ajax-filter]');
    const container = wrapper.querySelector('.bs-plantas-slider-container');
    const swiperContainer = container?.querySelector('.swiper');
    // Guard against nulls before querying inside form
    if (!form || !container || !swiperContainer) return;
    const selects = form.querySelectorAll('[data-filter-select]');

    // Get reference to all slides
    const allSlides = swiperContainer.querySelectorAll('.swiper-slide');

    // Handle select changes
    selects.forEach((select) => {
      select.addEventListener('change', () => {
        filterSlides();
        window.utmTagLeben?.track('plant_filter');
      });
    });

    function filterSlides() {
      const formData = new FormData(form);
      const selectedDorm = formData.get('planta_dormitorio') || '';
      const selectedBano = formData.get('planta_bano') || '';
      const selectedPiso = formData.get('planta_piso') || '';
      const selectedOrientacion = formData.get('planta_orientacion') || '';

      let visibleCount = 0;

      allSlides.forEach((slide) => {
        const slideDorm = slide.dataset.dorm || '';
        const slideBano = slide.dataset.bano || '';
        const slidePiso = slide.dataset.piso || '';
        const slideOrientacion = slide.dataset.orientacion || '';

        // Check if slide matches filters
        const matchesDorm = !selectedDorm || slideDorm === selectedDorm;
        const matchesBano = !selectedBano || slideBano === selectedBano;
        const matchesPiso = !selectedPiso || slidePiso === selectedPiso;
        const matchesOrientacion = !selectedOrientacion || slideOrientacion === selectedOrientacion;

        if (matchesDorm && matchesBano && matchesPiso && matchesOrientacion) {
          slide.style.display = '';
          slide.classList.remove('swiper-slide-hidden');
          slide.classList.add('swiper-slide-visible');
          visibleCount++;
        } else {
          slide.style.display = 'none';
          slide.classList.add('swiper-slide-hidden');
          slide.classList.remove('swiper-slide-visible');
        }
      });

      // Find and reinitialize the Swiper instance
      // Using update() alone doesn't work with loop: true when slides are hidden
      // We need to trigger re-initialization to recalculate indices
      if (swiperContainer.swiper) {
        // Destroy old instance to force proper recalculation
        const wasDestroyed = swiperContainer.swiper.destroyed;
        if (!wasDestroyed) {
          swiperContainer.swiper.destroy(true, true);
        }
        
        // Reinitialize Swiper (it will be picked up by the plantas-slider.js init)
        // Manually trigger re-init since the swiper property was cleared
        setTimeout(() => {
          if (window.initPlantasSlider) {
            window.initPlantasSlider();
          } else {
            console.warn('[Plantas Filter] initPlantasSlider not found, Swiper may need manual reinit');
          }
          
          // Fallback: if Swiper instance is not restored, try to reinitialize it
          if (swiperContainer.swiper) {
            swiperContainer.swiper.slideTo(0, 0);
          }
        }, 50);
      }

      // Show message if no results
      const existingAlert = container.querySelector('.plantas-no-results');
      if (visibleCount === 0) {
        if (!existingAlert) {
          const alert = document.createElement('div');
          alert.className = 'alert alert-info plantas-no-results mt-3';
          alert.textContent = noResultsMessage;
          container.appendChild(alert);
        }
        if (swiperContainer) {
          swiperContainer.style.display = 'none';
        }
      } else {
        if (existingAlert) {
          existingAlert.remove();
        }
        if (swiperContainer) {
          swiperContainer.style.display = '';
        }
      }
    }
  });
}

