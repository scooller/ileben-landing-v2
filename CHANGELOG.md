# Changelog

Todos los cambios relevantes en el tema ileben-landing-v2 se documentan aquí.

## [Unreleased]

## [0.26.0] - 2026-12-30

### Added
- **Background Media Desktop/Mobile en `bs-parallax` (`blocks/bs-parallax/editor.js`, `blocks/bs-parallax/block.php`)**: Agregado selector Desktop / Mobile (`< 768px`) en el panel *Background Media* para elegir imagen o video independiente para mobile (`bgImageMobileId/Url`, `bgVideoMobileId/Url`), con vista previa por pestaña en el editor y renderizado responsivo usando clases nativas de Bootstrap (`d-none d-md-block` / `d-md-none`) con fallback automático a Desktop.

### Fixed
- **Menú móvil fuera de ancho y cierre (`assets/scss/_components.scss`, `assets/js/nav.js`, `template-parts/header/navbar.php`)**: Aplicado posicionamiento `position: fixed` full-width bajo `< 992px` (`lg`) tanto a headers sólidos como `.glass` usando `--site-header-height`, alineado el botón toggler con `justify-content-end`, y agregado cierre automático al hacer clic fuera del menú, presionar `Escape` o pulsar enlaces (sin cerrar dropdowns).

## [0.25.0] - 2026-12-16

### Added
- **Toggle `Usar como Parallax Trigger` en `bs-container` (`blocks/bs-container/`)**: Agregado atributo booleano `parallaxTrigger` en *Container Settings* que añade automáticamente la clase `.parallax-trigger`.

## [0.24.0] - 2026-12-16

### Added
- **Trigger padre `.parallax-trigger` (`assets/scss/_parallax.scss`, `assets/js/parallax.js`)**: Permite enlazar `bs-parallax` al scroll de cualquier contenedor padre agregando la clase `parallax-trigger` al ancestro (`view-timeline: --bs-parallax-parent` en CSS Scroll-Driven + `el.closest('.parallax-trigger')` en el fallback GSAP).

## [0.23.0] - 2026-12-16

### Changed
- **Altura `auto` por defecto en `bs-parallax` (`blocks/bs-parallax/`, `assets/scss/_parallax.scss`)**: Cambiado el valor por defecto de `height` de `25dvh` a `0` (`auto`, se ajusta al contenido), manteniendo soporte de `dvh` en Desktop y Mobile cuando se configura un valor `> 0`.

## [0.22.1] - 2026-12-16

### Fixed
- **Movimiento parallax visible y propiedades longhand (`assets/scss/_parallax.scss`, `assets/js/parallax.js`)**: Reemplazado el shorthand `animation:` por propiedades explícitas (`animation-name`, `animation-duration: auto`, `animation-timeline`, `animation-range`), ampliado el recorrido del fondo (`top/bottom: -30%`, `±18%`) e invertida la dirección de `bs-parallax-content-move` (`+Y → -Y`) para que el fondo y el contenido generen profundidad real en vez de anularse.
- **Bloques permitidos en `bs-parallax` (`blocks/bs-parallax/editor.js`)**: Eliminada la restricción `allowedBlocks` en `InnerBlocks` para que acepte cualquier bloque (igual que `bs-container`).

## [0.22.0] - 2026-12-16

### Added
- **Altura Mobile en `bs-parallax` (`blocks/bs-parallax/`, `assets/scss/_parallax.scss`)**: Agregado control `heightMobile` (`dvh`, `0` = igual a desktop) aplicado bajo `< 768px` vía `--parallax-height-mobile`.

### Fixed
- **CSS Scroll-Driven Parallax bloqueado por `overflow-x: hidden` (`assets/scss/_base.scss`, `assets/scss/_parallax.scss`)**: Cambiado `html, body { overflow-x: hidden; }` a `overflow-x: clip;` y eliminado `overflow: hidden` redundante en `.bs-parallax-container` para evitar que `body` cree un scroll container que desconecta `view-timeline` / `animation-timeline: view()`.

## [0.21.0] - 2026-12-16

### Changed
- **Selector de medios y fit (`cover`/`contain`) para imagen y video en `bs-parallax` (`blocks/bs-parallax/editor.js`, `blocks/bs-parallax/block.php`)**: Reemplazado `Background Video URL` por `MediaUpload` (`allowedTypes: ['video']`) con vista previa y atributo `bgVideoId`; habilitados `Background Size (Fit)` (`cover`, `contain`, `auto`, `100% 100%`) y `Background Position` tanto para imagen como para video (`object-fit` + `object-position`).
- **Parallax CSS Scroll-Driven siempre activo + fallback GSAP ScrollTrigger (`assets/scss/_parallax.scss`, `assets/js/parallax.js`)**: Habilitado CSS Scroll-Driven Animations también en mobile (`prefers-reduced-motion: no-preference`) y reemplazado el fallback JS manual por GSAP ScrollTrigger (cargado únicamente cuando el navegador no soporta `animation-timeline: view()` y `animation-range: entry`).

## [0.20.1] - 2026-12-16

### Fixed
- **Divisor vertical en `bs-list-group` con `Always Horizontal` (`assets/scss/_components.scss`)**: Excluido `.list-group-horizontal` del quiebre mobile (`< 768px`) para que el divisor vertical se mantenga al costado derecho en lugar de pasar abajo.

## [0.20.0] - 2026-12-16

### Added
- **Selector visual de íconos Font Awesome (`blocks/fa-icon-picker.js`, `blocks/blocks.php`)**: Componente compartido `IlebenFaIconPicker` que carga el catálogo completo free de `ILEBEN_FA_VERSION` (`7.3.1`, ~2.883 íconos Solid/Regular/Brands) desde jsDelivr con caché en `sessionStorage`, buscador, filtro de estilo y fallback offline; integrado en los 8 bloques con ícono (`bs-tab-pane`, `bs-button`, `bs-fa-icon`, `bs-amenity-item`, `bs-entorno-poi`, `bs-masterplan-hotspot`, `bs-divider`, `bs-latest-posts`).

## [0.19.1] - 2026-12-16

### Changed
- **Font Awesome 7.3.1 (`functions.php`)**: Actualizado `ILEBEN_FA_VERSION` de `7.2.0` a `7.3.1`.

## [0.19.0] - 2026-12-16

### Added
- **Ícono Font Awesome en `bs-tabs` / `bs-tab-pane` (`blocks/bs-tabs/block.php`, `blocks/bs-tab-pane/`)**: Agregado panel *Icon* (`icon` + `iconPosition` `left`/`right`, igual que `bs-button`) para tabs normales y tabs con URL.

## [0.18.0] - 2026-12-16

### Added
- **Tab como enlace URL en `bs-tabs` / `bs-tab-pane` (`blocks/bs-tabs/block.php`, `blocks/bs-tab-pane/`)**: Agregados campos opcionales `linkUrl` y `openInNewTab` en `bs-tab-pane`; cuando se ingresa una URL, el tab se renderiza como `<a class="nav-link" href="...">` (sin panel vacío y omitido por las flechas laterales).

## [0.17.1] - 2026-12-16

### Fixed
- **Legibilidad de `bs-row` anidados en el editor (`assets/scss/editor.scss`, `dist/assets/editor.css`)**: Corregidos márgenes horizontales positivos en `.row`/`bs-row`, reducido padding de bloques anidados dentro de `bs-column` y agregado `min-width: 180px; flex-grow: 1` en columnas dentro de `bs-row` anidados para que hagan wrap automático a ancho editable.

## [0.17.0] - 2026-12-15

### Added
- **Nuevo bloque `bs-price-compare` (`blocks/bs-price-compare/`)**: Bloque Gutenberg "Precio Antes / Después" con textos editables inline (`RichText`), tachado diagonal personalizable (`strikeColor`), orientación independiente para desktop y mobile (`horizontal` / `vertical`) y tamaño de fuente responsive (`fontSizeDesktop` / `fontSizeMobile`).

## [0.16.1] - 2026-12-15

### Changed
- **Bootstrap 5.3.9 (`package.json`, `functions.php`)**: Actualizado Bootstrap de `5.3.8` (npm) / `5.3.3` (CDN) a `5.3.9` en ambos lados.

### Fixed
- **Íconos/imágenes en `.list-group-item.d-flex` (`assets/scss/_components.scss`, `assets/scss/editor.scss`)**: Agregado `flex-shrink: 0` a `> .wp-block-image` / `> figure` para evitar que Flexbox comprima los íconos cuando el texto adyacente salta a varias líneas.

## [0.16.0] - 2026-12-15

### Added
- **Tamaño de fuente Mobile en `core/paragraph` (`blocks/core-blocks-extension.js`, `inc/core-blocks-animation.php`, `assets/scss/_base.scss`)**: Agregado panel *Tamaño de fuente (Mobile)* con `FontSizePicker` que inyecta `.has-mobile-font-size` y `--ileben-mobile-font-size` vía `WP_HTML_Tag_Processor` para sobrescribir el tamaño en `< 768px`.

## [0.15.0] - 2026-12-15

### Added
- **Tamaño de fuente Desktop y Mobile en `bs-list-group` (`blocks/bs-list-group/`, `assets/scss/_components.scss`)**: Agregado panel *Tipografía* con controles nativos `FontSizePicker` para `fontSizeDesktop` (`--bs-list-group-font-size`) y `fontSizeMobile` (`--bs-list-group-font-size-mobile` bajo `< 768px` con fallback automático al valor desktop).

## [0.14.1] - 2026-12-15

### Fixed
- **Variable CSS indefinida en `.list-group-item` (`assets/scss/_components.scss`)**: Agregado fallback `inherit` en `font-size: var(--bs-list-group-font-size, inherit)` para evitar valores indefinidos en listas sin `.list-group-unstyled` ni `.list-dots`.

## [0.14.0] - 2026-12-15

### Added
- **Grid de 2 columnas en mobile para `bs-list-group` (`blocks/bs-list-group/`, `assets/scss/_components.scss`)**: Agregado toggle `mobileGrid2` ("Grid 2 columnas en mobile") que aplica `.list-group-mobile-grid-2` (`display: grid; grid-template-columns: repeat(2, minmax(0, 1fr))` bajo `md` / `< 768px`).

## [0.13.0] - 2026-12-15

### Added
- **Integración de marcajes `utm-tag-leben` en bloques**:
  - `bs-button`: agregado selector `utmEvent` que emite `data-utm-event` (`brochure_download`, `tour_virtual_click`, `cotizar_click`, `schedule_visit`, `map_click`, `wa_link`, `click_email`, `click_phone`, `reserve_click`, `checkout_start`).
  - `bs-asesores`: teléfono y email de texto convertidos en enlaces `<a class="link_telefono" href="tel:...">` y `<a class="link_email" href="mailto:...">`.
  - `bs-plantas-slider` (`assets/js/plantas-filter.js`): dispara `window.utmTagLeben?.track('plant_filter')` al cambiar filtros.
  - `bs-cart`: agregado `data-utm-event="checkout_start"` al botón de Checkout.

### Fixed
- **Marcaje `video_play` en `bs-video` (`blocks/bs-video/block.php`)**: Agregada clase `bs-video` al wrapper para que el evento dispare incluso sin máscara ni overlay.

## [0.12.1] - 2026-12-15

### Changed
- **Espaciado en `rem` reales en `bs-latest-posts` (`blocks/bs-latest-posts/block.php`, `blocks/bs-latest-posts/latest-posts.js`)**: Reemplazado `data-space-between` en `px` fijos por `data-space-between-rem` convertido en cliente según `getComputedStyle(document.documentElement).fontSize` para respetar la escala `rem` en mobile y accesibilidad.
- **Limpieza DOM moderna en `bs-plantas-showcase` (`blocks/bs-plantas-showcase/showcase.js`)**: Reemplazado `inner.innerHTML = ''` por `inner.replaceChildren()` para evitar HTML parsing innecesario y compatibilidad con Trusted Types.

## [0.12.0] - 2026-12-15

### Added
- **Espaciado configurable en `bs-latest-posts` (`blocks/bs-latest-posts/`)**: Agregado selector `gutter` (`0`–`5`, default `4`) en el panel *Layout y Carousel* que aplica `g-{n}` en modo grilla y `data-space-between` (`0/4/8/16/24/48` px) en modo carrusel Swiper.

## [0.11.1] - 2026-12-15

### Fixed
- **Altura de tabs en el editor (`assets/scss/editor.scss`, `dist/assets/editor.css`)**: Cambiado `.dvh-*` a `min-height` + `height: auto` y forzado `height: auto` en `.tab-content`, `.tab-pane` y sus `InnerBlocks` para que el contenido de cada tab ajuste la altura del contenedor y no se desborde sobre el siguiente tab.

## [0.11.0] - 2026-12-14

### Added
- **Flechas de navegación en `bs-tabs` (`blocks/bs-tabs/`, `assets/js/nav.js`, `blocks/blocks-frontend.scss`)**: Agregados toggles `showArrows` ("Mostrar flechas") y `loop` ("Loop infinito", visible cuando `showArrows` está activo) para navegar entre tabs con flechas laterales sin depender de Swiper ni swipe táctil.

## [0.10.1] - 2026-12-14

### Fixed
- **Flechas carousel `bs-latest-posts` (`blocks/bs-latest-posts/block.php`, `blocks/blocks-frontend.scss`)**: Estandarizados `.swiper-button-prev` y `.swiper-button-next` como `<div>` y eliminados estilos circulares propios para que hereden exactamente el mismo diseño Swiper que `bs-gallery-slider`, `bs-plantas-slider` y `bs-container`.

## [0.10.0] - 2026-12-14

### Added
- **Footer Color y Footer Background (`acf-json/group_ileben_options.json`, `inc/assets.php`, `assets/scss/_components.scss`)**: Agregados campos `color_footer` (`--bs-footer-color`) y `color_footer_bg` (`--bs-footer-bg`) al tab **Colores del Sistema**, aplicados a `footer` y sus `.nav-link` con fallback automático light/dark cuando están vacíos.

## [0.9.0] - 2026-12-14

### Added
- **Mostrar/Ocultar Footer (`acf-json/group_ileben_options.json`, `footer.php`)**: Agregado toggle ACF `show_footer` ("Mostrar Footer", activado por defecto) en el tab **Footer** de Opciones del Tema para ocultar `<footer>` manteniendo `wp_footer()` y `extra_code`.

### Fixed
- **Body Background en modo claro (`inc/assets.php`)**: Corregido `[data-bs-theme=light]` que sobrescribía `--bs-body-bg`, `--bs-body-color` y `--bs-emphasis-color` con valores fijos (`var(--bs-white)` / `var(--bs-gray-900)`) en lugar de usar los colores configurados en ACF (`color_body_bg`, `color_body`, `color_emphasis`).

## [0.8.3] - 2026-12-14

### Changed
- **Imágenes redondeadas (`assets/scss/_base.scss`, `assets/scss/editor.scss`)**: Agregado `overflow: hidden` a `figure.rounded` y `figure[class*="rounded-"]` (frontend y editor) para recortar el contenido interno al borde redondeado.

## [0.8.2] - 2026-12-14

### Fixed
- **Anclajes HTML (`blocks/bs-container/block.php`, `blocks/bs-hero/block.php`, `assets/scss/_base.scss`)**: Reemplazado `sanitize_title()` por sanitización que preserva mayúsculas y guiones bajos (`MAS_DESTINOS` → `id="MAS_DESTINOS"`) para evitar fallos case-sensitive en links con hash; agregado `scroll-margin-top: var(--site-header-height, 100px)` en `[id]` para compensar el header fijo al navegar desde otras páginas.

## [0.8.1] - 2026-12-14

### Fixed
- **Links dinámicos en menús (`inc/bootstrap-navwalker.php`)**: Agregado soporte para sintaxis `#acf-campo` (sin `:`) para evitar que `esc_url_raw()` de WordPress borre la URL al guardar el menú por detección de protocolo.

## [0.8.0] - 2026-12-14

### Added
- **Links dinámicos en menús vía ACF (`inc/bootstrap-navwalker.php`)**: Agregado filtro `wp_nav_menu_objects` (`ileben_resolve_dynamic_menu_items`) que resuelve tokens `#acf:campo` o `{acf:campo}` en la URL de cualquier ítem de menú leyendo el campo ACF del post/página actual (con fallback a `'option'`), soportando URL string, ACF Link (`url` + `target`) y ACF File, y ocultando el ítem automáticamente cuando el campo está vacío (`tests/dynamic-menu-links.php`).

## [0.7.0] - 2026-12-14

### Added
- **Ubicación de menú para páginas interiores (`inc/setup.php`, `template-parts/header/navbar.php`)**: Registrada nueva ubicación `pages-menu` (`Pages Menu (Internal)`). En páginas y entradas distintas del Home (`!is_front_page()`), el navbar usa `pages-menu` si tiene menú asignado y hace fallback automático al menú general `primary`.

## [0.6.2] - 2026-12-14

### Changed
- **Bootstrap List Group (`assets/scss/_components.scss`, `assets/scss/editor.scss`)**: Definido `--bs-list-group-bg: transparent` por defecto en `.list-group` para que `.list-group-item` sea transparente (respetando variantes `.list-group-item-*` y `.active`) tanto en frontend como en editor.
- **Bootstrap Tabs en editor (`assets/scss/editor.scss`)**: Forzado `display: block !important` y `opacity: 1 !important` en `.editor-styles-wrapper .tab-content .tab-pane` para mostrar todos los tabs apilados uno debajo del otro y editables en Gutenberg (sin afectar el comportamiento en frontend).

## [0.6.1] - 2026-12-11

### Added
- **Preview en vivo para `bs-latest-posts`**: Agregado `wp.serverSideRender` en `blocks/bs-latest-posts/editor.js` (dependencia `wp-server-side-render` en `blocks/blocks.php`), renderizado en grilla durante `REST_REQUEST` para modo carousel en `blocks/bs-latest-posts/block.php`, e importado `blocks/bs-latest-posts/style` dentro de `assets/scss/editor.scss` para paridad visual 1:1 en Gutenberg.

## [0.6.0] - 2026-12-11

### Added
- **Últimas Entradas (`blocks/bs-latest-posts/`)**: Agregados ratios verticales (`3x4`, `2x3`, `9x16`), `imageFit` (`cover`/`contain`/`fill`), altura fija CSS opcional, posicionamiento independiente de categoría (`none`/`overlay-top`/`body`), título (`body`/`overlay-bottom`/`overlay-top` con soporte `<small>` vía `wp_kses`) y extracto (`body`/`overlay-bottom`), degradados automáticos de legibilidad (`_style.scss`), y auto-detección de campos ACF por `postType` para slots opcionales de meta superior (ej. dirección con ícono FA) y badge esquina superior derecha (imagen ACF o texto).

## [0.5.2] - 2026-12-11

### Changed
- **Paridad visual en editor (`assets/scss/editor.scss`)**: Importado `_backgrounds.scss` dentro de `.editor-styles-wrapper` (gradientes + patrones de fondo como única fuente de verdad), agregadas utilidades faltantes del frontend (`.object-fit-scale`, `.object-fit-none`, `.img-gradient`, `.bg-img`, `.black-gradient-carrousel`, `.text-color-invert`), variantes de listas/cards (`.list-group-unstyled`, `.list-group-vertical-border`, `.list-group-numbered.list-dots`, `.bs-card-group`) y resets de `.wp-block-image`/`.wp-block-cover`; eliminados duplicados de `.box-shadow-1..5`.

## [0.5.1] - 2026-12-10

### Changed
- **Bloque Grupo (`core/group`, `inc/block-patterns.php`)**: Agregado filtro `render_block_core/group` con `WP_HTML_Tag_Processor` para mover las clases CSS adicionales (`className`) desde el `.wp-block-group` externo hacia `.wp-block-group__inner-container`.

## [0.5.0] - 2026-12-10

### Added
- **Bootstrap Hero (`blocks/bs-hero/`)**: Nuevo bloque Gutenberg dinámico con selector de contenedor (`container` / `container-fluid`), imagen destacada automática con fallback manual, `object-fit` (`cover`, `contain`, `fill`), `object-position` (9 posiciones), altura mínima libre CSS, overlay configurable (color y opacidad), título automático u override con tamaños `s`/`m`/`l`/`xl` (`h3`, `h1`, `display-5`, `display-3`), clase de color aplicada directo al heading (`text-white`/`text-dark`), alineación horizontal/vertical y soporte `InnerBlocks` (`blocks/bs-hero/block.php`, `blocks/bs-hero/editor.js`, `tests/bs-hero.php`).
- **Imagen destacada (`core/post-featured-image`)**: Filtro `render_block_core/post-featured-image` con `WP_HTML_Tag_Processor` para agregar `object-fit-cover h-100` al `<img>` interno del `<figure>`.

## [0.4.0] - 2026-12-10

### Added
- **Block Patterns iniciales y template de entradas (`inc/block-patterns.php`)**: Registrada categoría `ileben-layouts` con Starter Patterns para `page` (`Landing Full-Width`, `Página en Container`, `Página con Hero`) y `post` (`Post Estándar`, `Post sin Imagen Destacada`) usando `bs-container` y bloques core de WordPress, más template inicial editable para nuevos `post` vía `register_post_type_args`.
- **Templates dedicados (`single.php`, `page.php`)**: `single.php` respeta lienzo libre cuando el post usa `bs-container` (`has_block`) y aplica fallback `.container py-5` para posts antiguos; `page.php` mantiene lienzo `container-fluid g-0` para landings y starter patterns.

## [0.3.2] - 2026-12-10

### Changed
- **CF7 (`inc/cf7.php`)**: Desactivada la inserción automática de `<p>` y `<br>` en Contact Form 7 mediante `wpcf7_autop_or_not` (`__return_false`).

## [0.3.1] - 2026-12-10

### Added
- **CF7 `[selectx]` / `[selectx*]` (`inc/cf7.php`, `assets/js/cf7-bootstrap.js`)**: Portado form-tag custom con soporte de atributos `data-*` en `<select>` (`data-key:val`) y en cada `<option>` (`"Valor::data-key=val"`), clase Bootstrap `.form-select`, `first_as_label`, `include_blank`, `multiple`, validación SWV (`wpcf7_swv_create_schema`) + fallback clásico (`wpcf7_validate_selectx*`), y selects dependientes en cascada (`data-rango` / `data-select` / `data-comuna`) en vanilla JS compatible con Safari/iOS.

## [0.3.0] - 2026-12-10

### Added
- **Últimas Entradas (`bs-latest-posts`)**: Nuevo bloque Gutenberg independiente para mostrar las últimas `X` entradas con selección de `post_type`, filtro multi-categoría/taxonomía, ordenamiento (`date`, `title`, `menu_order`), cambio automático de grilla Bootstrap (`row-cols-*`) a carousel Swiper cuando las entradas superan las columnas de desktop, proporción de imagen Bootstrap configurable (`ratio`), recorte de extracto/contenido por palabras (`wp_trim_words`), enlace opcional en imagen y título, y filtros instantáneos en frontend por categoría y orden (`blocks/bs-latest-posts/`, `tests/bs-latest-posts.php`).

## [0.2.7] - 2026-12-10

### Changed
- **Bootstrap Parallax (`bs-parallax`)**: Migrado a CSS Scroll-Driven Animations nativo (`view-timeline`, `animation-timeline`, `animation-range`) en `assets/scss/_parallax.scss` con `overflow: clip`, `@supports ((animation-timeline: view()) and (animation-range: entry))`, `@media (prefers-reduced-motion: no-preference)` y custom property `--parallax-speed` en `blocks/bs-parallax/block.php`.
- **Parallax Fallback (`assets/js/parallax.js`, `assets/js/main.js`)**: Eliminada la dependencia de GSAP ScrollTrigger para parallax; `main.js` carga `parallax.js` solo cuando el navegador no soporta CSS Scroll-Driven Animations, usando un fallback ligero basado en `IntersectionObserver` + scroll pasivo.

## [0.2.6] - 2026-12-09

### Fixed
- **List Group Vertical Border (`assets/scss/_components.scss`)**: Cambiado `background-color` de `rgba(var(--bs-white-rgb), .1)` a `var(--bs-border-color)` para que el divisor vertical sea visible tanto en modo claro como oscuro.

## [0.2.5] - 2026-12-09

### Fixed
- **Admin CSS (`functions.php`)**: Acotado el selector `#side-sortables` a `.postbox-container #side-sortables` para evitar afectar otros contenedores en el administrador.

## [0.2.4] - 2026-12-09

### Added
- **Bootstrap List Group (`bs-list-group`)**: Nuevo toggle "Divisor vertical" (`verticalBorder`) en el inspector para aplicar la clase `list-group-vertical-border`.
- **Bootstrap List Group Item (`bs-list-group-item`)**: Habilitado `InnerBlocks` por defecto con `allowedBlocks` para texto (`core/paragraph`), encabezado (`core/heading`) e imagen (`core/image`), manteniendo retrocompatibilidad con ítems existentes vía `deprecated`.

### Changed
- **Utilities SCSS (`assets/scss/_utilities.scss`)**: Reemplazado `$widths` por bucle `@for` de `5%` a `100%` en incrementos de `5%` (`.w-md-5` .. `.w-md-100`).

## [0.2.3] - 2026-12-09

### Added
- **Menús con Imagen (ACF)**: Nuevo grupo de campos ACF (`acf-json/group_menu_item_image.json`) para ítems de menú (`nav_menu_item`) con selector de imagen desde la Biblioteca de Medios y clase CSS opcional (vacía por defecto). Al seleccionar imagen, reemplaza el texto del enlace usando el título como `alt` tanto en `WP_Bootstrap_Navwalker` como en el bloque `bs-menu`.

## [0.2.2] - 2026-12-09

### Changed
- **API iLeben (`ileben_api`)**: Cuando el plugin **API Leben** (`ileben-api` / `ileben_api`) está activo, se desactiva automáticamente el tab **API iLeben** y todos sus campos y hooks de sincronización en Opciones del Tema (`functions.php`, `inc/acf-hooks.php`, `inc/api-sync.php`), y `ileben_get_plantas_data()` prioriza `cotiza_url` desde la configuración del plugin (`ileben_api_settings`).

## [0.2.1] - 2026-12-07

### Fixed
- **CF7 (`cf7-bootstrap.js`)**: Deshabilitado el botón de envío (`disabled` y `aria-busy="true"`) al disparar `wpcf7beforesubmit` y rehabilitado al recibir respuesta del formulario (`wpcf7submit`, `wpcf7invalid`, `wpcf7spam`, `wpcf7mailfailed`, `wpcf7mailsent`, `wpcf7reset`), evitando envíos duplicados.

## [0.2.0] - 2026-12-07

### Added
- **Plug & Play (`bs-plug-and-play`)**: Nuevo bloque Gutenberg con barra de 7 íconos SVG (presets de Baum) y plano arquitectónico SVG inline interactivo; hover en desktop y tap/click en mobile resaltan la sección correspondiente con color adaptable (`--bs-primary` por defecto o color configurable), además de título/texto opcionales y toggles por ítem.

## [0.1.33] - 2026-12-07

### Fixed
- **Bootstrap Carousel / Item**: Sanitizado `className` en `bs-carousel-item` (elimina clase `active` residual y duplicados) y forzado exactamente un `.carousel-item.active` en `bs-carousel` (también corrige conteo de indicadores ignorando `.carousel-item-link`), resolviendo fallos de clic en botón "siguiente".

## [0.1.32] - 2026-12-02

### Changed
- 2026-12-02: Indicador de pasos CF7 en mobile: fila horizontal compacta con conectores (antes columna vertical); solo el paso actual muestra su label. Desktop sin cambios.

## [0.1.31] - 2026-11-24

### Added
- **Gallery Slider**: Caption con overlay semitransparente sobre el pie de la imagen (`.gallery-slider-caption`), texto centrado en mayúsculas y espaciado mejorado.

## [0.1.30] - 2026-11-24

### Fixed
- **Gallery Slider**: Loop sin cuadros negros/vacíos (`loopAddBlankSlides: false`, `loopAdditionalSlides`, buffer de slides en DOM).
- **Gallery Slider**: Centrado activo (`centeredSlides: true`), ancho real de imagen por diapositiva (`width: auto`, `slidesPerView: auto`) y avance unitario.
- **Bootstrap Carousel**: Revertido a carousel nativo Bootstrap 5 (1 item por vez, atributos `data-bs-*`, eliminado Swiper y `carousel-multiple`).

### Added
- **Gallery Slider**: Opción de ajustar imagen con `object-fit` (`cover`/`contain`) y altura configurable.
- **Gallery Slider**: Efecto zoom `scale(1.05)` en hover con transición suave.

### Added
- 2026-11-18: Nuevo bloque `bs-gallery-slider`: slider de imágenes con caption por imagen, reutilizando markup/estilos/JS de `bs-plantas-slider`; opción Fancybox, slides por viewport, flechas, paginación y loop.

### Fixed
- 2026-11-18: `sliders.js` ya no pasa `navigation`/`pagination` a Swiper si los elementos no existen (error `reading 'el'`); se omiten los contenedores `.bs-plantas-slider-container`.

### Changed
- **Bootstrap Carousel Item**: Renderizado de imágenes mediante etiqueta `<img>` semántica directa (con `<picture>` opcional para mobile) en lugar de estilo `background-image`, garantizando proporciones naturales, soporte responsive y visibilidad correcta de todos los slides en el carrusel.

## [0.1.29] - 2026-11-18

### Fixed
- **Bootstrap Carousel**: Solucionada la ampliación/zoom de la primera imagen al avanzar reutilizando el motor Swiper de `bs-plantas-slider` (desplazamiento suave 1 a 1 sin deformación).
- **Bootstrap Carousel Item**: Ocultado el contenedor `.carousel-caption` cuando el caption y el contenido interno están vacíos (elimina barra oscura vacía).

### Added
- **Bootstrap Carousel / Item**: Opción `fancybox` para abrir las imágenes de los slides en lightbox Fancybox como galería al hacer clic.

## [0.1.28] - 2026-11-18

### Added
- **Bootstrap Carousel**: Opción `items` (1 a 4, por defecto 1) para mostrar múltiples items simultáneos en desktop y 1 en mobile, avanzando de 1 en 1 de forma continua.

## [0.1.27] - 2026-11-16

### Fixed
- **Galería**: Restaurado el mosaico sin limitar las celdas al tamaño del thumbnail seleccionado.

## [0.1.26] - 2026-11-16

### Fixed
- **Galería**: El tamaño de thumbnail seleccionado limita las dimensiones visibles de cada imagen; el lightbox sigue mostrando el original.

## [0.1.25] - 2026-11-12

### Added
- **Bootstrap Carousel Item**: Campo opcional para el caption de cada diapositiva, compatible con el contenido de bloques existente.

### Changed
- **Bootstrap Carousel**: Estilo actualizado para los controles de navegación.

## [0.1.24] - 2026-11-11

### Added
- **Fuente independiente para títulos (Google Fonts)**: Nuevo campo ACF `google_font_name_title` en Opciones del Tema para configurar familia tipográfica específica para títulos, inyectando variables CSS `--bs-font-family-title-*` y `--bs-body-font-title-family`.
- **Estilo de lista con divisor vertical**: Nueva clase utilitaria `.list-group-flush.list-group-vertical-border` en SCSS para separar ítems con línea divisoria vertical.

## [0.1.23] - 2026-11-02

### Added
- **Sincronización real con plugin iLeben Plantas**: Al activar 'Sincronizar con el plugin iLeben Plantas' (api_sync_plugin) en Opciones del Tema o al presionar 'Sincronizar Plantas desde API', se dispara inmediatamente la sincronización completa del plugin (Ileben_Api_Admin->run_sync()), descargando y actualizando las plantas y configuracion de sitio en la base de datos del plugin.

## [0.1.22] - 2026-11-02

### Added
- **Selector de tipo de imagen en `bs-plantas-slider`**: Añadido atributo `sliderImageType` ('portada' o 'interior') en el bloque y editor para elegir entre la foto frontal y la interior/reverso de la planta.
- **Fallback de URL Cotizar por defecto**: Si no hay URL definida en Opciones del Tema (`api_cotiza_url`), se toma como fallback automático la URL configurada en los ajustes del plugin `ileben_plantas` (`cotiza_url` en `ileben_api_settings`).
- **Fallback a plugin `ileben_plantas`**: Función unificada `ileben_get_plantas_data()` en `inc/cpt-plantas.php`. Los bloques `bs-plantas-slider` y `bs-plantas-showcase` consultan el CPT `plantas`, y si no existen registros publicados, toman automáticamente como fallback las plantas gestionadas por el plugin `ileben_plantas` (vía `Ileben_Api_Repository` o tabla directa `wp_ileben_plantas`).

## [0.1.21] - 2026-10-29

### Added

- **Bloque `bs-divider`**: Nueva opción de tipo de visualización (`displayType`) para alternar entre línea estándar y fondo sólido (barra/ribbon). Reutiliza selector de color para fondo o línea y color de texto/icono.
- **Bloque `bs-list-group`**: Nuevo control de alternancia de bordes (`border`) y clase utilitaria `.list-group-borderless` que permite eliminar bordes perimetrales e interiores entre ítems (incluso combinada con `.list-group-flush`).
- **Documentación Bootstrap 6**: Añadida sección en `README.md` con evaluación técnica detallada de cambios disruptivos y hoja de ruta para futura migración cuando alcance release estable.

## [0.1.20] - 2026-10-29

### Added

- **Bloque `bs-image` (Bootstrap Responsive Image)**: Nuevo bloque Gutenberg que permite seleccionar imágenes independientes para desktop y mobile utilizando el elemento nativo `<picture>` y `<source media="(max-width: ...)">`. Incluye soporte completo de clases Bootstrap (`img-fluid`, esquinas redondeadas, sombras, alineación), link opcional y suite completa de animaciones GSAP.
- **Opciones ACF de Navbar**: Nuevos campos en *Personalización* (`navbar_over_content` y `navbar_padding_top`) para controlar si el navbar flota por encima del contenido o si se añade padding-top automático/personalizado al body.

### Fixed

- **GitHub Theme Updater**: Corregido renombrado de carpeta temporal en `upgrader_source_selection` para evitar que el tema se renombre con hash de GitHub al actualizar. Añadido soporte prioritario para descargar archivos `.zip` compilados de Release Assets.
- **Documentación de empaquetado**: Añadidas instrucciones en `README.md` y `GITHUB_UPDATER.md` para el comando `npm run zip`.

## [0.1.19] - 2026-07-17

### Added

- **Glass Class toggle (`enable_glass_class`)**: Nuevo campo ACF en tab Personalización. Cuando está activado (default), el header usa la clase `.glass` (blur + translúcido + gradiente `::after`) y se renderiza el blur-bar del footer. Cuando está desactivado, el header usa color plano sólido (`#site-header:not(.glass)`) y el blur-bar no se renderiza.
- **Glassmorphism para componentes Bootstrap**: Cuando el toggle glass está activo, se añade `body.glass-active` y todos los componentes Bootstrap reciben efecto glass: `.card`, `.modal-content`, `.offcanvas`, `.dropdown-menu`, `.popover`, `.toast`, `.list-group-item`, `.accordion-item`, `.nav-tabs .nav-link`, `.input-group-text`. Incluye variantes dark mode.
- **Imagen de fondo del body (light/dark)**: Nuevos campos ACF en tab Personalización — `body_bg_image` (modo light) y `body_bg_image_dark` (modo dark) — con 4 selects compartidos para configurar `background-size`, `background-position`, `background-repeat` y `background-attachment`. El CSS inline se genera solo si hay imagen configurada.
- **Showcase de Parallax actualizado**: 4 variantes demostrando todas las opciones del bloque `bs-parallax`: básico (speed 0.3), content move (speed 0.6), rápido (speed 0.8), y sin parallax (disabled). Todas con overlay, imágenes de fondo y textos blancos.

### Changed

- **Header condicional**: `header.php` ahora genera la clase `glass` dinámicamente según el ACF toggle, en vez de estar hardcoded.
- **Footer condicional**: El `blur-bar` del footer se renderiza solo cuando el toggle glass está activo.
- **SCSS `_components.scss`**: Gradiente `::after` y blur móvil del header ahora usan `&.glass` en vez de aplicarse siempre. Eliminado `backdrop-filter` directo de `#site-header` (ahora viene de la clase `.glass`).

### Fixed

- **Tooltip `data-bs-html`**: El atributo `data-bs-html` usaba el booleano PHP `true` que se imprimía como `1`, causando `TypeError: Option "html" provided type "number" but expected type "boolean"` que rompía toda la cadena de inicialización de componentes Bootstrap.
- **Dropdown no cerraba**: Triple inicialización de Bootstrap Dropdown (bundle completo + módulos individuales + `new Dropdown()`) causaba handlers duplicados que impedían cerrar el dropdown al hacer click de nuevo. Solucionado eliminando el `bootstrap.bundle.min.js` y usando solo módulos individuales de `bootstrap/js/dist/*` con `getOrCreateInstance`.
- **Toast no se inicializaba**: El bloque toast no estaba incluido en la inicialización diferida de componentes Bootstrap en `main.js`.

### Changed

- **Arquitectura Bootstrap JS refactorizada**: Eliminado `import 'bootstrap/dist/js/bootstrap.bundle.min.js'` (bundle completo). Ahora se importan módulos individuales (`bootstrap/js/dist/dropdown`, `collapse`, `tab`, `carousel`, `modal`, `offcanvas`, `scrollspy`) en el top-level de `main.js`, permitiendo que el data-api de Bootstrap registre los event listeners una sola vez. Tooltip, popover y toast se inicializan manualmente con lazy-load (solo cuando existen en la página).
- **`nav.js`**: Cambiado `new Dropdown()` / `new Collapse()` → `getOrCreateInstance()` para evitar crear instancias duplicadas sobre elementos que ya tienen data-api.
- **`main.js` deferred init**: Eliminada la inicialización manual redundante de dropdown/collapse/tab/carousel (ya funcionan via data-api). Añadido `.catch()` al `Promise.all()` para que un error de un componente no mate toda la cadena.
- **Tamaño del bundle JS**: Reducido de 577KB a 514KB (−63KB, −11%) al eliminar el bundle duplicado.

### Added

- **`bs-popover` mejorado** con atributos de Bootstrap 5.3: `html` (contenido HTML), `customClass` (`data-bs-custom-class`), y `dismissable` (dismiss-on-next-click con `trigger=focus`).
- **`bs-dropdown` mejorado** con nuevas direcciones centradas: `dropdown-center` y `dropup-center` (BS 5.3).
- **Inicialización automática de Popover y Tooltip** en `main.js`: cualquier elemento con `data-bs-toggle="popover"` o `data-bs-toggle="tooltip"` se inicializa al cargar la página (lazy-loaded).
- **`bs-tabs` + `bs-tab-pane`**: Nuevo sistema de pestañas que reemplaza al obsoleto `bs-navs-tabs` (que no tenía registro de cliente). El bloque `bs-tabs` genera la navegación `ul.nav.nav-tabs` automáticamente desde los atributos de los `bs-tab-pane` hijos.
- Nuevo bloque `bs-split-carousel` y `bs-split-carousel-item` para sliders con diseño dividido (texto a la izquierda superpuesto y gran imagen a la derecha), con soporte para imagen de fondo en la tarjeta de texto y uso de Gutenberg InnerBlocks para total libertad de diseño.
- Nuevo bloque `bs-counter-card`: tarjeta con número animado (count-up) al hacer scroll, con prefijo, sufijo, título, subtítulo y modo de color (`text-bg-*`, `border-*`, `border+text`).
- Nuevo bloque `bs-card-group`: contenedor para tarjetas con dos modos de layout (`row` con `row-cols-*` y `gutters`, o `card-group` nativo de Bootstrap).
- **Bootstrap JS bundle** incluido en el bundle de Vite. Los componentes interactivos (modal, carousel, dropdown, collapse, offcanvas, tab, toast, tooltip, popover, scrollspy) funcionan sin necesidad de cargar JS adicional. *(Nota: posteriormente refactorizado a módulos individuales — ver [Unreleased].)*
- **Carousel con indicadores**: `bs-carousel` ahora genera botones indicadores reales desde el contenido renderizado, no un div vacío. Corrige `TypeError: Cannot read properties of null` de Bootstrap JS.
- **Sección de Íconos Font Awesome** en el showcase con enlace a la documentación y ejemplos de estilos (solid, regular, brands) y tamaños.
- **Showcase actualizado:** Dropdowns con variantes outline y modo oscuro; Popovers con HTML, dismissable y placement variado; Tooltips con 3 posiciones.
- **Sección de Counter Cards y Card Groups** en el showcase.
- **Sección de componentes interactivos extra** en el showcase: Collapse, Dropdown, Popover, Tooltip, Toast, Video, Parallax.
- Animación de pulso para `bs-masterplan-hotspot` con 5 opciones: none, scale, ping, bounce, glow.

### Changed

- **Versiones centralizadas:** Todas las librerías CDN ahora usan constantes únicas en `functions.php`:
  - Font Awesome `7.2.0` (`ILEBEN_FA_VERSION`) — migrado de cdnjs a jsdelivr (corrige errores WOFF2/OTS en Chrome).
  - Bootstrap `5.3.3` (`ILEBEN_BS_VERSION`)
  - Select2 `4.1.0-rc.0` (`ILEBEN_SELECT2_VERSION`)
- **Bootstrap JS:** Incluido en el bundle Vite en vez de CDN separado. *(Nota: posteriormente refactorizado a módulos individuales — ver [Unreleased].)*
- **Carousel:** Corregidos atributos del showcase (`columnsMd`→`colMd`, `marginTop`→`className`).
- **Preload LCP:** Removido `crossorigin="anonymous"` del preload de imágenes de carrusel para coincidir con el modo de credenciales de CSS background-image.
- **Font Awesome:** Migrado de cdnjs a jsdelivr — cdnjs servía las fuentes woff2 con `application/octet-stream` causando errores de decodificación UTF-8 en Chrome.
- **Variantes de botón normalizadas:** `bs-dropdown`, `bs-collapse` y `bs-popover` ahora garantizan el prefijo `btn-` en las variantes (antes `"secondary"` generaba `class="btn secondary"`).
- **`bs-dropdown` dark mode:** Reemplazada la clase obsoleta `.dropdown-menu-dark` por `data-bs-theme="dark"` (recomendado en BS 5.3.0).
- **`bs-dropdown` variantes:** Añadidas todas las variantes outline (outline-success, outline-danger, etc.).
- **`bs-dropdown` preview:** Ahora muestra `data-bs-auto-close` en el editor.
- **`bs-collapse` ID estable:** Movido `setAttributes` a `useEffect` con `[clientId]` para evitar warnings de React.
- **`bs-popover` preview:** Ahora muestra todos los atributos `data-bs-*` en el editor.
- **Eliminado `bs-navs-tabs`** — consolidado en `bs-tabs` + `bs-tab-pane` con `block.php` y `editor.js` completos.
- **Logos desde API:** Nuevos campos ACF `api_logo` y `api_logo_dark` (tipo imagen) en el tab **General** de Opciones del Tema. Cuando no existe menú asignado a `header-menu`, se muestra automáticamente el logo desde la configuración de la API, con soporte light/dark.
- **Sincronización ampliada:** El botón "Sincronizar" ahora descarga logos y sincroniza tipografías desde `/site-config`:
  - `google_fonts_stylesheet` → `google_font_family` (tab Personalización).
  - `font_family_body` → `google_font_name` (tab Personalización).
  - `logo` y `logo_dark` → se descargan y guardan como attachment en la Media Library.
- **Mensajes de sincronización:** El `admin_notices` ahora muestra los resultados de logos, tipografías y RRSS además de las plantas.
- **Header:** `header.php` usa `has_nav_menu()` para detectar si existe el menú antes de renderizar; si no existe, muestra el logo de la API en `.logo-menu`.

## [0.1.16] - 2026-07-07

### ✨ Mejoras y Nuevas Funciones

- **Generador de Componentes (Showcase):**
  - Arreglados los componentes Modales y Offcanvas para su correcto funcionamiento.
  - Agregados ejemplos de todos los tipos de Barras de Progreso (Progress bars).
  - Agregados ejemplos del sistema de grillas (Rows y Columns) similar a la documentación oficial de Bootstrap.
- **bs-masterplan-hotspot:**
  - Nuevo estado "-sin estado-" para limpiar estados asignados.
  - Nueva opción para personalizar el ícono (FontAwesome) de cada punto (hotspot) desde el inspector.
  - Animación sutil de "pulso" agregada con GSAP a los botones de ubicación.
  - Revertida la animación de entrada del Popover a su estado nativo por comportamiento inconsistente.

## [0.1.15] - 2026-07-07

### ✨ Mejoras y Nuevas Funciones

- **bs-masterplan-hotspot:**
  - Soporte completo para tooltips interactivos con contenido.
  - Se puede asignar una imagen a mostrar en el admin/frontend.
  - El tooltip ahora cuenta con un botón de cierre en la cabecera.
  - Comportamiento mejorado: al abrir un tooltip se cierra automáticamente el anterior.
  - Corrección visual en la cabecera del tooltip para que sea legible en temas oscuros (dark mode).
- **bs-plantas-showcase:**
  - Nueva opción en el inspector para elegir si el slider debe mostrar la `Imagen de Portada` o la `Imagen Interior`.
  - Corrección visual del selector (dropdown) en temas oscuros, haciendo el texto y fondo legibles.
- **bs-asesores:**
  - Nueva función para mostrar un código **QR** (WhatsApp o vCard) de forma automática para cada asesor, configurado desde el bloque.
  - Nuevo selector de **Orden de asesores** con opciones: predeterminado de ACF, al azar, alfabético (A-Z) o alfabético (Z-A).
- **Dependencias:**
  - FontAwesome actualizado a la versión **6.6.0**.

## [0.1.14] - 2026-03-16

### ⚡ Carga de Assets

- **Resolución por manifest de Vite:** `inc/assets.php` ahora resuelve CSS/JS desde `dist/.vite/manifest.json` para una carga determinista de archivos hasheados.
- **Helpers nuevos:** se agregan `ileben_get_vite_manifest()` y `ileben_find_manifest_asset()` para leer y consultar el manifest con cache por request.
- **Compatibilidad mantenida:** `ileben_find_asset()` queda como fallback si no existe manifest o falta una entrada.

## [0.1.12] - 2026-03-11

### 🎬 Animaciones y ScrollTrigger

- **Scroll Trigger Parámetros Editables:** Agregados controles en editor Gutenberg para ajustar `start`, `end` y debug markers de ScrollTrigger.
  - Nuevos campos en todos los bloques con soporte de animaciones (bs-column, bs-asesores, bs-card, bs-cf7, bs-fa-icon, bs-container, bs-list-group-item, bs-step-item, bs-divider, bs-plantas-slider).
  - Defaults: `start: 'top 70%'`, `end: 'top 10%'`, `markers: false`.
  - Data attributes: `data-animate-scroll-start`, `data-animate-scroll-end`, `data-animate-scroll-markers`.

- **UI Fixes - Animation Controls:** Corrección de visualización de nuevos controles Scroll en paneles de animación.
  - Agregados TextControl y ToggleControl en `animation-controls.js` con renderizado condicional por trigger.
  - Todos los editores de bloques ahora muestran campos scroll cuando trigger es "On Scroll".

- **GSAP Master Toggle:** Implementado control maestro verdadero para GSAP Core en ACF Options.
  - Desactivar "Habilitar GSAP Core" ahora previene carga de librerías GSAP desde CDN (PHP).
  - `assets/js/main.js` condiciona lazy-loading de GSAP, parallax, y animation manager según `ILEBEN_GSAP.enableGsap`.
  - Fallback seguro sin errores cuando GSAP está deshabilitado.

- **ScrollTrigger Refresh Diferido:** Múltiples refresh escalonados para resolver problemas de triggers tardíos.
  - Refresh inicial en doble `requestAnimationFrame` (post-paint).
  - Refresh diferidos a 250ms, 800ms, 1600ms para absorber cambios de layout tardío (imágenes, fuentes).
  - Refresh automático cuando se agregan nodos animables via MutationObserver.
  - Limpieza adecuada de timers en cleanup/resize handlers.

### 🔧 Cambios Técnicos

- **inc/animations.php:** Condicional de enqueue de GSAP/ScrollTrigger basada en `enable_gsap` ACF.
- **assets/js/main.js:** Gating de import de parallax y GSAP lazy-loading por configuración global.
- **assets/js/animations.js:** Métodos `refreshScrollTrigger()` y `scheduleScrollTriggerRefresh()` para refrescos diferidos.

## [0.1.11] - 2026-02-11

### 🔄 Sistema de Actualizaciones

- **GitHub Theme Updater:** Correcciones para instalaciones desde zipball.
  - Resolucion de estructura de carpetas para `style.css`.
  - Renombrado del tema al slug correcto despues de instalar.
  - Limpieza de carpetas antiguas en `/wp-content/upgrade/`.
  - Limpieza de cache de temas y headers despues de actualizar.
- **Logs condicionales:** Los logs ahora se escriben solo si `WP_DEBUG_LOG` es verdadero.
- **Activacion estable:** Se restaura el tema activo al slug correcto tras la actualizacion.

## [0.1.10] - 2026-01-28

### 🎨 Bloques de Gutenberg

- **Revisión de sincronización:** Auditoría completa de sincronización entre `block.php` y `editor.js`.
  - bs-button, bs-card, bs-column, bs-accordion, bs-carousel, bs-alert, bs-parallax, bs-gallery, bs-iframe: ✅ Sincronizados correctamente.
  - **bs-container:** Agregados controles faltantes (breakpoint, backgroundColor, textColor, padding, margin).
  - **bs-row:** Agregado atributo `noGutters` en editor.js para sincronización.
  - **bs-modal:** Renombrado `modalTitle` → `title`, agregados controles para `backdrop` y `keyboard`.
  - **bs-badge:** Agregado atributo `size` en block.php (faltaba en registro).
  - **bs-card:** Agregados controles para `link`, `target`, `variant`, `textAlign`.

- **Animaciones en bloques:** Extensión de sistema de animaciones GSAP.
  - **bs-plantas-slider:** Agregados 14 atributos de animación, panel de controles con AnimationControls.
  - **bs-divider:** Agregados atributos de animación, integración de data-attributes en frontend.
  - **Desactivado parallax:** Removido `data-animate-parallax-speed` de todos los bloques (solo disponible en bs-parallax).
  - **Removida opción parallax:** bs-plantas-slider y bs-divider usan `allowScroll: false`.

- **bs-carousel-item:** Nuevo control para enlaces.
  - Agregados atributos `link` y `target` en editor.js.
  - Save function renderiza como `<a>` si tiene link, como `<div>` si no.
  - Compatibilidad total con bootstrap carousel de HTML.

### 🔧 Cambios

- **Validación de bloques:** Corrección de discrepancias en validación (itemClasses, minHeight, carousel-caption).
- **Sincronización uniforme:** Todos los bloques principales ahora tienen sincronización verificada entre PHP y JS.

## [0.1.10] - 2026-01-14

### 🔄 Sistema de Actualizaciones

- **GitHub Theme Updater:** Nuevo sistema de actualizaciones automáticas desde GitHub Releases.
  - Implementada clase `Ileben_GitHub_Theme_Updater` en `inc/github-updater.php`.
  - WordPress detecta automáticamente nuevas versiones en GitHub Releases.
  - Actualización con 1 clic desde Apariencia → Temas.
  - Cacheo inteligente (12 horas) para minimizar peticiones a GitHub API.
  - Soporte para repos públicos y privados (requiere GitHub token).
  - Versionado semántico sincronizado con tags de Git (v0.1.10, etc.).

### 🛡️ Seguridad y Robustez

- **ACF Pro Dependency Check:** Sistema robusto de verificación de ACF Pro.
  - Aviso prominente en admin si ACF no está instalado.
  - Aviso de advertencia si solo está ACF gratuito (se requiere PRO).
  - Protección contra errores fatales si ACF no está disponible.
  - Verificaciones `function_exists('get_field')` en templates y configuración.
  
- **Protección de templates:** Todos los archivos PHP verifican disponibilidad de ACF.
  - `header.php`: Protegida llamada a `the_field()` para analytics.
  - `footer.php`: Protegidas todas las llamadas a get_field() y the_field().
  - `inc/acf-hooks.php`: Return early si ACF no está disponible.
  - `inc/setup.php`: Función helper `$get_color()` con fallbacks seguros.

### 🔧 Cambios

- **Version estática:** Cambio de `ILEBEN_THEME_VERSION` de random a '0.1.9' para versionado correcto.
- **Actualización de versión:** Sincronización entre `style.css` y `functions.php`.
- **Documentación extendida:** README.md incluye sección completa sobre flujo de actualizaciones.

### 📚 Archivos nuevos

- `inc/github-updater.php`: Clase principal para verificar y aplicar actualizaciones desde GitHub.

### 📚 Archivos modificados

- `functions.php`: Incluido github-updater.php, versión estática.
- `header.php`: Protegida llamada a the_field().
- `footer.php`: Protegidas llamadas a get_field() y the_field().
- `inc/acf.php`: Mejorada verificación de ACF Pro.
- `inc/acf-hooks.php`: Agregada verificación early return.
- `inc/setup.php`: Función helper con fallbacks para colores.
- `README.md`: Sección completa sobre GitHub Theme Updater y flujo de deployment.

### 📋 Próximas Mejoras

- [ ] Integración de CI/CD para compilación automática en deployment.
- [ ] Sistema de rollback automático en caso de error.
- [ ] Notificaciones por email de actualizaciones disponibles.

---

## [0.1.9] - 2026-01-14

### 🔧 Optimizaciones

- **Build system:** Integración de `blocks-frontend.scss` en el CSS principal.
  - El archivo `blocks-frontend.scss` ahora se importa en `assets/scss/main.scss`.
  - Se compila junto con el resto de estilos en un solo archivo `dist/assets/style-*.css`.
  - Eliminado `wp_enqueue_style` separado para blocks-frontend.
  - Mejora en rendimiento al reducir peticiones HTTP.
- **Swiper:** Efecto de fade gradient horizontal en carouseles.
  - Agregado `mask-image` con degradado lineal a `.carousel.slide`.
  - Desvanecimiento suave en bordes izquierdo y derecho (0% → 10% → 90% → 100%).
- **Parallax:** Soporte para contenedores `.container-fluid`.
  - Actualizado `parallax.js` para buscar contenedores `.container` o `.container-fluid`.
  - Mayor flexibilidad en layouts responsive.

### 📚 Archivos modificados

- `assets/scss/main.scss`: Importado `../../blocks/blocks-frontend`.
- `assets/scss/_swiper.scss`: Agregado `mask-image` para fade gradient horizontal.
- `assets/js/parallax.js`: Selector actualizado a `.container, .container-fluid`.
- `blocks/blocks.php`: Eliminado enqueue separado de blocks-frontend.css.
- `package.json`: Script `build:blocks-css` actualizado (solo compila blocks-editor.scss).

## [0.1.8] - 2026-01-08

### ✨ Nuevas funciones

- **Animaciones en bloques:** Sistema de animaciones extendido a múltiples bloques.
  - Bloque `bs-column`: Soporte para animaciones (tipo, trigger, duración, delay, easing).
  - Bloque `bs-step-item`: Animaciones por item en pasos.
  - Bloque `bs-list-group-item`: Animaciones en ítems de listas.
  - Bloque `bs-asesores`: Animaciones en tarjetas con delay escalonado por índice.
  - Trigger `on-scroll`: Soporte de delay con ScrollTrigger de GSAP.

### 🔧 Cambios

- **Función helper `bootstrap_theme_get_animation_attributes()`:** Ahora siempre emite valores por defecto para trigger, duración, delay y easing cuando se establece el tipo de animación.
- **Animaciones en scroll:** Modificada función `animateOnScroll()` en `assets/js/animations.js` para soportar delay explícito en configuración GSAP.
- **Renderizado dinámico:** Bloque `bs-list-group` ahora renderiza sus items internos dinámicamente para preservar atributos de animación.

### 📚 Archivos modificados

- `inc/blocks-helpers.php`: Mejorada lógica de `bootstrap_theme_get_animation_attributes()`.
- `blocks/bs-column/editor.js` y `blocks/bs-column/block.php`: Añadido soporte de animaciones.
- `blocks/bs-step-item/editor.js`: Panel de animación para items.
- `blocks/bs-steps/block.php`: Renderizado de animaciones en pasos.
- `blocks/bs-list-group-item/editor.js` y `blocks/bs-list-group-item/block.php`: Sistema dinámico de renderizado.
- `blocks/bs-list-group/block.php`: Uso de `$inner_block->render()` para renderizado dinámico de items.
- `blocks/bs-asesores/editor.js` y `blocks/bs-asesores/block.php`: Animaciones en tarjetas de asesores con delay escalonado.
- `assets/js/animations.js`: Soporte de delay en `animateOnScroll()`.

## [0.1.7] - 2026-01-06

### ✨ Nuevas funciones

- **Bloque bs-asesores:** Nuevo bloque dinámico que carga asesores desde ACF options.
  - Configuración de columnas por breakpoint (MD/LG).
  - Layout horizontal (foto + datos) o vertical (foto arriba).
  - Avatar en forma redonda o completa (card-img-top).
  - Modo de contenido: mostrar texto, botones o ambos.
  - Botón WhatsApp con enlace wa.me (código país 56 por defecto).
  - Botón Email con mailto.
  - Estilos card con hover y responsive.
- **Bloque bs-steps:** Mejoras en animación de barra de progreso.
  - Animación con GSAP (gsap.fromTo) en lugar de requestAnimationFrame.
  - Cálculo pixel-perfect de posición usando getBoundingClientRect().
  - Soporte para layout vertical y horizontal.
  - Toggle para activar/desactivar animación.

### 🔧 Cambios

- **ACF Options:** Eliminados campos WhatsApp del tab "Asesores y RRSS".
  - Removido subcampo "Texto Whatsapp" del repeater de asesores.
  - Removido campo global "WhatsApp" de redes sociales.
- **ACF Options:** Añadido campo "Logo Footer" en el tab Footer.
  - Campo tipo imagen con return format URL.
  - Opcional para personalizar logo en pie de página.

### 📚 Archivos nuevos

- `blocks/bs-asesores/block.php`: Renderizado dinámico del bloque.
- `blocks/bs-asesores/editor.js`: Controles y preview del editor.
- CSS: Estilos para `.bs-asesor-card` y `.bs-asesor-avatar` en blocks-frontend.css y blocks-editor.css.

### 📚 Archivos modificados

- `blocks/bs-steps/steps-animation.js`: Reescrito para usar GSAP y cálculo DOM preciso.
- `blocks/blocks.php`: Registrado bs-asesores en $blocks_with_editors.
- `acf-json/group_ileben_options.json`: Estructura actualizada con nuevo campo footer_logo.

## [0.1.6] - 2025-01-01

### 🔧 Cambios

- **ACF Options:** Reorganización de campos en "Configuración del tema".
  - Nuevo tab "Footer" con campos: "Texto Legal Footer" y "Código Extra" (movido desde General).
  - Eliminados campos "Teléfono" y "Correo" del tab General.
  - El código extra ahora se gestiona exclusivamente desde el tab Footer.

### 📚 Archivos modificados

- `acf-json/group_ileben_options.json`: Estructura actualizada de tabs y campos.

## [0.1.5] - 2025-12-31

### ✨ Nuevas funciones

- **CF7 Multistep:** Sistema completo de formularios multipaso con Contact Form 7.
  - Parsing robusto de marcadores `[step_break label="Paso X"]` incluso cuando están envueltos en `<p>` u otros elementos.
  - Validación por campo con toasts de Bootstrap personalizables (mensaje configurable desde ACF).
  - Indicador de pasos horizontal con badges (`badge rounded-circle` para números/checkmarks, `badge rounded-pill` para etiquetas).
  - Estados visuales: completado (verde con ✓), actual (azul primario), próximo (gris secundario).
  - Barra de progreso opcional configurable desde ACF.
  - Títulos de paso opcionales con dos modos: mostrar etiqueta personalizada o número de paso.
  - Animaciones configurables: fade, slide, lift, zoom o sin animación.
  - Duración y easing de animación personalizables desde ACF.
  - Navegación con botones "Anterior" y "Siguiente" con etiquetas configurables.
  - Todos los elementos visuales respetan configuración ACF (toggles para títulos, barra de progreso, indicador de pasos).

### 🔧 Correcciones

- **CF7 Config:** Corregido casting de booleans desde ACF para evitar que valores vacíos (`''`) se interpreten como `true`.
- **CF7 Indicador:** Cuando el modo de título es "número", solo se muestra el círculo con número, sin etiqueta adicional.
- **CF7 Estilos:** Migración completa de estilos inline a SCSS (`_cf7.scss`) para mejor mantenimiento.

### 📚 Archivos modificados

- `assets/js/cf7-bootstrap.js`: Parser de pasos, validación, animaciones, indicador y barra de progreso.
- `assets/scss/_cf7.scss`: Estilos completos para multistep (animaciones, indicador, progress bar, toasts).
- `inc/assets.php`: Localización de configuración CF7 desde ACF a JavaScript.
- `acf-json/group_ileben_options.json`: Nuevos campos ACF para configuración CF7 multistep.

## [0.1.4] - 2025-12-17

### 🔧 Correcciones

- Bloque `bs-container`: el anclaje se guarda correctamente; se eliminó un registro duplicado en `blocks/blocks.js` y se añadió soporte explícito de `anchor` en PHP y editor.

### ✨ Nuevas funciones

- GSAP: pestaña en opciones del tema (ACF JSON) para habilitar GSAP y plugins.
- Inicializador `assets/js/gsap-loader.js` e importación en `assets/js/main.js`.
- `inc/assets.php`: se expone `window.ILEBEN_GSAP` con configuración desde ACF; los scripts de footer (`extra_code`) pueden usar `gsap` y `ScrollTrigger`.

## [0.1.3] - 2025-12-16

### ✨ Nuevas funciones

- Bloque `bs-plantas-slider`: slider con filtros en cliente (dormitorios/baños), Fancybox, navegación, paginaciones múltiples (bullets, fraction, progressbar, scrollbar, none), efectos Swiper (slide, fade, cube, coverflow, flip, cards) y slides per view por viewport (mobile/tablet/desktop).
- Filtrado instantáneo sin AJAX usando `data-dorm`/`data-bano`, con alerta de "sin resultados" y re-render de Swiper.

### 🔧 Cambios

- Build dividido: `npm run build` (frontend Vite) y `npm run build:back-css` (Sass para editor) generan `dist/assets/style-*.css`, `main-*.js` y `editor.css`.
- `inc/assets.php` ahora encola `editor.css` directamente en Gutenberg.

## [0.1.2] - 2025-12-16

### ✨ Nuevas funciones

- Bloque `bs-container`: Opción de Fondo → Tipo "Imagen" con selector, tamaño, posición, repetición y attachment. Renderiza estilos en línea validados.
- Swiper: Configuración global desde ACF (tab "Otros") y overrides por bloque en `bs-container` (paginación, navegación, loop, speed, autoplay, delay, slidesPerView, spaceBetween).
- Shortcodes: `[lazy_image]` para imágenes con lazyload basado en placeholder y `[iframe_facade]` para facades de iframes.
- Shortcode adicional: `[loader]` para renderizar el preloader del sitio en cualquier contenido.

### 🔧 Correcciones

- Editor (`blocks/bs-container/editor.js`): Limpieza de paneles; controles de imagen movidos a "Background". Arreglo de arrays y imports para eliminar errores de sintaxis.
- JS (`assets/js/sliders.js`): Corrección de precedencia al combinar `??` y `||` en merges de configuración.

### 📚 Docs

- README: Instrucciones para usar `bs-container` como Swiper y cómo configurar Fondo → Imagen.
- README: Sección de Shortcodes con ejemplos de `[lazy_image]`, `[iframe_facade]` y `[loader]`.
- Licencia: Aclarado en README el uso de GNU GPL v3.0.

## [0.1.1] - 2025-12-16

### ✨ Mejoras

- ACF: Renombrado tab principal a "Colores y Extras BS" y añadido sub-tabs para organizar variables.
- ACF: Nuevos campos para controlar variables de Bootstrap 5.3:
 	- Colores base, grises, temáticos y sistema.
 	- Bordes y radios (`--bs-border-width`, `--bs-border-style`, `--bs-border-radius` y variantes).
 	- Sombras (`--bs-box-shadow`, `--bs-box-shadow-sm`, `--bs-box-shadow-lg`, `--bs-box-shadow-inset`).
 	- Focus ring (`--bs-focus-ring-width`, `--bs-focus-ring-opacity`, `--bs-focus-ring-color`).
- PHP: `inc/assets.php` ahora inyecta todas las variables anteriores como CSS variables en `:root` usando valores ACF.
- Tipografía: mantiene `--bs-body-font-family`, `--bs-body-font-size`, `--bs-body-font-weight` desde ACF (con ajuste móvil).

### 🧹 Limpieza

- SCSS: Eliminada la estructura modular (base, utilities, layout, components, pages). Se mantiene únicamente `assets/scss/main.scss`.
- Theming: Personalización de Bootstrap ahora vía ACF (CSS variables) en lugar de Sass.

### 🔧 JavaScript

- `assets/js/router.js`: Removida importación y llamada a `animations`. Las animaciones se gestionan externamente.

### 📚 Docs

- README: Actualizado para reflejar ACF como fuente de theming, categorías de variables y estructura SCSS simplificada.

## [0.1.0] - 2025-12-15

### ✨ Características iniciales

#### Core del Tema

- Tema WordPress móvil-first con soporte PHP 8.2+
- Plantillas base: header.php, footer.php, index.php, front-page.php
- Estructura modular con archivos en `inc/` para setup, assets, ACF e helpers
- Soporte de menús: Primary Menu (navbar Bootstrap)
- Soporte de miniaturas de entrada: banner (1600x900), banner_mobile (900x1200)

#### Build & Assets

- Configuración Vite para bundling JS/SCSS con manifest.json
- PostCSS + Autoprefixer para compatibilidad CSS cross-browser
- Enqueue inteligente de assets via `ileben_theme_manifest()` helper
- Soporte dinámico de Google Fonts desde ACF Options

#### Estilos (SCSS)

- Sistema de variables modular (colores, tipografía, breakpoints)
- Estructura escalable: base, utilities, layout, components, pages
- Integración Bootstrap 5 (partial imports para tree-shake)
- Componentes: navbar, botones, banner, preloader, iframe facades
- Mobile-first responsive design con media queries progresivas
- Soporte para temas oscuro/claro vía CSS variables

#### JavaScript

- Entry point `main.js` con carga de módulos
- **Router**: navegación por body class para rutas específicas
- **Preloader**: overlay visible durante carga, ocultamiento automático + failsafe (5s)
- **Lazyload**: IntersectionObserver para imágenes `.lazyload` + fallback
- **Facade**: click-to-load para iframes (YouTube, Vimeo, etc.)
- **Nav**: Bootstrap Collapse + Dropdown integrado
- **Sliders**: Swiper.js con configuración responsive
- **Fancybox**: Modal lightbox para galerías
- **Animations**: GSAP para animaciones suaves (banner fade-in)

#### ACF Pro Integration

- Sincronización JSON automática en `acf-json/`
- Field Group: Banner Landing (título, texto, CTA, imagen)
- Field Group: Theme Options (Google Font, colores primario/secundario)
- Helpers en `template-tags.php` para integración fluida

#### Helpers PHP

- `ileben_lazy_image()` – Carga perezosa de imágenes con placeholders
- `ileben_iframe_facade()` – Facade de iframe click-to-load
- `ileben_render_loader()` – Renderización del cargador inicial
- `ileben_google_font_family()` – Lectura de fuente configurada en ACF
- `ileben_asset_uri()` – Resolución de URIs de assets desde manifest
- `ileben_asset_css_list()` – Listado de CSS importados

#### Imágenes & Placeholders

- SVG placeholders para imágenes y iframes
- Base lista para blade masks y blur effects

#### Template Parts

- `template-parts/header/navbar.php` – Navegación Bootstrap con responsive toggle
- `template-parts/banner/main-banner.php` – Banner principal ACF-driven
- Base lista para secciones flexibles

#### npm Scripts

- `npm run dev` – Vite dev server con watch
- `npm run build` – Compilación optimizada para producción
- `npm run preview` – Vista previa local del build

#### Documentación

- README.md completo con guía de instalación y personalización
- CHANGELOG.md para tracking de cambios
- Código bien comentado y estructura auto-explicativa

### 🎯 Próximas versiones

- [ ] WP_Bootstrap_Navwalker para dropdowns avanzados
- [ ] Secciones flexibles ACF adicionales (hero, cta, testimonios, etc.)
- [ ] Soporte WooCommerce
- [ ] PageSpeed optimizations (critical CSS, async JS defer)
- [ ] Dark mode toggle
- [ ] Internacionalización (i18n)
- [ ] Pruebas unitarias para JS
- [ ] CI/CD con GitHub Actions
- [ ] Documentación API extendida

---

**Autor:** ileben.cl  
**Licencia:** © 2025
