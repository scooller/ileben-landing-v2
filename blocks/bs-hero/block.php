<?php

/**
 * Bootstrap Hero Block
 *
 * @package ileben-landing
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sanitize CSS height value (e.g. 420px, 60vh, 30rem).
 *
 * @param string $value
 * @param string $default
 * @return string
 */
function bootstrap_theme_bs_hero_sanitize_height($value, $default = '420px')
{
    $value = trim((string) $value);
    if (preg_match('/^\d+(\.\d+)?(px|vh|vw|rem|em|%|svh|dvh)$/', $value)) {
        return $value;
    }
    return $default;
}

/**
 * Render Bootstrap Hero Block.
 *
 * @param array<string, mixed> $attributes
 * @param string               $content
 * @param WP_Block|array       $block
 * @return string
 */
function bootstrap_theme_render_bs_hero_block($attributes, $content, $block)
{
    $container_type = ($attributes['containerType'] ?? 'container-fluid') === 'container'
        ? 'container'
        : 'container-fluid';

    $use_featured = array_key_exists('useFeaturedImage', $attributes)
        ? (bool) $attributes['useFeaturedImage']
        : true;
    $image_id = isset($attributes['imageId']) ? absint($attributes['imageId']) : 0;
    $image_url = isset($attributes['imageUrl']) ? esc_url_raw((string) $attributes['imageUrl']) : '';
    $image_alt = isset($attributes['imageAlt']) ? sanitize_text_field((string) $attributes['imageAlt']) : '';

    $allowed_fits = ['cover', 'contain', 'fill'];
    $raw_fit = $attributes['objectFit'] ?? 'cover';
    $object_fit = in_array($raw_fit, $allowed_fits, true) ? $raw_fit : 'cover';

    $allowed_positions = [
        'center center', 'center top', 'center bottom',
        'left center', 'right center',
        'left top', 'right top', 'left bottom', 'right bottom',
    ];
    $raw_position = $attributes['objectPosition'] ?? 'center center';
    $object_position = in_array($raw_position, $allowed_positions, true) ? $raw_position : 'center center';

    $height = bootstrap_theme_bs_hero_sanitize_height($attributes['height'] ?? '420px', '420px');

    $overlay_color = sanitize_hex_color($attributes['overlayColor'] ?? '#000000');
    if (!$overlay_color) {
        $overlay_color = '#000000';
    }
    $overlay_opacity = isset($attributes['overlayOpacity']) ? (int) $attributes['overlayOpacity'] : 40;
    $overlay_opacity = max(0, min(90, $overlay_opacity));

    $show_title = array_key_exists('showTitle', $attributes) ? (bool) $attributes['showTitle'] : true;
    $custom_title = trim((string) ($attributes['customTitle'] ?? ''));
    $title = $custom_title !== '' ? $custom_title : (function_exists('get_the_title') ? (string) get_the_title() : '');

    $title_tag = ($attributes['titleTag'] ?? 'h1') === 'h2' ? 'h2' : 'h1';

    $size_map = [
        's'  => 'h3',
        'm'  => 'h1',
        'l'  => 'display-5',
        'xl' => 'display-3',
    ];
    $title_size_key = $attributes['titleSize'] ?? 'm';
    $title_size_class = $size_map[$title_size_key] ?? 'h1';

    $text_color = ($attributes['textColor'] ?? 'text-white') === 'text-dark' ? 'text-dark' : 'text-white';

    $allowed_align = ['start', 'center', 'end'];
    $raw_h = $attributes['horizontalAlign'] ?? 'center';
    $h_align = in_array($raw_h, $allowed_align, true) ? $raw_h : 'center';
    $raw_v = $attributes['verticalAlign'] ?? 'center';
    $v_align = in_array($raw_v, $allowed_align, true) ? $raw_v : 'center';

    $section_classes = ['bs-hero', $container_type];
    if ($container_type === 'container-fluid') {
        $section_classes[] = 'px-0';
    }
    if (!empty($attributes['className'])) {
        $section_classes[] = $attributes['className'];
    } elseif (is_object($block) && !empty($block->attributes['className'])) {
        $section_classes[] = $block->attributes['className'];
    }

    $anchor = !empty($attributes['anchor']) ? preg_replace('/[^a-zA-Z0-9_\-:]/', '', trim((string) $attributes['anchor'])) : '';
    $id_attr = $anchor ? ' id="' . esc_attr($anchor) . '"' : '';
    $animation_attrs = function_exists('bootstrap_theme_get_animation_attributes')
        ? bootstrap_theme_get_animation_attributes($attributes, $block)
        : '';

    $img_class = 'bs-hero-img position-absolute top-0 start-0 w-100 h-100 object-fit-' . $object_fit;
    $img_style = 'object-position:' . $object_position . ';';

    $img_html = '';
    if ($use_featured && function_exists('has_post_thumbnail') && has_post_thumbnail()) {
        $img_html = get_the_post_thumbnail(null, 'full', [
            'class' => $img_class,
            'style' => $img_style,
        ]);
    } elseif ($image_id > 0 && function_exists('wp_get_attachment_image')) {
        $img_html = wp_get_attachment_image($image_id, 'full', false, [
            'class' => $img_class,
            'style' => $img_style,
        ]);
    } elseif ($image_url !== '') {
        $img_html = sprintf(
            '<img src="%s" alt="%s" class="%s" style="%s">',
            esc_url($image_url),
            esc_attr($image_alt),
            esc_attr($img_class),
            esc_attr($img_style)
        );
    }

    $inner_content_class = $container_type === 'container-fluid' ? 'container' : 'px-4';

    ob_start();
    ?>
    <section class="<?php echo esc_attr(implode(' ', array_unique($section_classes))); ?>"<?php echo $id_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $animation_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
        <div class="bs-hero-inner position-relative overflow-hidden d-flex align-items-<?php echo esc_attr($v_align); ?> justify-content-<?php echo esc_attr($h_align); ?>" style="min-height:<?php echo esc_attr($height); ?>;">
            <?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

            <?php if ($overlay_opacity > 0) : ?>
                <div class="bs-hero-overlay position-absolute top-0 start-0 w-100 h-100" style="background-color:<?php echo esc_attr($overlay_color); ?>;opacity:<?php echo esc_attr($overlay_opacity / 100); ?>;" aria-hidden="true"></div>
            <?php endif; ?>

            <div class="bs-hero-content position-relative z-1 w-100 py-5 text-<?php echo esc_attr($h_align); ?> <?php echo esc_attr($text_color); ?>">
                <div class="<?php echo esc_attr($inner_content_class); ?>">
                    <?php if ($show_title && $title !== '') : ?>
                        <<?php echo $title_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="bs-hero-title <?php echo esc_attr($title_size_class); ?> <?php echo esc_attr($text_color); ?> mb-0"><?php echo esc_html($title); ?></<?php echo $title_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                    <?php endif; ?>

                    <?php if (trim((string) $content) !== '') : ?>
                        <div class="bs-hero-extra mt-3">
                            <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php

    return ob_get_clean();
}

/**
 * Register Bootstrap Hero Block.
 */
function bootstrap_theme_register_bs_hero_block()
{
    register_block_type('bootstrap-theme/bs-hero', [
        'api_version'     => 3,
        'render_callback' => 'bootstrap_theme_render_bs_hero_block',
        'supports'        => [
            'anchor' => true,
        ],
        'attributes'      => [
            'containerType'    => ['type' => 'string', 'default' => 'container-fluid'],
            'useFeaturedImage' => ['type' => 'boolean', 'default' => true],
            'imageId'          => ['type' => 'number', 'default' => 0],
            'imageUrl'         => ['type' => 'string', 'default' => ''],
            'imageAlt'         => ['type' => 'string', 'default' => ''],
            'objectFit'        => ['type' => 'string', 'default' => 'cover'],
            'objectPosition'   => ['type' => 'string', 'default' => 'center center'],
            'height'           => ['type' => 'string', 'default' => '420px'],
            'overlayColor'     => ['type' => 'string', 'default' => '#000000'],
            'overlayOpacity'   => ['type' => 'number', 'default' => 40],
            'showTitle'        => ['type' => 'boolean', 'default' => true],
            'customTitle'      => ['type' => 'string', 'default' => ''],
            'titleTag'         => ['type' => 'string', 'default' => 'h1'],
            'titleSize'        => ['type' => 'string', 'default' => 'm'],
            'textColor'        => ['type' => 'string', 'default' => 'text-white'],
            'horizontalAlign'  => ['type' => 'string', 'default' => 'center'],
            'verticalAlign'    => ['type' => 'string', 'default' => 'center'],
            'className'        => ['type' => 'string', 'default' => ''],
            'anchor'           => ['type' => 'string', 'default' => ''],
        ],
    ]);
}
add_action('init', 'bootstrap_theme_register_bs_hero_block');
