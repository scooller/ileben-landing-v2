<?php

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__);
}
function add_action($hook, $callback) {}
function esc_attr($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function esc_html($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function esc_url($value) { return esc_attr($value); }
function __($text, $domain = '') { return $text; }
function register_block_type($name, $settings) { $GLOBALS['block_settings'] = $settings; }
function bootstrap_theme_add_custom_classes($classes, $attributes, $block) { return $classes; }

require __DIR__ . '/../blocks/bs-carousel/block.php';

bootstrap_theme_register_bs_carousel_block();

$content = '<div class="carousel-item active">Slide 1</div><div class="carousel-item">Slide 2</div>';

// Test render: standard Bootstrap carousel
$render = bootstrap_theme_render_bs_carousel_block([], $content, []);

if (strpos($render, 'carousel slide') === false) {
    throw new RuntimeException('Carousel must have "carousel slide" classes.');
}
if (strpos($render, 'data-bs-ride="carousel"') === false) {
    throw new RuntimeException('Carousel must have data-bs-ride attribute.');
}
if (strpos($render, 'carousel-inner') === false) {
    throw new RuntimeException('Carousel must have carousel-inner container.');
}
if (strpos($render, 'carousel-multiple') !== false || strpos($render, 'swiper') !== false || strpos($render, 'js-swiper') !== false) {
    throw new RuntimeException('Carousel must not contain swiper or multiple items logic.');
}

// Test fade effect
$fade_render = bootstrap_theme_render_bs_carousel_block(['fade' => true], $content, []);
if (strpos($fade_render, 'carousel-fade') === false) {
    throw new RuntimeException('Carousel with fade must have carousel-fade class.');
}

// Test controls and indicators
if (strpos($render, 'carousel-indicators') === false || strpos($render, 'carousel-control-prev') === false || strpos($render, 'carousel-control-next') === false) {
    throw new RuntimeException('Carousel controls/indicators missing.');
}

// Test multiple active slides collapsed to a single active slide & carousel-item-link ignored
$multi_active = '<div class="wp-block-bootstrap-theme-bs-carousel-item carousel-item active"><a class="carousel-item-link" href="#">1</a></div>'
    . '<div class="wp-block-bootstrap-theme-bs-carousel-item carousel-item active"><a class="carousel-item-link" href="#">2</a></div>'
    . '<div class="wp-block-bootstrap-theme-bs-carousel-item carousel-item active"><a class="carousel-item-link" href="#">3</a></div>';
$multi_render = bootstrap_theme_render_bs_carousel_block([], $multi_active, []);
if (preg_match_all('/class="[^"]*\bcarousel-item\b[^"]*\bactive\b[^"]*"/', $multi_render) !== 1) {
    throw new RuntimeException('Carousel must enforce exactly one active slide.');
}
if (substr_count($multi_render, 'data-bs-slide-to=') !== 3) {
    throw new RuntimeException('Carousel indicators must match slide count and ignore carousel-item-link.');
}

echo "All bs-carousel tests passed successfully.\n";
