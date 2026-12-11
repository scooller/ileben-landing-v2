<?php

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__);
}

$GLOBALS['mock_posts'] = [];
$GLOBALS['last_query_args'] = [];
$GLOBALS['mock_terms'] = [];
$GLOBALS['mock_acf'] = [];

function add_action($hook, $callback) {}
function esc_attr($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function esc_html($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function esc_url($value) { return esc_attr($value); }
function wp_kses($string, $allowed_html) { return strip_tags((string) $string, '<small><br><span>'); }
function get_field($name, $post_id) { return $GLOBALS['mock_acf'][$post_id][$name] ?? null; }
function esc_attr_e($text, $domain = '') { echo esc_attr($text); }
function esc_html_e($text, $domain = '') { echo esc_html($text); }
function __($text, $domain = '') { return $text; }
function sanitize_key($key) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string) $key)); }
function sanitize_text_field($str) { return trim(strip_tags((string) $str)); }
function selected($selected, $current = true, $display = true) {
    $res = ((string) $selected === (string) $current) ? ' selected="selected"' : '';
    if ($display) {
        echo $res;
    }
    return $res;
}
function register_block_type($name, $settings) { $GLOBALS['block_settings'] = $settings; }
function wp_reset_postdata() {}
function wp_strip_all_tags($text) { return trim(strip_tags((string) $text)); }
function wp_trim_words($text, $num_words = 55, $more = '...') {
    $words = preg_split('/\s+/', trim((string) $text));
    if (!$words || count($words) <= $num_words) {
        return trim((string) $text);
    }
    return implode(' ', array_slice($words, 0, $num_words)) . $more;
}
function get_the_title($id) {
    foreach ($GLOBALS['mock_posts'] as $p) {
        if ($p->ID === $id) {
            return $p->post_title;
        }
    }
    return '';
}
function get_permalink($id) { return 'https://example.com/post-' . $id . '/'; }
function get_post_thumbnail_id($id) { return $id * 10; }
function wp_get_attachment_image($thumb_id, $size, $icon, $attr) {
    return '<img src="https://example.com/img-' . $thumb_id . '.jpg" class="' . esc_attr($attr['class'] ?? '') . '" alt="' . esc_attr($attr['alt'] ?? '') . '" loading="lazy">';
}
function get_the_terms($id, $taxonomy) { return $GLOBALS['mock_terms'][$id] ?? []; }
function is_wp_error($thing) { return false; }
function wp_unique_id($prefix = '') {
    static $n = 0;
    return $prefix . (++$n);
}
function bootstrap_theme_add_custom_classes($classes, $attributes, $block) { return $classes; }
function bootstrap_theme_get_animation_attributes($attributes, $block) { return ''; }

class WP_Query {
    public $posts = [];
    public function __construct($args) {
        $GLOBALS['last_query_args'] = $args;
        $this->posts = $GLOBALS['mock_posts'];
    }
}

require __DIR__ . '/../blocks/bs-latest-posts/block.php';

bootstrap_theme_register_bs_latest_posts_block();

$make_post = function ($id, $title, $excerpt = '', $content = '', $menu_order = 0) {
    return (object) [
        'ID'           => $id,
        'post_title'   => $title,
        'post_excerpt' => $excerpt,
        'post_content' => $content,
        'post_date'    => '2026-12-0' . $id . ' 10:00:00',
        'menu_order'   => $menu_order,
    ];
};

// 1. Grid mode when count(posts) <= columnsDesktop (3 <= 3)
$GLOBALS['mock_posts'] = [
    $make_post(1, 'Valdivia', 'Uno dos tres cuatro cinco seis', '', 1),
    $make_post(2, 'Puerto Montt', '', 'Contenido largo palabra uno dos tres cuatro cinco seis', 2),
    $make_post(3, 'Puerto Varas', 'Extracto corto', '', 3),
];
$GLOBALS['mock_terms'] = [
    1 => [(object) ['slug' => 'sur', 'name' => 'Sur']],
    2 => [(object) ['slug' => 'lagos', 'name' => 'Lagos']],
    3 => [(object) ['slug' => 'sur', 'name' => 'Sur']],
];

$grid_html = bootstrap_theme_render_bs_latest_posts_block([
    'postType'                => 'post',
    'categories'              => [5, 8],
    'postsPerPage'            => 3,
    'orderBy'                 => 'menu_order',
    'order'                   => 'ASC',
    'columnsDesktop'          => 3,
    'enableCarousel'          => true,
    'imageRatio'              => '4x3',
    'excerptWords'            => 4,
    'linkPost'                => true,
    'showFrontCategoryFilter' => true,
    'showFrontOrderFilter'    => true,
], '', []);

if (strpos($grid_html, 'row-cols-lg-3') === false) {
    throw new RuntimeException('Expected Bootstrap grid when post count <= columnsDesktop.');
}
if (strpos($grid_html, 'bs-latest-posts-swiper') !== false) {
    throw new RuntimeException('Swiper must not activate when post count <= columnsDesktop.');
}
if (strpos($grid_html, 'ratio-4x3') === false) {
    throw new RuntimeException('Configured Bootstrap ratio class missing.');
}
if (strpos($grid_html, 'Uno dos tres cuatro...') === false) {
    throw new RuntimeException('Excerpt word trimming failed.');
}
if (strpos($grid_html, 'js-latest-posts-cat') === false || strpos($grid_html, 'js-latest-posts-order') === false) {
    throw new RuntimeException('Front-end filters markup missing.');
}
if (($GLOBALS['last_query_args']['orderby'] ?? '') !== 'menu_order' || ($GLOBALS['last_query_args']['order'] ?? '') !== 'ASC') {
    throw new RuntimeException('WP_Query orderby/order args mismatch.');
}
if (($GLOBALS['last_query_args']['tax_query'][0]['terms'] ?? []) !== [5, 8]) {
    throw new RuntimeException('WP_Query tax_query categories mismatch.');
}

// 2. Carousel mode when count(posts) > columnsDesktop (4 > 3)
$GLOBALS['mock_posts'][] = $make_post(4, 'Chiloe', 'Isla grande', '', 4);
$carousel_html = bootstrap_theme_render_bs_latest_posts_block([
    'columnsDesktop' => 3,
    'enableCarousel' => true,
    'linkPost'       => false,
], '', []);

if (strpos($carousel_html, 'bs-latest-posts-swiper') === false) {
    throw new RuntimeException('Expected Swiper carousel when post count > columnsDesktop.');
}
if (strpos($carousel_html, 'swiper-button-prev') === false || strpos($carousel_html, 'swiper-button-next') === false) {
    throw new RuntimeException('Carousel navigation buttons missing.');
}
if (strpos($carousel_html, 'https://example.com/post-1/') !== false) {
    throw new RuntimeException('Post links must not render when linkPost is false.');
}

// 3. Carousel disabled explicitly -> grid even with 4 > 3
$no_carousel_html = bootstrap_theme_render_bs_latest_posts_block([
    'columnsDesktop' => 3,
    'enableCarousel' => false,
], '', []);

if (strpos($no_carousel_html, 'bs-latest-posts-swiper') !== false || strpos($no_carousel_html, 'row-cols-lg-3') === false) {
    throw new RuntimeException('Expected grid when enableCarousel is false.');
}

// 4. Overlay card layout + vertical ratio + <small> in title + optional ACF meta & badge
$GLOBALS['mock_posts'] = [
    $make_post(10, '<small>Edificio</small>ÍNDIGO', 'Últimos 2 departamentos', '', 1),
    $make_post(11, 'BOLD', 'Entrega inmediata', '', 2),
];
$GLOBALS['mock_terms'] = [
    10 => [(object) ['slug' => 'puerto-varas', 'name' => 'Puerto Varas']],
    11 => [(object) ['slug' => 'valdivia', 'name' => 'Valdivia']],
];
$GLOBALS['mock_acf'] = [
    10 => [
        'direccion' => 'Imperial 645',
        'sello'     => ['url' => 'https://example.com/icon.png', 'alt' => 'ICON'],
    ],
    // Post 11 intentionally has NO direccion and NO sello -> must not fail or render empty wrappers
];

$overlay_html = bootstrap_theme_render_bs_latest_posts_block([
    'columnsDesktop'   => 5,
    'enableCarousel'   => false,
    'imageRatio'       => '2x3',
    'imageFit'         => 'cover',
    'categoryPosition' => 'overlay-top',
    'titlePosition'    => 'overlay-bottom',
    'excerptPosition'  => 'overlay-bottom',
    'topMetaField'     => 'direccion',
    'badgeMetaField'   => 'sello',
], '', []);

if (strpos($overlay_html, '--bs-aspect-ratio:150%;') === false) {
    throw new RuntimeException('Vertical ratio 2x3 must emit --bs-aspect-ratio:150%.');
}
if (strpos($overlay_html, '<small>Edificio</small>ÍNDIGO') === false) {
    throw new RuntimeException('Title must preserve <small> inline markup.');
}
if (strpos($overlay_html, 'bs-latest-posts-overlay-top') === false || strpos($overlay_html, 'Puerto Varas') === false) {
    throw new RuntimeException('Category overlay-top must render.');
}
if (strpos($overlay_html, 'Imperial 645') === false || strpos($overlay_html, 'https://example.com/icon.png') === false) {
    throw new RuntimeException('ACF topMetaField and badgeMetaField must render when present.');
}
if (substr_count($overlay_html, 'class="bs-latest-posts-top-meta ') !== 1 || substr_count($overlay_html, 'class="bs-latest-posts-badge ') !== 1) {
    throw new RuntimeException('Missing ACF meta/badge on second post must be omitted cleanly.');
}
if (strpos($overlay_html, 'card-body') !== false) {
    throw new RuntimeException('card-body must not render when all elements are placed inside overlay.');
}

echo "All bs-latest-posts tests passed successfully.\n";
