/**
 * Bootstrap Parallax Container Block Editor
 */

(function(wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, InnerBlocks, useBlockProps, MediaUpload } = wp.blockEditor;
    const { PanelBody, RangeControl, ToggleControl, TextControl, SelectControl } = wp.components;
    const { createElement, Fragment, useState } = wp.element;

    registerBlockType('bootstrap-theme/bs-parallax', {
        apiVersion: 3,
        title: __('Bootstrap Parallax Container', 'ileben-landing'),
        description: __('Container with parallax scroll effect - use this to wrap elements', 'ileben-landing'),
        icon: 'format-image',
        category: 'ileben-landing',
        keywords: [__('parallax'), __('container'), __('scroll'), __('effect')],
        
        attributes: {
            enableParallax: {
                type: 'boolean',
                default: true
            },
            parallaxContent: {
                type: 'boolean',
                default: false
            },
            parallaxSpeed: {
                type: 'number',
                default: 0.5
            },
            parallaxStart: {
                type: 'string',
                default: 'top bottom'
            },
            parallaxEnd: {
                type: 'string',
                default: 'bottom top'
            },
            preview: {
                type: 'boolean',
                default: false
            },
            bgImageId: {
                type: 'number',
                default: 0
            },
            bgImageUrl: {
                type: 'string',
                default: ''
            },
            bgVideoId: {
                type: 'number',
                default: 0
            },
            bgVideoUrl: {
                type: 'string',
                default: ''
            },
            bgImageMobileId: {
                type: 'number',
                default: 0
            },
            bgImageMobileUrl: {
                type: 'string',
                default: ''
            },
            bgVideoMobileId: {
                type: 'number',
                default: 0
            },
            bgVideoMobileUrl: {
                type: 'string',
                default: ''
            },
            overlayColor: {
                type: 'string',
                default: '#000000'
            },
            overlayOpacity: {
                type: 'number',
                default: 50
            },
            height: {
                type: 'number',
                default: 0
            },
            heightMobile: {
                type: 'number',
                default: 0
            },            
            showMarkers: {
                type: 'boolean',
                default: false
            },
            enableBlur: {
                type: 'boolean',
                default: true
            },
            bgSize: {
                type: 'string',
                default: 'cover'
            },
            bgPosition: {
                type: 'string',
                default: 'center center'
            }
        },
        example: {
            attributes: {
                preview: true
            }
        },
        
        edit: function(props) {
            const { attributes, setAttributes } = props;
            const [mediaTab, setMediaTab] = useState('desktop');
            const blockProps = useBlockProps({
                className: 'bs-parallax-container'
            });

            if (attributes.preview) {
                return createElement('img', {
                    src: '/wp-content/themes/bootstrap-theme/blocks/bs-parallax/example.png',
                    alt: __('Parallax container preview', 'ileben-landing'),
                    style: { width: '100%', height: 'auto', display: 'block' }
                });
            }

            const isMobileTab = mediaTab === 'mobile';
            const hasMobileMedia = Boolean(attributes.bgImageMobileUrl || attributes.bgVideoMobileUrl);
            const hasAnyMedia = Boolean(attributes.bgImageUrl || attributes.bgVideoUrl || hasMobileMedia);
            const activeImageId = isMobileTab ? attributes.bgImageMobileId : attributes.bgImageId;
            const activeImageUrl = isMobileTab ? attributes.bgImageMobileUrl : attributes.bgImageUrl;
            const activeVideoId = isMobileTab ? attributes.bgVideoMobileId : attributes.bgVideoId;
            const activeVideoUrl = isMobileTab ? attributes.bgVideoMobileUrl : attributes.bgVideoUrl;
            const previewVideoUrl = (isMobileTab && hasMobileMedia) ? attributes.bgVideoMobileUrl : attributes.bgVideoUrl;
            const previewImageUrl = (isMobileTab && hasMobileMedia) ? attributes.bgImageMobileUrl : attributes.bgImageUrl;
            const setMedia = (type, media) => {
                if (type === 'image') {
                    setAttributes(isMobileTab
                        ? { bgImageMobileId: media ? media.id : 0, bgImageMobileUrl: media ? media.url : '' }
                        : { bgImageId: media ? media.id : 0, bgImageUrl: media ? media.url : '' }
                    );
                } else {
                    setAttributes(isMobileTab
                        ? { bgVideoMobileId: media ? media.id : 0, bgVideoMobileUrl: media ? media.url : '' }
                        : { bgVideoId: media ? media.id : 0, bgVideoUrl: media ? media.url : '' }
                    );
                }
            };

            return createElement(Fragment, {},
                createElement(InspectorControls, {},
                    createElement(PanelBody, 
                        { title: __('Parallax Settings', 'ileben-landing') },
                        
                        createElement(ToggleControl, {
                            label: __('Enable Parallax', 'ileben-landing'),
                            help: __('Add parallax scroll effect to this container', 'ileben-landing'),
                            checked: attributes.enableParallax,
                            onChange: (value) => setAttributes({ enableParallax: value })
                        }),

                        attributes.enableParallax && createElement(ToggleControl, {
                            label: __('Parallax Content', 'ileben-landing'),
                            help: __('El contenido también se mueve con el parallax (efecto real)', 'ileben-landing'),
                            checked: attributes.parallaxContent,
                            onChange: (value) => setAttributes({ parallaxContent: value })
                        }),

                        attributes.enableParallax && createElement(RangeControl, {
                            __next40pxDefaultSize: true, label: __('Parallax Speed', 'ileben-landing'),
                            value: attributes.parallaxSpeed,
                            min: 0.1,
                            max: 2,
                            step: 0.1,
                            onChange: (value) => setAttributes({ parallaxSpeed: value })
                        }),

                        attributes.enableParallax && createElement(TextControl, {
                            __next40pxDefaultSize: true, label: __('Start (ScrollTrigger start)', 'ileben-landing'),
                            help: __('Formato "top center", "center center", etc.', 'ileben-landing'),
                            value: attributes.parallaxStart,
                            onChange: (value) => setAttributes({ parallaxStart: value || 'top center' })
                        }),

                        attributes.enableParallax && createElement(TextControl, {
                            __next40pxDefaultSize: true, label: __('End (ScrollTrigger end)', 'ileben-landing'),
                            help: __('Formato "bottom center", "center center", etc.', 'ileben-landing'),
                            value: attributes.parallaxEnd,
                            onChange: (value) => setAttributes({ parallaxEnd: value || 'bottom center' })
                        }),

                        createElement(RangeControl, {
                            __next40pxDefaultSize: true, label: __('Height Desktop (dvh)', 'ileben-landing'),
                            help: __('0 = auto (se ajusta al contenido)', 'ileben-landing'),
                            value: attributes.height || 0,
                            min: 0,
                            max: 100,
                            step: 0.5,
                            onChange: (value) => setAttributes({ height: value || 0 })
                        }),

                        createElement(RangeControl, {
                            __next40pxDefaultSize: true, label: __('Height Mobile (dvh)', 'ileben-landing'),
                            help: __('0 = usa la misma altura que Desktop (< 768px)', 'ileben-landing'),
                            value: attributes.heightMobile || 0,
                            min: 0,
                            max: 100,
                            step: 0.5,
                            onChange: (value) => setAttributes({ heightMobile: value || 0 })
                        }),                        

                        attributes.enableParallax && createElement(ToggleControl, {
                            label: __('Ver marcadores', 'ileben-landing'),
                            help: __('Muestra los marcadores de GSAP ScrollTrigger (start/end)', 'ileben-landing'),
                            checked: attributes.showMarkers,
                            onChange: (value) => setAttributes({ showMarkers: value })
                        })
                    ),

                    createElement(PanelBody,
                        { title: __('Background Media', 'ileben-landing'), initialOpen: false },
                        createElement('div', { style: { display: 'flex', gap: '6px', marginBottom: '12px' } },
                            createElement('button', {
                                type: 'button',
                                className: 'components-button is-small ' + (!isMobileTab ? 'is-primary' : 'is-secondary'),
                                onClick: () => setMediaTab('desktop')
                            }, __('Desktop', 'ileben-landing')),
                            createElement('button', {
                                type: 'button',
                                className: 'components-button is-small ' + (isMobileTab ? 'is-primary' : 'is-secondary'),
                                onClick: () => setMediaTab('mobile')
                            }, __('Mobile (< 768px)', 'ileben-landing') + (hasMobileMedia ? ' •' : ''))
                        ),
                        isMobileTab && createElement('p', { className: 'components-base-control__help', style: { marginTop: 0, marginBottom: '10px' } },
                            __('Opcional. Si está vacío, usa el fondo de Desktop.', 'ileben-landing')
                        ),
                        createElement(MediaUpload, {
                            label: __('Background Image', 'ileben-landing'),
                            onSelect: (media) => setMedia('image', media),
                            allowedTypes: ['image'],
                            value: activeImageId,
                            render: ({ open }) => createElement('div', {},
                                activeImageUrl ? createElement('div', { style: { marginBottom: '10px' } },
                                    createElement('img', {
                                        src: activeImageUrl,
                                        style: { maxWidth: '100%', height: 'auto', borderRadius: '4px', display: 'block', marginBottom: '5px' }
                                    }),
                                    createElement('div', null,
                                        createElement('button', { type: 'button', className: 'components-button is-secondary is-small', onClick: open }, __('Replace Image', 'ileben-landing')),
                                        createElement('button', {
                                            type: 'button',
                                            className: 'components-button is-link is-destructive is-small',
                                            style: { marginLeft: '10px' },
                                            onClick: () => setMedia('image', null)
                                        }, __('Remove', 'ileben-landing'))
                                    )
                                ) : createElement('button', { type: 'button', className: 'components-button is-secondary', onClick: open }, __('Select Background Image', 'ileben-landing'))
                            )
                        }),
                        createElement('div', { style: { marginTop: '12px', marginBottom: '12px' } },
                            createElement(MediaUpload, {
                                label: __('Background Video', 'ileben-landing'),
                                onSelect: (media) => setMedia('video', media),
                                allowedTypes: ['video'],
                                value: activeVideoId,
                                render: ({ open }) => createElement('div', {},
                                    activeVideoUrl ? createElement('div', { style: { marginBottom: '10px' } },
                                        createElement('video', {
                                            key: activeVideoUrl,
                                            src: activeVideoUrl,
                                            muted: true,
                                            playsInline: true,
                                            controls: true,
                                            style: { maxWidth: '100%', height: 'auto', borderRadius: '4px', display: 'block', marginBottom: '5px' }
                                        }),
                                        createElement('div', null,
                                            createElement('button', { type: 'button', className: 'components-button is-secondary is-small', onClick: open }, __('Replace Video', 'ileben-landing')),
                                            createElement('button', {
                                                type: 'button',
                                                className: 'components-button is-link is-destructive is-small',
                                                style: { marginLeft: '10px' },
                                                onClick: () => setMedia('video', null)
                                            }, __('Remove', 'ileben-landing'))
                                        )
                                    ) : createElement('button', { type: 'button', className: 'components-button is-secondary', onClick: open }, __('Select Background Video', 'ileben-landing'))
                                )
                            }),
                            createElement('p', { className: 'components-base-control__help', style: { marginTop: '4px' } }, __('Video MP4/WebM. Sobrescribe la imagen si ambos existen.', 'ileben-landing'))
                        ),
                        hasAnyMedia && createElement(SelectControl, {
                            __next40pxDefaultSize: true, label: __('Background Size (Fit)', 'ileben-landing'),
                            value: attributes.bgSize || 'cover',
                            options: [
                                { label: __('Cover', 'ileben-landing'), value: 'cover' },
                                { label: __('Contain', 'ileben-landing'), value: 'contain' },
                                { label: __('Auto', 'ileben-landing'), value: 'auto' },
                                { label: __('100% 100% (Fill)', 'ileben-landing'), value: '100% 100%' }
                            ],
                            onChange: (value) => setAttributes({ bgSize: value })
                        }),
                        hasAnyMedia && createElement(SelectControl, {
                            __next40pxDefaultSize: true, label: __('Background Position', 'ileben-landing'),
                            value: attributes.bgPosition || 'center center',
                            options: [
                                { label: __('Center Center', 'ileben-landing'), value: 'center center' },
                                { label: __('Center Top', 'ileben-landing'), value: 'center top' },
                                { label: __('Center Bottom', 'ileben-landing'), value: 'center bottom' },
                                { label: __('Left Top', 'ileben-landing'), value: 'left top' },
                                { label: __('Left Center', 'ileben-landing'), value: 'left center' },
                                { label: __('Left Bottom', 'ileben-landing'), value: 'left bottom' },
                                { label: __('Right Top', 'ileben-landing'), value: 'right top' },
                                { label: __('Right Center', 'ileben-landing'), value: 'right center' },
                                { label: __('Right Bottom', 'ileben-landing'), value: 'right bottom' }
                            ],
                            onChange: (value) => setAttributes({ bgPosition: value })
                        })
                    ),

                    createElement(PanelBody,
                        { title: __('Blur Effect', 'ileben-landing'), initialOpen: false },
                        createElement(ToggleControl, {
                            label: __('Enable Blur', 'ileben-landing'),
                            help: __('Aplica un efecto blur al background del parallax', 'ileben-landing'),
                            checked: attributes.enableBlur,
                            onChange: (value) => setAttributes({ enableBlur: value })
                        })
                    ),

                    createElement(PanelBody,
                        { title: __('Overlay', 'ileben-landing'), initialOpen: false },
                        createElement(TextControl, {
                            __next40pxDefaultSize: true, label: __('Overlay Color', 'ileben-landing'),
                            help: __('Hex color, ej: #000000 o rgba(0,0,0,0.5)', 'ileben-landing'),
                            value: attributes.overlayColor,
                            onChange: (value) => setAttributes({ overlayColor: value })
                        }),
                        createElement(RangeControl, {
                            __next40pxDefaultSize: true, label: __('Overlay Opacity (%)', 'ileben-landing'),
                            value: attributes.overlayOpacity,
                            min: 0,
                            max: 100,
                            step: 5,
                            onChange: (value) => setAttributes({ overlayOpacity: value })
                        })
                    )
                ),
                
                createElement('div',
                    Object.assign({}, blockProps, {
                        'data-parallax': attributes.enableParallax ? 'true' : 'false',
                        'data-parallax-markers': attributes.showMarkers ? 'true' : 'false',
                        'data-parallax-blur': attributes.enableBlur ? 'true' : 'false',
                        className: ['bs-parallax-container', blockProps.className, attributes.className].filter(Boolean).join(' '),
                        style: {
                            ...blockProps.style,
                            position: 'relative',
                            overflow: 'hidden',
                            height: attributes.height > 0 ? attributes.height + 'dvh' : 'auto',
                            minHeight: attributes.height > 0 ? undefined : '160px'
                        }
                    }),
                    // Background layer — video or image
                    createElement('div', {
                        'data-parallax-bg': 'true',
                        className: 'bs-parallax-bg',
                        style: { position: 'absolute', top: '-10%', left: 0, right: 0, bottom: '-10%', width: '100%', height: '120%', zIndex: 0, pointerEvents: 'none' }
                    },
                        previewVideoUrl ?
                            createElement('video', {
                                key: previewVideoUrl,
                                className: 'bs-parallax-video',
                                autoPlay: true, muted: true, loop: true, playsInline: true,
                                style: {
                                    width: '100%',
                                    height: '100%',
                                    objectFit: ({ '100% 100%': 'fill', auto: 'none', contain: 'contain', cover: 'cover' }[attributes.bgSize || 'cover'] || 'cover'),
                                    objectPosition: attributes.bgPosition || 'center center',
                                    display: 'block'
                                }
                            }, createElement('source', { src: previewVideoUrl }))
                        : previewImageUrl ?
                            createElement('div', {
                                className: 'bs-parallax-image' + (attributes.enableBlur ? ' has-blur' : ''),
                                style: {
                                    width: '100%',
                                    height: '100%',
                                    backgroundImage: 'url(' + previewImageUrl + ')',
                                    backgroundSize: attributes.bgSize || 'cover',
                                    backgroundPosition: attributes.bgPosition || 'center center',
                                    backgroundRepeat: 'no-repeat'
                                }
                            })
                        :
                            createElement('div', {
                                style: { width: '100%', height: '100%', backgroundColor: '#e9ecef', display: 'flex', alignItems: 'center', justifyContent: 'center', color: '#adb5bd', fontSize: '13px' }
                            }, __('No background media selected', 'ileben-landing'))
                    ),
                    // Overlay layer
                    attributes.overlayOpacity > 0 ?
                        createElement('div', {
                            className: 'bs-parallax-overlay',
                            style: { position: 'absolute', top: 0, left: 0, right: 0, bottom: 0, backgroundColor: attributes.overlayColor, opacity: attributes.overlayOpacity / 100, zIndex: 1, pointerEvents: 'none' }
                        })
                    : null,
                    // Content layer
                    createElement('div', {
                        'data-parallax-content': 'true',
                        'data-parallax-content-move': attributes.parallaxContent ? 'true' : 'false',
                        className: 'bs-parallax-content',
                        style: { position: 'relative', zIndex: 2, padding: '20px', height: attributes.height > 0 ? attributes.height + 'dvh' : 'auto', display: 'flex', flexDirection: 'column', justifyContent: 'center' }
                    },
                        createElement('div', { style: { fontSize: '11px', color: '#0073aa', marginBottom: '8px', opacity: 0.7 } },
                            attributes.enableParallax ?
                                '∞ Parallax ' + attributes.parallaxSpeed.toFixed(1) + 'x'
                            : '○ Parallax off'
                        ),
                        createElement(InnerBlocks, {
                            placeholder: __('Add content inside parallax container...', 'ileben-landing')
                        })
                    )
                )
            );
        },

        save: function() {
            return createElement(InnerBlocks.Content);
        }
    });

})(window.wp);