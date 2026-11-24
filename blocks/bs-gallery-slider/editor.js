/**
 * Gallery Slider Block Editor
 */
(function (wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } = wp.blockEditor;
    const { PanelBody, ToggleControl, Button, TextControl, SelectControl } = wp.components;
    const { createElement: h, Fragment } = wp.element;

    registerBlockType('bootstrap-theme/bs-gallery-slider', {
        apiVersion: 3,
        title: __('Gallery Slider', 'ileben-landing'),
        description: __('Slider de imágenes con caption (basado en Plantas Slider)', 'ileben-landing'),
        icon: 'images-alt2',
        category: 'ileben-landing',
        keywords: [__('slider'), __('gallery'), __('galeria')],
        attributes: {
            images: { type: 'array', default: [] },
            slidesPerViewMobile: { type: 'string', default: '1' },
            slidesPerViewTablet: { type: 'string', default: '2' },
            slidesPerViewDesktop: { type: 'string', default: '3' },
            centered: { type: 'boolean', default: true },
            navigationArrows: { type: 'boolean', default: true },
            paginationType: { type: 'string', default: 'bullets' },
            loop: { type: 'boolean', default: true },
            fancybox: { type: 'boolean', default: true },
            fitImage: { type: 'boolean', default: true },
            objectFit: { type: 'string', default: 'cover' },
            imageHeight: { type: 'string', default: '350px' }
        },

        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps();
            const images = attributes.images || [];
            const fitImage = attributes.fitImage !== undefined ? attributes.fitImage : true;
            const objectFit = attributes.objectFit || 'cover';
            const imageHeight = attributes.imageHeight || '350px';

            const setImages = (list) => setAttributes({ images: list });
            const update = (i, patch) => setImages(images.map((img, n) => (n === i ? { ...img, ...patch } : img)));
            const pick = (media) => setImages(media.map((m) => {
                const old = images.find((i) => i.id === m.id);
                return { id: m.id, url: m.url, alt: m.alt || '', caption: old ? old.caption : (m.caption || '') };
            }));
            const num = (key, label) => h(TextControl, {
                __next40pxDefaultSize: true, label, value: attributes[key],
                onChange: (v) => setAttributes({ [key]: v })
            });

            return h(Fragment, {},
                h(InspectorControls, {},
                    h(PanelBody, { title: __('Imágenes', 'ileben-landing') },
                        images.map((img, i) => h('div', { key: img.id || i, style: { marginBottom: 16 } },
                            h('img', { src: img.url, alt: '', style: { width: '100%', height: 80, objectFit: 'cover' } }),
                            h(TextControl, {
                                __next40pxDefaultSize: true, label: __('Caption', 'ileben-landing'),
                                value: img.caption || '', onChange: (v) => update(i, { caption: v })
                            }),
                            h(Button, { variant: 'link', isDestructive: true, onClick: () => setImages(images.filter((_, n) => n !== i)) }, __('Quitar', 'ileben-landing'))
                        ))
                    ),
                    h(PanelBody, { title: __('Slider', 'ileben-landing'), initialOpen: false },
                        h(ToggleControl, {
                            label: __('Centrado (active slide)', 'ileben-landing'),
                            help: __('Mantiene siempre la diapositiva activa en el centro', 'ileben-landing'),
                            checked: attributes.centered !== false,
                            onChange: (v) => setAttributes({ centered: v })
                        }),
                        num('slidesPerViewMobile', __('Slides móvil ("auto" o número)', 'ileben-landing')),
                        num('slidesPerViewTablet', __('Slides tablet ("auto" o número)', 'ileben-landing')),
                        num('slidesPerViewDesktop', __('Slides desktop ("auto" o número)', 'ileben-landing')),
                        h(ToggleControl, { label: __('Flechas', 'ileben-landing'), checked: attributes.navigationArrows, onChange: (v) => setAttributes({ navigationArrows: v }) }),
                        h(ToggleControl, { label: __('Loop', 'ileben-landing'), checked: attributes.loop, onChange: (v) => setAttributes({ loop: v }) }),
                        h(ToggleControl, { label: __('Abrir en Fancybox', 'ileben-landing'), checked: attributes.fancybox, onChange: (v) => setAttributes({ fancybox: v }) }),
                        h(SelectControl, {
                            __next40pxDefaultSize: true, label: __('Paginación', 'ileben-landing'), value: attributes.paginationType,
                            options: [
                                { label: 'Bullets', value: 'bullets' },
                                { label: 'Fracción', value: 'fraction' },
                                { label: 'Scrollbar', value: 'scrollbar' },
                                { label: __('Ninguna', 'ileben-landing'), value: 'none' }
                            ],
                            onChange: (v) => setAttributes({ paginationType: v })
                        }),
                        h(ToggleControl, {
                            label: __('Ajustar imagen', 'ileben-landing'),
                            help: __('Aplica object-fit y altura uniforme para evitar que se vea desordenado', 'ileben-landing'),
                            checked: fitImage,
                            onChange: (v) => setAttributes({ fitImage: v })
                        }),
                        fitImage && h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Ajuste (object-fit)', 'ileben-landing'),
                            value: objectFit,
                            options: [
                                { label: __('Cover (recortar y llenar)', 'ileben-landing'), value: 'cover' },
                                { label: __('Contain (ajustar sin recortar)', 'ileben-landing'), value: 'contain' },
                                { label: __('Fill (estirar)', 'ileben-landing'), value: 'fill' },
                                { label: __('Scale down (reducir si sobrepasa)', 'ileben-landing'), value: 'scale-down' }
                            ],
                            onChange: (v) => setAttributes({ objectFit: v })
                        }),
                        fitImage && h(TextControl, {
                            __next40pxDefaultSize: true,
                            label: __('Altura de imagen', 'ileben-landing'),
                            help: __('Ejemplo: 350px, 400px o 25rem', 'ileben-landing'),
                            value: attributes.imageHeight || '350px',
                            onChange: (v) => setAttributes({ imageHeight: v })
                        })
                    )
                ),
                h('div', blockProps,
                    h(MediaUploadCheck, {},
                        h(MediaUpload, {
                            multiple: 'add', gallery: true, allowedTypes: ['image'],
                            value: images.map((i) => i.id),
                            onSelect: pick,
                            render: ({ open }) => h(Button, { variant: 'primary', onClick: open },
                                images.length ? __('Editar galería', 'ileben-landing') : __('Seleccionar imágenes', 'ileben-landing'))
                        })
                    ),
                    h('div', { style: { display: 'flex', gap: 8, flexWrap: 'wrap', marginTop: 12 } },
                        images.map((img, i) => h('figure', { key: img.id || i, style: { margin: 0, width: 140, position: 'relative', overflow: 'hidden', borderRadius: 4 } },
                            h('img', { src: img.url, alt: img.alt, style: { width: '100%', height: fitImage ? '100px' : 'auto', objectFit: fitImage ? objectFit : 'unset', display: 'block' } }),
                            img.caption && h('figcaption', { style: { position: 'absolute', bottom: 0, left: 0, width: '100%', background: 'rgba(0,0,0,0.65)', color: '#fff', fontSize: 10, textAlign: 'center', padding: '3px 4px', textTransform: 'uppercase', letterSpacing: '0.08em', pointerEvents: 'none' } }, img.caption)
                        ))
                    )
                )
            );
        },

        save: () => null
    });
})(window.wp);
