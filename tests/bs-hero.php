<?php

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__);
}

function add_action($hook, $callback) {}
function esc_attr($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function esc_html($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function esc_url($url) { return htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8'); }
function esc_url_raw($url) { return (string) $url; }
function sanitize_text_field($str) { return trim(strip_tags((string) $str)); }
function sanitize_title($str) { return preg_replace('/[^a-z0-9\-]/', '', strtolower((string) $str)); }
function sanitize_hex_color($color) { return preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string) $color) ? $color : ''; }
function absint($val) { return abs((int) $val); }
function register_block_type($name, $settings) { $GLOBALS['bs_hero_settings'] = $settings; }
function get_the_title() { return 'Título Post Demo'; }
function has_post_thumbnail() { return !empty($GLOBALS['mock_has_thumb']); }
function get_the_post_thumbnail($post, $size, $attr) {
    return '<img src="featured.jpg" class="' . esc_attr($attr['class']) . '" style="' . esc_attr($attr['style']) . '">';
}

require __DIR__ . '/../blocks/bs-hero/block.php';

bootstrap_theme_register_bs_hero_block();

// 1. Default render with featured image: container-fluid, object-fit-cover, h1 title
$GLOBALS['mock_has_thumb'] = true;
$default = bootstrap_theme_render_bs_hero_block([], '', []);
if (strpos($default, 'class="bs-hero container-fluid px-0"') === false) {
    throw new RuntimeException('Default hero must render container-fluid px-0.');
}
if (strpos($default, 'object-fit-cover') === false || strpos($default, 'object-position:center center;') === false) {
    throw new RuntimeException('Default hero image must use object-fit-cover and center center.');
}
if (strpos($default, '<h1 class="bs-hero-title h1 text-white mb-0">Título Post Demo</h1>') === false) {
    throw new RuntimeException('Default hero must render post title in h1 with text-white.');
}
if (strpos($default, 'min-height:420px;') === false) {
    throw new RuntimeException('Default hero height must be 420px.');
}

// 2. Custom container, height, titleSize xl, h2, custom image fallback, InnerBlocks
$GLOBALS['mock_has_thumb'] = false;
$custom = bootstrap_theme_render_bs_hero_block([
    'containerType'   => 'container',
    'imageUrl'        => 'https://example.com/hero.jpg',
    'objectFit'       => 'contain',
    'objectPosition'  => 'center top',
    'height'          => '65vh',
    'overlayOpacity'  => 0,
    'customTitle'     => 'Hero Custom',
    'titleTag'        => 'h2',
    'titleSize'       => 'xl',
    'horizontalAlign' => 'start',
    'verticalAlign'   => 'end',
], '<p>Subtítulo</p>', []);

if (strpos($custom, 'class="bs-hero container"') === false) {
    throw new RuntimeException('Custom hero must render container class.');
}
if (strpos($custom, 'min-height:65vh;') === false) {
    throw new RuntimeException('Custom free height 65vh must be preserved.');
}
if (strpos($custom, 'object-fit-contain') === false || strpos($custom, 'object-position:center top;') === false) {
    throw new RuntimeException('Custom objectFit and objectPosition must be applied.');
}
if (strpos($custom, 'bs-hero-overlay') !== false) {
    throw new RuntimeException('Overlay must not render when opacity is 0.');
}
if (strpos($custom, '<h2 class="bs-hero-title display-3 text-white mb-0">Hero Custom</h2>') === false) {
    throw new RuntimeException('Custom xl h2 title must render with display-3 and text-white.');
}
if (strpos($custom, '<p>Subtítulo</p>') === false) {
    throw new RuntimeException('InnerBlocks content must render inside hero.');
}

// 3. Unsafe height value falls back to default 420px
if (bootstrap_theme_bs_hero_sanitize_height('expression(alert(1))') !== '420px') {
    throw new RuntimeException('Unsafe height must fall back to 420px.');
}

// 4. Anchor preserves uppercase and underscore (e.g. MAS_DESTINOS)
$anchored = bootstrap_theme_render_bs_hero_block(['anchor' => 'MAS_DESTINOS'], '', []);
if (strpos($anchored, ' id="MAS_DESTINOS"') === false) {
    throw new RuntimeException('Anchor must preserve uppercase and underscore characters.');
}

echo "All bs-hero tests passed successfully.\n";
