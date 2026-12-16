/**
 * Shared Font Awesome Icon Picker for Gutenberg InspectorControls
 * Loads the full free catalog for window.ILEBEN_FA_VERSION from jsDelivr (cached in sessionStorage)
 * with a built-in fallback list for offline usage.
 */
(function (wp) {
    const { __ } = wp.i18n;
    const { createElement: h, useState, useEffect, useMemo } = wp.element;
    const { Button, TextControl } = wp.components;

    const STYLE_MAP = [
        { key: 'solid', prefix: 'fa-solid', label: 'Solid' },
        { key: 'regular', prefix: 'fa-regular', label: 'Regular' },
        { key: 'brands', prefix: 'fa-brands', label: 'Brands' }
    ];

    const FALLBACK_ICONS = [
        'fa-solid fa-house', 'fa-solid fa-building', 'fa-solid fa-location-dot', 'fa-solid fa-map-pin',
        'fa-solid fa-phone', 'fa-solid fa-envelope', 'fa-solid fa-calendar', 'fa-solid fa-clock',
        'fa-solid fa-check', 'fa-solid fa-circle-check', 'fa-solid fa-star', 'fa-solid fa-heart',
        'fa-solid fa-bed', 'fa-solid fa-bath', 'fa-solid fa-car', 'fa-solid fa-bicycle',
        'fa-solid fa-tree', 'fa-solid fa-person-swimming', 'fa-solid fa-dumbbell', 'fa-solid fa-utensils',
        'fa-solid fa-mug-saucer', 'fa-solid fa-shop', 'fa-solid fa-graduation-cap', 'fa-solid fa-hospital',
        'fa-solid fa-train-subway', 'fa-solid fa-bus', 'fa-solid fa-shield-halved', 'fa-solid fa-key',
        'fa-solid fa-tag', 'fa-solid fa-percent', 'fa-solid fa-file-pdf', 'fa-solid fa-download',
        'fa-solid fa-arrow-right', 'fa-solid fa-arrow-left', 'fa-solid fa-chevron-right', 'fa-solid fa-chevron-left',
        'fa-solid fa-up-right-from-square', 'fa-solid fa-play', 'fa-solid fa-camera', 'fa-solid fa-image',
        'fa-solid fa-plus', 'fa-solid fa-info', 'fa-solid fa-circle-info', 'fa-solid fa-user',
        'fa-solid fa-users', 'fa-solid fa-compass', 'fa-solid fa-sun', 'fa-solid fa-leaf',
        'fa-brands fa-whatsapp', 'fa-brands fa-instagram', 'fa-brands fa-facebook', 'fa-brands fa-youtube',
        'fa-brands fa-linkedin', 'fa-brands fa-tiktok', 'fa-brands fa-waze', 'fa-brands fa-x-twitter'
    ].map((cls) => {
        const [style, name] = cls.split(' ');
        return { style, name, full: cls };
    });

    let catalogPromise = null;
    let cachedCatalog = null;

    function loadCatalog() {
        if (cachedCatalog) return Promise.resolve(cachedCatalog);
        const version = window.ILEBEN_FA_VERSION || '7.3.1';
        const storageKey = `ileben_fa_catalog_${version}`;

        try {
            const saved = window.sessionStorage.getItem(storageKey);
            if (saved) {
                cachedCatalog = JSON.parse(saved);
                return Promise.resolve(cachedCatalog);
            }
        } catch (e) { /* ignore storage errors */ }

        if (!catalogPromise) {
            catalogPromise = fetch(`https://data.jsdelivr.com/v1/packages/npm/@fortawesome/fontawesome-free@${encodeURIComponent(version)}`)
                .then((res) => (res.ok ? res.json() : Promise.reject(new Error('HTTP ' + res.status))))
                .then((data) => {
                    const svgsDir = (data.files || []).find((f) => f.name === 'svgs');
                    const list = [];
                    if (svgsDir && Array.isArray(svgsDir.files)) {
                        STYLE_MAP.forEach(({ key, prefix }) => {
                            const dir = svgsDir.files.find((f) => f.name === key);
                            if (!dir || !Array.isArray(dir.files)) return;
                            dir.files.forEach((file) => {
                                if (!file.name || !file.name.endsWith('.svg')) return;
                                const name = 'fa-' + file.name.slice(0, -4);
                                list.push({ style: prefix, name, full: `${prefix} ${name}` });
                            });
                        });
                    }
                    cachedCatalog = list.length ? list : FALLBACK_ICONS;
                    try {
                        window.sessionStorage.setItem(storageKey, JSON.stringify(cachedCatalog));
                    } catch (e) { /* ignore quota */ }
                    return cachedCatalog;
                })
                .catch(() => {
                    cachedCatalog = FALLBACK_ICONS;
                    return cachedCatalog;
                });
        }
        return catalogPromise;
    }

    function IlebenFaIconPicker({ label, value = '', onChange, nameOnly = false, styleFilter = '', allowEmpty = true }) {
        const [open, setOpen] = useState(false);
        const [search, setSearch] = useState('');
        const [activeStyle, setActiveStyle] = useState(styleFilter || 'all');
        const [catalog, setCatalog] = useState(cachedCatalog || FALLBACK_ICONS);

        useEffect(() => {
            if (styleFilter) setActiveStyle(styleFilter);
        }, [styleFilter]);

        useEffect(() => {
            if (!open) return;
            let mounted = true;
            loadCatalog().then((list) => {
                if (mounted) setCatalog(list);
            });
            return () => { mounted = false; };
        }, [open]);

        const effectiveStyle = styleFilter || activeStyle;
        const previewClass = nameOnly
            ? (value ? `${styleFilter || 'fa-solid'} ${value}`.trim() : '')
            : (value || '').trim();

        const filtered = useMemo(() => {
            const q = search.trim().toLowerCase().replace(/^fa-/, '');
            const out = [];
            const limit = q ? 120 : 60;
            for (let i = 0; i < catalog.length && out.length < limit; i++) {
                const item = catalog[i];
                if (effectiveStyle !== 'all' && item.style !== effectiveStyle) continue;
                if (q && !item.name.includes(q) && !item.full.includes(q)) continue;
                out.push(item);
            }
            return out;
        }, [catalog, effectiveStyle, search]);

        const selectItem = (item) => {
            onChange(nameOnly ? item.name : item.full);
            setOpen(false);
        };

        return h('div', { className: 'ileben-fa-picker', style: { marginBottom: '12px' } },
            label && h('label', {
                className: 'components-base-control__label',
                style: { display: 'block', marginBottom: '6px', fontSize: '11px', fontWeight: 500, textTransform: 'uppercase' }
            }, label),
            h('div', { style: { display: 'flex', alignItems: 'center', gap: '6px' } },
                h(Button, {
                    variant: 'secondary',
                    onClick: () => setOpen(!open),
                    style: { flex: 1, justifyContent: 'flex-start', gap: '8px', height: '36px', overflow: 'hidden' }
                },
                    previewClass
                        ? h('i', { className: previewClass, style: { width: '16px', textAlign: 'center', flexShrink: 0 } })
                        : null,
                    h('span', { style: { overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap', fontSize: '12px' } },
                        value || __('Elegir ícono…', 'ileben-landing')
                    )
                ),
                allowEmpty && value && h(Button, {
                    variant: 'tertiary',
                    isDestructive: true,
                    onClick: () => onChange(''),
                    label: __('Quitar ícono', 'ileben-landing'),
                    style: { minWidth: '32px', height: '36px', padding: '0 8px' }
                }, '✕')
            ),
            open && h('div', {
                style: {
                    marginTop: '8px',
                    padding: '8px',
                    border: '1px solid #ddd',
                    borderRadius: '4px',
                    background: '#fff'
                }
            },
                !styleFilter && h('div', { style: { display: 'flex', gap: '4px', marginBottom: '8px', flexWrap: 'wrap' } },
                    [{ prefix: 'all', label: __('Todos', 'ileben-landing') }].concat(STYLE_MAP).map((s) =>
                        h(Button, {
                            key: s.prefix,
                            size: 'small',
                            variant: activeStyle === s.prefix ? 'primary' : 'secondary',
                            onClick: () => setActiveStyle(s.prefix)
                        }, s.label)
                    )
                ),
                h(TextControl, {
                    __next40pxDefaultSize: true,
                    __nextHasNoMarginBottom: true,
                    placeholder: __('Buscar (ej: house, whatsapp, arrow)…', 'ileben-landing'),
                    value: search,
                    onChange: setSearch
                }),
                h('div', {
                    style: {
                        display: 'grid',
                        gridTemplateColumns: 'repeat(6, 1fr)',
                        gap: '4px',
                        maxHeight: '210px',
                        overflowY: 'auto',
                        marginTop: '8px'
                    }
                },
                    filtered.length
                        ? filtered.map((item) => {
                            const isSelected = (nameOnly ? item.name : item.full) === (value || '').trim();
                            return h('button', {
                                key: item.full,
                                type: 'button',
                                title: item.full,
                                onClick: () => selectItem(item),
                                style: {
                                    display: 'flex',
                                    alignItems: 'center',
                                    justifyContent: 'center',
                                    height: '32px',
                                    border: isSelected ? '2px solid #0d6efd' : '1px solid #e0e0e0',
                                    borderRadius: '4px',
                                    background: isSelected ? '#e7f1ff' : '#fafafa',
                                    cursor: 'pointer',
                                    fontSize: '15px',
                                    color: '#1e1e1e'
                                }
                            }, h('i', { className: item.full }));
                        })
                        : h('div', { style: { gridColumn: '1 / -1', textAlign: 'center', fontSize: '12px', color: '#666', padding: '12px 0' } },
                            __('Sin resultados', 'ileben-landing')
                        )
                ),
                h('div', { style: { marginTop: '8px', paddingTop: '8px', borderTop: '1px solid #eee' } },
                    h(TextControl, {
                        __next40pxDefaultSize: true,
                        __nextHasNoMarginBottom: true,
                        placeholder: nameOnly ? 'fa-house' : 'fa-solid fa-house',
                        value: value || '',
                        onChange: (v) => onChange(v)
                    })
                )
            )
        );
    }

    window.IlebenFaIconPicker = IlebenFaIconPicker;
})(window.wp);
