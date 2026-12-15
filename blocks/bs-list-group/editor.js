/**
 * Bootstrap List Group Block Editor
 */

(function(wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, InnerBlocks, useBlockProps } = wp.blockEditor;
    const { PanelBody, ToggleControl, SelectControl, FontSizePicker } = wp.components;
    const { createElement, Fragment } = wp.element;

    const FALLBACK_FONT_SIZES = [
        { name: 'Small', slug: 'small', size: '0.875rem' },
        { name: 'Medium', slug: 'medium', size: '1rem' },
        { name: 'Large', slug: 'large', size: '1.25rem' },
        { name: 'Extra Large', slug: 'x-large', size: '1.5rem' }
    ];

    registerBlockType('bootstrap-theme/bs-list-group', {
        apiVersion: 3,
        title: __('Bootstrap List Group', 'ileben-landing'),
        description: __('Bootstrap list group component', 'ileben-landing'),
        icon: 'editor-ul',
        category: 'ileben-landing',
        keywords: [__('list'), __('group'), __('bootstrap')],
        
        attributes: {
            flush: {
                type: 'boolean',
                default: false
            },
            border: {
                type: 'boolean',
                default: true
            },
            verticalBorder: {
                type: 'boolean',
                default: false
            },
            horizontal: {
                type: 'string',
                default: ''
            },
            mobileGrid2: {
                type: 'boolean',
                default: false
            },
            fontSizeDesktop: {
                type: 'string',
                default: ''
            },
            fontSizeMobile: {
                type: 'string',
                default: ''
            },
            numbered: {
                type: 'boolean',
                default: false
            },
            preview: {
                type: 'boolean',
                default: false
            }
        },
        example: {
            attributes: {
                preview: true
            }
        },
        edit: function(props) {
            const { attributes, setAttributes } = props;
            const blockProps = useBlockProps();
            if (attributes.preview) {
                return createElement('img', {
                    src: '/wp-content/themes/bootstrap-theme/blocks/bs-list-group/example.png',
                    alt: 'Preview',
                    style: { width: '100%', height: 'auto', display: 'block' }
                });
            }
            const horizontalOptions = [
                { label: 'Vertical', value: '' },
                { label: 'Always Horizontal', value: 'horizontal' },
                { label: 'Horizontal SM+', value: 'horizontal-sm' },
                { label: 'Horizontal MD+', value: 'horizontal-md' },
                { label: 'Horizontal LG+', value: 'horizontal-lg' },
                { label: 'Horizontal XL+', value: 'horizontal-xl' },
                { label: 'Horizontal XXL+', value: 'horizontal-xxl' }
            ];

            const listClasses = [
                'list-group',
                attributes.flush ? 'list-group-flush' : '',
                attributes.border === false ? 'list-group-borderless' : '',
                attributes.verticalBorder ? 'list-group-vertical-border' : '',
                attributes.horizontal ? `list-group-${attributes.horizontal}` : '',
                attributes.mobileGrid2 ? 'list-group-mobile-grid-2' : '',
                attributes.numbered ? 'list-group-numbered' : ''
            ].filter(Boolean).join(' ');

            const editorFontSizes = (wp.data && wp.data.select('core/block-editor') && wp.data.select('core/block-editor').getSettings()?.fontSizes) || [];
            const fontSizes = editorFontSizes.length ? editorFontSizes : FALLBACK_FONT_SIZES;

            const previewStyle = Object.assign(
                {},
                blockProps.style || {},
                attributes.fontSizeDesktop ? { '--bs-list-group-font-size': attributes.fontSizeDesktop } : {},
                attributes.fontSizeMobile ? { '--bs-list-group-font-size-mobile': attributes.fontSizeMobile } : {}
            );

            const tagName = attributes.numbered ? 'ol' : 'ul';
            return createElement(Fragment, {},
                createElement(InspectorControls, {},
                    createElement(PanelBody, { title: __('List Group Settings', 'ileben-landing') },
                        createElement(ToggleControl, {
                            label: __('Flush', 'ileben-landing'),
                            help: __('Remove borders and rounded corners', 'ileben-landing'),
                            checked: attributes.flush,
                            onChange: (value) => setAttributes({ flush: value })
                        }),
                        createElement(ToggleControl, {
                            label: __('Bordes', 'ileben-landing'),
                            help: (attributes.border !== false) 
                                ? __('Muestra los bordes en la lista y elementos', 'ileben-landing') 
                                : __('Sin bordes en la lista ni entre elementos', 'ileben-landing'),
                            checked: attributes.border !== false,
                            onChange: (value) => setAttributes({ border: value })
                        }),
                        createElement(ToggleControl, {
                            label: __('Divisor vertical', 'ileben-landing'),
                            help: __('Agrega la clase list-group-vertical-border (requiere Flush)', 'ileben-landing'),
                            checked: !!attributes.verticalBorder,
                            onChange: (value) => setAttributes({ verticalBorder: value })
                        }),
                        createElement(SelectControl, {
                            __next40pxDefaultSize: true, label: __('Layout', 'ileben-landing'),
                            value: attributes.horizontal,
                            options: horizontalOptions,
                            onChange: (value) => setAttributes({ horizontal: value })
                        }),
                        createElement(ToggleControl, {
                            label: __('Grid 2 columnas en mobile', 'ileben-landing'),
                            help: __('Muestra los elementos de 2 en 2 en pantallas pequeñas (< 768px)', 'ileben-landing'),
                            checked: !!attributes.mobileGrid2,
                            onChange: (value) => setAttributes({ mobileGrid2: value })
                        }),
                        createElement(ToggleControl, {
                            label: __('Numbered', 'ileben-landing'),
                            help: __('Add automatic numbering to list items', 'ileben-landing'),
                            checked: attributes.numbered,
                            onChange: (value) => setAttributes({ numbered: value })
                        })
                    ),
                    createElement(PanelBody, { title: __('Tipografía', 'ileben-landing'), initialOpen: false },
                        createElement('p', { style: { fontWeight: 600, marginBottom: '6px' } }, __('Tamaño de fuente (Desktop)', 'ileben-landing')),
                        createElement(FontSizePicker, {
                            __next40pxDefaultSize: true,
                            fontSizes: fontSizes,
                            value: attributes.fontSizeDesktop || undefined,
                            onChange: (value) => setAttributes({ fontSizeDesktop: value ? String(value) : '' }),
                            withReset: true
                        }),
                        createElement('p', { style: { fontWeight: 600, margin: '16px 0 6px' } }, __('Tamaño de fuente (Mobile < 768px)', 'ileben-landing')),
                        createElement(FontSizePicker, {
                            __next40pxDefaultSize: true,
                            fontSizes: fontSizes,
                            value: attributes.fontSizeMobile || undefined,
                            onChange: (value) => setAttributes({ fontSizeMobile: value ? String(value) : '' }),
                            withReset: true
                        })
                    )
                ),
                createElement(tagName, 
                    Object.assign({}, blockProps, { 
                        className: `${listClasses} ${blockProps.className || ''}`.trim(),
                        style: previewStyle
                    }),
                    createElement(InnerBlocks, {
                        allowedBlocks: ['bootstrap-theme/bs-list-group-item'],
                        template: [
                            ['bootstrap-theme/bs-list-group-item'],
                            ['bootstrap-theme/bs-list-group-item'],
                            ['bootstrap-theme/bs-list-group-item']
                        ],
                        placeholder: __('Add list group items...', 'ileben-landing')
                    })
                )
            );
        },

        save: function() {
            return createElement(InnerBlocks.Content);
        }
    });

})(window.wp);