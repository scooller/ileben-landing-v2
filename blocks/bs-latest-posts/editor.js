/**
 * Latest Posts Block Editor
 */
(function (wp) {
    const { __ } = wp.i18n;
    const { registerBlockType } = wp.blocks;
    const { InspectorControls, useBlockProps } = wp.blockEditor;
    const { PanelBody, SelectControl, RangeControl, ToggleControl, CheckboxControl } = wp.components;
    const { createElement: h, Fragment } = wp.element;

    const getEditorData = () => (window.BOOTSTRAP_THEME_LATEST_POSTS && Array.isArray(window.BOOTSTRAP_THEME_LATEST_POSTS.postTypes))
        ? window.BOOTSTRAP_THEME_LATEST_POSTS.postTypes
        : [{ slug: 'post', label: __('Entradas', 'ileben-landing'), taxonomy: 'category', terms: [] }];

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
            enableCarousel: { type: 'boolean', default: true },
            showArrows: { type: 'boolean', default: true },
            showPagination: { type: 'boolean', default: false },
            loop: { type: 'boolean', default: false },
            showImage: { type: 'boolean', default: true },
            imageRatio: { type: 'string', default: '1x1' },
            showTitle: { type: 'boolean', default: true },
            linkPost: { type: 'boolean', default: true },
            showExcerpt: { type: 'boolean', default: true },
            excerptSource: { type: 'string', default: 'excerpt' },
            excerptWords: { type: 'number', default: 20 },
            showFrontCategoryFilter: { type: 'boolean', default: false },
            showFrontOrderFilter: { type: 'boolean', default: false }
        },

        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps({ className: 'p-3 border rounded bg-light' });
            const postTypes = getEditorData();
            const currentType = postTypes.find((t) => t.slug === attributes.postType) || postTypes[0];
            const terms = (currentType && Array.isArray(currentType.terms)) ? currentType.terms : [];
            const selectedCats = Array.isArray(attributes.categories) ? attributes.categories : [];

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
                            onChange: (v) => setAttributes({ postType: v, categories: [] })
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

                    h(PanelBody, { title: __('Contenido', 'ileben-landing'), initialOpen: false },
                        h(ToggleControl, {
                            label: __('Mostrar imagen destacada', 'ileben-landing'),
                            checked: attributes.showImage,
                            onChange: (v) => setAttributes({ showImage: v })
                        }),
                        attributes.showImage && h(SelectControl, {
                            __next40pxDefaultSize: true,
                            label: __('Proporción imagen (Bootstrap ratio)', 'ileben-landing'),
                            value: attributes.imageRatio,
                            options: [
                                { label: '1:1 (Cuadrada)', value: '1x1' },
                                { label: '4:3', value: '4x3' },
                                { label: '16:9', value: '16x9' },
                                { label: '21:9', value: '21x9' },
                                { label: __('Sin recorte (auto)', 'ileben-landing'), value: 'none' }
                            ],
                            onChange: (v) => setAttributes({ imageRatio: v })
                        }),
                        h(ToggleControl, {
                            label: __('Mostrar título', 'ileben-landing'),
                            checked: attributes.showTitle,
                            onChange: (v) => setAttributes({ showTitle: v })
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
                    h('div', { className: 'd-flex justify-content-between align-items-center mb-2' },
                        h('strong', {}, __('Últimas Entradas', 'ileben-landing')),
                        h('span', { className: 'badge bg-secondary' },
                            willCarousel ? __('Auto-Carousel', 'ileben-landing') : __('Grilla Bootstrap', 'ileben-landing')
                        )
                    ),
                    h('div', { className: 'small text-muted' },
                        `${currentType ? currentType.label : attributes.postType} · ` +
                        `${attributes.postsPerPage === 0 ? __('Todas', 'ileben-landing') : attributes.postsPerPage} ` +
                        `· ${attributes.columnsDesktop} cols · ${attributes.orderBy} (${attributes.order})` +
                        (selectedCats.length ? ` · ${selectedCats.length} cat.` : '') +
                        (attributes.showFrontCategoryFilter || attributes.showFrontOrderFilter ? ' · Filtros front' : '')
                    )
                )
            );
        },

        save: function () {
            return null;
        }
    });
})(window.wp);
