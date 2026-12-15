/**
 * Latest Posts Block Editor
 */
(function (wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, useBlockProps } = wp.blockEditor;
    const { PanelBody, SelectControl, RangeControl, ToggleControl, CheckboxControl, TextControl } = wp.components;
    const { createElement: h, Fragment } = wp.element;
    const ServerSideRender = wp.serverSideRender;

    const getEditorData = () => (window.BOOTSTRAP_THEME_LATEST_POSTS && Array.isArray(window.BOOTSTRAP_THEME_LATEST_POSTS.postTypes))
        ? window.BOOTSTRAP_THEME_LATEST_POSTS.postTypes
        : [{ slug: 'post', label: __('Entradas', 'ileben-landing'), taxonomy: 'category', terms: [], acfFields: [] }];

    registerBlockType('bootstrap-theme/bs-latest-posts', {
        apiVersion: 3,
        title: __('Últimas Entradas', 'ileben-landing'),
        description: __('Muestra las últimas X entradas en grilla Bootstrap o carousel automático.', 'ileben-landing'),
        icon: 'grid-view',
        category: 'ileben-landing',
        keywords: [__('entradas', 'ileben-landing'), __('posts', 'ileben-landing'), __('blog', 'ileben-landing'), __('carousel', 'ileben-landing')],
        attributes: {
            postType: { type: 'string', default: 'post' },
            categories: { type: 'array', default: [] },
            postsPerPage: { type: 'number', default: 6 },
            orderBy: { type: 'string', default: 'date' },
            order: { type: 'string', default: 'DESC' },
            columnsMobile: { type: 'number', default: 1 },
            columnsTablet: { type: 'number', default: 2 },
            columnsDesktop: { type: 'number', default: 3 },
            gutter: { type: 'number', default: 4 },
            enableCarousel: { type: 'boolean', default: true },
            showArrows: { type: 'boolean', default: true },
            showPagination: { type: 'boolean', default: false },
            loop: { type: 'boolean', default: false },
            showImage: { type: 'boolean', default: true },
            imageRatio: { type: 'string', default: '1x1' },
            imageFit: { type: 'string', default: 'cover' },
            imageHeight: { type: 'string', default: '' },
            categoryPosition: { type: 'string', default: 'none' },
            showTitle: { type: 'boolean', default: true },
            titlePosition: { type: 'string', default: 'body' },
            linkPost: { type: 'boolean', default: true },
            showExcerpt: { type: 'boolean', default: true },
            excerptPosition: { type: 'string', default: 'body' },
            excerptSource: { type: 'string', default: 'excerpt' },
            excerptWords: { type: 'number', default: 20 },
            topMetaField: { type: 'string', default: '' },
            topMetaIcon: { type: 'string', default: 'fa-solid fa-location-dot' },
            badgeMetaField: { type: 'string', default: '' },
            showFrontCategoryFilter: { type: 'boolean', default: false },
            showFrontOrderFilter: { type: 'boolean', default: false }
        },

        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps({ className: 'p-2 border rounded' });
            const postTypes = getEditorData();
            const currentType = postTypes.find((t) => t.slug === attributes.postType) || postTypes[0];
            const terms = (currentType && Array.isArray(currentType.terms)) ? currentType.terms : [];
            const acfFields = (currentType && Array.isArray(currentType.acfFields)) ? currentType.acfFields : [];
            const selectedCats = Array.isArray(attributes.categories) ? attributes.categories : [];

            const acfOptions = [{ label: __('Ninguno', 'ileben-landing'), value: '' }].concat(
                acfFields.map((f) => ({ label: `${f.label} (${f.name})`, value: f.name }))
            );

            const toggleCategory = (termId, checked) => {
                const next = checked
                    ? Array.from(new Set([...selectedCats, termId]))
                    : selectedCats.filter((id) => id !== termId);
                setAttributes({ categories: next });
            };

            const willCarousel = attributes.enableCarousel && (attributes.postsPerPage === 0 || attributes.postsPerPage > attributes.columnsDesktop);

            return h(Fragment, {},
                h(InspectorControls, {},
                    h(PanelBody, { title: __('Consulta', 'ileben-landing'), initialOpen: true },
                        h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Tipo de entrada', 'ileben-landing'),
                            value: attributes.postType,
                            options: postTypes.map((pt) => ({ label: pt.label, value: pt.slug })),
                            onChange: (v) => setAttributes({ postType: v, categories: [], topMetaField: '', badgeMetaField: '' })
                        }),
                        h(RangeControl, {
                            label: __('Cantidad de entradas (0 = todas)', 'ileben-landing'),
                            value: attributes.postsPerPage,
                            onChange: (v) => setAttributes({ postsPerPage: v }),
                            min: 0,
                            max: 24
                        }),
                        h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Ordenar por', 'ileben-landing'),
                            value: attributes.orderBy,
                            options: [
                                { label: __('Fecha', 'ileben-landing'), value: 'date' },
                                { label: __('Nombre', 'ileben-landing'), value: 'title' },
                                { label: __('Orden de menú', 'ileben-landing'), value: 'menu_order' }
                            ],
                            onChange: (v) => setAttributes({ orderBy: v })
                        }),
                        h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Dirección', 'ileben-landing'),
                            value: attributes.order,
                            options: [
                                { label: __('Descendente (DESC)', 'ileben-landing'), value: 'DESC' },
                                { label: __('Ascendente (ASC)', 'ileben-landing'), value: 'ASC' }
                            ],
                            onChange: (v) => setAttributes({ order: v })
                        }),
                        terms.length > 0 && h('div', { style: { marginTop: 12 } },
                            h('p', { style: { fontWeight: 600, marginBottom: 6 } }, __('Categorías (vacío = todas)', 'ileben-landing')),
                            terms.map((term) => h(CheckboxControl, {
                                key: term.id,
                                label: term.name,
                                checked: selectedCats.includes(term.id),
                                onChange: (checked) => toggleCategory(term.id, checked)
                            }))
                        )
                    ),

                    h(PanelBody, { title: __('Layout y Carousel', 'ileben-landing'), initialOpen: false },
                        h(RangeControl, {
                            label: __('Columnas móvil', 'ileben-landing'),
                            value: attributes.columnsMobile,
                            onChange: (v) => setAttributes({ columnsMobile: v }),
                            min: 1,
                            max: 4
                        }),
                        h(RangeControl, {
                            label: __('Columnas tablet', 'ileben-landing'),
                            value: attributes.columnsTablet,
                            onChange: (v) => setAttributes({ columnsTablet: v }),
                            min: 1,
                            max: 4
                        }),
                        h(RangeControl, {
                            label: __('Columnas desktop (umbral carousel)', 'ileben-landing'),
                            value: attributes.columnsDesktop,
                            onChange: (v) => setAttributes({ columnsDesktop: v }),
                            min: 1,
                            max: 6
                        }),
                        h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Espaciado entre elementos', 'ileben-landing'),
                            value: String(attributes.gutter ?? 4),
                            options: [
                                { label: __('Sin espacio (0)', 'ileben-landing'), value: '0' },
                                { label: '0.25rem (g-1)', value: '1' },
                                { label: '0.5rem (g-2)', value: '2' },
                                { label: '1rem (g-3)', value: '3' },
                                { label: '1.5rem (g-4)', value: '4' },
                                { label: '3rem (g-5)', value: '5' }
                            ],
                            onChange: (v) => setAttributes({ gutter: Number(v) })
                        }),
                        h(ToggleControl, {
                            label: __('Activar carousel si supera columnas desktop', 'ileben-landing'),
                            checked: attributes.enableCarousel,
                            onChange: (v) => setAttributes({ enableCarousel: v })
                        }),
                        attributes.enableCarousel && h(Fragment, {},
                            h(ToggleControl, {
                                label: __('Mostrar flechas', 'ileben-landing'),
                                checked: attributes.showArrows,
                                onChange: (v) => setAttributes({ showArrows: v })
                            }),
                            h(ToggleControl, {
                                label: __('Mostrar paginación', 'ileben-landing'),
                                checked: attributes.showPagination,
                                onChange: (v) => setAttributes({ showPagination: v })
                            }),
                            h(ToggleControl, {
                                label: __('Loop infinito', 'ileben-landing'),
                                checked: attributes.loop,
                                onChange: (v) => setAttributes({ loop: v })
                            })
                        )
                    ),

                    h(PanelBody, { title: __('Contenido y Posición', 'ileben-landing'), initialOpen: false },
                        h(ToggleControl, {
                            label: __('Mostrar imagen destacada', 'ileben-landing'),
                            checked: attributes.showImage,
                            onChange: (v) => setAttributes({ showImage: v })
                        }),
                        attributes.showImage && h(Fragment, {},
                            h(SelectControl, {
                                __next40pxDefaultSize: true,
                                label: __('Proporción imagen', 'ileben-landing'),
                                value: attributes.imageRatio,
                                options: [
                                    { label: '1:1 (Cuadrada)', value: '1x1' },
                                    { label: '3:4 (Vertical)', value: '3x4' },
                                    { label: '2:3 (Vertical alta)', value: '2x3' },
                                    { label: '9:16 (Portrait)', value: '9x16' },
                                    { label: '4:3', value: '4x3' },
                                    { label: '16:9', value: '16x9' },
                                    { label: '21:9', value: '21x9' },
                                    { label: __('Sin recorte (auto)', 'ileben-landing'), value: 'none' }
                                ],
                                onChange: (v) => setAttributes({ imageRatio: v })
                            }),
                            h(SelectControl, {
                                __next40pxDefaultSize: true,
                                label: __('Ajuste de imagen (object-fit)', 'ileben-landing'),
                                value: attributes.imageFit,
                                options: [
                                    { label: 'Cover', value: 'cover' },
                                    { label: 'Contain', value: 'contain' },
                                    { label: 'Fill', value: 'fill' }
                                ],
                                onChange: (v) => setAttributes({ imageFit: v })
                            }),
                            h(TextControl, {
                                label: __('Altura fija opcional (CSS)', 'ileben-landing'),
                                value: attributes.imageHeight,
                                help: __('Ej: 460px, 55vh (vacío = usa proporción).', 'ileben-landing'),
                                onChange: (v) => setAttributes({ imageHeight: v })
                            })
                        ),
                        h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Categoría', 'ileben-landing'),
                            value: attributes.categoryPosition,
                            options: [
                                { label: __('Ocultar', 'ileben-landing'), value: 'none' },
                                { label: __('Encima de la imagen (arriba)', 'ileben-landing'), value: 'overlay-top' },
                                { label: __('Fuera de la imagen (body)', 'ileben-landing'), value: 'body' }
                            ],
                            onChange: (v) => setAttributes({ categoryPosition: v })
                        }),
                        h(ToggleControl, {
                            label: __('Mostrar título', 'ileben-landing'),
                            checked: attributes.showTitle,
                            onChange: (v) => setAttributes({ showTitle: v })
                        }),
                        attributes.showTitle && h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Posición del título', 'ileben-landing'),
                            value: attributes.titlePosition,
                            options: [
                                { label: __('Fuera de la imagen (body)', 'ileben-landing'), value: 'body' },
                                { label: __('Dentro de la imagen (abajo)', 'ileben-landing'), value: 'overlay-bottom' },
                                { label: __('Dentro de la imagen (arriba)', 'ileben-landing'), value: 'overlay-top' }
                            ],
                            onChange: (v) => setAttributes({ titlePosition: v })
                        }),
                        h(ToggleControl, {
                            label: __('Enlazar imagen y título a la entrada', 'ileben-landing'),
                            checked: attributes.linkPost,
                            onChange: (v) => setAttributes({ linkPost: v })
                        }),
                        h(ToggleControl, {
                            label: __('Mostrar extracto / contenido', 'ileben-landing'),
                            checked: attributes.showExcerpt,
                            onChange: (v) => setAttributes({ showExcerpt: v })
                        }),
                        attributes.showExcerpt && h(Fragment, {},
                            h(SelectControl, {
                                __next40pxDefaultSize: true,
                                label: __('Posición del extracto', 'ileben-landing'),
                                value: attributes.excerptPosition,
                                options: [
                                    { label: __('Fuera de la imagen (body)', 'ileben-landing'), value: 'body' },
                                    { label: __('Dentro de la imagen (abajo)', 'ileben-landing'), value: 'overlay-bottom' }
                                ],
                                onChange: (v) => setAttributes({ excerptPosition: v })
                            }),
                            h(SelectControl, {
                                __next40pxDefaultSize: true,
                                label: __('Fuente del texto', 'ileben-landing'),
                                value: attributes.excerptSource,
                                options: [
                                    { label: __('Extracto (fallback contenido)', 'ileben-landing'), value: 'excerpt' },
                                    { label: __('Contenido', 'ileben-landing'), value: 'content' }
                                ],
                                onChange: (v) => setAttributes({ excerptSource: v })
                            }),
                            h(RangeControl, {
                                label: __('Máximo de palabras', 'ileben-landing'),
                                value: attributes.excerptWords,
                                onChange: (v) => setAttributes({ excerptWords: v }),
                                min: 5,
                                max: 100
                            })
                        )
                    ),

                    h(PanelBody, { title: __('Campos ACF Opcionales', 'ileben-landing'), initialOpen: false },
                        acfFields.length > 0
                            ? h(SelectControl, {
                                __next40pxDefaultSize: true,
                                label: __('Meta superior (ej. dirección)', 'ileben-landing'),
                                value: attributes.topMetaField,
                                options: acfOptions,
                                onChange: (v) => setAttributes({ topMetaField: v })
                            })
                            : h(TextControl, {
                                label: __('Meta superior (ACF key)', 'ileben-landing'),
                                value: attributes.topMetaField,
                                help: __('Ej: direccion (vacío = ocultar).', 'ileben-landing'),
                                onChange: (v) => setAttributes({ topMetaField: v })
                            }),
                        attributes.topMetaField && h(TextControl, {
                            label: __('Ícono FontAwesome (opcional)', 'ileben-landing'),
                            value: attributes.topMetaIcon,
                            help: __('Ej: fa-solid fa-location-dot', 'ileben-landing'),
                            onChange: (v) => setAttributes({ topMetaIcon: v })
                        }),
                        acfFields.length > 0
                            ? h(SelectControl, {
                                __next40pxDefaultSize: true,
                                label: __('Badge esquina superior derecha (ej. ICON/BEST)', 'ileben-landing'),
                                value: attributes.badgeMetaField,
                                options: acfOptions,
                                onChange: (v) => setAttributes({ badgeMetaField: v })
                            })
                            : h(TextControl, {
                                label: __('Badge esquina superior derecha (ACF key)', 'ileben-landing'),
                                value: attributes.badgeMetaField,
                                help: __('Soporta imagen ACF o texto corto.', 'ileben-landing'),
                                onChange: (v) => setAttributes({ badgeMetaField: v })
                            })
                    ),

                    h(PanelBody, { title: __('Filtros en Frontend', 'ileben-landing'), initialOpen: false },
                        h(ToggleControl, {
                            label: __('Mostrar filtro por categoría', 'ileben-landing'),
                            checked: attributes.showFrontCategoryFilter,
                            onChange: (v) => setAttributes({ showFrontCategoryFilter: v })
                        }),
                        h(ToggleControl, {
                            label: __('Mostrar selector de orden', 'ileben-landing'),
                            checked: attributes.showFrontOrderFilter,
                            onChange: (v) => setAttributes({ showFrontOrderFilter: v })
                        })
                    )
                ),

                h('div', blockProps,
                    h('div', { className: 'd-flex justify-content-between align-items-center mb-2 px-1' },
                        h('strong', { className: 'small' }, __('Últimas Entradas', 'ileben-landing')),
                        h('span', { className: 'badge bg-secondary' },
                            willCarousel ? __('Auto-Carousel (preview grilla)', 'ileben-landing') : __('Grilla Bootstrap', 'ileben-landing')
                        )
                    ),
                    ServerSideRender
                        ? h('div', { style: { pointerEvents: 'none' } },
                            h(ServerSideRender, {
                                block: 'bootstrap-theme/bs-latest-posts',
                                attributes: attributes,
                                EmptyResponsePlaceholder: () => h('div', { className: 'small text-muted p-3 text-center' },
                                    __('No hay entradas para esta selección.', 'ileben-landing')
                                )
                            })
                        )
                        : h('div', { className: 'small text-muted' },
                            `${currentType ? currentType.label : attributes.postType} · ` +
                            `${attributes.postsPerPage === 0 ? __('Todas', 'ileben-landing') : attributes.postsPerPage} ` +
                            `· ${attributes.columnsDesktop} cols · ${attributes.imageHeight || attributes.imageRatio}`
                        )
                )
            );
        },

        save: function () {
            return null;
        }
    });
})(window.wp);
