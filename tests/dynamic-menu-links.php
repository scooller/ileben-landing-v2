<?php

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__);
}

class Walker_Nav_Menu {}

$GLOBALS['mock_queried_id'] = 42;
$GLOBALS['mock_acf_fields'] = [
    42 => [
        'url_brochure' => 'https://example.com/brochure-indigo.pdf',
        'link_cotizar' => ['url' => 'https://example.com/cotizar', 'target' => '_blank'],
    ],
    'option' => [
        'whatsapp_global' => 'https://wa.me/56912345678',
    ],
];

function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) {}
function get_queried_object_id() { return $GLOBALS['mock_queried_id']; }
function sanitize_key($key) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string) $key)); }
function sanitize_text_field($str) { return trim(strip_tags((string) $str)); }
function esc_url_raw($url) { return (string) $url; }
function get_field($name, $post_id = false) { return $GLOBALS['mock_acf_fields'][$post_id][$name] ?? null; }

require __DIR__ . '/../inc/bootstrap-navwalker.php';

$items = [
    (object) ['ID' => 1, 'title' => 'Inicio', 'url' => 'https://example.com/', 'target' => ''],
    (object) ['ID' => 2, 'title' => 'Brochure', 'url' => '#acf-url_brochure', 'target' => ''],
    (object) ['ID' => 3, 'title' => 'Cotizar', 'url' => 'http://%7Bacf:link_cotizar%7D', 'target' => ''],
    (object) ['ID' => 4, 'title' => 'WhatsApp', 'url' => '#acf-whatsapp_global', 'target' => ''],
    (object) ['ID' => 5, 'title' => 'Faltante', 'url' => '#acf-no_existe', 'target' => ''],
];

$out = ileben_resolve_dynamic_menu_items($items);

if (count($out) !== 4) {
    throw new RuntimeException('Empty dynamic ACF menu item must be omitted.');
}
if ($out[0]->url !== 'https://example.com/') {
    throw new RuntimeException('Static URL must remain unchanged.');
}
if ($out[1]->url !== 'https://example.com/brochure-indigo.pdf') {
    throw new RuntimeException('#acf:url_brochure must resolve from current post.');
}
if ($out[2]->url !== 'https://example.com/cotizar' || $out[2]->target !== '_blank') {
    throw new RuntimeException('Encoded {acf:link_cotizar} must resolve ACF Link array url + target.');
}
if ($out[3]->url !== 'https://wa.me/56912345678') {
    throw new RuntimeException('#acf:whatsapp_global must fall back to ACF option.');
}

echo "All dynamic-menu-links tests passed successfully.\n";
