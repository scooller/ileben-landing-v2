/**
 * Price Compare Block Editor (Precio Antes / Después)
 */
(function (wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, RichText, useBlockProps } = wp.blockEditor;
    const { PanelBody, SelectControl, FontSizePicker, ColorPalette } = wp.components;
    const { createElement: h, Fragment } = wp.element;

    const FALLBACK_FONT_SIZES = [
        { name: 'Small', slug: 'small', size: '1.25rem' },
        { name: 'Medium', slug: 'medium', size: '1.75rem' },
        { name: 'Large', slug: 'large', size: '2.25rem' },
        { name: 'Extra Large', slug: 'x-large', size: '3rem' }
    ];

    const LAYOUT_OPTIONS = [
        { label: __('Horizontal', 'ileben-landing'), value: 'horizontal' },
        { label: __('Vertical', 'ileben-landing'), value: 'vertical' }
    ];

    const STRIKE_COLORS = [
        { name: __('Rojo', 'ileben-landing'), color: '#e51937' },
        { name: __('Naranja', 'ileben-landing'), color: '#fd7e14' },
        { name: __('Negro', 'ileben-landing'), color: '#000000' },
        { name: __('Gris', 'ileben-landing'), color: '#6c757d' },
        { name: __('Blanco', 'ileben-landing'), color: '#ffffff' }
    ];

    registerBlockType('bootstrap-theme/bs-price-compare', {
        apiVersion: 3,
        title: __('Precio Antes / Después', 'ileben-landing'),
        description: __('Compara precio anterior tachado y precio actual en horizontal o vertical.', 'ileben-landing'),
        icon: 'tag',
        category: 'ileben-landing',
        keywords: [__('precio', 'ileben-landing'), __('antes', 'ileben-landing'), __('descuento', 'ileben-landing'), __('uf', 'ileben-landing')],
        attributes: {
            beforeLabel: { type: 'string', default: 'PRECIO ANTES' },
            beforePrice: { type: 'string', default: 'UF <strong>9.000</strong>' },
            afterLabel: { type: 'string', default: 'PRECIO SIN IVA' },
            afterPrice: { type: 'string', default: 'UF <strong>7.191</strong><sup>*</sup>' },
            layoutDesktop: { type: 'string', default: 'horizontal' },
            layoutMobile: { type: 'string', default: 'horizontal' },
            fontSizeDesktop: { type: 'string', default: '' },
            fontSizeMobile: { type: 'string', default: '' },
            strikeColor: { type: 'string', default: '#e51937' }
        },

        edit: function ({ attributes, setAttributes }) {
            const editorFontSizes = (wp.data && wp.data.select('core/block-editor') && wp.data.select('core/block-editor').getSettings()?.fontSizes) || [];
            const fontSizes = editorFontSizes.length ? editorFontSizes : FALLBACK_FONT_SIZES;

            const style = Object.assign(
                { '--bs-price-strike': attributes.strikeColor || '#e51937' },
                attributes.fontSizeDesktop ? { '--bs-price-fs': attributes.fontSizeDesktop } : {},
                attributes.fontSizeMobile ? { '--bs-price-fs-mobile': attributes.fontSizeMobile } : {}
            );

            const blockProps = useBlockProps({
                className: `bs-price-compare bs-price-desktop-${attributes.layoutDesktop || 'horizontal'} bs-price-mobile-${attributes.layoutMobile || 'horizontal'}`,
                style
            });

            return h(Fragment, {},
                h(InspectorControls, {},
                    h(PanelBody, { title: __('Orientación', 'ileben-landing'), initialOpen: true },
                        h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Desktop (≥ 768px)', 'ileben-landing'),
                            value: attributes.layoutDesktop || 'horizontal',
                            options: LAYOUT_OPTIONS,
                            onChange: (v) => setAttributes({ layoutDesktop: v })
                        }),
                        h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Mobile (< 768px)', 'ileben-landing'),
                            value: attributes.layoutMobile || 'horizontal',
                            options: LAYOUT_OPTIONS,
                            onChange: (v) => setAttributes({ layoutMobile: v })
                        })
                    ),
                    h(PanelBody, { title: __('Tipografía y Tachado', 'ileben-landing'), initialOpen: true },
                        h('p', { style: { fontWeight: 600, marginBottom: '6px' } }, __('Tamaño de fuente (Desktop)', 'ileben-landing')),
                        h(FontSizePicker, {
                            __next40pxDefaultSize: true,
                            fontSizes,
                            value: attributes.fontSizeDesktop || undefined,
                            onChange: (v) => setAttributes({ fontSizeDesktop: v ? String(v) : '' }),
                            withReset: true
                        }),
                        h('p', { style: { fontWeight: 600, margin: '16px 0 6px' } }, __('Tamaño de fuente (Mobile < 768px)', 'ileben-landing')),
                        h(FontSizePicker, {
                            __next40pxDefaultSize: true,
                            fontSizes,
                            value: attributes.fontSizeMobile || undefined,
                            onChange: (v) => setAttributes({ fontSizeMobile: v ? String(v) : '' }),
                            withReset: true
                        }),
                        h('p', { style: { fontWeight: 600, margin: '16px 0 6px' } }, __('Color línea tachado', 'ileben-landing')),
                        h(ColorPalette, {
                            colors: STRIKE_COLORS,
                            value: attributes.strikeColor || '#e51937',
                            onChange: (v) => setAttributes({ strikeColor: v || '#e51937' }),
                            clearable: false
                        })
                    )
                ),
                h('div', blockProps,
                    h('div', { className: 'bs-price-item bs-price-before' },
                        h(RichText, {
                            tagName: 'span',
                            className: 'bs-price-label',
                            value: attributes.beforeLabel,
                            onChange: (v) => setAttributes({ beforeLabel: v }),
                            placeholder: __('PRECIO ANTES', 'ileben-landing')
                        }),
                        h(RichText, {
                            tagName: 'span',
                            className: 'bs-price-value bs-price-striked',
                            value: attributes.beforePrice,
                            onChange: (v) => setAttributes({ beforePrice: v }),
                            placeholder: __('UF 9.000', 'ileben-landing')
                        })
                    ),
                    h('span', { className: 'bs-price-divider', 'aria-hidden': 'true' }),
                    h('div', { className: 'bs-price-item bs-price-after' },
                        h(RichText, {
                            tagName: 'span',
                            className: 'bs-price-label',
                            value: attributes.afterLabel,
                            onChange: (v) => setAttributes({ afterLabel: v }),
                            placeholder: __('PRECIO SIN IVA', 'ileben-landing')
                        }),
                        h(RichText, {
                            tagName: 'span',
                            className: 'bs-price-value',
                            value: attributes.afterPrice,
                            onChange: (v) => setAttributes({ afterPrice: v }),
                            placeholder: __('UF 7.191*', 'ileben-landing')
                        })
                    )
                )
            );
        },

        save: function () {
            return null;
        }
    });
})(window.wp);
