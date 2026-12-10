/**
 * Parallax Fallback Handler — Vanilla JS (IntersectionObserver + passive scroll)
 * Runs only when CSS Scroll-Driven Animations are unsupported.
 */

const desktopQuery = window.matchMedia('(min-width: 768px)');
const motionQuery = window.matchMedia('(prefers-reduced-motion: no-preference)');

const visibleElements = new Set();
let observer = null;
let rafId = 0;
let scrollBound = false;

function supportsCssScrollDriven() {
    return typeof CSS !== 'undefined' &&
        CSS.supports('(animation-timeline: view()) and (animation-range: entry)');
}

function updateElement(element) {
    const rect = element.getBoundingClientRect();
    const vh = window.innerHeight;
    const total = vh + rect.height;
    if (total <= 0) return;

    const progress = Math.min(1, Math.max(0, (vh - rect.top) / total));
    const speed = parseFloat(element.getAttribute('data-parallax-speed')) || 0.5;
    const bgElement = element.querySelector(':scope > [data-parallax-bg="true"]');

    if (bgElement) {
        const maxBg = Math.min(14, 14 * speed);
        const bgY = (progress * 2 - 1) * maxBg;
        bgElement.style.transform = `translateY(${bgY.toFixed(3)}%)`;

        if (element.getAttribute('data-parallax-blur') !== 'false') {
            const blurPx = Math.abs(progress - 0.5) * 2 * 8;
            bgElement.style.filter = `blur(${blurPx.toFixed(2)}px)`;
            const blurImg = bgElement.querySelector('.bs-parallax-image.has-blur');
            if (blurImg && blurImg.style.filter !== 'none') {
                blurImg.style.filter = 'none';
            }
        }
    }

    const contentElement = element.querySelector(':scope > [data-parallax-content-move="true"]');
    if (contentElement) {
        const maxContent = Math.min(15, 10 * speed);
        const contentY = (progress * 2 - 1) * maxContent;
        contentElement.style.transform = `translateY(${contentY.toFixed(3)}%)`;
    }
}

function resetElement(element) {
    const bgElement = element.querySelector(':scope > [data-parallax-bg="true"]');
    if (bgElement) {
        bgElement.style.transform = '';
        bgElement.style.filter = '';
        const blurImg = bgElement.querySelector('.bs-parallax-image.has-blur');
        if (blurImg) blurImg.style.filter = '';
    }
    const contentElement = element.querySelector(':scope > [data-parallax-content-move="true"]');
    if (contentElement) {
        contentElement.style.transform = '';
    }
}

function flushUpdates() {
    rafId = 0;
    visibleElements.forEach(updateElement);
}

function scheduleUpdate() {
    if (!rafId && visibleElements.size > 0) {
        rafId = requestAnimationFrame(flushUpdates);
    }
}

function toggleScrollListener(enable) {
    if (enable && !scrollBound) {
        window.addEventListener('scroll', scheduleUpdate, { passive: true });
        scrollBound = true;
    } else if (!enable && scrollBound) {
        window.removeEventListener('scroll', scheduleUpdate);
        scrollBound = false;
    }
}

function teardown() {
    if (observer) {
        observer.disconnect();
        observer = null;
    }
    toggleScrollListener(false);
    if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = 0;
    }
    visibleElements.clear();
    document.querySelectorAll('[data-parallax="true"]').forEach(resetElement);
}

function init() {
    teardown();

    if (supportsCssScrollDriven() || !motionQuery.matches || !desktopQuery.matches) {
        return;
    }

    const parallaxElements = document.querySelectorAll('[data-parallax="true"]');
    if (parallaxElements.length === 0) return;

    observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                visibleElements.add(entry.target);
                updateElement(entry.target);
            } else {
                visibleElements.delete(entry.target);
            }
        });
        toggleScrollListener(visibleElements.size > 0);
    }, { threshold: 0 });

    parallaxElements.forEach((el) => observer.observe(el));
}

function refresh() {
    if (!desktopQuery.matches || !motionQuery.matches || supportsCssScrollDriven()) {
        teardown();
        return;
    }
    if (!observer) {
        init();
        return;
    }
    visibleElements.forEach(updateElement);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

desktopQuery.addEventListener('change', init);
motionQuery.addEventListener('change', init);

let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(refresh, 150);
});

export const IlebenParallax = {
    init,
    refresh
};

window.IlebenParallax = IlebenParallax;
