/**
 * Bootstrap Button Block Editor
 */

(function(wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, useBlockProps } = wp.blockEditor;
    const { PanelBody, SelectControl, ToggleControl, TextControl } = wp.components;
    const { createElement, Fragment } = wp.element;

    registerBlockType('bootstrap-theme/bs-button', {
        apiVersion: 3,
        title: __('Bootstrap Button', 'ileben-landing'),
        description: __('A customizable Bootstrap button component', 'ileben-landing'),
        icon: 'button',
        category: 'ileben-landing',
        keywords: [ __('button'), __('bootstrap'), __('link') ],
        attributes: {
            text: { type: 'string', default: 'Button' },
            variant: { type: 'string', default: 'btn-primary' },
            outline: { type: 'boolean', default: false },
            link: { type: 'string', default: '' },
            target: { type: 'string', default: '_self' },
            size: { type: 'string', default: '' },
            disabled: { type: 'boolean', default: false },
            icon: { type: 'string', default: '' },
            iconPosition: { type: 'string', default: 'left' },
            utmEvent: { type: 'string', default: '' },
            preview: { type: 'boolean', default: false },
            className: { type: 'string', default: '' }
        },
        example: { attributes: { preview: true } },
        edit: function(props) {
            const { attributes, setAttributes } = props;
            const blockProps = useBlockProps();

            if (attributes.preview) {
                return createElement('img', {
                    src: '/wp-content/themes/bootstrap-theme/blocks/bs-button/example.png',
                    alt: 'Preview',
                    style: { width: '100%', height: 'auto', display: 'block' }
                });
            }

            const buttonVariants = [
                { label: 'Primary', value: 'btn-primary' },
                { label: 'Secondary', value: 'btn-secondary' },
                { label: 'Success', value: 'btn-success' },
                { label: 'Danger', value: 'btn-danger' },
                { label: 'Warning', value: 'btn-warning' },
                { label: 'Info', value: 'btn-info' },
                { label: 'Light', value: 'btn-light' },
                { label: 'Dark', value: 'btn-dark' },
                { label: 'Link', value: 'btn-link' }
            ];

            const buttonSizes = [
                { label: 'Default', value: '' },
                { label: 'Small', value: 'btn-sm' },
                { label: 'Large', value: 'btn-lg' }
            ];

            const settingsPanel = createElement(PanelBody, { title: __('Button Settings', 'ileben-landing') },
                createElement(TextControl, {
                    __next40pxDefaultSize: true, label: __('Button Text', 'ileben-landing'),
                    value: attributes.text,
                    onChange: (value) => setAttributes({ text: value })
                }),
                createElement(SelectControl, {
                    __next40pxDefaultSize: true, label: __('Button Style', 'ileben-landing'),
                    value: attributes.variant,
                    options: buttonVariants,
                    onChange: (value) => setAttributes({ variant: value })
                }),
                createElement(SelectControl, {
                    __next40pxDefaultSize: true, label: __('Button Size', 'ileben-landing'),
                    value: attributes.size,
                    options: buttonSizes,
                    onChange: (value) => setAttributes({ size: value })
                }),
                createElement(ToggleControl, {
                    label: __('Outline Style', 'ileben-landing'),
                    checked: attributes.outline,
                    onChange: (value) => setAttributes({ outline: value })
                }),
                createElement(TextControl, {
                    __next40pxDefaultSize: true, label: __('Link URL', 'ileben-landing'),
                    value: attributes.link,
                    onChange: (value) => setAttributes({ link: value })
                }),
                createElement(ToggleControl, {
                    label: __('Open in new tab', 'ileben-landing'),
                    checked: attributes.target === '_blank',
                    onChange: (value) => setAttributes({ target: value ? '_blank' : '_self' })
                }),
                createElement(ToggleControl, {
                    label: __('Disabled', 'ileben-landing'),
                    checked: attributes.disabled,
                    onChange: (value) => setAttributes({ disabled: value })
                }),
                createElement(SelectControl, {
                    __next40pxDefaultSize: true,
                    label: __('Evento UTM / Analytics', 'ileben-landing'),
                    value: attributes.utmEvent || '',
                    options: [
                        { label: __('Ninguno', 'ileben-landing'), value: '' },
                        { label: 'brochure_download', value: 'brochure_download' },
                        { label: 'tour_virtual_click', value: 'tour_virtual_click' },
                        { label: 'cotizar_click', value: 'cotizar_click' },
                        { label: 'schedule_visit', value: 'schedule_visit' },
                        { label: 'map_click', value: 'map_click' },
                        { label: 'wa_link', value: 'wa_link' },
                        { label: 'click_email', value: 'click_email' },
                        { label: 'click_phone', value: 'click_phone' },
                        { label: 'reserve_click', value: 'reserve_click' },
                        { label: 'checkout_start', value: 'checkout_start' }
                    ],
                    onChange: (value) => setAttributes({ utmEvent: value })
                })
            );

            const iconPanel = createElement(PanelBody, { title: __('Icon', 'ileben-landing'), initialOpen: false },
                createElement(TextControl, {
                    __next40pxDefaultSize: true, label: __('Font Awesome classes', 'ileben-landing'),
                    help: __('Ejemplo: fa-solid fa-car (solo clases del icono)', 'ileben-landing'),
                    value: attributes.icon,
                    onChange: (value) => setAttributes({ icon: value })
                }),
                createElement(SelectControl, {
                    __next40pxDefaultSize: true, label: __('Icon position', 'ileben-landing'),
                    value: attributes.iconPosition,
                    options: [
                        { label: __('Before text', 'ileben-landing'), value: 'left' },
                        { label: __('After text', 'ileben-landing'), value: 'right' }
                    ],
                    onChange: (value) => setAttributes({ iconPosition: value })
                })
            );

            const icon = (attributes.icon || '').trim();
            const hasIcon = icon.length > 0;
            const iconEl = hasIcon ? createElement('i', { className: icon + (attributes.text ? (attributes.iconPosition === 'left' ? ' me-2' : ' ms-2') : '') }) : null;
            const inner = attributes.iconPosition === 'left' ? [iconEl, attributes.text] : [attributes.text, iconEl];

            return createElement(Fragment, {},
                createElement(InspectorControls, {}, settingsPanel, iconPanel),
                createElement('button',
                    Object.assign({}, blockProps, {
                        className: `btn ${attributes.outline ? attributes.variant.replace('btn-', 'btn-outline-') : attributes.variant} ${attributes.size} ${blockProps.className || ''}`,
                        disabled: attributes.disabled
                    }),
                    inner
                )
            );
        },
        save: function() { return null; }
    });

})(window.wp);