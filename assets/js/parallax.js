/**
 * Parallax Fallback Handler — GSAP ScrollTrigger
 * Runs ONLY when native CSS Scroll-Driven Animations are unsupported.
 */

const motionQuery = window.matchMedia('(prefers-reduced-motion: no-preference)');
let triggers = [];

function supportsCssScrollDriven() {
    return typeof CSS !== 'undefined' &&
        CSS.supports('(animation-timeline: view()) and (animation-range: entry)');
}

async function ensureGsap() {
    if (window.gsap && window.ScrollTrigger) {
        return { gsap: window.gsap, ScrollTrigger: window.ScrollTrigger };
    }
    const [{ default: gsap }, { ScrollTrigger }] = await Promise.all([
        import('gsap'),
        import('gsap/ScrollTrigger')
    ]);
    gsap.registerPlugin(ScrollTrigger);
    window.gsap = gsap;
    window.ScrollTrigger = ScrollTrigger;
    return { gsap, ScrollTrigger };
}

function teardown() {
    triggers.forEach((t) => t.kill());
    triggers = [];
}

async function init() {
    teardown();

    if (supportsCssScrollDriven() || !motionQuery.matches) {
        return;
    }

    const elements = document.querySelectorAll('[data-parallax="true"]');
    if (!elements.length) return;

    const { gsap, ScrollTrigger } = await ensureGsap();

    elements.forEach((el) => {
        const speed = parseFloat(el.getAttribute('data-parallax-speed')) || 0.5;
        const trigger = el.closest('.parallax-trigger') || el;
        const start = el.getAttribute('data-parallax-start') || 'top bottom';
        const end = el.getAttribute('data-parallax-end') || 'bottom top';
        const markers = el.getAttribute('data-parallax-markers') === 'true';
        const hasBlur = el.getAttribute('data-parallax-blur') !== 'false';

        const bg = el.querySelector(':scope > [data-parallax-bg="true"]');
        if (bg) {
            const maxBg = Math.min(18, 24 * speed);
            const st = { trigger, start, end, scrub: true, markers };

            const moveTween = gsap.fromTo(bg, { yPercent: -maxBg }, { yPercent: maxBg, ease: 'none', scrollTrigger: st });
            if (moveTween.scrollTrigger) triggers.push(moveTween.scrollTrigger);

            if (hasBlur) {
                const blurImg = bg.querySelector('.bs-parallax-image.has-blur');
                if (blurImg) blurImg.style.filter = 'none';
                const blurTl = gsap.timeline({ scrollTrigger: { trigger, start, end, scrub: true } });
                blurTl.fromTo(bg, { filter: 'blur(8px)' }, { filter: 'blur(0px)', ease: 'none' })
                    .to(bg, { filter: 'blur(8px)', ease: 'none' });
                if (blurTl.scrollTrigger) triggers.push(blurTl.scrollTrigger);
            }
        }

        const content = el.querySelector(':scope > [data-parallax-content-move="true"]');
        if (content) {
            const maxContent = Math.min(20, 16 * speed);
            const contentTween = gsap.fromTo(content, { yPercent: maxContent }, {
                yPercent: -maxContent,
                ease: 'none',
                scrollTrigger: { trigger, start, end, scrub: true }
            });
            if (contentTween.scrollTrigger) triggers.push(contentTween.scrollTrigger);
        }
    });

    ScrollTrigger.refresh();
}

function refresh() {
    if (supportsCssScrollDriven() || !motionQuery.matches) {
        teardown();
        return;
    }
    if (window.ScrollTrigger) {
        window.ScrollTrigger.refresh();
    } else {
        init();
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

motionQuery.addEventListener('change', init);

export const IlebenParallax = { init, refresh };
window.IlebenParallax = IlebenParallax;
