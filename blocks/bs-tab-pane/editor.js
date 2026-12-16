/**
 * Bootstrap Tab Pane Block Editor
 */

(function(wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, InnerBlocks, useBlockProps, RichText } = wp.blockEditor;
    const { PanelBody, ToggleControl, TextControl, SelectControl } = wp.components;
    const { createElement, Fragment } = wp.element;

    registerBlockType('bootstrap-theme/bs-tab-pane', {
        apiVersion: 3,
        title: __('Bootstrap Tab Pane', 'ileben-landing'),
        description: __('Individual tab pane content', 'ileben-landing'),
        icon: 'media-document',
        category: 'ileben-landing',
        keywords: [__('tab'), __('pane'), __('bootstrap')],
        parent: ['bootstrap-theme/bs-tabs'],
        
        attributes: {
            title: {
                type: 'string',
                default: 'Tab'
            },
            active: {
                type: 'boolean',
                default: false
            },
            paneId: {
                type: 'string',
                default: ''
            },
            fade: {
                type: 'boolean',
                default: true
            },
            linkUrl: {
                type: 'string',
                default: ''
            },
            openInNewTab: {
                type: 'boolean',
                default: false
            },
            icon: {
                type: 'string',
                default: ''
            },
            iconPosition: {
                type: 'string',
                default: 'left'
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
            const { attributes, setAttributes, clientId } = props;
            const blockProps = useBlockProps();
            if (attributes.preview) {
                return createElement('img', {
                    src: '/wp-content/themes/bootstrap-theme/blocks/bs-tab-pane/example.png',
                    alt: 'Preview',
                    style: { width: '100%', height: 'auto', display: 'block' }
                });
            }
            // Generate unique ID if not set
            if (!attributes.paneId) {
                setAttributes({ paneId: `pane-${clientId}` });
            }
            const isLink = !!(attributes.linkUrl && attributes.linkUrl.trim());
            const paneClasses = [
                'tab-pane',
                attributes.fade ? 'fade' : '',
                attributes.active ? 'show active' : ''
            ].filter(Boolean).join(' ');
            return createElement(Fragment, {},
                createElement(InspectorControls, {},
                    createElement(PanelBody, { title: __('Tab Pane Settings', 'ileben-landing') },
                        createElement(TextControl, {
                            __next40pxDefaultSize: true, label: __('Tab Title', 'ileben-landing'),
                            value: attributes.title,
                            onChange: (value) => setAttributes({ title: value })
                        }),
                        createElement(TextControl, {
                            __next40pxDefaultSize: true,
                            label: __('URL de enlace (opcional)', 'ileben-landing'),
                            help: __('Si se ingresa una URL, este tab funcionará como enlace en lugar de abrir contenido.', 'ileben-landing'),
                            value: attributes.linkUrl || '',
                            onChange: (value) => setAttributes({ linkUrl: value })
                        }),
                        isLink && createElement(ToggleControl, {
                            label: __('Abrir en nueva pestaña', 'ileben-landing'),
                            checked: !!attributes.openInNewTab,
                            onChange: (value) => setAttributes({ openInNewTab: value })
                        }),
                        !isLink && createElement(ToggleControl, {
                            label: __('Active Tab', 'ileben-landing'),
                            help: __('Set as the default active tab', 'ileben-landing'),
                            checked: attributes.active,
                            onChange: (value) => setAttributes({ active: value })
                        }),
                        !isLink && createElement(ToggleControl, {
                            label: __('Fade Effect', 'ileben-landing'),
                            help: __('Enable fade transition effect', 'ileben-landing'),
                            checked: attributes.fade,
                            onChange: (value) => setAttributes({ fade: value })
                        }),
                        !isLink && createElement(TextControl, {
                            __next40pxDefaultSize: true, label: __('Pane ID', 'ileben-landing'),
                            value: attributes.paneId,
                            onChange: (value) => setAttributes({ paneId: value })
                        })
                    ),
                    createElement(PanelBody, { title: __('Icon', 'ileben-landing'), initialOpen: false },
                        createElement(TextControl, {
                            __next40pxDefaultSize: true,
                            label: __('Font Awesome classes', 'ileben-landing'),
                            help: __('Ejemplo: fa-solid fa-car (solo clases del icono)', 'ileben-landing'),
                            value: attributes.icon || '',
                            onChange: (value) => setAttributes({ icon: value })
                        }),
                        createElement(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Icon position', 'ileben-landing'),
                            value: attributes.iconPosition || 'left',
                            options: [
                                { label: __('Before text', 'ileben-landing'), value: 'left' },
                                { label: __('After text', 'ileben-landing'), value: 'right' }
                            ],
                            onChange: (value) => setAttributes({ iconPosition: value })
                        })
                    )
                ),
                createElement('div', 
                    Object.assign({}, blockProps, { 
                        className: `${paneClasses} ${blockProps.className || ''}`.trim(),
                        id: attributes.paneId,
                        role: 'tabpanel'
                    }),
                    createElement('div', { className: 'tab-title-editor mb-3 p-2 bg-light border' },
                        createElement('strong', {}, isLink ? __('Tab Enlace: ', 'ileben-landing') : __('Tab Title: ', 'ileben-landing')),
                        attributes.icon && (attributes.iconPosition || 'left') === 'left' && createElement('i', { className: `${attributes.icon.trim()} me-2` }),
                        createElement(RichText, {
                            tagName: 'span',
                            value: attributes.title,
                            onChange: (value) => setAttributes({ title: value }),
                            placeholder: __('Tab title...', 'ileben-landing'),
                            style: { display: 'inline' }
                        }),
                        attributes.icon && attributes.iconPosition === 'right' && createElement('i', { className: `${attributes.icon.trim()} ms-2` }),
                        isLink && createElement('span', { className: 'ms-2 text-muted small' }, `→ ${attributes.linkUrl}`)
                    ),
                    !isLink && createElement(InnerBlocks, {
                        placeholder: __('Add tab content...', 'ileben-landing')
                    })
                )
            );
        },

        save: function() {
            return createElement(InnerBlocks.Content);
        }
    });

})(window.wp);