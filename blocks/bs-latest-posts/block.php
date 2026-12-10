<?php

/**
 * Block: Latest Posts (Grid / Auto-Carousel)
 *
 * @package Bootstrap_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Resolve primary category-like taxonomy for a given post type.
 */
function bootstrap_theme_get_latest_posts_taxonomy($post_type)
{
    $post_type = sanitize_key((string) $post_type);
    if ($post_type === 'post') {
        return 'category';
    }

    if (!function_exists('get_object_taxonomies')) {
        return '';
    }

    $taxonomies = get_object_taxonomies($post_type, 'objects');
    if (empty($taxonomies) || !is_array($taxonomies)) {
        return '';
    }

    foreach ($taxonomies as $tax) {
        if (!empty($tax->public) && !empty($tax->hierarchical)) {
            return $tax->name;
        }
    }

    foreach ($taxonomies as $tax) {
        if (!empty($tax->public)) {
            return $tax->name;
        }
    }

    return '';
}

/**
 * Build editor data (public post types + taxonomy terms) for inspector controls.
 */
function bootstrap_theme_get_latest_posts_editor_data()
{
    $post_types_data = [];
    $post_types = get_post_types(['public' => true], 'objects');

    foreach ($post_types as $slug => $obj) {
        if ($slug === 'attachment') {
            continue;
        }

        $taxonomy = bootstrap_theme_get_latest_posts_taxonomy($slug);
        $terms_data = [];

        if ($taxonomy !== '') {
            $terms = get_terms([
                'taxonomy'   => $taxonomy,
                'hide_empty' => false,
            ]);
            if (!is_wp_error($terms) && !empty($terms)) {
                foreach ($terms as $term) {
                    $terms_data[] = [
                        'id'   => (int) $term->term_id,
                        'name' => $term->name,
                        'slug' => $term->slug,
                    ];
                }
            }
        }

        $post_types_data[] = [
            'slug'     => $slug,
            'label'    => !empty($obj->labels->name) ? $obj->labels->name : $slug,
            'taxonomy' => $taxonomy,
            'terms'    => $terms_data,
        ];
    }

    return ['postTypes' => $post_types_data];
}

/**
 * Render Latest Posts block.
 */
function bootstrap_theme_render_bs_latest_posts_block($attributes, $content, $block)
{
    static $is_rendering = false;
    if ($is_rendering) {
        return '';
    }
    $is_rendering = true;

    $post_type = sanitize_key((string) ($attributes['postType'] ?? 'post'));
    if ($post_type === '') {
        $post_type = 'post';
    }

    $posts_per_page = isset($attributes['postsPerPage']) ? (int) $attributes['postsPerPage'] : 6;
    if ($posts_per_page === 0) {
        $posts_per_page = -1;
    }

    $allowed_orderby = ['date', 'title', 'menu_order'];
    $order_by = sanitize_key((string) ($attributes['orderBy'] ?? 'date'));
    if (!in_array($order_by, $allowed_orderby, true)) {
        $order_by = 'date';
    }

    $order = strtoupper(sanitize_text_field((string) ($attributes['order'] ?? 'DESC')));
    if (!in_array($order, ['ASC', 'DESC'], true)) {
        $order = 'DESC';
    }

    $categories = array_values(array_filter(array_map('intval', (array) ($attributes['categories'] ?? []))));
    $taxonomy = bootstrap_theme_get_latest_posts_taxonomy($post_type);

    $cols_mobile  = max(1, min(6, (int) ($attributes['columnsMobile'] ?? 1)));
    $cols_tablet  = max(1, min(6, (int) ($attributes['columnsTablet'] ?? 2)));
    $cols_desktop = max(1, min(6, (int) ($attributes['columnsDesktop'] ?? 3)));

    $enable_carousel = !isset($attributes['enableCarousel']) || !empty($attributes['enableCarousel']);
    $show_arrows     = !isset($attributes['showArrows']) || !empty($attributes['showArrows']);
    $show_pagination = !empty($attributes['showPagination']);
    $loop            = !empty($attributes['loop']);

    $show_image = !isset($attributes['showImage']) || !empty($attributes['showImage']);
    $allowed_ratios = ['1x1', '4x3', '16x9', '21x9', 'none'];
    $image_ratio = sanitize_text_field((string) ($attributes['imageRatio'] ?? '1x1'));
    if (!in_array($image_ratio, $allowed_ratios, true)) {
        $image_ratio = '1x1';
    }

    $show_title     = !isset($attributes['showTitle']) || !empty($attributes['showTitle']);
    $link_post      = !isset($attributes['linkPost']) || !empty($attributes['linkPost']);
    $show_excerpt   = !isset($attributes['showExcerpt']) || !empty($attributes['showExcerpt']);
    $excerpt_source = ($attributes['excerptSource'] ?? 'excerpt') === 'content' ? 'content' : 'excerpt';
    $excerpt_words  = max(1, (int) ($attributes['excerptWords'] ?? 20));

    $show_front_cat   = !empty($attributes['showFrontCategoryFilter']);
    $show_front_order = !empty($attributes['showFrontOrderFilter']);

    $query_args = [
        'post_type'           => $post_type,
        'post_status'         => 'publish',
        'posts_per_page'      => $posts_per_page,
        'orderby'             => $order_by,
        'order'               => $order,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ];

    if (!empty($categories) && $taxonomy !== '') {
        $query_args['tax_query'] = [[
            'taxonomy' => $taxonomy,
            'field'    => 'term_id',
            'terms'    => $categories,
        ]];
    }

    $query = new WP_Query($query_args);
    $posts = is_array($query->posts) ? $query->posts : [];

    if (empty($posts)) {
        wp_reset_postdata();
        $is_rendering = false;
        return '';
    }

    $total_posts = count($posts);
    $is_carousel = $enable_carousel && ($total_posts > $cols_desktop);
    $block_id = function_exists('wp_unique_id') ? wp_unique_id('bs-latest-posts-') : uniqid('bs-latest-posts-');

    // Collect terms present in rendered posts for front-end category filter
    $front_terms = [];
    $post_terms_map = [];
    if ($taxonomy !== '' && function_exists('get_the_terms')) {
        foreach ($posts as $p) {
            $terms = get_the_terms($p->ID, $taxonomy);
            $slugs = [];
            if (!is_wp_error($terms) && !empty($terms)) {
                foreach ($terms as $t) {
                    $slugs[] = $t->slug;
                    $front_terms[$t->slug] = $t->name;
                }
            }
            $post_terms_map[$p->ID] = $slugs;
        }
        asort($front_terms);
    }

    $wrapper_classes = ['bs-latest-posts'];
    if (function_exists('bootstrap_theme_add_custom_classes')) {
        $wrapper_classes = bootstrap_theme_add_custom_classes($wrapper_classes, $attributes, $block);
    }
    $wrapper_class = implode(' ', array_unique($wrapper_classes));

    $animation_attrs = function_exists('bootstrap_theme_get_animation_attributes')
        ? bootstrap_theme_get_animation_attributes($attributes, $block)
        : '';

    $current_order_val = $order_by . '-' . strtolower($order);

    ob_start();
?>
    <div id="<?php echo esc_attr($block_id); ?>" class="<?php echo esc_attr($wrapper_class); ?>" data-columns-desktop="<?php echo esc_attr((string) $cols_desktop); ?>" <?php echo $animation_attrs; ?>>
        <?php if (($show_front_cat && !empty($front_terms)) || $show_front_order) : ?>
            <div class="bs-latest-posts-filters d-flex flex-wrap gap-2 align-items-center justify-content-between mb-4">
                <?php if ($show_front_cat && !empty($front_terms)) : ?>
                    <select class="form-select form-select-sm w-auto js-latest-posts-cat" aria-label="<?php esc_attr_e('Filtrar por categoría', 'ileben-landing'); ?>">
                        <option value=""><?php esc_html_e('Todas las categorías', 'ileben-landing'); ?></option>
                        <?php foreach ($front_terms as $term_slug => $term_name) : ?>
                            <option value="<?php echo esc_attr($term_slug); ?>"><?php echo esc_html($term_name); ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>

                <?php if ($show_front_order) : ?>
                    <select class="form-select form-select-sm w-auto ms-auto js-latest-posts-order" aria-label="<?php esc_attr_e('Ordenar entradas', 'ileben-landing'); ?>">
                        <option value="date-desc" <?php selected($current_order_val, 'date-desc'); ?>><?php esc_html_e('Más recientes', 'ileben-landing'); ?></option>
                        <option value="date-asc" <?php selected($current_order_val, 'date-asc'); ?>><?php esc_html_e('Más antiguas', 'ileben-landing'); ?></option>
                        <option value="title-asc" <?php selected($current_order_val, 'title-asc'); ?>><?php esc_html_e('Nombre (A-Z)', 'ileben-landing'); ?></option>
                        <option value="title-desc" <?php selected($current_order_val, 'title-desc'); ?>><?php esc_html_e('Nombre (Z-A)', 'ileben-landing'); ?></option>
                        <option value="menu_order-asc" <?php selected($current_order_val, 'menu_order-asc'); ?>><?php esc_html_e('Orden de menú', 'ileben-landing'); ?></option>
                    </select>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($is_carousel) : ?>
            <div class="bs-latest-posts-slider position-relative" role="region" aria-roledescription="carousel" aria-label="<?php esc_attr_e('Últimas entradas', 'ileben-landing'); ?>">
                <div class="swiper bs-latest-posts-swiper"
                    data-slider-id="<?php echo esc_attr($block_id); ?>"
                    data-slides-mobile="<?php echo esc_attr((string) $cols_mobile); ?>"
                    data-slides-tablet="<?php echo esc_attr((string) $cols_tablet); ?>"
                    data-slides-desktop="<?php echo esc_attr((string) $cols_desktop); ?>"
                    data-loop="<?php echo $loop ? 'true' : 'false'; ?>"
                    data-nav="<?php echo $show_arrows ? 'true' : 'false'; ?>"
                    data-pagination="<?php echo $show_pagination ? 'true' : 'false'; ?>">
                    <div class="swiper-wrapper bs-latest-posts-list">
        <?php else : ?>
            <div class="row row-cols-<?php echo esc_attr((string) $cols_mobile); ?> row-cols-md-<?php echo esc_attr((string) $cols_tablet); ?> row-cols-lg-<?php echo esc_attr((string) $cols_desktop); ?> g-4 bs-latest-posts-list">
        <?php endif; ?>

        <?php foreach ($posts as $index => $post_obj) :
            $post_id    = (int) $post_obj->ID;
            $title      = get_the_title($post_id);
            $permalink  = get_permalink($post_id);
            $thumb_id   = $show_image && function_exists('get_post_thumbnail_id') ? get_post_thumbnail_id($post_id) : 0;
            $thumb_html = $thumb_id ? wp_get_attachment_image($thumb_id, 'large', false, [
                'class'   => $image_ratio !== 'none' ? 'w-100 h-100 object-fit-cover' : 'w-100 h-auto object-fit-cover',
                'loading' => 'lazy',
                'alt'     => esc_attr($title),
            ]) : '';

            $raw_text = '';
            if ($show_excerpt) {
                if ($excerpt_source === 'content') {
                    $raw_text = (string) ($post_obj->post_content ?? '');
                } else {
                    $raw_text = trim((string) ($post_obj->post_excerpt ?? ''));
                    if ($raw_text === '') {
                        $raw_text = (string) ($post_obj->post_content ?? '');
                    }
                }
                if (function_exists('strip_shortcodes')) {
                    $raw_text = strip_shortcodes($raw_text);
                }
                if (function_exists('excerpt_remove_blocks')) {
                    $raw_text = excerpt_remove_blocks($raw_text);
                }
                $trimmed_text = wp_trim_words(wp_strip_all_tags($raw_text), $excerpt_words, '...');
            } else {
                $trimmed_text = '';
            }

            $item_terms = isset($post_terms_map[$post_id]) ? implode(',', $post_terms_map[$post_id]) : '';
            $item_date  = function_exists('get_post_timestamp') ? (int) get_post_timestamp($post_obj) : strtotime((string) ($post_obj->post_date ?? 'now'));
            $item_title = function_exists('mb_strtolower') ? mb_strtolower($title, 'UTF-8') : strtolower($title);
            $item_order = (int) ($post_obj->menu_order ?? 0);
            $item_class = $is_carousel ? 'swiper-slide bs-latest-posts-item' : 'col bs-latest-posts-item';
        ?>
            <div class="<?php echo esc_attr($item_class); ?>"
                <?php if ($is_carousel) : ?>role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr(($index + 1) . ' / ' . $total_posts); ?>"<?php endif; ?>
                data-terms="<?php echo esc_attr($item_terms); ?>"
                data-date="<?php echo esc_attr((string) $item_date); ?>"
                data-title="<?php echo esc_attr($item_title); ?>"
                data-menu-order="<?php echo esc_attr((string) $item_order); ?>">
                <div class="card border-0 bg-transparent h-100">
                    <?php if ($thumb_html !== '') : ?>
                        <?php $media_classes = $image_ratio !== 'none'
                            ? 'bs-latest-posts-media ratio ratio-' . $image_ratio . ' rounded-4 overflow-hidden mb-3'
                            : 'bs-latest-posts-media rounded-4 overflow-hidden mb-3'; ?>
                        <?php if ($link_post && $permalink) : ?>
                            <a href="<?php echo esc_url($permalink); ?>" class="<?php echo esc_attr($media_classes); ?> d-block">
                                <?php echo $thumb_html; ?>
                            </a>
                        <?php else : ?>
                            <div class="<?php echo esc_attr($media_classes); ?>">
                                <?php echo $thumb_html; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if (($show_title && $title !== '') || $trimmed_text !== '') : ?>
                        <div class="card-body p-0">
                            <?php if ($show_title && $title !== '') : ?>
                                <h3 class="card-title h5 text-primary text-uppercase fw-bold mb-2">
                                    <?php if ($link_post && $permalink) : ?>
                                        <a href="<?php echo esc_url($permalink); ?>" class="text-decoration-none text-reset">
                                            <?php echo esc_html($title); ?>
                                        </a>
                                    <?php else : ?>
                                        <?php echo esc_html($title); ?>
                                    <?php endif; ?>
                                </h3>
                            <?php endif; ?>

                            <?php if ($trimmed_text !== '') : ?>
                                <p class="card-text small text-muted mb-0"><?php echo esc_html($trimmed_text); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if ($is_carousel) : ?>
                    </div>
                </div>
                <?php if ($show_arrows) : ?>
                    <button type="button" class="swiper-button-prev swiper-button-prev-<?php echo esc_attr($block_id); ?>" aria-label="<?php esc_attr_e('Anterior', 'ileben-landing'); ?>"></button>
                    <button type="button" class="swiper-button-next swiper-button-next-<?php echo esc_attr($block_id); ?>" aria-label="<?php esc_attr_e('Siguiente', 'ileben-landing'); ?>"></button>
                <?php endif; ?>
                <?php if ($show_pagination) : ?>
                    <div class="swiper-pagination swiper-pagination-<?php echo esc_attr($block_id); ?>"></div>
                <?php endif; ?>
            </div>
        <?php else : ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-light text-center d-none mt-3 js-latest-posts-empty" role="status">
            <?php esc_html_e('No se encontraron entradas para el filtro seleccionado.', 'ileben-landing'); ?>
        </div>
    </div>
<?php
    wp_reset_postdata();
    $is_rendering = false;
    return ob_get_clean();
}

/**
 * Register Latest Posts block.
 */
function bootstrap_theme_register_bs_latest_posts_block()
{
    register_block_type('bootstrap-theme/bs-latest-posts', [
        'api_version'     => 3,
        'render_callback' => 'bootstrap_theme_render_bs_latest_posts_block',
        'attributes'      => [
            'postType'                => ['type' => 'string', 'default' => 'post'],
            'categories'              => ['type' => 'array', 'default' => []],
            'postsPerPage'            => ['type' => 'number', 'default' => 6],
            'orderBy'                 => ['type' => 'string', 'default' => 'date'],
            'order'                   => ['type' => 'string', 'default' => 'DESC'],
            'columnsMobile'           => ['type' => 'number', 'default' => 1],
            'columnsTablet'           => ['type' => 'number', 'default' => 2],
            'columnsDesktop'          => ['type' => 'number', 'default' => 3],
            'enableCarousel'          => ['type' => 'boolean', 'default' => true],
            'showArrows'              => ['type' => 'boolean', 'default' => true],
            'showPagination'          => ['type' => 'boolean', 'default' => false],
            'loop'                    => ['type' => 'boolean', 'default' => false],
            'showImage'               => ['type' => 'boolean', 'default' => true],
            'imageRatio'              => ['type' => 'string', 'default' => '1x1'],
            'showTitle'               => ['type' => 'boolean', 'default' => true],
            'linkPost'                => ['type' => 'boolean', 'default' => true],
            'showExcerpt'             => ['type' => 'boolean', 'default' => true],
            'excerptSource'           => ['type' => 'string', 'default' => 'excerpt'],
            'excerptWords'            => ['type' => 'number', 'default' => 20],
            'showFrontCategoryFilter' => ['type' => 'boolean', 'default' => false],
            'showFrontOrderFilter'    => ['type' => 'boolean', 'default' => false],
            'className'               => ['type' => 'string', 'default' => ''],
        ],
    ]);
}
add_action('init', 'bootstrap_theme_register_bs_latest_posts_block');
