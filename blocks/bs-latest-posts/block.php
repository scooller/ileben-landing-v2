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
 * Auto-discover ACF fields assigned to a given post type.
 *
 * @param string $post_type
 * @return array<int, array<string, string>>
 */
function bootstrap_theme_get_acf_fields_for_post_type($post_type)
{
    if (!function_exists('acf_get_field_groups') || !function_exists('acf_get_fields')) {
        return [];
    }

    $groups = acf_get_field_groups(['post_type' => $post_type]);
    if (empty($groups) || !is_array($groups)) {
        return [];
    }

    $skip_types = ['tab', 'message', 'accordion', 'clone', 'group', 'repeater', 'flexible_content'];
    $seen = [];
    $result = [];

    foreach ($groups as $group) {
        if (empty($group['key'])) {
            continue;
        }
        $fields = acf_get_fields($group['key']);
        if (empty($fields) || !is_array($fields)) {
            continue;
        }
        foreach ($fields as $field) {
            $name = (string) ($field['name'] ?? '');
            $type = (string) ($field['type'] ?? '');
            if ($name === '' || isset($seen[$name]) || in_array($type, $skip_types, true)) {
                continue;
            }
            $seen[$name] = true;
            $result[] = [
                'name'  => $name,
                'label' => !empty($field['label']) ? (string) $field['label'] : $name,
                'type'  => $type,
            ];
        }
    }

    return $result;
}

/**
 * Build editor data (public post types + taxonomy terms + ACF fields) for inspector controls.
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
            'slug'      => $slug,
            'label'     => !empty($obj->labels->name) ? $obj->labels->name : $slug,
            'taxonomy'  => $taxonomy,
            'terms'     => $terms_data,
            'acfFields' => bootstrap_theme_get_acf_fields_for_post_type($slug),
        ];
    }

    return ['postTypes' => $post_types_data];
}

/**
 * Read an ACF field or post meta value safely.
 *
 * @param int    $post_id
 * @param string $field_name
 * @return mixed
 */
function bootstrap_theme_get_latest_post_meta_value($post_id, $field_name)
{
    $field_name = sanitize_key((string) $field_name);
    if ($field_name === '') {
        return null;
    }

    if (function_exists('get_field')) {
        $val = get_field($field_name, $post_id);
        if ($val !== null && $val !== '' && $val !== false) {
            return $val;
        }
    }

    if (function_exists('get_post_meta')) {
        $meta = get_post_meta($post_id, $field_name, true);
        if ($meta !== '' && $meta !== false) {
            return $meta;
        }
    }

    return null;
}

/**
 * Render badge ACF value (supports ACF Image array, attachment ID, image URL, or short text).
 *
 * @param mixed $value
 * @return string
 */
function bootstrap_theme_render_latest_post_badge($value)
{
    if (empty($value)) {
        return '';
    }

    if (is_array($value)) {
        if (!empty($value['ID']) && function_exists('wp_get_attachment_image')) {
            return wp_get_attachment_image((int) $value['ID'], 'medium', false, [
                'class'   => 'bs-latest-posts-badge-img',
                'loading' => 'lazy',
                'alt'     => esc_attr((string) ($value['alt'] ?? '')),
            ]);
        }
        if (!empty($value['url'])) {
            return sprintf(
                '<img src="%s" alt="%s" class="bs-latest-posts-badge-img" loading="lazy">',
                esc_url((string) $value['url']),
                esc_attr((string) ($value['alt'] ?? ''))
            );
        }
        return '';
    }

    if (is_numeric($value) && (int) $value > 0 && function_exists('wp_get_attachment_image')) {
        $img = wp_get_attachment_image((int) $value, 'medium', false, [
            'class'   => 'bs-latest-posts-badge-img',
            'loading' => 'lazy',
        ]);
        if ($img !== '') {
            return $img;
        }
    }

    $str = trim((string) $value);
    if ($str === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $str)) {
        return sprintf(
            '<img src="%s" alt="" class="bs-latest-posts-badge-img" loading="lazy">',
            esc_url($str)
        );
    }

    return '<span class="badge text-bg-danger text-uppercase px-2 py-2 shadow-sm">' . esc_html($str) . '</span>';
}

/**
 * Sanitize optional free CSS height (e.g. 460px, 60vh).
 */
function bootstrap_theme_latest_posts_sanitize_height($value)
{
    $value = trim((string) $value);
    if (preg_match('/^\d+(\.\d+)?(px|vh|vw|rem|em|svh|dvh)$/', $value)) {
        return $value;
    }
    return '';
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
    $gutter            = max(0, min(5, isset($attributes['gutter']) ? (int) $attributes['gutter'] : 4));
    $space_between_rem = [0 => '0', 1 => '0.25', 2 => '0.5', 3 => '1', 4 => '1.5', 5 => '3'][$gutter];

    $enable_carousel = !isset($attributes['enableCarousel']) || !empty($attributes['enableCarousel']);
    $show_arrows     = !isset($attributes['showArrows']) || !empty($attributes['showArrows']);
    $show_pagination = !empty($attributes['showPagination']);
    $loop            = !empty($attributes['loop']);

    $show_image = !isset($attributes['showImage']) || !empty($attributes['showImage']);
    $allowed_ratios = ['1x1', '4x3', '16x9', '21x9', '3x4', '2x3', '9x16', 'none'];
    $image_ratio = sanitize_text_field((string) ($attributes['imageRatio'] ?? '1x1'));
    if (!in_array($image_ratio, $allowed_ratios, true)) {
        $image_ratio = '1x1';
    }
    $custom_aspect_ratios = [
        '3x4'  => '133.333%',
        '2x3'  => '150%',
        '9x16' => '177.778%',
    ];

    $allowed_fits = ['cover', 'contain', 'fill'];
    $raw_fit = (string) ($attributes['imageFit'] ?? 'cover');
    $image_fit = in_array($raw_fit, $allowed_fits, true) ? $raw_fit : 'cover';
    $image_height = bootstrap_theme_latest_posts_sanitize_height($attributes['imageHeight'] ?? '');

    $allowed_cat_pos = ['none', 'overlay-top', 'body'];
    $raw_cat_pos = (string) ($attributes['categoryPosition'] ?? 'none');
    $category_position = in_array($raw_cat_pos, $allowed_cat_pos, true) ? $raw_cat_pos : 'none';

    $show_title = !isset($attributes['showTitle']) || !empty($attributes['showTitle']);
    $allowed_title_pos = ['body', 'overlay-bottom', 'overlay-top'];
    $raw_title_pos = (string) ($attributes['titlePosition'] ?? 'body');
    $title_position = in_array($raw_title_pos, $allowed_title_pos, true) ? $raw_title_pos : 'body';

    $link_post = !isset($attributes['linkPost']) || !empty($attributes['linkPost']);

    $show_excerpt = !isset($attributes['showExcerpt']) || !empty($attributes['showExcerpt']);
    $allowed_excerpt_pos = ['body', 'overlay-bottom'];
    $raw_excerpt_pos = (string) ($attributes['excerptPosition'] ?? 'body');
    $excerpt_position = in_array($raw_excerpt_pos, $allowed_excerpt_pos, true) ? $raw_excerpt_pos : 'body';
    $excerpt_source = ($attributes['excerptSource'] ?? 'excerpt') === 'content' ? 'content' : 'excerpt';
    $excerpt_words  = max(1, (int) ($attributes['excerptWords'] ?? 20));

    $top_meta_field = sanitize_key((string) ($attributes['topMetaField'] ?? ''));
    $top_meta_icon  = sanitize_text_field((string) ($attributes['topMetaIcon'] ?? 'fa-solid fa-location-dot'));
    $badge_meta_field = sanitize_key((string) ($attributes['badgeMetaField'] ?? ''));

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
    $is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
    $is_carousel = $enable_carousel && ($total_posts > $cols_desktop) && !$is_editor_preview;
    $block_id = function_exists('wp_unique_id') ? wp_unique_id('bs-latest-posts-') : uniqid('bs-latest-posts-');

    // Collect terms present in rendered posts for front-end filter and card category labels
    $front_terms = [];
    $post_terms_map = [];
    $post_term_names_map = [];
    if ($taxonomy !== '' && function_exists('get_the_terms')) {
        foreach ($posts as $p) {
            $terms = get_the_terms($p->ID, $taxonomy);
            $slugs = [];
            $names = [];
            if (!is_wp_error($terms) && !empty($terms)) {
                foreach ($terms as $t) {
                    $slugs[] = $t->slug;
                    $names[] = $t->name;
                    $front_terms[$t->slug] = $t->name;
                }
            }
            $post_terms_map[$p->ID] = $slugs;
            $post_term_names_map[$p->ID] = $names;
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
    $allowed_title_html = [
        'small' => ['class' => []],
        'br'    => [],
        'span'  => ['class' => []],
    ];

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
                    data-space-between-rem="<?php echo esc_attr($space_between_rem); ?>"
                    data-loop="<?php echo $loop ? 'true' : 'false'; ?>"
                    data-nav="<?php echo $show_arrows ? 'true' : 'false'; ?>"
                    data-pagination="<?php echo $show_pagination ? 'true' : 'false'; ?>">
                    <div class="swiper-wrapper bs-latest-posts-list">
        <?php else : ?>
            <div class="row row-cols-<?php echo esc_attr((string) $cols_mobile); ?> row-cols-md-<?php echo esc_attr((string) $cols_tablet); ?> row-cols-lg-<?php echo esc_attr((string) $cols_desktop); ?> g-<?php echo esc_attr((string) $gutter); ?> bs-latest-posts-list">
        <?php endif; ?>

        <?php foreach ($posts as $index => $post_obj) :
            $post_id    = (int) $post_obj->ID;
            $title      = (string) get_the_title($post_id);
            $title_safe = function_exists('wp_kses') ? wp_kses($title, $allowed_title_html) : esc_html($title);
            $title_alt  = wp_strip_all_tags($title);
            $permalink  = get_permalink($post_id);
            $thumb_id   = $show_image && function_exists('get_post_thumbnail_id') ? get_post_thumbnail_id($post_id) : 0;
            $use_fixed_box = ($image_height !== '' || $image_ratio !== 'none');
            $img_class  = ($use_fixed_box ? 'w-100 h-100' : 'w-100 h-auto') . ' object-fit-' . $image_fit;
            $thumb_html = $thumb_id ? wp_get_attachment_image($thumb_id, 'large', false, [
                'class'   => $img_class,
                'loading' => 'lazy',
                'alt'     => esc_attr($title_alt),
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

            $term_names = $post_term_names_map[$post_id] ?? [];
            $category_label = !empty($term_names) ? implode(', ', $term_names) : '';

            $top_meta_val = $top_meta_field !== '' ? bootstrap_theme_get_latest_post_meta_value($post_id, $top_meta_field) : null;
            $top_meta_text = is_scalar($top_meta_val) ? trim((string) $top_meta_val) : '';

            $badge_raw = $badge_meta_field !== '' ? bootstrap_theme_get_latest_post_meta_value($post_id, $badge_meta_field) : null;
            $badge_html = bootstrap_theme_render_latest_post_badge($badge_raw);

            $has_top_overlay = ($category_position === 'overlay-top' && $category_label !== '')
                || ($title_position === 'overlay-top' && $show_title && $title !== '')
                || $top_meta_text !== ''
                || $badge_html !== '';

            $has_bottom_overlay = ($title_position === 'overlay-bottom' && $show_title && $title !== '')
                || ($excerpt_position === 'overlay-bottom' && $trimmed_text !== '');

            $has_body_content = ($category_position === 'body' && $category_label !== '')
                || ($title_position === 'body' && $show_title && $title !== '')
                || ($excerpt_position === 'body' && $trimmed_text !== '');

            $item_terms = isset($post_terms_map[$post_id]) ? implode(',', $post_terms_map[$post_id]) : '';
            $item_date  = function_exists('get_post_timestamp') ? (int) get_post_timestamp($post_obj) : strtotime((string) ($post_obj->post_date ?? 'now'));
            $item_title = function_exists('mb_strtolower') ? mb_strtolower($title_alt, 'UTF-8') : strtolower($title_alt);
            $item_order = (int) ($post_obj->menu_order ?? 0);
            $item_class = $is_carousel ? 'swiper-slide bs-latest-posts-item' : 'col bs-latest-posts-item';

            $media_classes = ['bs-latest-posts-media', 'position-relative', 'rounded-4', 'overflow-hidden'];
            $media_style = '';
            if ($image_height !== '') {
                $media_style = 'height:' . $image_height . ';';
            } elseif ($image_ratio !== 'none') {
                $media_classes[] = 'ratio';
                if (isset($custom_aspect_ratios[$image_ratio])) {
                    $media_style = '--bs-aspect-ratio:' . $custom_aspect_ratios[$image_ratio] . ';';
                } else {
                    $media_classes[] = 'ratio-' . $image_ratio;
                }
            }
            if ($has_body_content) {
                $media_classes[] = 'mb-3';
            }
            $media_class_str = implode(' ', $media_classes);
            $media_style_attr = $media_style !== '' ? ' style="' . esc_attr($media_style) . '"' : '';
        ?>
            <div class="<?php echo esc_attr($item_class); ?>"
                <?php if ($is_carousel) : ?>role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr(($index + 1) . ' / ' . $total_posts); ?>"<?php endif; ?>
                data-terms="<?php echo esc_attr($item_terms); ?>"
                data-date="<?php echo esc_attr((string) $item_date); ?>"
                data-title="<?php echo esc_attr($item_title); ?>"
                data-menu-order="<?php echo esc_attr((string) $item_order); ?>">
                <div class="card border-0 bg-transparent h-100">
                    <?php if ($thumb_html !== '') : ?>
                        <?php $media_tag = ($link_post && $permalink) ? 'a' : 'div'; ?>
                        <<?php echo $media_tag; ?>
                            <?php if ($media_tag === 'a') : ?>href="<?php echo esc_url($permalink); ?>"<?php endif; ?>
                            class="<?php echo esc_attr($media_class_str . ($media_tag === 'a' ? ' d-block text-decoration-none' : '')); ?>"<?php echo $media_style_attr; ?>>
                            <?php echo $thumb_html; ?>

                            <?php if ($has_top_overlay || $has_bottom_overlay) : ?>
                                <div class="bs-latest-posts-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-between pointer-events-none">
                                    <?php if ($has_top_overlay) : ?>
                                        <div class="bs-latest-posts-overlay-top d-flex align-items-start justify-content-between gap-2 p-3 text-white">
                                            <div class="bs-latest-posts-top-left">
                                                <?php if ($category_position === 'overlay-top' && $category_label !== '') : ?>
                                                    <div class="bs-latest-posts-category fw-semibold lh-sm"><?php echo esc_html($category_label); ?></div>
                                                <?php endif; ?>
                                                <?php if ($top_meta_text !== '') : ?>
                                                    <div class="bs-latest-posts-top-meta small opacity-90 mt-1">
                                                        <?php if ($top_meta_icon !== '') : ?>
                                                            <i class="<?php echo esc_attr($top_meta_icon); ?> me-1" aria-hidden="true"></i>
                                                        <?php endif; ?>
                                                        <?php echo esc_html($top_meta_text); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($title_position === 'overlay-top' && $show_title && $title !== '') : ?>
                                                    <h3 class="bs-latest-posts-title card-title h5 text-white text-uppercase fw-bold mb-0 mt-1"><?php echo $title_safe; ?></h3>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($badge_html !== '') : ?>
                                                <div class="bs-latest-posts-badge flex-shrink-0"><?php echo $badge_html; ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php else : ?>
                                        <div></div>
                                    <?php endif; ?>

                                    <?php if ($has_bottom_overlay) : ?>
                                        <div class="bs-latest-posts-overlay-bottom p-3 text-white">
                                            <?php if ($title_position === 'overlay-bottom' && $show_title && $title !== '') : ?>
                                                <h3 class="bs-latest-posts-title card-title h5 text-white text-uppercase fw-bold mb-1"><?php echo $title_safe; ?></h3>
                                            <?php endif; ?>
                                            <?php if ($excerpt_position === 'overlay-bottom' && $trimmed_text !== '') : ?>
                                                <p class="card-text small text-white mb-0 opacity-90"><?php echo esc_html($trimmed_text); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </<?php echo $media_tag; ?>>
                    <?php endif; ?>

                    <?php if ($has_body_content) : ?>
                        <div class="card-body p-0">
                            <?php if ($category_position === 'body' && $category_label !== '') : ?>
                                <div class="bs-latest-posts-category small text-muted mb-1"><?php echo esc_html($category_label); ?></div>
                            <?php endif; ?>

                            <?php if ($title_position === 'body' && $show_title && $title !== '') : ?>
                                <h3 class="bs-latest-posts-title card-title h5 text-primary text-uppercase fw-bold mb-2">
                                    <?php if ($link_post && $permalink) : ?>
                                        <a href="<?php echo esc_url($permalink); ?>" class="text-decoration-none text-reset">
                                            <?php echo $title_safe; ?>
                                        </a>
                                    <?php else : ?>
                                        <?php echo $title_safe; ?>
                                    <?php endif; ?>
                                </h3>
                            <?php endif; ?>

                            <?php if ($excerpt_position === 'body' && $trimmed_text !== '') : ?>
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
                    <div class="swiper-button-prev swiper-button-prev-<?php echo esc_attr($block_id); ?>"></div>
                    <div class="swiper-button-next swiper-button-next-<?php echo esc_attr($block_id); ?>"></div>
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
            'gutter'                  => ['type' => 'number', 'default' => 4],
            'enableCarousel'          => ['type' => 'boolean', 'default' => true],
            'showArrows'              => ['type' => 'boolean', 'default' => true],
            'showPagination'          => ['type' => 'boolean', 'default' => false],
            'loop'                    => ['type' => 'boolean', 'default' => false],
            'showImage'               => ['type' => 'boolean', 'default' => true],
            'imageRatio'              => ['type' => 'string', 'default' => '1x1'],
            'imageFit'                => ['type' => 'string', 'default' => 'cover'],
            'imageHeight'             => ['type' => 'string', 'default' => ''],
            'categoryPosition'        => ['type' => 'string', 'default' => 'none'],
            'showTitle'               => ['type' => 'boolean', 'default' => true],
            'titlePosition'           => ['type' => 'string', 'default' => 'body'],
            'linkPost'                => ['type' => 'boolean', 'default' => true],
            'showExcerpt'             => ['type' => 'boolean', 'default' => true],
            'excerptPosition'         => ['type' => 'string', 'default' => 'body'],
            'excerptSource'           => ['type' => 'string', 'default' => 'excerpt'],
            'excerptWords'            => ['type' => 'number', 'default' => 20],
            'topMetaField'            => ['type' => 'string', 'default' => ''],
            'topMetaIcon'             => ['type' => 'string', 'default' => 'fa-solid fa-location-dot'],
            'badgeMetaField'          => ['type' => 'string', 'default' => ''],
            'showFrontCategoryFilter' => ['type' => 'boolean', 'default' => false],
            'showFrontOrderFilter'    => ['type' => 'boolean', 'default' => false],
            'className'               => ['type' => 'string', 'default' => ''],
        ],
    ]);
}
add_action('init', 'bootstrap_theme_register_bs_latest_posts_block');
