/**
 * Plug & Play Interactive Diagram Block Editor
 */
(function (wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, useBlockProps } = wp.blockEditor;
    const { PanelBody, TextControl, TextareaControl, ToggleControl } = wp.components;
    const { createElement: h, Fragment } = wp.element;

    const DEFAULT_ITEMS = [
        { key: 'cocina', label: 'Cocina Equipada', sublabel: 'Encimera - Horno - Campana', enabled: true },
        { key: 'microondas', label: 'Microondas empotrado', sublabel: '', enabled: true },
        { key: 'lavadora', label: 'Lavadora*', sublabel: '', enabled: true },
        { key: 'refri', label: 'Refrigerador', sublabel: '', enabled: true },
        { key: 'focos', label: 'Focos', sublabel: '', enabled: true },
        { key: 'cortina', label: 'Cortinas Roller', sublabel: '', enabled: true },
        { key: 'puerta', label: 'Cerradura digital', sublabel: '', enabled: true }
    ];

    registerBlockType('bootstrap-theme/bs-plug-and-play', {
        apiVersion: 3,
        title: __('Plug & Play', 'ileben-landing'),
        description: __('Íconos interactivos con plano SVG resaltable al hover/click', 'ileben-landing'),
        icon: 'admin-home',
        category: 'ileben-landing',
        keywords: [__('plug and play'), __('equipamiento'), __('svg'), __('plano')],

        attributes: {
            title: { type: 'string', default: '' },
            description: { type: 'string', default: '' },
            accentColor: { type: 'string', default: '' },
            strokeColor: { type: 'string', default: '' },
            showBoxBorder: { type: 'boolean', default: true },
            items: { type: 'array', default: DEFAULT_ITEMS }
        },

        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps({ className: 'bs-plug-and-play-editor p-3 rounded border' });
            const items = (attributes.items && attributes.items.length) ? attributes.items : DEFAULT_ITEMS;

            const updateItem = (idx, patch) => {
                setAttributes({
                    items: items.map((it, i) => (i === idx ? Object.assign({}, it, patch) : it))
                });
            };

            return h(Fragment, {},
                h(InspectorControls, {},
                    h(PanelBody, { title: __('Encabezado (opcional)', 'ileben-landing'), initialOpen: true },
                        h(TextControl, {
                            __next40pxDefaultSize: true,
                            label: __('Título', 'ileben-landing'),
                            value: attributes.title || '',
                            onChange: (v) => setAttributes({ title: v })
                        }),
                        h(TextareaControl, {
                            label: __('Texto / Descripción', 'ileben-landing'),
                            value: attributes.description || '',
                            onChange: (v) => setAttributes({ description: v })
                        })
                    ),
                    h(PanelBody, { title: __('Estilo', 'ileben-landing'), initialOpen: false },
                        h(ToggleControl, {
                            label: __('Borde resaltado en barra de íconos', 'ileben-landing'),
                            checked: attributes.showBoxBorder !== false,
                            onChange: (v) => setAttributes({ showBoxBorder: v })
                        }),
                        h(TextControl, {
                            __next40pxDefaultSize: true,
                            label: __('Color activo (hex, vacío = primario del tema)', 'ileben-landing'),
                            placeholder: '#e6192e',
                            value: attributes.accentColor || '',
                            onChange: (v) => setAttributes({ accentColor: v })
                        }),
                        h(TextControl, {
                            __next40pxDefaultSize: true,
                            label: __('Color base de líneas (hex, vacío = gris)', 'ileben-landing'),
                            placeholder: '#adb5bd',
                            value: attributes.strokeColor || '',
                            onChange: (v) => setAttributes({ strokeColor: v })
                        })
                    ),
                    h(PanelBody, { title: __('Íconos / Secciones', 'ileben-landing'), initialOpen: false },
                        items.map((item, idx) => h('div', {
                            key: item.key || idx,
                            style: { paddingBottom: 12, marginBottom: 12, borderBottom: '1px solid #ddd' }
                        },
                            h(ToggleControl, {
                                label: item.label || item.key,
                                checked: item.enabled !== false,
                                onChange: (v) => updateItem(idx, { enabled: v })
                            }),
                            item.enabled !== false && h(Fragment, {},
                                h(TextControl, {
                                    __next40pxDefaultSize: true,
                                    label: __('Etiqueta', 'ileben-landing'),
                                    value: item.label || '',
                                    onChange: (v) => updateItem(idx, { label: v })
                                }),
                                h(TextControl, {
                                    __next40pxDefaultSize: true,
                                    label: __('Subtítulo (opcional)', 'ileben-landing'),
                                    value: item.sublabel || '',
                                    onChange: (v) => updateItem(idx, { sublabel: v })
                                })
                            )
                        ))
                    )
                ),
                h('div', blockProps,
                    attributes.title && h('h3', { className: 'text-center mb-2' }, attributes.title),
                    attributes.description && h('p', { className: 'text-center text-muted mb-3' }, attributes.description),
                    h('div', {
                        style: {
                            display: 'flex',
                            flexWrap: 'wrap',
                            justifyContent: 'center',
                            gap: '12px',
                            padding: '12px',
                            borderRadius: '8px',
                            border: attributes.showBoxBorder !== false ? `2px solid ${attributes.accentColor || 'var(--bs-primary, #e6192e)'}` : '1px dashed #ccc'
                        }
                    },
                        items.filter((i) => i.enabled !== false).map((item) => h('div', {
                            key: item.key,
                            style: { textAlign: 'center', minWidth: 90, fontSize: 12 }
                        },
                            h('strong', {}, item.label),
                            item.sublabel && h('div', { style: { fontSize: 10, opacity: 0.75 } }, item.sublabel)
                        ))
                    ),
                    h('div', { className: 'text-center text-muted small mt-3' },
                        __('Diagrama SVG interactivo Plug & Play (vista completa en frontend)', 'ileben-landing')
                    )
                )
            );
        },

        save: function () {
            return null;
        }
    });
})(window.wp);
