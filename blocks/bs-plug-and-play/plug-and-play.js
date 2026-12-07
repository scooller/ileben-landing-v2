/**
 * Plug & Play Interactive Diagram
 * Hover on desktop / tap-click on mobile highlights the matching SVG group.
 */
export function initPlugAndPlay() {
  const blocks = document.querySelectorAll('.bs-plug-and-play');
  if (!blocks.length) return;

  blocks.forEach((root) => {
    if (root.dataset.pnpInit) return;
    root.dataset.pnpInit = '1';

    const items = root.querySelectorAll('.pnp-item[data-accesorio]');
    const parts = root.querySelectorAll('.pnp-part[data-accesorio]');
    let lockedKey = null;

    const setActive = (key) => {
      items.forEach((btn) => {
        const active = key !== null && btn.dataset.accesorio === key;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      parts.forEach((part) => {
        part.classList.toggle('is-active', key !== null && part.dataset.accesorio === key);
      });
    };

    const bindTarget = (el) => {
      const key = el.dataset.accesorio;
      if (!key) return;

      el.addEventListener('mouseenter', () => {
        setActive(key);
      });

      el.addEventListener('mouseleave', () => {
        setActive(lockedKey);
      });

      el.addEventListener('focus', () => {
        setActive(key);
      });

      el.addEventListener('blur', () => {
        setActive(lockedKey);
      });

      el.addEventListener('click', (e) => {
        e.stopPropagation();
        lockedKey = lockedKey === key ? null : key;
        setActive(lockedKey);
      });
    };

    items.forEach(bindTarget);
    parts.forEach(bindTarget);

    document.addEventListener('click', (e) => {
      if (lockedKey && !root.contains(e.target)) {
        lockedKey = null;
        setActive(null);
      }
    });
  });
}
