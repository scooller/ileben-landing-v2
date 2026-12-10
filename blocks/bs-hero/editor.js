/**
 * Bootstrap Hero Block Editor
 */

(function (wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, InnerBlocks, useBlockProps, MediaUpload, MediaUploadCheck } = wp.blockEditor;
    const { PanelBody, SelectControl, ToggleControl, TextControl, RangeControl, Button, ColorPicker } = wp.components;
    const { createElement, Fragment } = wp.element;
    const { useSelect } = wp.data;

    const SIZE_CLASS_MAP = {
        s: 'h3',
        m: 'h1',
        l: 'display-5',
        xl: 'display-3',
    };

    registerBlockType('bootstrap-theme/bs-hero', {
        apiVersion: 3,
        title: __('Bootstrap Hero', 'ileben-landing'),
        description: __('Hero con imagen destacada o manual, overlay, título adaptable y contenido interno.', 'ileben-landing'),
        icon: 'cover-image',
        category: 'ileben-landing',
        keywords: [__('hero', 'ileben-landing'), __('banner', 'ileben-landing'), __('featured', 'ileben-landing')],
        supports: {
            html: false,
            anchor: true,
        },
        attributes: {
            containerType: { type: 'string', default: 'container-fluid' },
            useFeaturedImage: { type: 'boolean', default: true },
            imageId: { type: 'number', default: 0 },
            imageUrl: { type: 'string', default: '' },
            imageAlt: { type: 'string', default: '' },
            objectFit: { type: 'string', default: 'cover' },
            objectPosition: { type: 'string', default: 'center center' },
            height: { type: 'string', default: '420px' },
            overlayColor: { type: 'string', default: '#000000' },
            overlayOpacity: { type: 'number', default: 40 },
            showTitle: { type: 'boolean', default: true },
            customTitle: { type: 'string', default: '' },
            titleTag: { type: 'string', default: 'h1' },
            titleSize: { type: 'string', default: 'm' },
            textColor: { type: 'string', default: 'text-white' },
            horizontalAlign: { type: 'string', default: 'center' },
            verticalAlign: { type: 'string', default: 'center' },
            className: { type: 'string', default: '' },
            anchor: { type: 'string', default: '' },
        },

        edit: function (props) {
            const { attributes, setAttributes } = props;
            const blockProps = useBlockProps();

            const editorData = useSelect(function (select) {
                const editor = select('core/editor');
                const core = select('core');
                const title = editor ? editor.getEditedPostAttribute('title') : '';
                const featuredId = editor ? editor.getEditedPostAttribute('featured_media') : 0;
                const media = featuredId && core ? core.getMedia(featuredId) : null;
                return {
                    postTitle: title || __('Título de la entrada', 'ileben-landing'),
                    featuredUrl: media && media.source_url ? media.source_url : '',
                };
            }, []);

            const activeImageUrl = attributes.useFeaturedImage
                ? (editorData.featuredUrl || attributes.imageUrl)
                : attributes.imageUrl;

            const displayTitle = attributes.customTitle && attributes.customTitle.trim() !== ''
                ? attributes.customTitle
                : editorData.postTitle;

            const titleClass = 'bs-hero-title ' + (SIZE_CLASS_MAP[attributes.titleSize] || 'h1') + ' ' + attributes.textColor + ' mb-0';
            const innerContentClass = attributes.containerType === 'container-fluid' ? 'container' : 'px-4';

            return createElement(
                Fragment,
                null,
                createElement(
                    InspectorControls,
                    null,
                    createElement(
                        PanelBody,
                        { title: __('Layout e Imagen', 'ileben-landing'), initialOpen: true },
                        createElement(SelectControl, {
                            label: __('Contenedor', 'ileben-landing'),
                            value: attributes.containerType,
                            options: [
                                { label: 'Container Fluid (Full)', value: 'container-fluid' },
                                { label: 'Container', value: 'container' },
                            ],
                            onChange: (value) => setAttributes({ containerType: value }),
                        }),
                        createElement(TextControl, {
                            label: __('Altura mínima (CSS)', 'ileben-landing'),
                            value: attributes.height,
                            help: __('Ej: 420px, 60vh, 30rem', 'ileben-landing'),
                            onChange: (value) => setAttributes({ height: value }),
                        }),
                        createElement(ToggleControl, {
                            label: __('Usar imagen destacada', 'ileben-landing'),
                            checked: attributes.useFeaturedImage,
                            onChange: (value) => setAttributes({ useFeaturedImage: value }),
                        }),
                        createElement(
                            MediaUploadCheck,
                            null,
                            createElement(MediaUpload, {
                                onSelect: (media) => setAttributes({
                                    imageId: media.id || 0,
                                    imageUrl: media.url || '',
                                    imageAlt: media.alt || '',
                                }),
                                allowedTypes: ['image'],
                                value: attributes.imageId,
                                render: ({ open }) => createElement(
                                    'div',
                                    { style: { marginBottom: '12px', display: 'flex', gap: '8px', flexWrap: 'wrap' } },
                                    createElement(
                                        Button,
                                        { variant: 'secondary', onClick: open },
                                        attributes.imageUrl
                                            ? __('Cambiar imagen fallback', 'ileben-landing')
                                            : __('Elegir imagen manual / fallback', 'ileben-landing')
                                    ),
                                    attributes.imageUrl && createElement(
                                        Button,
                                        {
                                            variant: 'link',
                                            isDestructive: true,
                                            onClick: () => setAttributes({ imageId: 0, imageUrl: '', imageAlt: '' }),
                                        },
                                        __('Quitar', 'ileben-landing')
                                    )
                                ),
                            })
                        ),
                        createElement(SelectControl, {
                            label: __('Ajuste de imagen (object-fit)', 'ileben-landing'),
                            value: attributes.objectFit,
                            options: [
                                { label: 'Cover', value: 'cover' },
                                { label: 'Contain', value: 'contain' },
                                { label: 'Fill', value: 'fill' },
                            ],
                            onChange: (value) => setAttributes({ objectFit: value }),
                        }),
                        createElement(SelectControl, {
                            label: __('Posición de imagen', 'ileben-landing'),
                            value: attributes.objectPosition,
                            options: [
                                { label: __('Centro', 'ileben-landing'), value: 'center center' },
                                { label: __('Arriba', 'ileben-landing'), value: 'center top' },
                                { label: __('Abajo', 'ileben-landing'), value: 'center bottom' },
                                { label: __('Izquierda', 'ileben-landing'), value: 'left center' },
                                { label: __('Derecha', 'ileben-landing'), value: 'right center' },
                                { label: __('Arriba Izquierda', 'ileben-landing'), value: 'left top' },
                                { label: __('Arriba Derecha', 'ileben-landing'), value: 'right top' },
                                { label: __('Abajo Izquierda', 'ileben-landing'), value: 'left bottom' },
                                { label: __('Abajo Derecha', 'ileben-landing'), value: 'right bottom' },
                            ],
                            onChange: (value) => setAttributes({ objectPosition: value }),
                        })
                    ),
                    createElement(
                        PanelBody,
                        { title: __('Título y Alineación', 'ileben-landing'), initialOpen: true },
                        createElement(ToggleControl, {
                            label: __('Mostrar título', 'ileben-landing'),
                            checked: attributes.showTitle,
                            onChange: (value) => setAttributes({ showTitle: value }),
                        }),
                        attributes.showTitle && createElement(TextControl, {
                            label: __('Título personalizado (opcional)', 'ileben-landing'),
                            value: attributes.customTitle,
                            help: __('Vacío = usa el título de la entrada.', 'ileben-landing'),
                            onChange: (value) => setAttributes({ customTitle: value }),
                        }),
                        attributes.showTitle && createElement(SelectControl, {
                            label: __('Tamaño del título', 'ileben-landing'),
                            value: attributes.titleSize,
                            options: [
                                { label: 'S (h3)', value: 's' },
                                { label: 'M (h1)', value: 'm' },
                                { label: 'L (display-5)', value: 'l' },
                                { label: 'XL (display-3)', value: 'xl' },
                            ],
                            onChange: (value) => setAttributes({ titleSize: value }),
                        }),
                        attributes.showTitle && createElement(SelectControl, {
                            label: __('Etiqueta HTML', 'ileben-landing'),
                            value: attributes.titleTag,
                            options: [
                                { label: 'H1', value: 'h1' },
                                { label: 'H2', value: 'h2' },
                            ],
                            onChange: (value) => setAttributes({ titleTag: value }),
                        }),
                        createElement(SelectControl, {
                            label: __('Color de texto', 'ileben-landing'),
                            value: attributes.textColor,
                            options: [
                                { label: __('Blanco', 'ileben-landing'), value: 'text-white' },
                                { label: __('Oscuro', 'ileben-landing'), value: 'text-dark' },
                            ],
                            onChange: (value) => setAttributes({ textColor: value }),
                        }),
                        createElement(SelectControl, {
                            label: __('Alineación horizontal', 'ileben-landing'),
                            value: attributes.horizontalAlign,
                            options: [
                                { label: __('Izquierda', 'ileben-landing'), value: 'start' },
                                { label: __('Centro', 'ileben-landing'), value: 'center' },
                                { label: __('Derecha', 'ileben-landing'), value: 'end' },
                            ],
                            onChange: (value) => setAttributes({ horizontalAlign: value }),
                        }),
                        createElement(SelectControl, {
                            label: __('Alineación vertical', 'ileben-landing'),
                            value: attributes.verticalAlign,
                            options: [
                                { label: __('Arriba', 'ileben-landing'), value: 'start' },
                                { label: __('Centro', 'ileben-landing'), value: 'center' },
                                { label: __('Abajo', 'ileben-landing'), value: 'end' },
                            ],
                            onChange: (value) => setAttributes({ verticalAlign: value }),
                        })
                    ),
                    createElement(
                        PanelBody,
                        { title: __('Overlay', 'ileben-landing'), initialOpen: false },
                        createElement(RangeControl, {
                            label: __('Opacidad (%)', 'ileben-landing'),
                            value: attributes.overlayOpacity,
                            min: 0,
                            max: 90,
                            step: 5,
                            onChange: (value) => setAttributes({ overlayOpacity: value }),
                        }),
                        createElement(ColorPicker, {
                            color: attributes.overlayColor,
                            onChange: (value) => setAttributes({ overlayColor: value }),
                            enableAlpha: false,
                        })
                    )
                ),
                createElement(
                    'section',
                    Object.assign({}, blockProps, {
                        className: [
                            'bs-hero',
                            attributes.containerType,
                            attributes.containerType === 'container-fluid' ? 'px-0' : '',
                            blockProps.className || '',
                        ].filter(Boolean).join(' '),
                    }),
                    createElement(
                        'div',
                        {
                            className: `bs-hero-inner position-relative overflow-hidden d-flex align-items-${attributes.verticalAlign} justify-content-${attributes.horizontalAlign}`,
                            style: {
                                minHeight: attributes.height || '420px',
                                backgroundColor: '#212529',
                            },
                        },
                        activeImageUrl && createElement('img', {
                            src: activeImageUrl,
                            alt: attributes.imageAlt || '',
                            className: `bs-hero-img position-absolute top-0 start-0 w-100 h-100 object-fit-${attributes.objectFit}`,
                            style: { objectPosition: attributes.objectPosition },
                        }),
                        attributes.overlayOpacity > 0 && createElement('div', {
                            className: 'bs-hero-overlay position-absolute top-0 start-0 w-100 h-100',
                            style: {
                                backgroundColor: attributes.overlayColor || '#000000',
                                opacity: (attributes.overlayOpacity || 0) / 100,
                            },
                        }),
                        createElement(
                            'div',
                            {
                                className: `bs-hero-content position-relative z-1 w-100 py-5 text-${attributes.horizontalAlign} ${attributes.textColor}`,
                            },
                            createElement(
                                'div',
                                { className: innerContentClass },
                                attributes.showTitle && createElement(
                                    attributes.titleTag === 'h2' ? 'h2' : 'h1',
                                    { className: titleClass },
                                    displayTitle
                                ),
                                createElement(
                                    'div',
                                    { className: 'bs-hero-extra mt-3' },
                                    createElement(InnerBlocks, {
                                        templateLock: false,
                                        placeholder: __('Bloques opcionales debajo del título (subtítulo, botón, fecha)...', 'ileben-landing'),
                                    })
                                )
                            )
                        )
                    )
                )
            );
        },

        save: function () {
            return createElement(InnerBlocks.Content);
        },
    });
})(window.wp);
