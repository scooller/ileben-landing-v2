<?php

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__);
}
function add_action($hook, $callback) {}
function esc_attr($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function esc_html($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function sanitize_key($key) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string)$key)); }
function sanitize_text_field($str) { return trim(strip_tags((string)$str)); }
function sanitize_hex_color($color) { return preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string)$color) ? $color : ''; }
function wp_kses_post($data) { return $data; }
function __($text, $domain = '') { return $text; }
function register_block_type($name, $settings) { $GLOBALS['block_settings'] = $settings; }
function bootstrap_theme_add_custom_classes($classes, $attributes, $block) { return $classes; }

require __DIR__ . '/../blocks/bs-plug-and-play/block.php';

bootstrap_theme_register_bs_plug_and_play_block();

// Default render: no header, 7 default items, 7 SVG parts
$default = bootstrap_theme_render_bs_plug_and_play_block([], '', []);
if (strpos($default, 'pnp-header') !== false) {
    throw new RuntimeException('Optional header must not render when title and description are empty.');
}
if (substr_count($default, 'class="pnp-item"') !== 7) {
    throw new RuntimeException('Default render must include 7 icons.');
}
if (substr_count($default, 'class="pnp-part"') !== 7) {
    throw new RuntimeException('Default render must include 7 SVG highlight groups.');
}

// Custom title, description, accent color, disabled item
$items = bootstrap_theme_plug_and_play_default_items();
$items[0]['enabled'] = false;
$custom = bootstrap_theme_render_bs_plug_and_play_block([
    'title' => 'Vive a full',
    'description' => 'Full equipado',
    'accentColor' => '#e6192e',
    'showBoxBorder' => false,
    'items' => $items,
], '', []);
if (strpos($custom, 'Vive a full') === false || strpos($custom, 'Full equipado') === false) {
    throw new RuntimeException('Optional title and description must render when set.');
}
if (strpos($custom, '--pnp-accent:#e6192e') === false) {
    throw new RuntimeException('Custom accentColor must emit CSS variable.');
}
if (strpos($custom, 'has-box-border') !== false) {
    throw new RuntimeException('showBoxBorder=false must omit has-box-border class.');
}
if (substr_count($custom, 'class="pnp-item"') !== 6) {
    throw new RuntimeException('Disabled item must be omitted from icons box.');
}

echo "All bs-plug-and-play tests passed successfully.\n";
