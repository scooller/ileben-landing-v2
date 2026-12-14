<?php

/**
 * Asset loading and helpers.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ileben_hex_to_rgb($hex)
{
    $hex = ltrim($hex, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    $int = hexdec($hex);
    return [
        ($int >> 16) & 255,
        ($int >> 8) & 255,
        $int & 255,
    ];
}

function ileben_adjust_color($hex, $factor)
{
    [$r, $g, $b] = ileben_hex_to_rgb($hex);
    $adj = function ($c) use ($factor) {
        $v = (int) round($c * $factor);
        return max(0, min(255, $v));
    };
    return sprintf('#%02x%02x%02x', $adj($r), $adj($g), $adj($b));
}

function ileben_rgb_string($hex, $factor = 1.0)
{
    [$r, $g, $b] = ileben_hex_to_rgb($hex);
    $adj = function ($c) use ($factor) {
        $v = (int) round($c * $factor);
        return max(0, min(255, $v));
    };
    return $adj($r) . ', ' . $adj($g) . ', ' . $adj($b);
}

function ileben_find_asset($pattern)
{
    $dist_path = ILEBEN_THEME_DIR . '/dist/assets/';
    if (!is_dir($dist_path)) {
        return null;
    }

    $files = glob($dist_path . $pattern);
    if (!empty($files)) {
        usort($files, function ($a, $b) {
            return filemtime($b) <=> filemtime($a);
        });

        return ILEBEN_THEME_URI . '/dist/assets/' . basename($files[0]);
    }

    return null;
}

function ileben_get_vite_manifest()
{
    static $manifest = null;

    if ($manifest !== null) {
        return $manifest;
    }

    $manifest_path = ILEBEN_THEME_DIR . '/dist/.vite/manifest.json';
    if (!file_exists($manifest_path)) {
        $manifest = [];
        return $manifest;
    }

    $raw_manifest = file_get_contents($manifest_path);
    if ($raw_manifest === false) {
        $manifest = [];
        return $manifest;
    }

    $decoded = json_decode($raw_manifest, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
        $manifest = [];
        return $manifest;
    }

    $manifest = $decoded;
    return $manifest;
}

function ileben_find_manifest_asset($entry)
{
    $manifest = ileben_get_vite_manifest();

    if (empty($manifest[$entry]['file']) || !is_string($manifest[$entry]['file'])) {
        return null;
    }

    $file = ltrim($manifest[$entry]['file'], '/');
    return ILEBEN_THEME_URI . '/dist/' . $file;
}

function ileben_google_font_family()
{
    if (function_exists('get_field')) {
        $family = get_field('google_font_family', 'option');
        if ($family) {
            return $family;
        }
    }
    return 'family=Open+Sans:ital,wght@0,300..800;1,300..800';
}

add_action('wp_enqueue_scripts', function () {
    // Enqueue jQuery
    wp_enqueue_script('jquery');

    // Find compiled CSS file from Vite manifest, fallback to glob
    $css_file = ileben_find_manifest_asset('style.css');
    if (!$css_file) {
        $css_file = ileben_find_asset('style-*.css');
    }
    if ($css_file) {
        wp_enqueue_style('ileben-style', $css_file, [], ILEBEN_THEME_VERSION, 'all');
    }

    // Find compiled JS file (IIFE bundle) from Vite manifest, fallback to glob
    $js_file = ileben_find_manifest_asset('assets/js/main.js');
    if (!$js_file) {
        $js_file = ileben_find_asset('main-*.js');
    }
    if ($js_file) {
        wp_enqueue_script('ileben-main', $js_file, [], ILEBEN_THEME_VERSION, true);

        // Localize global Swiper config from ACF Options
        if (function_exists('get_field')) {
            $breakpoints_raw = get_field('swiper_breakpoints', 'option');
            $breakpoints = null;
            if (is_string($breakpoints_raw) && $breakpoints_raw !== '') {
                $decoded = json_decode($breakpoints_raw, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $breakpoints = $decoded;
                }
            }
            if (!$breakpoints) {
                $breakpoints = [
                    768 => ['slidesPerView' => 1.5],
                    1024 => ['slidesPerView' => 2.2],
                ];
            }

            $swiper_config = [
                'enableNavigation' => (bool) get_field('swiper_enable_navigation', 'option'),
                'enablePagination' => (bool) get_field('swiper_enable_pagination', 'option'),
                'loop' => (bool) get_field('swiper_loop', 'option'),
                'speed' => (int) (get_field('swiper_speed', 'option') ?: 500),
                'autoplay' => (bool) get_field('swiper_autoplay', 'option'),
                'autoplayDelay' => (int) (get_field('swiper_autoplay_delay', 'option') ?: 4000),
                'spaceBetween' => (int) (get_field('swiper_space_between', 'option') ?: 16),
                'slidesPerView' => (float) (get_field('swiper_slides_per_view', 'option') ?: 1.1),
                'breakpoints' => $breakpoints,
            ];
            wp_localize_script('ileben-main', 'ILEBEN_SWIPER', $swiper_config);

            // Pass Font Awesome URL to JS async loader (single source of truth)
            wp_localize_script('ileben-main', 'ILEBEN_FA', ['url' => ILEBEN_FA_URL]);

            // Localize GSAP config from ACF Options
            $gsap_config = [
                'enableGsap' => (bool) get_field('enable_gsap', 'option'),
                'enableScrollTrigger' => (bool) get_field('enable_scrolltrigger', 'option'),
                'enableScrollTo' => (bool) get_field('enable_scrollto', 'option'),
                'enableSplitText' => (bool) get_field('enable_splittext', 'option'),
                'enableDraggable' => (bool) get_field('enable_draggable', 'option'),
            ];
            wp_localize_script('ileben-main', 'ILEBEN_GSAP', $gsap_config);

            // Localize CF7 multistep config
            $show_step_titles = get_field('wpcf7_show_step_titles', 'option');
            $show_progress_bar = get_field('wpcf7_show_progress_bar', 'option');

            $cf7_config = [
                'nextButtonLabel' => (string) (get_field('wpcf7_next_button_label', 'option') ?: __('Siguiente', 'ileben-landing')),
                'prevButtonLabel' => (string) (get_field('wpcf7_prev_button_label', 'option') ?: __('Anterior', 'ileben-landing')),
                'stepAnimation' => (string) (get_field('wpcf7_step_animation', 'option') ?: 'fade'),
                'stepAnimationDuration' => (int) (get_field('wpcf7_step_animation_duration', 'option') ?: 250),
                'stepAnimationEasing' => (string) (get_field('wpcf7_step_animation_easing', 'option') ?: 'ease'),
                'toastMessage' => (string) (get_field('wpcf7_toast_message', 'option') ?: __('Por favor completa los campos requeridos.', 'ileben-landing')),
                'rutFormat' => (string) (get_field('wpcf7_rut_format', 'option') ?: 'plain'),
                'rutErrorMessage' => (string) (get_field('wpcf7_rut_error_message', 'option') ?: __('RUT invalido', 'ileben-landing')),
                'showStepTitles' => (bool) $show_step_titles && $show_step_titles !== '0',
                'stepTitleMode' => (string) (get_field('wpcf7_step_title_mode', 'option') ?: 'label'),
                'showProgressBar' => (bool) $show_progress_bar && $show_progress_bar !== '0',
                'stepLabelPrefix' => (string) (get_field('wpcf7_step_label_prefix', 'option') ?: __('Paso', 'ileben-landing')),
                'submitLabel' => (string) (get_field('wpcf7_submit_button_label', 'option') ?: __('Enviar', 'ileben-landing')),
            ];
            wp_localize_script('ileben-main', 'ILEBEN_CF7', $cf7_config);

            wp_localize_script('ileben-main', 'ILEBEN_I18N', [
                'plantasNoResults' => __('No se encontraron plantas con los filtros seleccionados.', 'ileben-landing'),
            ]);
        }
    }

    // Google Fonts enqueue (with display=swap for FOUT optimization)
    $family = ileben_google_font_family();
    $family = str_replace('&#038;', '&', $family); // Fix ACF encoding issue
    $google_url = 'https://fonts.googleapis.com/css2?' . $family . '&display=swap';
    wp_enqueue_style('ileben-google-fonts', $google_url, [], null);

    // Font Awesome frontend (single source of truth: ILEBEN_FA_URL)
    wp_enqueue_style('font-awesome', ILEBEN_FA_URL, [], ILEBEN_FA_VERSION);

    // Select2 for enhanced form-select dropdowns (plantas showcase filters)
    wp_enqueue_style('select2', ILEBEN_SELECT2_CSS_URL, [], ILEBEN_SELECT2_VERSION);
    wp_enqueue_script('select2', ILEBEN_SELECT2_JS_URL, ['jquery'], ILEBEN_SELECT2_VERSION, true);

    // Theme base stylesheet
    wp_enqueue_style('ileben-theme-style', ILEBEN_THEME_URI . '/style.css', [], ILEBEN_THEME_VERSION);
});

/**
 * Enqueue block editor stylesheet in the iframe-compatible hook.
 */
add_action('enqueue_block_assets', function () {
    if (!is_admin()) {
        return;
    }

    // Load Font Awesome in editor iframe so icon blocks render correctly.
    wp_enqueue_style('font-awesome-editor', ILEBEN_FA_URL, [], ILEBEN_FA_VERSION);

    $editor_css = ILEBEN_THEME_URI . '/dist/assets/editor.css';
    if (file_exists(ILEBEN_THEME_DIR . '/dist/assets/editor.css')) {
        wp_enqueue_style('ileben-editor-styles', $editor_css, ['wp-edit-blocks'], ILEBEN_THEME_VERSION);
    }
});

/**
 * Enqueue editor-only extras.
 */
add_action('enqueue_block_editor_assets', function () {
    // Reserved for editor UI-only assets (outside iframe) when needed.
});

/**
 * Inject Bootstrap CSS variables from ACF options as inline style (head)
 */
add_action('wp_enqueue_scripts', function () {
    if (!function_exists('get_field')) {
        return;
    }

    $colors = [
        // Base colors
        'base' => [
            'blue' => get_field('color_blue', 'option') ?: '#0d6efd',
            'indigo' => get_field('color_indigo', 'option') ?: '#6610f2',
            'purple' => get_field('color_purple', 'option') ?: '#6f42c1',
            'pink' => get_field('color_pink', 'option') ?: '#d63384',
            'red' => get_field('color_red', 'option') ?: '#dc3545',
            'orange' => get_field('color_orange', 'option') ?: '#fd7e14',
            'yellow' => get_field('color_yellow', 'option') ?: '#ffc107',
            'green' => get_field('color_green', 'option') ?: '#198754',
            'teal' => get_field('color_teal', 'option') ?: '#20c997',
            'cyan' => get_field('color_cyan', 'option') ?: '#0dcaf0',
            'black' => get_field('color_black', 'option') ?: '#000',
            'white' => get_field('color_white', 'option') ?: '#fff',
            'gray' => get_field('color_gray', 'option') ?: '#6c757d',
            'gray-dark' => get_field('color_gray_dark', 'option') ?: '#343a40',
        ],
        // Gray scale
        'gray-scale' => [
            'gray-100' => get_field('color_gray_100', 'option') ?: '#f8f9fa',
            'gray-200' => get_field('color_gray_200', 'option') ?: '#e9ecef',
            'gray-300' => get_field('color_gray_300', 'option') ?: '#dee2e6',
            'gray-400' => get_field('color_gray_400', 'option') ?: '#ced4da',
            'gray-500' => get_field('color_gray_500', 'option') ?: '#adb5bd',
            'gray-600' => get_field('color_gray_600', 'option') ?: '#6c757d',
            'gray-700' => get_field('color_gray_700', 'option') ?: '#495057',
            'gray-800' => get_field('color_gray_800', 'option') ?: '#343a40',
            'gray-900' => get_field('color_gray_900', 'option') ?: '#212529',
        ],
        // Theme colors
        'theme-colors' => [
            'primary' => get_field('color_primary', 'option') ?: '#0d6efd',
            'secondary' => get_field('color_secondary', 'option') ?: '#6c757d',
            'success' => get_field('color_success', 'option') ?: '#198754',
            'info' => get_field('color_info', 'option') ?: '#0dcaf0',
            'warning' => get_field('color_warning', 'option') ?: '#ffc107',
            'danger' => get_field('color_danger', 'option') ?: '#dc3545',
            'light' => get_field('color_light', 'option') ?: '#f8f9fa',
            'dark' => get_field('color_dark', 'option') ?: '#212529',
        ],
        // Body colors
        'body-colors' => [
            'body-color' => get_field('color_body', 'option') ?: '#212529',
            'body-bg' => get_field('color_body_bg', 'option') ?: '#fff',
        ],
        // Link colors
        'link-colors' => [
            'link-color' => get_field('color_link', 'option') ?: '#0d6efd',
            'link-hover-color' => get_field('color_link_hover', 'option') ?: '#0a58ca',
        ],
        // Border
        'border' => [
            'border-color' => get_field('color_border', 'option') ?: '#dee2e6',
        ],
        // System colors
        'system-colors' => [
            'emphasis-color' => get_field('color_emphasis', 'option') ?: '#000',
            'secondary-color' => get_field('color_secondary_color', 'option') ?: '#212529',
            'secondary-bg' => get_field('color_secondary_bg', 'option') ?: '#e9ecef',
            'tertiary-color' => get_field('color_tertiary_color', 'option') ?: '#212529',
            'tertiary-bg' => get_field('color_tertiary_bg', 'option') ?: '#f8f9fa',
            'code-color' => get_field('color_code', 'option') ?: '#d63384',
            'highlight-color' => get_field('color_highlight', 'option') ?: '#212529',
            'highlight-bg' => get_field('color_highlight_bg', 'option') ?: '#fff3cd',
            'footer-color' => get_field('color_footer', 'option') ?: '',
            'footer-bg' => get_field('color_footer_bg', 'option') ?: '',
        ],
    ];

    // Borders
    $borders = [
        'border-width' => get_field('border_width', 'option') ?: '1px',
        'border-style' => get_field('border_style', 'option') ?: 'solid',
        'border-radius' => get_field('border_radius', 'option') ?: '0.375rem',
        'border-radius-sm' => get_field('border_radius_sm', 'option') ?: '0.25rem',
        'border-radius-lg' => get_field('border_radius_lg', 'option') ?: '0.5rem',
        'border-radius-xl' => get_field('border_radius_xl', 'option') ?: '1rem',
        'border-radius-xxl' => get_field('border_radius_xxl', 'option') ?: '2rem',
        'border-radius-pill' => get_field('border_radius_pill', 'option') ?: '50rem',
    ];

    // Box shadows
    $shadows = [
        'box-shadow' => get_field('box_shadow', 'option') ?: '0 0.5rem 1rem rgba(0, 0, 0, 0.15)',
        'box-shadow-sm' => get_field('box_shadow_sm', 'option') ?: '0 0.125rem 0.25rem rgba(0, 0, 0, 0.075)',
        'box-shadow-lg' => get_field('box_shadow_lg', 'option') ?: '0 1rem 3rem rgba(0, 0, 0, 0.175)',
        'box-shadow-inset' => get_field('box_shadow_inset', 'option') ?: 'inset 0 1px 2px rgba(0, 0, 0, 0.075)',
    ];

    // Focus ring
    $focus = [
        'focus-ring-width' => get_field('focus_ring_width', 'option') ?: '0.25rem',
        'focus-ring-opacity' => get_field('focus_ring_opacity', 'option') ?: '0.25',
    ];
    $focus_ring_color = get_field('focus_ring_color', 'option') ?: '#0d6efd';

    // Typography
    $fonts_name = get_field('google_font_name', 'option') ? explode(';', get_field('google_font_name', 'option')) : array('"Open Sans", sans-serif');
    $fonts_title_name = get_field('google_font_name_title', 'option') ? explode(';', get_field('google_font_name_title', 'option')) : $fonts_name;
    $font_size = get_field('body_font_size', 'option') ?: '1rem';
    $font_size_mobile = get_field('body_font_size_mobile', 'option') ?: '14px';
    $font_weight = get_field('body_font_weight', 'option') ?: '400';

    // Build CSS with output buffering, then attach inline for deterministic order
    ob_start();
?>
    :root {
    <?php
    // Colors
    foreach ($colors as $category => $colorGroup) :
        foreach ($colorGroup as $name => $value) :
            if ($value) : ?>
                --bs-<?php echo $name; ?>: <?php echo $value; ?>;
                --bs-<?php echo $name; ?>-rgb: <?php echo ileben_rgb_string($value); ?>;
            <?php endif;
        endforeach;
    endforeach;
    // Borders
    foreach ($borders as $name => $value) :
        if ($value) : ?>
            --bs-<?php echo $name; ?>: <?php echo $value; ?>;
        <?php endif;
    endforeach;
    // Box Shadows
    foreach ($shadows as $name => $value) :
        if ($value) : ?>
            --bs-<?php echo $name; ?>: <?php echo $value; ?>;
        <?php endif;
    endforeach;
    // Focus Ring
    foreach ($focus as $name => $value) :
        if ($value) : ?>
            --bs-<?php echo $name; ?>: <?php echo $value; ?>;
    <?php endif;
    endforeach;
    ?>
    --bs-nav-link-color: var(--bs-link-color);
    --bs-nav-link-hover-color: var(--bs-link-hover-color);
    --bs-focus-ring-color: <?php echo $focus_ring_color; ?>;
    <?php foreach ($fonts_name as $i => $font): ?>
        --bs-font-family-<?php echo $i + 1; ?>: <?php echo $font; ?>;
    <?php endforeach; ?>
    <?php foreach ($fonts_title_name as $i => $font): ?>
        --bs-font-family-title-<?php echo $i + 1; ?>: <?php echo $font; ?>;
    <?php endforeach; ?>
    --bs-body-font-family: var(--bs-font-family-1);
    --bs-body-font-title-family: var(--bs-font-family-title-1);
    --bs-body-font-size: <?php echo $font_size; ?>;
    --bs-body-font-weight: <?php echo $font_weight; ?>;
    }
    <?php
    // Bootstrap 5.3 subtle/emphasis variants for theme colors
    foreach ($colors['theme-colors'] as $theme => $value) :
        $base = $value ?: '#0d6efd';
        $text_emphasis = ileben_adjust_color($base, 0.6);
        $bg_subtle = ileben_adjust_color($base, 1.88);
        $border_subtle = ileben_adjust_color($base, 1.65);
    ?>
        :root {
        --bs-<?php echo $theme; ?>-text-emphasis: <?php echo $text_emphasis; ?>;
        --bs-<?php echo $theme; ?>-bg-subtle: <?php echo $bg_subtle; ?>;
        --bs-<?php echo $theme; ?>-border-subtle: <?php echo $border_subtle; ?>;
        }
    <?php endforeach; ?>
    <?php
    // Link RGB variants + heading color
    $link_color = $colors['link-colors']['link-color'] ?: '#0d6efd';
    $link_hover = $colors['link-colors']['link-hover-color'] ?: '#0a58ca';
    ?>
    :root {
    --bs-link-color-rgb: <?php echo ileben_rgb_string($link_color); ?>;
    --bs-link-hover-color-rgb: <?php echo ileben_rgb_string($link_hover); ?>;
    --bs-heading-color: var(--bs-emphasis-color);
    }
    <?php
    // Btns colors
    foreach ($colors['theme-colors'] as $theme => $value) :
        $base = $value ?: '#0d6efd';
        $hover_bg = ileben_adjust_color($base, 0.93);
        $hover_border = ileben_adjust_color($base, 0.9);
        $active_bg = ileben_adjust_color($base, 0.9);
        $active_border = ileben_adjust_color($base, 0.87);
        $focus_rgb = ileben_rgb_string($base, 1.3);
    ?>
        .btn-<?php echo $theme; ?> {
        --bs-btn-bg: <?php echo $base; ?>;
        --bs-btn-border-color: <?php echo $base; ?>;
        --bs-btn-hover-bg: <?php echo $hover_bg; ?>;
        --bs-btn-hover-border-color: <?php echo $hover_border; ?>;
        --bs-btn-focus-shadow-rgb: <?php echo $focus_rgb; ?>;
        --bs-btn-active-bg: <?php echo $active_bg; ?>;
        --bs-btn-active-border-color: <?php echo $active_border; ?>;
        --bs-btn-disabled-bg: <?php echo $base; ?>;
        --bs-btn-disabled-border-color: <?php echo $base; ?>;
        }
        .btn-outline-<?php echo $theme; ?> {
        --bs-btn-color: <?php echo $base; ?>;
        --bs-btn-border-color: <?php echo $base; ?>;
        --bs-btn-hover-bg: <?php echo $hover_bg; ?>;
        --bs-btn-hover-border-color: <?php echo $hover_border; ?>;
        --bs-btn-focus-shadow-rgb: <?php echo $focus_rgb; ?>;
        --bs-btn-active-bg: <?php echo $active_bg; ?>;
        --bs-btn-active-border-color: <?php echo $active_border; ?>;
        --bs-btn-disabled-color: <?php echo $base; ?>;
        --bs-btn-disabled-border-color: <?php echo $base; ?>;
        }
        .bg-outline-<?php echo $theme; ?> {
        border: var(--bs-border-width) var(--bs-border-style) <?php echo $base; ?>;
        color: <?php echo $base; ?>;
        background-color: transparent;
        }
    <?php
    endforeach;
    ?>
    /* inyect all colors from $colors with .has-X-color and .has-X-background-color */
    <?php
    foreach ($colors as $category => $colorGroup) :
        foreach ($colorGroup as $name => $value) :
            if ($value) :
    ?>
                .has-<?php echo $name; ?>-color{
                color: <?php echo $value; ?>;
                }
                .has-<?php echo $name; ?>-background-color{
                background-color: <?php echo $value; ?>;
                }
    <?php endif;
        endforeach;
    endforeach;
    ?>
    .navbar-nav {
    --bs-nav-link-color: var(--bs-link-color);
    --bs-nav-link-hover-color: var(--bs-link-hover-color);
    }

    /* Dark mode support — swap body colors, keep ACF theme colors intact */
    [data-bs-theme=dark]{
    --bs-body-color: var(--bs-gray-300);
    --bs-body-color-rgb: var(--bs-gray-300-rgb);
    --bs-body-bg: var(--bs-gray-900);
    --bs-body-bg-rgb: var(--bs-gray-900-rgb);
    --bs-border-color: var(--bs-gray-800);
    --bs-secondary-color: var(--bs-gray-300);
    --bs-secondary-color-rgb: var(--bs-gray-300-rgb);
    --bs-secondary-bg: var(--bs-gray-800);
    --bs-tertiary-color: var(--bs-gray-400);
    --bs-tertiary-color-rgb: var(--bs-gray-400-rgb);
    --bs-tertiary-bg: var(--bs-gray-800);
    --bs-emphasis-color: var(--bs-white);
    --bs-emphasis-color-rgb: var(--bs-white-rgb);
    --bs-link-color: var(--bs-primary-text-emphasis);
    --bs-link-hover-color: var(--bs-primary-text-emphasis);
    }
    <?php
    $light_body_color = $colors['body-colors']['body-color'] ?? '#212529';
    $light_body_bg = $colors['body-colors']['body-bg'] ?? '#fff';
    $light_emphasis_color = $colors['system-colors']['emphasis-color'] ?? '#000';
    ?>
    [data-bs-theme=light]{
    --bs-body-color: <?php echo $light_body_color; ?>;
    --bs-body-color-rgb: <?php echo ileben_rgb_string($light_body_color); ?>;
    --bs-body-bg: <?php echo $light_body_bg; ?>;
    --bs-body-bg-rgb: <?php echo ileben_rgb_string($light_body_bg); ?>;
    --bs-emphasis-color: <?php echo $light_emphasis_color; ?>;
    --bs-emphasis-color-rgb: <?php echo ileben_rgb_string($light_emphasis_color); ?>;
    }
    @media (max-width:768px){html{font-size: <?php echo $font_size_mobile; ?>;}}
    <?php
    $body_bg_light = get_field('body_bg_image', 'option');
    $body_bg_dark = get_field('body_bg_image_dark', 'option');
    $bg_size = get_field('body_bg_size', 'option') ?: 'cover';
    $bg_position = get_field('body_bg_position', 'option') ?: 'center';
    $bg_repeat = get_field('body_bg_repeat', 'option') ?: 'no-repeat';
    $bg_attachment = get_field('body_bg_attachment', 'option') ?: 'fixed';
    if ($body_bg_light) : ?>
        [data-bs-theme=light] body {
        background-image: url('<?php echo esc_url($body_bg_light); ?>');
        background-size: <?php echo esc_attr($bg_size); ?>;
        background-attachment: <?php echo esc_attr($bg_attachment); ?>;
        background-position: <?php echo esc_attr($bg_position); ?>;
        background-repeat: <?php echo esc_attr($bg_repeat); ?>;
        }
    <?php endif;
    if ($body_bg_dark) : ?>
        [data-bs-theme=dark] body {
        background-image: url('<?php echo esc_url($body_bg_dark); ?>');
        background-size: <?php echo esc_attr($bg_size); ?>;
        background-attachment: <?php echo esc_attr($bg_attachment); ?>;
        background-position: <?php echo esc_attr($bg_position); ?>;
        background-repeat: <?php echo esc_attr($bg_repeat); ?>;
        }
        <?php endif;
    $css = ob_get_clean();
    wp_add_inline_style('ileben-theme-style', $css);
}, 20);

/**
 * Add body class when glass class or navbar padding is enabled.
 */
add_filter('body_class', function ($classes) {
    if (function_exists('get_field')) {
        if (get_field('enable_glass_class', 'option')) {
            $classes[] = 'glass-active';
        }
        $navbar_over = get_field('navbar_over_content', 'option');
        if ($navbar_over === false || $navbar_over === 0 || $navbar_over === '0') {
            $classes[] = 'has-navbar-padding';
        }
    }
    return $classes;
});

/**
 * Preload LCP (Largest Contentful Paint) images from Bootstrap carousel blocks
 * Improves LCP by making carousel background images discoverable in HTML
 */
add_action('wp_head', function () {
    if (!is_main_query() || is_admin()) {
        return;
    }

    global $post;
    if (!$post || !has_blocks($post)) {
        return;
    }

    // Parse carousel blocks from post content
    $blocks = parse_blocks($post->post_content);
    $carousel_urls = [];

    // Recursively find carousel-item blocks and extract image URLs
    function ileben_extract_carousel_images($blocks, &$urls)
    {
        foreach ($blocks as $block) {
            if ($block['blockName'] === 'bootstrap-theme/bs-carousel-item') {
                // Get background image for desktop (preferred)
                if (!empty($block['attrs']['backgroundImage']['url'])) {
                    $urls[] = $block['attrs']['backgroundImage']['url'];
                } elseif (!empty($block['attrs']['backgroundImageMobile']['url'])) {
                    // Fallback to mobile image if no desktop image
                    $urls[] = $block['attrs']['backgroundImageMobile']['url'];
                }
            }

            // Recursively check inner blocks
            if (!empty($block['innerBlocks'])) {
                ileben_extract_carousel_images($block['innerBlocks'], $urls);
            }
        }
    }

    ileben_extract_carousel_images($blocks, $carousel_urls);

    // Output preload links for carousel images
    if (!empty($carousel_urls)) {
        ob_start();
        foreach (array_unique($carousel_urls) as $image_url) {
            // Sanitize and output preload
            $image_url = esc_url($image_url);
        ?>
            <link rel="preload" as="image" href="<?php echo $image_url; ?>" fetchpriority="high" />
    <?php
        }
        echo ob_get_clean();
    }
}, 1); // Priority 1: run VERY early, before stylesheets (priority 10 default)

/**
 * Defer analytics code injection from ACF option to reduce main-thread blocking.
 */
add_action('wp_footer', function () {
    if (!function_exists('get_field')) {
        return;
    }

    $analytics_code = get_field('analytics_code', 'option');
    if (empty($analytics_code) || !is_string($analytics_code)) {
        return;
    }

    $analytics_code = trim($analytics_code);
    if ($analytics_code === '') {
        return;
    }
    ?>
    <script>
        (function() {
            var analyticsMarkup = <?php echo wp_json_encode($analytics_code); ?>;
            if (!analyticsMarkup) return;
            var interactionEvents = ['pointerdown', 'keydown', 'touchstart', 'scroll'];
            var fallbackTimer = null;

            function injectAnalytics() {
                if (window.__ilebenAnalyticsInjected) return;
                window.__ilebenAnalyticsInjected = true;

                cleanupInteractionListeners();
                if (fallbackTimer) {
                    clearTimeout(fallbackTimer);
                    fallbackTimer = null;
                }

                var fragment = document.createRange().createContextualFragment(analyticsMarkup);
                document.body.appendChild(fragment);
            }

            function onFirstInteraction() {
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(injectAnalytics, {
                        timeout: 1000
                    });
                } else {
                    setTimeout(injectAnalytics, 0);
                }
            }

            function cleanupInteractionListeners() {
                interactionEvents.forEach(function(eventName) {
                    window.removeEventListener(eventName, onFirstInteraction, {
                        passive: true
                    });
                });
            }

            function armAnalyticsInjection() {
                if (window.__ilebenAnalyticsArmed) return;
                window.__ilebenAnalyticsArmed = true;

                interactionEvents.forEach(function(eventName) {
                    window.addEventListener(eventName, onFirstInteraction, {
                        once: true,
                        passive: true
                    });
                });

                fallbackTimer = setTimeout(function() {
                    if ('requestIdleCallback' in window) {
                        requestIdleCallback(injectAnalytics, {
                            timeout: 1500
                        });
                    } else {
                        injectAnalytics();
                    }
                }, 12000);
            }

            if (document.readyState === 'complete') {
                armAnalyticsInjection();
            } else {
                window.addEventListener('load', armAnalyticsInjection, {
                    once: true
                });
            }
        })();
    </script>
<?php
}, 100);
